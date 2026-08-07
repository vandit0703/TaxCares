<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

/**
 * Step: Basic Details (Design Mode - no validation / no blocking)
 * Migrated to CI4
 */
class BasicDetailsController extends BaseController
{
    /** Show the Basic Details form */
    public function index()
    {
        $filing = $this->ensureItrFiling();
        $party = $this->ensureItrParty();
        $nameDefaults = $this->splitPartyName((string) ($party['party_name'] ?? ''));
        $previousFinancialYear = $this->getPreviousFinancialYear();
        $old = session()->getFlashdata('_ci_old_input') ?? [];

        $data['steps'] = $this->buildItrSteps();
        $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'basic';


        $saved = [];
        if ($filing) {
            $saved = $this->itrModel()->getStepData((int) $filing['id'], 'basic') ?? [];
        }
        if (empty($saved)) {
            $saved = session()->get('itr_basic') ?: [];
        }

        $data['post'] = [
            'first_name'  => array_key_exists('first_name', $old) ? (string) $old['first_name'] : ($saved['first_name'] ?? $nameDefaults['first_name']),
            'middle_name' => array_key_exists('middle_name', $old) ? (string) $old['middle_name'] : ($saved['middle_name'] ?? $nameDefaults['middle_name']),
            'last_name'   => array_key_exists('last_name', $old) ? (string) $old['last_name'] : ($saved['last_name'] ?? $nameDefaults['last_name']),
            'father_name' => array_key_exists('father_name', $old) ? (string) $old['father_name'] : ($saved['father_name'] ?? ''),
            'mobile'      => array_key_exists('mobile', $old) ? (string) $old['mobile'] : ($saved['mobile'] ?? ($party['phone'] ?? '')),
            'email'       => array_key_exists('email', $old) ? (string) $old['email'] : ($saved['email'] ?? ($party['email'] ?? '')),
            'gender'      => array_key_exists('gender', $old) ? (string) $old['gender'] : ($saved['gender'] ?? 'male'),

            'financial_year' => array_key_exists('financial_year', $old) ? (string) $old['financial_year'] : ($saved['financial_year'] ?? ''),
            'pan'            => array_key_exists('pan', $old) ? (string) $old['pan'] : ($saved['pan'] ?? ($party['pan'] ?? '')),
            'dob'            => array_key_exists('dob', $old) ? (string) $old['dob'] : ($saved['dob_dmy'] ?? $this->formatPartyDob($party['dob'] ?? null)),

            'employer_category' => $saved['employer_category'] ?? '',
        ];


        $data['financial_year_options'] = [$previousFinancialYear];
        $data['default_financial_year'] = $previousFinancialYear;

        $data['back_url'] = $this->getPreviousStepUrl('basic');

        $data['pageTitle']   = 'Basic Details';
        $data['contentView'] = 'itr_forms/basic_details';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Basic Details', 'url' => '']];

        return view('layout/panel', $data);
    }


    public function submit()
    {
        $rules = [
            'first_name'  => 'required|min_length[2]|max_length[100]',
            'last_name'   => 'required|min_length[1]|max_length[100]',
            'father_name' => 'required|min_length[2]|max_length[100]',
            'mobile'      => 'required|regex_match[/^[6-9][0-9]{9}$/]',
            'email'       => 'required|valid_email',
            'gender'      => 'required|in_list[male,female,other]',

            'financial_year' => 'required',
            'pan'            => 'required|regex_match[/^[A-Z]{5}[0-9]{4}[A-Z]$/]',
            'dob'            => 'required|regex_match[/^\d{2}\/\d{2}\/\d{4}$/]',
        ];
        $messages = [
            'mobile' => ['regex_match' => 'Mobile must be a valid 10-digit Indian number.'],
            'pan' => ['regex_match' => 'PAN must be in format ABCDE1234F.'],
            'dob' => ['regex_match' => 'Please enter date of birth in DD/MM/YYYY format.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $session = session();

        $dobParts = explode('/', $this->request->getPost('dob'));
        $dobIso   = $dobParts[2] . '-' . $dobParts[1] . '-' . $dobParts[0];


        if (!checkdate((int) $dobParts[1], (int) $dobParts[0], (int) $dobParts[2])) {
            return redirect()->back()->withInput()->with('errors', ['dob' => 'Please enter a valid date of birth.']);
        }

        $payload = [
            'first_name'  => $this->request->getPost('first_name'),
            'middle_name' => $this->request->getPost('middle_name'),
            'last_name'   => $this->request->getPost('last_name'),
            'father_name' => $this->request->getPost('father_name'),
            'mobile'      => $this->request->getPost('mobile'),
            'email'       => $this->request->getPost('email'),
            'gender'      => $this->request->getPost('gender'),

            'financial_year' => $this->request->getPost('financial_year'),
            'pan'            => strtoupper($this->request->getPost('pan')),
            'dob_iso'        => $dobIso,
            'dob_dmy'        => $this->request->getPost('dob'),

            'employer_category' => $this->request->getPost('employer_category'),
        ];
        $session->set('itr_basic', $payload);
        $session->set('itr_financial', $payload);

        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'basic', $payload);
            $model->saveStepData($filingId, 'financial', $payload);
            $model->updateCurrentStep($filingId, 'basic');


            $fy = $payload['financial_year'] ?? '';

            if ($fy) {
                $parts = explode('-', $fy);

                $ay = count($parts) === 2
                    ? $parts[1] . '-' . ((int) $parts[1] + 1)
                    : '';

                $model->updateFinancialYear($filingId, $fy, $ay);
            }
        }



        $partyId = $this->getItrPartyId();
        if ($partyId > 0) {
            $fullName = trim(implode(' ', array_filter([
                $payload['first_name'],
                $payload['middle_name'],
                $payload['last_name'],
            ])));

            $this->itrPartyModel()->update($partyId, [
                'party_name' => $fullName !== '' ? $fullName : 'Primary Taxpayer',
                'email' => $payload['email'],
                'phone' => $payload['mobile'],
            ]);
        }

        return redirect()->to('itr-wizard/address')->with('success', 'Basic details saved.');
    }

    private function splitPartyName(string $partyName): array
    {
        $parts = preg_split('/\s+/', trim($partyName)) ?: [];
        if ($parts === []) {
            return [
                'first_name' => '',
                'middle_name' => '',
                'last_name' => '',
            ];
        }

        $firstName = array_shift($parts) ?: '';
        $lastName = count($parts) > 0 ? (string) array_pop($parts) : '';

        return [
            'first_name' => $firstName,
            'middle_name' => implode(' ', $parts),
            'last_name' => $lastName,
        ];
    }

    private function getPreviousFinancialYear(): string
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        $startYear = $currentMonth >= 4 ? $currentYear : $currentYear - 1;
        $previousStartYear = $startYear - 1;

        return $previousStartYear . '-' . ($previousStartYear + 1);
    }


    private function formatPartyDob(?string $dob): string
    {
        if (empty($dob)) {
            return '';
        }

        $timestamp = strtotime($dob);
        return $timestamp ? date('d/m/Y', $timestamp) : '';
    }
}