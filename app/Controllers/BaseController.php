<?php

namespace App\Controllers;

use App\Models\ItrFilingModel;
use App\Models\ItrPartyModel;
use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }

    /**
     * Get the ItrFilingModel instance.
     */
    protected function itrModel(): ItrFilingModel
    {
        return new ItrFilingModel();
    }

    protected function itrPartyModel(): ItrPartyModel
    {
        return new ItrPartyModel();
    }

    protected function ensureItrParty(): ?array
    {
        $session = session();
        $userId = (int) ($session->get('user_id') ?: 0);
        if ($userId <= 0 || ! $this->tableExists('itr_parties')) {
            return null;
        }

        $partyId = (int) ($session->get('itr_party_id') ?: 0);
        $partyModel = $this->itrPartyModel();

        if ($partyId > 0) {
            $party = $partyModel->getPartyForUser($partyId, $userId);
            if ($party !== null) {
                return $party;
            }
        }

        $user = (new UserModel())->find($userId) ?? [
            'id' => $userId,
            'name' => (string) ($session->get('name') ?: 'Primary Taxpayer'),
            'email' => (string) ($session->get('email') ?: ''),
            'phone' => null,
            'pan' => null,
        ];

        $party = $partyModel->getOrCreateDefaultForUser($user);
        if (! empty($party['id'])) {
            $session->set('itr_party_id', (int) $party['id']);
        }

        return $party;
    }

    protected function getItrPartyId(): int
    {
        return (int) (session()->get('itr_party_id') ?: 0);
    }

    protected function resetItrWizardContext(): void
    {
        session()->remove([
            'itr_filing_id',
            'itr_income_source',
            'itr_financial',
            'itr_basic',
            'itr_address',
            'itr_salary',
            'itr_house_property',
            'itr_presumptive',
            'itr_other_income',
            'itr_deduction',
            'itr_bank_details',
            'itr_prepaid_taxes',
            'itr_extra_details',
            'itr_computation',
        ]);
    }

    /**
     * Get or create the current draft filing for the logged-in user.
     * Stores filing ID in session and returns the filing array.
     * Returns null if user is not logged in.
     */
    protected function ensureItrFiling(): ?array
    {
        $session = session();
        $userId  = $session->get('user_id');
        if (! $userId) {
            return null;
        }

        $model   = $this->itrModel();
        $party = $this->ensureItrParty();
        $partyId = (int) ($party['id'] ?? 0);
        $filingId = $session->get('itr_filing_id');

        // If we have a filing ID in session, verify it's still valid
        if ($filingId) {
            $filing = $model->getFilingForUser($filingId, $userId);
            $filingPartyId = (int) ($filing['party_id'] ?? 0);
            if ($filing && $filing['status'] === 'draft' && ($partyId === 0 || $filingPartyId === 0 || $filingPartyId === $partyId)) {
                return $filing;
            }
        }

        // Get or create a new draft
        $filing = $model->getOrCreateDraft($userId, $partyId > 0 ? $partyId : null);
        $session->set('itr_filing_id', (int) $filing['id']);

        // Restore income_source to session from DB if available
        $incomeData = $model->getStepData((int) $filing['id'], 'income_source');
        if ($incomeData) {
            $session->set('itr_income_source', $incomeData);
        }

        return $filing;
    }

    protected function tableExists(string $table): bool
    {
        return \Config\Database::connect()->tableExists($table);
    }

    /**
     * Get the current filing ID from session. Returns 0 if not set.
     */
    protected function getFilingId(): int
    {
        return (int) session()->get('itr_filing_id');
    }

    /**
     * Build ITR wizard steps based on selected income sources.
     */
    protected function buildItrSteps(): array
    {
        $income = session()->get('itr_income_source') ?: [];

        $steps = [
            ['key' => 'income', 'label' => 'Income Source'],
        ];

        // $steps[] = ['key' => 'financial', 'label' => 'Financial Details'];
        // $steps[] = ['key' => 'basic', 'label' => 'Basic Details'];

        $steps[] = ['key' => 'basic', 'label' => 'Basic & Financial Details'];

        $steps[] = ['key' => 'address', 'label' => 'Address Details'];

        if (($income['q1'] ?? 'no') === 'yes') {
            $steps[] = ['key' => 'salary', 'label' => 'Salary Details'];
        }

        if (($income['q2'] ?? 'no') === 'yes') {
            $steps[] = ['key' => 'house', 'label' => 'House Property'];
        }

        if (($income['q3'] ?? 'no') === 'yes') {
            $steps[] = ['key' => 'presumptive', 'label' => 'Presumptive Income'];
        }

        if (($income['q4'] ?? 'no') === 'yes' || ($income['q5'] ?? 'no') === 'yes') {
            $steps[] = ['key' => 'other', 'label' => 'Other Income'];
        }

        $steps[] = ['key' => 'deduction', 'label' => 'Deduction'];
        $steps[] = ['key' => 'bank', 'label' => 'Bank Details'];
        $steps[] = ['key' => 'prepaid', 'label' => 'Prepaid Taxes'];
        $steps[] = ['key' => 'extra', 'label' => 'Extra Details'];
        $steps[] = ['key' => 'computation', 'label' => 'Computation'];
        $steps[] = ['key' => 'summary', 'label' => 'Summary & Submit'];

        return $steps;
    }

    /**
     * Map step key to its wizard route segment.
     */
    protected static array $stepRouteMap = [
        'income'      => 'itr-wizard',
        // 'financial'   => 'itr-wizard/financial',
        'basic'       => 'itr-wizard/basic',
        'address'     => 'itr-wizard/address',
        'salary'      => 'itr-wizard/salary',
        'house'       => 'itr-wizard/house-property',
        'presumptive' => 'itr-wizard/presumptive-income',
        'other'       => 'itr-wizard/other-income',
        'deduction'   => 'itr-wizard/deduction',
        'bank'        => 'itr-wizard/bank-details',
        'prepaid'     => 'itr-wizard/prepaid-taxes',
        'extra'       => 'itr-wizard/extra-details',
        'computation' => 'itr-wizard/computation',
        'summary'     => 'itr-wizard/summary',
    ];


    protected function getCompletedSteps(): array
    {
        $filingId = $this->getFilingId();

        if (! $filingId) {
            return [];
        }

        $allData = $this->itrModel()->getAllStepData($filingId);

        $completed = [];

        foreach ($allData as $step => $data) {
            if (! empty($data)) {
                $completed[$step] = true;
            }
        }

        return $completed;
    }

    /**
     * Get the URL for a given step key.
     */
    protected function getStepUrl(string $key): string
    {
        return site_url(self::$stepRouteMap[$key] ?? 'itr-wizard');
    }

    /**
     * Get the previous step's URL for the current step, respecting active steps.
     */
    protected function getPreviousStepUrl(string $currentKey): string
    {
        $steps = $this->buildItrSteps();
        $keys  = array_column($steps, 'key');
        $idx   = array_search($currentKey, $keys, true);

        if ($idx === false || $idx === 0) {
            return site_url('itr-wizard');
        }

        $prevKey = $keys[$idx - 1];
        return $this->getStepUrl($prevKey);
    }

    /**
     * Returns the required saved step keys and their route keys for the active filing flow.
     *
     * @return list<array{dataKey:string,routeKey:string}>
     */
    protected function getRequiredItrCompletionMap(): array
    {
        $income = session()->get('itr_income_source') ?: [];

        $map = [
            ['dataKey' => 'income_source', 'routeKey' => 'income'],
        ];

        // $map[] = ['dataKey' => 'financial', 'routeKey' => 'financial'];
        $map[] = ['dataKey' => 'basic', 'routeKey' => 'basic'];
        $map[] = ['dataKey' => 'address', 'routeKey' => 'address'];

        if (($income['q1'] ?? 'no') === 'yes') {
            $map[] = ['dataKey' => 'salary', 'routeKey' => 'salary'];
        }

        if (($income['q2'] ?? 'no') === 'yes') {
            $map[] = ['dataKey' => 'house_property', 'routeKey' => 'house'];
        }

        if (($income['q3'] ?? 'no') === 'yes') {
            $map[] = ['dataKey' => 'presumptive', 'routeKey' => 'presumptive'];
        }

        if (($income['q4'] ?? 'no') === 'yes' || ($income['q5'] ?? 'no') === 'yes') {
            $map[] = ['dataKey' => 'other_income', 'routeKey' => 'other'];
        }

        $map[] = ['dataKey' => 'deduction', 'routeKey' => 'deduction'];
        $map[] = ['dataKey' => 'bank_details', 'routeKey' => 'bank'];
        $map[] = ['dataKey' => 'prepaid_taxes', 'routeKey' => 'prepaid'];
        $map[] = ['dataKey' => 'extra_details', 'routeKey' => 'extra'];
        $map[] = ['dataKey' => 'computation', 'routeKey' => 'computation'];

        return $map;
    }

    protected function getFirstIncompleteItrStepUrl(array $completedSteps): ?string
    {
        foreach ($this->getRequiredItrCompletionMap() as $item) {
            if (!in_array($item['dataKey'], $completedSteps, true)) {
                return $this->getStepUrl($item['routeKey']);
            }
        }

        return null;
    }

    protected function getCompletedRequiredItrStepCount(array $completedSteps): int
    {
        $count = 0;
        foreach ($this->getRequiredItrCompletionMap() as $item) {
            if (in_array($item['dataKey'], $completedSteps, true)) {
                $count++;
            }
        }

        return $count;
    }

    protected function buildDetailedComputationViewData(array $filing, array $allData, array $tax): array
    {
        helper('computation');

        $basic     = is_array($allData['basic'] ?? null) ? $allData['basic'] : [];
        $financial = is_array($allData['financial'] ?? null) ? $allData['financial'] : [];
        $address   = is_array($allData['address'] ?? null) ? $allData['address'] : [];
        $bank      = is_array($allData['bank_details'] ?? null) ? $allData['bank_details'] : [];
        $prepaid   = is_array($allData['prepaid_taxes'] ?? null) ? $allData['prepaid_taxes'] : [];
        $extra     = is_array($allData['extra_details'] ?? null) ? $allData['extra_details'] : [];

        $salaryData = $this->mapSalaryComputationData($tax);
        $housePropertyData = $this->mapHousePropertyComputationData($tax);
        $businessData = $this->mapBusinessComputationData($tax);
        $otherIncomeData = $this->mapOtherIncomeComputationData($tax);
        $deductionData = $this->mapDeductionComputationData($tax);
        $taxData = $this->mapTaxComputationData($tax);
        $taxesPaidData = $this->mapTaxesPaidComputationData($tax);

        $totalIncomeData = calculateTotalIncome(
            $salaryData,
            $housePropertyData,
            $businessData,
            $otherIncomeData,
            $deductionData
        );

        if (isset($tax['gross_total_income'])) {
            $totalIncomeData['gross_total_income'] = (int) round((float) $tax['gross_total_income']);
        }

        if (isset($tax['total_income'])) {
            $totalIncomeData['rounded_total_income'] = (int) round((float) $tax['total_income']);
        }

        $name = trim(implode(' ', array_filter([
            trim((string) ($basic['first_name'] ?? '')),
            trim((string) ($basic['middle_name'] ?? '')),
            trim((string) ($basic['last_name'] ?? '')),
        ], static fn ($value): bool => $value !== '')));

        $headerData = [
            'name' => $name,
            'pan' => (string) ($financial['pan'] ?? ''),
            'assessment_year' => $this->deriveAssessmentYear((string) ($financial['financial_year'] ?? '')),
            'financial_year' => (string) ($financial['financial_year'] ?? ''),
            'status' => 'Individual',
            'date_of_birth' => (string) ($financial['dob_dmy'] ?? $financial['dob'] ?? ''),
            'filing_status' => $this->formatLabel((string) ($extra['filing_type'] ?? $extra['return_filing_type'] ?? $filing['status'] ?? 'draft')),
            'aadhaar' => (string) ($bank['aadhaar_number'] ?? ''),
            'address' => $this->formatAddress($address),
        ];

        return [
            'headerData' => $headerData,
            'salaryData' => $salaryData,
            'housePropertyData' => $housePropertyData,
            'businessData' => $businessData,
            'otherIncomeData' => $otherIncomeData,
            'deductionData' => $deductionData,
            'totalIncomeData' => $totalIncomeData,
            'taxData' => $taxData,
            'taxesPaidData' => $taxesPaidData,
            'finalTaxData' => [
                'label' => (string) ($tax['final_section']['balance_label'] ?? 'Nil'),
                'amount' => (int) round((float) ($tax['final_section']['net_payable'] ?? $tax['final_section']['refund'] ?? 0)),
                'balance' => (float) ($tax['final_section']['balance'] ?? 0),
            ],
            'tdsDetailRows' => $this->buildTdsDetailRows($allData, $taxesPaidData),
            'bankDetailRows' => $this->buildBankDetailRows($bank),
            'advanceTaxRows' => $this->buildAdvanceTaxRows($prepaid),
        ];
    }

    protected function mapSalaryComputationData(array $tax): array
    {
        $section = is_array($tax['salary_section'] ?? null) ? $tax['salary_section'] : [];

        return [
            'gross' => (float) ($section['gross_salary'] ?? $tax['salary_gross'] ?? 0),
            'standard_deduction' => (float) ($section['standard_deduction'] ?? $tax['salary_std_deduction'] ?? 0),
            'net' => (float) ($section['net_salary'] ?? $tax['salary_net'] ?? 0),
        ];
    }

    protected function mapHousePropertyComputationData(array $tax): array
    {
        $section = is_array($tax['house_property_section'] ?? null) ? $tax['house_property_section'] : [];

        return [
            'rent' => (float) ($section['rent_received'] ?? 0),
            'annual_value' => (float) ($section['annual_value'] ?? 0),
            'deduction' => (float) ($section['deduction_amount'] ?? 0),
            'net' => (float) ($section['net_income'] ?? $tax['house_property_net'] ?? 0),
        ];
    }

    protected function mapBusinessComputationData(array $tax): array
    {
        $section = is_array($tax['business_section'] ?? null) ? $tax['business_section'] : [];

        return [
            'turnover' => (float) ($section['turnover_total'] ?? 0),
            'percentage' => (string) ($section['presumptive_rate'] ?? ''),
            'profit' => (float) ($section['declared_profit'] ?? $tax['presumptive_net'] ?? 0),
        ];
    }

    protected function mapOtherIncomeComputationData(array $tax): array
    {
        $section = is_array($tax['other_income_section'] ?? null) ? $tax['other_income_section'] : [];

        return [
            'interest_savings' => (float) ($section['interest_savings'] ?? 0),
            'interest_fd' => (float) ($section['interest_fd'] ?? 0),
            'interest_refund' => (float) ($section['interest_refund'] ?? 0),
            'dividend' => (float) ($section['dividend_income'] ?? 0),
            'family_pension' => (float) ($section['family_pension'] ?? 0),
            'other' => (float) ($section['other_income'] ?? 0),
            'net' => (float) ($section['net_income'] ?? $tax['other_income_net'] ?? 0),
        ];
    }

    protected function mapDeductionComputationData(array $tax): array
    {
        $section = is_array($tax['deduction_section'] ?? null) ? $tax['deduction_section'] : [];
        $lineItems = is_array($section['line_items'] ?? null) ? $section['line_items'] : [];

        return [
            'total' => (float) ($section['total'] ?? $tax['total_deductions'] ?? 0),
            'line_items' => $lineItems,
        ];
    }

    protected function mapTaxComputationData(array $tax): array
    {
        $section = is_array($tax['tax_section'] ?? null) ? $tax['tax_section'] : [];

        return calculateTax(array_merge($section, $tax));
    }

    protected function mapTaxesPaidComputationData(array $tax): array
    {
        $section = is_array($tax['taxes_paid_section'] ?? null) ? $tax['taxes_paid_section'] : [];

        return [
            'tds' => (float) ($section['tds'] ?? 0),
            'advance_tax' => (float) ($section['advance_tax'] ?? 0),
            'self_assessment_tax' => (float) ($section['self_assessment_tax'] ?? 0),
            'updated_return_tax' => (float) ($section['updated_return_tax'] ?? 0),
            'total' => (float) ($section['total'] ?? $tax['taxes_paid'] ?? 0),
        ];
    }

    protected function deriveAssessmentYear(string $financialYear): string
    {
        if (!preg_match('/^(\d{4})-(\d{4})$/', trim($financialYear), $matches)) {
            return $financialYear;
        }

        $startYear = (int) $matches[1] + 1;
        $endYear = (int) $matches[2] + 1;

        return $startYear . '-' . $endYear;
    }

    protected function formatAddress(array $address): string
    {
        $parts = [];
        foreach (['flat', 'area', 'landmark', 'city', 'state', 'country', 'pincode'] as $key) {
            $value = trim((string) ($address[$key] ?? ''));
            if ($value !== '') {
                $parts[] = $value;
            }
        }

        return implode(', ', $parts);
    }

    protected function formatLabel(string $value): string
    {
        $value = trim(str_replace(['_', '-'], ' ', $value));
        if ($value === '') {
            return '';
        }

        return ucwords($value);
    }

    protected function buildBankDetailRows(array $bank): array
    {
        $names = $this->normalizeList($bank['bank_name'] ?? []);
        $accounts = $this->normalizeList($bank['bank_account'] ?? []);
        $ifscs = $this->normalizeList($bank['bank_ifsc'] ?? []);
        $types = $this->normalizeList($bank['bank_type'] ?? []);

        $rowCount = max(count($names), count($accounts), count($ifscs), count($types));
        $rows = [];

        for ($index = 0; $index < $rowCount; $index++) {
            $row = [
                'bank_name' => trim((string) ($names[$index] ?? '')),
                'account_number' => trim((string) ($accounts[$index] ?? '')),
                'ifsc' => trim((string) ($ifscs[$index] ?? '')),
                'account_type' => $this->formatLabel((string) ($types[$index] ?? '')),
            ];

            if (implode('', $row) === '') {
                continue;
            }

            $rows[] = $row;
        }

        return $rows;
    }

    protected function buildTdsDetailRows(array $allData, array $taxesPaidData): array
    {
        $rows = [];
        $salary = is_array($allData['salary'] ?? null) ? $allData['salary'] : [];
        $prepaid = is_array($allData['prepaid_taxes'] ?? null) ? $allData['prepaid_taxes'] : [];

        $employers = $this->normalizeList($salary['employer_name'] ?? []);
        $tans = $this->normalizeList($salary['tan'] ?? []);
        $tdsAmounts = $this->normalizeList($salary['tds'] ?? []);

        $salaryCount = max(count($employers), count($tans), count($tdsAmounts));
        for ($index = 0; $index < $salaryCount; $index++) {
            $amount = (float) ($tdsAmounts[$index] ?? 0);
            if ($amount <= 0) {
                continue;
            }

            $rows[] = [
                'section' => 'Salary TDS',
                'deductor' => trim((string) ($employers[$index] ?? '')),
                'reference' => trim((string) ($tans[$index] ?? '')),
                'amount' => $amount,
            ];
        }

        $mappedRows = [
            [
                'section' => 'Other Income TDS',
                'deductor' => trim((string) ($prepaid['sec3_name'] ?? '')),
                'reference' => trim((string) ($prepaid['sec3_tan'] ?? '')),
                'amount' => (float) ($prepaid['sec3_tds_total'] ?? 0),
            ],
            [
                'section' => 'Rental Income TDS',
                'deductor' => trim((string) ($prepaid['sec4_name'] ?? '')),
                'reference' => trim((string) ($prepaid['sec4_pan'] ?? '')),
                'amount' => (float) ($prepaid['sec4_tds_total'] ?? 0),
            ],
        ];

        foreach ($mappedRows as $row) {
            if ($row['amount'] <= 0) {
                continue;
            }

            $rows[] = $row;
        }

        if ($rows === [] && (float) ($taxesPaidData['tds'] ?? 0) > 0) {
            $rows[] = [
                'section' => 'TDS',
                'deductor' => '',
                'reference' => '',
                'amount' => (float) $taxesPaidData['tds'],
            ];
        }

        return $rows;
    }

    protected function buildAdvanceTaxRows(array $prepaid): array
    {
        $rows = [];
        $candidates = [
            [
                'nature' => 'Advance Tax',
                'bsr_code' => (string) ($prepaid['sec1_bsr'] ?? ''),
                'date' => (string) ($prepaid['sec1_date'] ?? ''),
                'challan_no' => (string) ($prepaid['sec1_challan_no'] ?? ''),
                'amount' => (float) ($prepaid['sec1_tax_amt'] ?? 0),
            ],
            [
                'nature' => 'Self Assessment Tax',
                'bsr_code' => (string) ($prepaid['sec2_bsr'] ?? ''),
                'date' => (string) ($prepaid['sec2_date'] ?? ''),
                'challan_no' => (string) ($prepaid['sec2_challan_no'] ?? ''),
                'amount' => (float) ($prepaid['sec2_tax_amt'] ?? 0),
            ],
        ];

        foreach ($candidates as $row) {
            if ($row['amount'] <= 0) {
                continue;
            }

            $rows[] = $row;
        }

        return $rows;
    }

    protected function normalizeList($value): array
    {
        if (is_array($value)) {
            return array_values($value);
        }

        if ($value === null || $value === '') {
            return [];
        }

        return [$value];
    }
}
