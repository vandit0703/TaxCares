<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

class ExtraDetailsController extends BaseController
{
    public function index()
    {
        $filing = $this->ensureItrFiling();

        $data['steps'] = $this->buildItrSteps();
                $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'extra';

        $data['saved'] = [];
        if ($filing) {
            $data['saved'] = $this->itrModel()->getStepData((int) $filing['id'], 'extra_details') ?? [];
        }
        if (empty($data['saved'])) {
            $data['saved'] = session()->get('itr_extra_details') ?: [];
        }

        $data['back_url'] = $this->getPreviousStepUrl('extra');

        $data['pageTitle']   = 'Extra Details';
        $data['contentView'] = 'itr_forms/extra_details';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Extra Details', 'url' => '']];

        return view('layout/panel', $data);
    }

    public function submit()
    {
        $session = session();
        $payload = $this->request->getPost(null);
        $session->set('itr_extra_details', $payload);

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'extra_details', $payload);
            $model->updateCurrentStep($filingId, 'extra');
        }

        return redirect()->to('itr-wizard/computation')->with('success', 'Extra details saved.');
    }
}
