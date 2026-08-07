<?php

namespace App\Controllers\itr_forms;

use App\Controllers\BaseController;

class PresumptiveIncomeController extends BaseController
{
    private const AE_BUSINESS_CODE = '9999';
    private const ADA_BUSINESS_CODES = [
        '16001', '16002', '16003', '16004', '16005', '16007', '16008',
        '14001', '14002', '14003', '14005', '18001', '18004', '18010', '18017',
    ];

    public function index()
    {
        $filing = $this->ensureItrFiling();

        $data['steps'] = $this->buildItrSteps();
                $data['completedSteps'] = $this->getCompletedSteps();
        $data['current_step'] = 'presumptive';

        $data['saved'] = [];
        if ($filing) {
            $data['saved'] = $this->itrModel()->getStepData((int) $filing['id'], 'presumptive') ?? [];
        }
        if (empty($data['saved'])) {
            $data['saved'] = session()->get('itr_presumptive') ?: [];
        }

        $data['back_url'] = $this->getPreviousStepUrl('presumptive');

        $data['pageTitle']   = 'Presumptive Income';
        $data['contentView'] = 'itr_forms/presumptive_income';
        $data['breadcrumb']  = [['label' => 'ITR Filing', 'url' => 'itr-wizard'], ['label' => 'Presumptive Income', 'url' => '']];

        return view('layout/panel', $data);
    }

    public function submit()
    {
        $session = session();
        $payload = $this->request->getPost(null);
        $session->set('itr_presumptive', $payload);

        $validationErrors = $this->validatePresumptivePayload($payload);
        if ($validationErrors !== []) {
            return redirect()->back()->withInput()->with('errors', $validationErrors);
        }

        $profitValidationError = $this->validateMinimumProfit($payload);
        if ($profitValidationError !== null) {
            return redirect()->back()->withInput()->with('errors', [$profitValidationError]);
        }

        // Persist to DB
        $filingId = $this->getFilingId();
        if ($filingId) {
            $model = $this->itrModel();
            $model->saveStepData($filingId, 'presumptive', $payload);
            $model->updateCurrentStep($filingId, 'presumptive');
        }

        $income = $session->get('itr_income_source') ?: [];

        if (($income['q4'] ?? 'no') === 'yes' || ($income['q5'] ?? 'no') === 'yes') {
            return redirect()->to('itr-wizard/other-income')->with('success', 'Presumptive income saved.');
        }

        return redirect()->to('itr-wizard/deduction')->with('success', 'Presumptive income saved.');
    }

    private function validatePresumptivePayload(array $payload): array
    {
        $errors = [];

        if (($payload['fin_has_particulars_global'] ?? '0') !== '1') {
            $errors[] = 'FINANCIAL PARTICULARS ARE MANDATORY.';
        }

        $financialFields = [
            'fin_bank_balance' => 'BALANCE WITH BANKS IS REQUIRED.',
            'fin_cash_balance' => 'CASH BALANCE IS REQUIRED.',
            'fin_sundry_debtors' => 'SUNDRY DEBTORS IS REQUIRED.',
            'fin_sundry_creditors' => 'SUNDRY CREDITORS IS REQUIRED.',
        ];

        foreach ($financialFields as $field => $message) {
            if ($this->normalizeAmount($payload[$field] ?? 0) <= 0) {
                $errors[] = $message;
            }
        }

        return $errors;
    }

    private function validateMinimumProfit(array $payload): ?string
    {
        $businessNature = $payload['business_nature'] ?? [];
        if (!is_array($businessNature)) {
            return null;
        }

        foreach ($businessNature as $index => $nature) {
            $nature = (string) $nature;

            if ($this->isAdaBusinessNature($nature)) {
                $turnover = $this->normalizeAmount($payload['ada_turnover_bank'][$index] ?? 0)
                    + $this->normalizeAmount($payload['ada_turnover_cash'][$index] ?? 0);
                $profit = $this->normalizeAmount($payload['ada_total_presumptive'][$index] ?? 0);

                if ($turnover > 0 && $profit < ($turnover * 0.5)) {
                    return 'THE PROFIT DECLARED MUST BE ABOVE 50% OF TOTAL GROSS RECEIPTS';
                }

                continue;
            }

            if (!$this->isAdBusinessNature($nature)) {
                continue;
            }

            $bankTurnover = $this->normalizeAmount($payload['ad_turnover_bank'][$index] ?? 0);
            $cashTurnover = $this->normalizeAmount($payload['ad_turnover_cash'][$index] ?? 0);
            $bankProfit = $this->normalizeAmount($payload['ad_income_bank'][$index] ?? 0);
            $cashProfit = $this->normalizeAmount($payload['ad_income_cash'][$index] ?? 0);
            $minimumProfit = ($bankTurnover * 0.06) + ($cashTurnover * 0.08);
            $declaredProfit = $bankProfit + $cashProfit;

            if (($bankTurnover + $cashTurnover) > 0 && $declaredProfit < $minimumProfit) {
                return 'THE PROFIT DECLARED MUST BE ABOVE 8%  OF TOTAL GROSS RECEIPTS';
            }
        }

        return null;
    }

    private function isAdaBusinessNature(string $nature): bool
    {
        return in_array($nature, self::ADA_BUSINESS_CODES, true);
    }

    private function isAdBusinessNature(string $nature): bool
    {
        return $nature !== ''
            && $nature !== self::AE_BUSINESS_CODE
            && !$this->isAdaBusinessNature($nature);
    }

    private function normalizeAmount($value): float
    {
        if (is_array($value)) {
            return 0.0;
        }

        $normalized = preg_replace('/[^0-9.]/', '', (string) $value);

        return $normalized === '' ? 0.0 : (float) $normalized;
    }
}
