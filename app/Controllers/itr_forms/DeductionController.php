<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

class DeductionController extends BaseController
{
    public function index()
    {
        $filing = $this->ensureItrFiling();

        $data['steps'] = $this->buildItrSteps();
                $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'deduction';

        $data['saved'] = [];
        if ($filing) {
            $data['saved'] = $this->itrModel()->getStepData((int) $filing['id'], 'deduction') ?? [];
        }
        if (empty($data['saved'])) {
            $data['saved'] = session()->get('itr_deduction') ?: [];
        }

        $data['back_url'] = $this->getPreviousStepUrl('deduction');

        $data['pageTitle']   = 'Deductions';
        $data['contentView'] = 'itr_forms/deduction';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Deductions', 'url' => '']];

        return view('layout/panel', $data);
    }

    public function submit()
    {
        $session = session();
        $payload = $this->request->getPost(null) ?? [];

        // Strip commas from scalar monetary fields
        foreach (['ded_80ccd2_employer', 'ded_80jjaa', 'ded_total'] as $field) {
            if (isset($payload[$field]) && $payload[$field] !== '') {
                $payload[$field] = preg_replace('/[^\d.\-]/', '', (string) $payload[$field]);
            }
        }

        $rules = [
            'ded_80ccd2_employer' => 'permit_empty|decimal',
            'ded_80jjaa'          => 'permit_empty|decimal',
        ];
        $messages = [
            'ded_80ccd2_employer' => ['decimal' => '80CCD(2) deduction amount must be numeric.'],
            'ded_80jjaa'          => ['decimal' => '80JJAA deduction amount must be numeric.'],
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules, $messages);
        if (!$validation->run($payload)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $session->set('itr_deduction', $payload);

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'deduction', $payload);
            $model->updateCurrentStep($filingId, 'deduction');
        }

        return redirect()->to('itr-wizard/bank-details')->with('success', 'Deduction details saved.');
    }
}
