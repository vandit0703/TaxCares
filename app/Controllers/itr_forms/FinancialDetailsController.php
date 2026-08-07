<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

/**
 * Step: Financial Details (Design Mode - no validation / no blocking)
 * Migrated to CI4
 */
class FinancialDetailsController extends BaseController
{
    /** Show the Financial Details form */
    public function index()
    {
        $filing = $this->ensureItrFiling();
        $party = $this->ensureItrParty();
        $previousFinancialYear = $this->getPreviousFinancialYear();

        $data['steps'] = $this->buildItrSteps();
                $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'financial';

        // Load saved data from DB, fall back to session
        $saved = [];
        if ($filing) {
            $saved = $this->itrModel()->getStepData((int) $filing['id'], 'financial') ?? [];
        }
        if (empty($saved)) {
            $saved = session()->get('itr_financial') ?: [];
        }

        $old = session()->getFlashdata('_ci_old_input') ?? [];
        $data['post'] = [
            'financial_year' => array_key_exists('financial_year', $old) ? (string) $old['financial_year'] : ($saved['financial_year'] ?? ''),
            'pan'            => array_key_exists('pan', $old) ? (string) $old['pan'] : ($saved['pan'] ?? ($party['pan'] ?? '')),
            'dob'            => array_key_exists('dob', $old) ? (string) $old['dob'] : ($saved['dob_dmy'] ?? $this->formatPartyDob($party['dob'] ?? null)),
        ];
        $data['financial_year_options'] = [$previousFinancialYear];
        $data['default_financial_year'] = $previousFinancialYear;

        $data['back_url'] = $this->getPreviousStepUrl('financial');

        $data['pageTitle']   = 'Financial Details';
        $data['contentView'] = 'itr_forms/financial_details';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Financial Details', 'url' => '']];

        return view('layout/panel', $data);
    }

    /** Handle submit */
    public function submit()
    {
        $rules = [
            'financial_year' => 'required',
            'pan'            => 'required|regex_match[/^[A-Z]{5}[0-9]{4}[A-Z]$/]',
            'dob'            => 'required|regex_match[/^\d{2}\/\d{2}\/\d{4}$/]',
        ];
        $messages = [
            'pan' => ['regex_match' => 'PAN must be in format ABCDE1234F.'],
            'dob' => ['regex_match' => 'Please enter date of birth in DD/MM/YYYY format.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Convert DD/MM/YYYY to Y-m-d for storage
        $dobParts = explode('/', $this->request->getPost('dob'));
        $dobIso   = $dobParts[2] . '-' . $dobParts[1] . '-' . $dobParts[0];

        if (!checkdate((int) $dobParts[1], (int) $dobParts[0], (int) $dobParts[2])) {
            return redirect()->back()->withInput()->with('errors', ['dob' => 'Please enter a valid date of birth.']);
        }

        $session = session();
        $payload = [
            'financial_year' => $this->request->getPost('financial_year'),
            'pan'            => strtoupper($this->request->getPost('pan')),
            'dob_iso'        => $dobIso,
            'dob_dmy'        => $this->request->getPost('dob'),
        ];
        $session->set('itr_financial', $payload);

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'financial', $payload);
            $model->updateCurrentStep($filingId, 'financial');

            // Also update the filing-level financial year
            $fy = $payload['financial_year'] ?? '';
            if ($fy) {
                $parts = explode('-', $fy);
                $ay = count($parts) === 2 ? $parts[1] . '-' . ((int) $parts[1] + 1) : '';
                $model->updateFinancialYear($filingId, $fy, $ay);
            }
        }

        $partyId = $this->getItrPartyId();
        if ($partyId > 0) {
            $partyModel = $this->itrPartyModel();
            $userId     = (int) session()->get('user_id');
            // Only update if no OTHER party for this user already owns this PAN
            $existing = $partyModel->findByPan($userId, $payload['pan']);
            if ($existing === null || (int) $existing['id'] === $partyId) {
                try {
                    $partyModel->update($partyId, [
                        'pan' => $payload['pan'],
                        'dob' => $dobIso,
                    ]);
                } catch (\Throwable $e) {
                    log_message('warning', 'Party PAN update skipped for partyId={p}: {msg}', [
                        'p'   => $partyId,
                        'msg' => $e->getMessage(),
                    ]);
                }
            }
        }

        return redirect()->to('itr-wizard/basic')->with('success', 'Financial details saved.');
    }

    private function formatPartyDob(?string $dob): string
    {
        if (empty($dob)) {
            return '';
        }

        $timestamp = strtotime($dob);
        return $timestamp ? date('d/m/Y', $timestamp) : '';
    }

    private function getPreviousFinancialYear(): string
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        $startYear = $currentMonth >= 4 ? $currentYear : $currentYear - 1;
        $previousStartYear = $startYear - 1;

        return $previousStartYear . '-' . ($previousStartYear + 1);
    }
}
