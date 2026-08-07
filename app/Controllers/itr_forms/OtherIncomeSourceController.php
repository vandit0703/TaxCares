<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

class OtherIncomeSourceController extends BaseController
{
    public function index()
    {
        $filing = $this->ensureItrFiling();

        $data['steps'] = $this->buildItrSteps();
                $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'other';

        $data['saved'] = [];
        if ($filing) {
            $data['saved'] = $this->itrModel()->getStepData((int) $filing['id'], 'other_income') ?? [];
        }
        if (empty($data['saved'])) {
            $data['saved'] = session()->get('itr_other_income') ?: [];
        }

        $data['back_url'] = $this->getPreviousStepUrl('other');

        $data['pageTitle']   = 'Other Income';
        $data['contentView'] = 'itr_forms/other_income';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Other Income', 'url' => '']];

        return view('layout/panel', $data);
    }

    public function submit()
    {
        $session = session();
        $payload = $this->request->getPost(null);
        $session->set('itr_other_income', $payload);

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'other_income', $payload);
            $model->updateCurrentStep($filingId, 'other');
        }

        return redirect()->to('itr-wizard/deduction')->with('success', 'Other income details saved.');
    }
}
