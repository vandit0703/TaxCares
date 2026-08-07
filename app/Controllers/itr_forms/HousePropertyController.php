<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

class HousePropertyController extends BaseController
{
    public function index()
    {
        $filing = $this->ensureItrFiling();

        $data['steps'] = $this->buildItrSteps();
                $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'house';

        $data['saved'] = [];
        if ($filing) {
            $data['saved'] = $this->itrModel()->getStepData((int) $filing['id'], 'house_property') ?? [];
        }
        if (empty($data['saved'])) {
            $data['saved'] = session()->get('itr_house_property') ?: [];
        }

        $data['back_url'] = $this->getPreviousStepUrl('house');

        $data['pageTitle']   = 'House Property';
        $data['contentView'] = 'itr_forms/house_property';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'House Property', 'url' => '']];

        return view('layout/panel', $data);
    }

    public function submit()
    {
        $session = session();
        $payload = $this->request->getPost(null) ?? [];

        // Strip commas from monetary array fields
        foreach (['rent_received', 'std_deduction', 'hp_total_income'] as $field) {
            if (isset($payload[$field]) && is_array($payload[$field])) {
                $payload[$field] = array_map(
                    static fn ($v) => $v !== '' ? preg_replace('/[^\d.\-]/', '', (string) $v) : '',
                    $payload[$field]
                );
            }
        }

        $rules = [
            'hp_type.*'       => 'permit_empty|in_list[Let Out,Deemed Let Out]',
            'hp_pincode.*'    => 'permit_empty|numeric|max_length[6]',
            'rent_received.*' => 'permit_empty|decimal',
            'tenant_pan.*'    => 'permit_empty|regex_match[/^[A-Z]{5}[0-9]{4}[A-Z]$/]',
        ];
        $messages = [
            'hp_type.*'       => ['in_list'     => 'Property type must be "Let Out" or "Deemed Let Out".'],
            'hp_pincode.*'    => ['numeric'     => 'Pincode must be numeric.', 'max_length' => 'Pincode must be 6 digits.'],
            'rent_received.*' => ['decimal'     => 'Rent received must be a numeric value.'],
            'tenant_pan.*'    => ['regex_match' => 'Tenant PAN must be in format: ABCDE1234F.'],
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules, $messages);
        if (!$validation->run($payload)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $session->set('itr_house_property', $payload);

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'house_property', $payload);
            $model->updateCurrentStep($filingId, 'house');
        }

        $income = $session->get('itr_income_source') ?: [];

        if (($income['q3'] ?? 'no') === 'yes') {
            return redirect()->to('itr-wizard/presumptive-income')->with('success', 'House property details saved.');
        }

        if (($income['q4'] ?? 'no') === 'yes' || ($income['q5'] ?? 'no') === 'yes') {
            return redirect()->to('itr-wizard/other-income')->with('success', 'House property details saved.');
        }

        return redirect()->to('itr-wizard/deduction')->with('success', 'House property details saved.');
    }
}
