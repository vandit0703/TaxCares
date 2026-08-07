<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

class BankDetailsController extends BaseController
{
    public function index()
    {
        $filing = $this->ensureItrFiling();

        $data['steps'] = $this->buildItrSteps();
            $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'bank';

        $data['saved'] = [];
        if ($filing) {
            $data['saved'] = $this->itrModel()->getStepData((int) $filing['id'], 'bank_details') ?? [];
        }
        if (empty($data['saved'])) {
            $data['saved'] = session()->get('itr_bank_details') ?: [];
        }

        $data['back_url'] = $this->getPreviousStepUrl('bank');

        $data['pageTitle']   = 'Bank Details';
        $data['contentView'] = 'itr_forms/bank_details';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Bank Details', 'url' => '']];

        return view('layout/panel', $data);
    }

    public function submit()
    {
        $rules = [
            'bank_ifsc.*'    => 'permit_empty|regex_match[/^[A-Z]{4}0[A-Z0-9]{6}$/]',
            'bank_account.*' => 'permit_empty|numeric|min_length[8]|max_length[18]',
            'aadhaar_number' => 'permit_empty|regex_match[/^[2-9][0-9]{11}$/]',
        ];
        $messages = [
            'bank_ifsc.*'    => ['regex_match' => 'IFSC must be in format ABCD0123456.'],
            'bank_account.*' => ['min_length'  => 'Account number must be 8-18 digits.'],
            'aadhaar_number' => ['regex_match'  => 'Aadhaar must be a valid 12-digit number.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $session = session();
        $payload = $this->request->getPost(null);
        $session->set('itr_bank_details', $payload);

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'bank_details', $payload);
            $model->updateCurrentStep($filingId, 'bank');
        }

        return redirect()->to('itr-wizard/prepaid-taxes')->with('success', 'Bank details saved.');
    }
}
