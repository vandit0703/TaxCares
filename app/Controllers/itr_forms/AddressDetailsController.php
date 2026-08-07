<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

/**
 * Step: Address Details (Design Mode - no validation / no blocking)
 * Migrated to CI4
 */
class AddressDetailsController extends BaseController
{
    /** Show the Address Details form */
    public function index()
    {
        $filing = $this->ensureItrFiling();

        $data['steps'] = $this->buildItrSteps();
         $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'address';

        // Load saved data from DB, fall back to session
        $saved = [];
        if ($filing) {
            $saved = $this->itrModel()->getStepData((int) $filing['id'], 'address') ?? [];
        }
        if (empty($saved)) {
            $saved = session()->get('itr_address') ?: [];
        }

        $data['post'] = [
            'pincode'           => $saved['pincode'] ?? '',
            'country'           => $saved['country'] ?? 'INDIA',
            'state'             => $saved['state'] ?? '',
            'city'              => $saved['city'] ?? '',
            'flat'              => $saved['flat'] ?? '',
            'area'              => $saved['area'] ?? '',
            'landmark'          => $saved['landmark'] ?? '',
            'employer_category' => $saved['employer_category'] ?? '',
        ];

        $data['back_url'] = $this->getPreviousStepUrl('address');

        $data['pageTitle']   = 'Address Details';
        $data['contentView'] = 'itr_forms/address_details';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Address', 'url' => '']];

        return view('layout/panel', $data);
    }

    /** Handle submit */
    public function submit()
    {
        $rules = [
            'pincode' => 'required|regex_match[/^[1-9][0-9]{5}$/]',
            'country' => 'required',
            'state'   => 'required',
            'city'    => 'required|min_length[2]',
            'flat'    => 'required',
        ];
        $messages = [
            'pincode' => ['regex_match' => 'Pincode must be a valid 6-digit Indian pincode.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $session = session();
        $payload = [
            'pincode'           => $this->request->getPost('pincode'),
            'country'           => $this->request->getPost('country'),
            'state'             => $this->request->getPost('state'),
            'city'              => $this->request->getPost('city'),
            'flat'              => $this->request->getPost('flat'),
            'area'              => $this->request->getPost('area'),
            'landmark'          => $this->request->getPost('landmark'),
            'employer_category' => $this->request->getPost('employer_category'),
        ];
        $session->set('itr_address', $payload);

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'address', $payload);
            $model->updateCurrentStep($filingId, 'address');
        }

        $income = $session->get('itr_income_source') ?: [];

        // Route based on selected income source (priority order)
        if (($income['q1'] ?? 'no') === 'yes') {
            return redirect()->to('itr-wizard/salary')->with('success', 'Address details saved.');
        }

        if (($income['q2'] ?? 'no') === 'yes') {
            return redirect()->to('itr-wizard/house-property')->with('success', 'Address details saved.');
        }

        if (($income['q3'] ?? 'no') === 'yes') {
            return redirect()->to('itr-wizard/presumptive-income')->with('success', 'Address details saved.');
        }

        if (($income['q4'] ?? 'no') === 'yes' || ($income['q5'] ?? 'no') === 'yes') {
            return redirect()->to('itr-wizard/other-income')->with('success', 'Address details saved.');
        }

        return redirect()->to('itr-wizard/deduction')->with('success', 'Address details saved.');
    }
}
