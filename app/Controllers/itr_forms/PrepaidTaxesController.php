<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

class PrepaidTaxesController extends BaseController
{
    public function index()
    {
        $filing = $this->ensureItrFiling();

        $data['steps'] = $this->buildItrSteps();
                $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'prepaid';

        $data['saved'] = [];
        if ($filing) {
            $data['saved'] = $this->itrModel()->getStepData((int) $filing['id'], 'prepaid_taxes') ?? [];
        }
        if (empty($data['saved'])) {
            $data['saved'] = session()->get('itr_prepaid_taxes') ?: [];
        }

        $data['back_url'] = $this->getPreviousStepUrl('prepaid');

        $data['pageTitle']   = 'Prepaid Taxes';
        $data['contentView'] = 'itr_forms/prepaid_taxes';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Prepaid Taxes', 'url' => '']];

        return view('layout/panel', $data);
    }

    public function submit()
    {
        $session = session();
        $payload = $this->request->getPost(null) ?? [];

        // Strip commas from monetary fields
        foreach (['sec1_tax_amt', 'sec2_tax_amt', 'sec3_tds_total', 'sec3_amt_on_which_tds', 'sec4_tds_total'] as $field) {
            if (isset($payload[$field]) && $payload[$field] !== '') {
                $payload[$field] = preg_replace('/[^\d.\-]/', '', (string) $payload[$field]);
            }
        }

        $rules = [
            'sec1_tax_amt'          => 'permit_empty|decimal',
            'sec1_date'             => 'permit_empty|regex_match[/^\d{2}\/\d{2}\/\d{4}$/]',
            'sec2_tax_amt'          => 'permit_empty|decimal',
            'sec2_date'             => 'permit_empty|regex_match[/^\d{2}\/\d{2}\/\d{4}$/]',
            'sec3_tds_total'        => 'permit_empty|decimal',
            'sec3_amt_on_which_tds' => 'permit_empty|decimal',
            'sec3_tan'              => 'permit_empty|regex_match[/^[A-Z]{4}[0-9]{5}[A-Z]$/]',
            'sec4_tds_total'        => 'permit_empty|decimal',
            'sec4_pan'              => 'permit_empty|regex_match[/^[A-Z]{5}[0-9]{4}[A-Z]$/]',
        ];
        $messages = [
            'sec1_tax_amt'          => ['decimal'     => 'Advance tax amount must be numeric.'],
            'sec1_date'             => ['regex_match' => 'Challan date must be in DD/MM/YYYY format.'],
            'sec2_tax_amt'          => ['decimal'     => 'Updated return tax amount must be numeric.'],
            'sec2_date'             => ['regex_match' => 'Updated return date must be in DD/MM/YYYY format.'],
            'sec3_tds_total'        => ['decimal'     => 'TDS deducted amount must be numeric.'],
            'sec3_amt_on_which_tds' => ['decimal'     => 'TDS base amount must be numeric.'],
            'sec3_tan'              => ['regex_match' => 'Deductor TAN must be in format: ABCD12345E.'],
            'sec4_tds_total'        => ['decimal'     => 'Rental TDS amount must be numeric.'],
            'sec4_pan'              => ['regex_match' => 'Deductor PAN must be in format: ABCDE1234F.'],
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules, $messages);
        if (!$validation->run($payload)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $session->set('itr_prepaid_taxes', $payload);

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'prepaid_taxes', $payload);
            $model->updateCurrentStep($filingId, 'prepaid');
        }

        return redirect()->to('itr-wizard/extra-details')->with('success', 'Prepaid taxes saved.');
    }
}
