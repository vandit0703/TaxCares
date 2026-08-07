<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;
use App\Libraries\TaxCalculator;

class ComputationController extends BaseController
{
    public function index()
    {
        $filing = $this->ensureItrFiling();

        $data['filing'] = $filing ?: [];
        $data['steps'] = $this->buildItrSteps();
        $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'computation';

        $data['saved'] = [];
        $data['allData'] = [];
        $data['tax'] = [];

        if ($filing) {
            $model = $this->itrModel();
            $data['saved'] = $model->getStepData((int) $filing['id'], 'computation') ?? [];
            $data['allData'] = $model->getAllStepData((int) $filing['id']);

            // Run tax computation engine
            $calculator = new TaxCalculator();
            $data['tax'] = $calculator->compute($data['allData']);

            // Load PAN from financial step
            $data['pan'] = $data['allData']['financial']['pan'] ?? '';

            // Load user name from basic details step
            $basic = $data['allData']['basic'] ?? [];
            $data['user_name'] = trim(($basic['first_name'] ?? '') . ' ' . ($basic['middle_name'] ?? '') . ' ' . ($basic['last_name'] ?? ''));

            $data = array_merge(
                $data,
                $this->buildDetailedComputationViewData($data['filing'], $data['allData'], $data['tax'])
            );
        }

        if (empty($data['saved'])) {
            $data['saved'] = session()->get('itr_computation') ?: [];
        }

        $data['back_url'] = $this->getPreviousStepUrl('computation');

        $data['pageTitle']   = 'Computation';
        $data['contentView'] = 'itr_forms/computation';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Computation', 'url' => '']];

        return view('layout/panel', $data);
    }

    public function submit()
    {
        $rules = [
            'declaration_agree' => 'required|in_list[1]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $session = session();

        // Recompute tax at submit time (server-authoritative)
        $filingId = $this->getFilingId();
        $taxResult = [];

        if ($filingId) {
            $model = $this->itrModel();
            $allData = $model->getAllStepData($filingId);

            $calculator = new TaxCalculator();
            $taxResult = $calculator->compute($allData);

            // Save the computed result (not raw POST) as the computation step data
            $payload = array_merge(
                $this->request->getPost(null) ?? [],
                ['computed' => $taxResult]
            );

            $session->set('itr_computation', $payload);
            $model->saveStepData($filingId, 'computation', $payload);
            $model->updateCurrentStep($filingId, 'computation');
        }

        return redirect()->to('itr-wizard/summary')->with('success', 'Computation saved.');
    }
}
