<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

class SalaryDetailsController extends BaseController
{
    public function index()
    {
        $filing = $this->ensureItrFiling();

        $data['steps'] = $this->buildItrSteps();
                $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'salary';

        $data['saved'] = [];
        if ($filing) {
            $data['saved'] = $this->itrModel()->getStepData((int) $filing['id'], 'salary') ?? [];
        }
        if (empty($data['saved'])) {
            $data['saved'] = session()->get('itr_salary') ?: [];
        }

        $data['back_url'] = $this->getPreviousStepUrl('salary');

        $data['pageTitle']   = 'Salary Details';
        $data['contentView'] = 'itr_forms/salary_details';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Salary', 'url' => '']];

        return view('layout/panel', $data);
    }

    public function submit()
    {
        $session = session();
        $payload = $this->request->getPost(null) ?? [];

        // Strip commas from monetary array fields (users sometimes type "1,50,000")
        foreach (['salary_income', 'perquisites', 'profit_salary', 'tds'] as $field) {
            if (isset($payload[$field]) && is_array($payload[$field])) {
                $payload[$field] = array_map(
                    static fn ($v) => $v !== '' ? preg_replace('/[^\d.\-]/', '', (string) $v) : '',
                    $payload[$field]
                );
            }
        }

        $rules = [
            'salary_income.*' => 'permit_empty|decimal',
            'perquisites.*'   => 'permit_empty|decimal',
            'profit_salary.*' => 'permit_empty|decimal',
            'tds.*'           => 'permit_empty|decimal',
            'tan.*'           => 'permit_empty|regex_match[/^[A-Z]{4}[0-9]{5}[A-Z]$/]',
        ];
        $messages = [
            'salary_income.*' => ['decimal'     => 'Salary amounts must be numeric values.'],
            'perquisites.*'   => ['decimal'     => 'Perquisite values must be numeric.'],
            'profit_salary.*' => ['decimal'     => 'Profit in lieu of salary must be numeric.'],
            'tds.*'           => ['decimal'     => 'TDS amounts must be numeric values.'],
            'tan.*'           => ['regex_match' => 'TAN must be in format: ABCD12345E.'],
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules, $messages);
        if (!$validation->run($payload)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $session->set('itr_salary', $payload);

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'salary', $payload);
            $model->updateCurrentStep($filingId, 'salary');
        }

        $income = $session->get('itr_income_source') ?: [];

        if (($income['q2'] ?? 'no') === 'yes') {
            return redirect()->to('itr-wizard/house-property')->with('success', 'Salary details saved.');
        }

        if (($income['q3'] ?? 'no') === 'yes') {
            return redirect()->to('itr-wizard/presumptive-income')->with('success', 'Salary details saved.');
        }

        if (($income['q4'] ?? 'no') === 'yes' || ($income['q5'] ?? 'no') === 'yes') {
            return redirect()->to('itr-wizard/other-income')->with('success', 'Salary details saved.');
        }

        return redirect()->to('itr-wizard/deduction')->with('success', 'Salary details saved.');
    }
}
