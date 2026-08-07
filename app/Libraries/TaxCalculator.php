<?php

namespace App\Libraries;

/**
 * Indian Income Tax Calculator — New Regime (default from FY 2024-25 onwards).
 *
 * Applicable for ITR-1/ITR-4 individual filers.
 * Tax slabs: New Regime u/s 115BAC (FY 2025-26 / AY 2026-27)
 *
 *   0 –  4,00,000       →  0%
 *   4,00,001 –  8,00,000 →  5%
 *   8,00,001 – 12,00,000 → 10%
 *  12,00,001 – 16,00,000 → 15%
 *  16,00,001 – 20,00,000 → 20%
 *  20,00,001 – 24,00,000 → 25%
 *  above 24,00,000       → 30%
 *
 * Standard deduction: ₹75,000 (salary/pension), capped at gross salary.
 * Rebate u/s 87A: Full tax rebate if total income ≤ ₹12,00,000 (marginal relief up to ₹12,75,000).
 * Cess: 4% Health & Education Cess on tax + surcharge.
 * Surcharge: 10% if income > ₹50L, 15% > ₹1Cr, 25% > ₹2Cr (capped at 25% for New Regime).
 */
class TaxCalculator
{
    private const PRESUMPTIVE_44AE_CODES = ['9999'];

    private const PRESUMPTIVE_44ADA_CODES = [
        '16001', '16002', '16003', '16004', '16005', '16007', '16008',
        '14001', '14002', '14003', '14005', '18001', '18004', '18010', '18017',
    ];

    /** New Regime slabs for FY 2025-26 */
    private const SLABS = [
        ['limit' =>   400000, 'rate' => 0.00],
        ['limit' =>   800000, 'rate' => 0.05],
        ['limit' =>  1200000, 'rate' => 0.10],
        ['limit' =>  1600000, 'rate' => 0.15],
        ['limit' =>  2000000, 'rate' => 0.20],
        ['limit' =>  2400000, 'rate' => 0.25],
        ['limit' => PHP_INT_MAX, 'rate' => 0.30],
    ];

    private const STANDARD_DEDUCTION_LIMIT = 75000;
    private const REBATE_INCOME_LIMIT      = 1200000;
    private const REBATE_MARGINAL_LIMIT    = 1275000;
    private const CESS_RATE                = 0.04;

    /** Surcharge slabs for individuals (New Regime cap: 25%) */
    private const SURCHARGE_SLABS = [
        ['limit' =>  5000000,    'rate' => 0.00],
        ['limit' => 10000000,    'rate' => 0.10],
        ['limit' => 20000000,    'rate' => 0.15],
        ['limit' => PHP_INT_MAX, 'rate' => 0.25],
    ];

    /** New Regime allowed deductions */
    private const NEW_REGIME_DEDUCTION_SECTIONS = [
        'ded_80ccd2_employer', // 80CCD(2) — NPS by employer
        'ded_80jjaa',          // 80JJAA — new employment
    ];

    /**
     * Main entry point: compute the full tax breakdown from all step data.
     *
     * @param array $allData  Keyed by step_key → saved form data
     * @return array  Complete tax breakdown
     */
    public function compute(array $allData): array
    {
        $salary        = $this->aggregateSalaryIncome($allData['salary'] ?? []);
        $houseProperty = $this->aggregateHousePropertyIncome($allData['house_property'] ?? []);
        $presumptive   = $this->aggregatePresumptiveIncome($allData['presumptive'] ?? []);
        $otherIncome   = $this->aggregateOtherIncome($allData['other_income'] ?? []);
        $deductions    = $this->aggregateDeductions($allData['deduction'] ?? []);
        $taxesPaid     = $this->aggregateTaxesPaid($allData['prepaid_taxes'] ?? [], $allData['salary'] ?? []);

        // --- Income aggregation ---
        $grossSalary      = $salary['gross'];
        $stdDeduction     = min(self::STANDARD_DEDUCTION_LIMIT, max(0, $grossSalary));
        $netSalary        = max(0, $grossSalary - $stdDeduction);

        $netHouseProperty = $houseProperty['net'];
        $netPresumptive   = $presumptive['net'];
        $netOther         = $otherIncome['net'];

        $grossTotalIncome = $netSalary + $netHouseProperty + $netPresumptive + $netOther;

        // --- Deductions allowed under New Regime ---
        $totalDeductions  = $deductions['total'];
        $totalIncome      = max(0, $grossTotalIncome - $totalDeductions);

        // Round down to nearest ₹10
        $totalIncomeRounded = (int) (floor($totalIncome / 10) * 10);

        // --- Tax computation ---
        $taxOnIncome = $this->computeSlabTax($totalIncomeRounded);

        // --- Rebate u/s 87A ---
        $rebate = $this->computeRebate($totalIncomeRounded, $taxOnIncome);

        $taxAfterRebate = max(0, $taxOnIncome - $rebate);

        // --- Surcharge ---
        $surcharge = $this->computeSurcharge($totalIncomeRounded, $taxAfterRebate);

        $taxLiability = $taxAfterRebate + $surcharge;

        // --- Cess ---
        $cess = (int) round($taxLiability * self::CESS_RATE);

        $totalTaxLiability = $taxLiability + $cess;

        // --- Taxes already paid ---
        $totalTaxesPaid = (int) $taxesPaid['total'];

        // --- Net payable / refundable ---
        $netPayable = $totalTaxLiability - $totalTaxesPaid;

        $salarySection = [
            'gross_salary'       => $grossSalary,
            'standard_deduction' => $stdDeduction,
            'net_salary'         => $netSalary,
            'line_items'         => [
                ['label' => 'Salary / Pension', 'amount' => $salary['salary_income'] ?? 0],
                ['label' => 'Perquisites', 'amount' => $salary['perquisites'] ?? 0],
                ['label' => 'Profit in lieu of Salary', 'amount' => $salary['profit_in_lieu'] ?? 0],
            ],
        ];

        $housePropertySection = [
            'rent_received'      => $houseProperty['rent_received'] ?? 0,
            'annual_value'       => $houseProperty['annual_value'] ?? 0,
            'deduction_section'  => '24',
            'deduction_amount'   => $houseProperty['deduction_u_s_24'] ?? 0,
            'net_income'         => $netHouseProperty,
            'properties'         => $houseProperty['properties'] ?? [],
        ];

        $businessSection = [
            'turnover_cash'      => $presumptive['turnover_cash'] ?? 0,
            'turnover_bank'      => $presumptive['turnover_bank'] ?? 0,
            'turnover_total'     => $presumptive['turnover_total'] ?? 0,
            'presumptive_scheme' => $presumptive['presumptive_scheme'] ?? '',
            'presumptive_rate'   => $presumptive['presumptive_rate'] ?? '',
            'declared_profit'    => $netPresumptive,
            'entries'            => $presumptive['entries'] ?? [],
            'financials'         => $presumptive['financials'] ?? [],
        ];

        $otherIncomeSection = [
            'interest_savings'   => $otherIncome['interest_savings'] ?? 0,
            'interest_fd'        => $otherIncome['interest_fd'] ?? 0,
            'interest_refund'    => $otherIncome['interest_refund'] ?? 0,
            'interest_total'     => $otherIncome['interest_total'] ?? 0,
            'dividend_income'    => $otherIncome['dividend'] ?? 0,
            'family_pension'     => $otherIncome['family_pension'] ?? 0,
            'other_income'       => $otherIncome['other'] ?? 0,
            'net_income'         => $netOther,
            'exempt_income'      => $otherIncome['exempt_income'] ?? 0,
            'exempt_income_type' => $otherIncome['exempt_type'] ?? '',
        ];

        $deductionSection = [
            'section_80c'     => $deductions['section_80c'] ?? 0,
            'section_80d'     => $deductions['section_80d'] ?? 0,
            'section_80ccd2'  => $deductions['ded_80ccd2_employer'] ?? 0,
            'others'          => $deductions['other_deductions_total'] ?? 0,
            'total'           => $totalDeductions,
            'line_items'      => $deductions['line_items'] ?? [],
        ];

        $taxSection = [
            'tax_as_per_slab'     => $taxOnIncome,
            'rebate_87a'          => $rebate,
            'tax_after_rebate'    => $taxAfterRebate,
            'surcharge'           => $surcharge,
            'cess'                => $cess,
            'total_tax'           => $totalTaxLiability,
            'rounded_total_income'=> $totalIncomeRounded,
        ];

        $taxesPaidSection = [
            'tds'                 => ($taxesPaid['tds_salary'] ?? 0) + ($taxesPaid['tds_other'] ?? 0) + ($taxesPaid['tds_rental'] ?? 0),
            'tds_salary'          => $taxesPaid['tds_salary'] ?? 0,
            'tds_other'           => $taxesPaid['tds_other'] ?? 0,
            'tds_rental'          => $taxesPaid['tds_rental'] ?? 0,
            'advance_tax'         => $taxesPaid['advance_tax'] ?? 0,
            'self_assessment_tax' => $taxesPaid['self_assessment_tax'] ?? 0,
            'updated_return_tax'  => $taxesPaid['sec140b'] ?? 0,
            'tcs'                 => $taxesPaid['tcs'] ?? 0,
            'total'               => $totalTaxesPaid,
        ];

        return [
            // Income breakdown
            'salary_gross'         => $grossSalary,
            'salary_std_deduction' => $stdDeduction,
            'salary_net'           => $netSalary,
            'house_property_net'   => $netHouseProperty,
            'presumptive_net'      => $netPresumptive,
            'other_income_net'     => $netOther,

            // Totals
            'gross_total_income'   => $grossTotalIncome,
            'total_deductions'     => $totalDeductions,
            'total_income'         => $totalIncomeRounded,

            // Tax
            'tax_on_income'        => $taxOnIncome,
            'rebate'               => $rebate,
            'tax_after_rebate'     => $taxAfterRebate,
            'surcharge'            => $surcharge,
            'tax_liability'        => $taxLiability,
            'cess'                 => $cess,
            'total_tax_liability'  => $totalTaxLiability,

            // Paid & balance
            'taxes_paid'           => $totalTaxesPaid,
            'taxes_paid_detail'    => $taxesPaid,
            'net_payable'          => $netPayable,

            // Sub-breakdowns for display
            'salary_detail'        => $salary,
            'house_detail'         => $houseProperty,
            'presumptive_detail'   => $presumptive,
            'other_detail'         => $otherIncome,
            'deduction_detail'     => $deductions,

            // CA-style sections
            'salary_section'       => $salarySection,
            'house_property_section' => $housePropertySection,
            'business_section'     => $businessSection,
            'other_income_section' => $otherIncomeSection,
            'deduction_section'    => $deductionSection,
            'tax_section'          => $taxSection,
            'taxes_paid_section'   => $taxesPaidSection,
            'final_section'        => [
                'net_payable'       => max(0, $netPayable),
                'refund'            => $netPayable < 0 ? abs($netPayable) : 0,
                'balance'           => $netPayable,
                'balance_label'     => $netPayable < 0 ? 'Refund Due' : ($netPayable > 0 ? 'Tax Payable' : 'Nil'),
            ],
        ];
    }

    // ─── INCOME AGGREGATORS ────────────────────────────────────────

    /**
     * Salary: sum salary_income[] + perquisites[] + profit_salary[] arrays.
     */
    private function aggregateSalaryIncome(array $data): array
    {
        $salaryIncome = $this->sumArray($data['salary_income'] ?? []);
        $perquisites  = $this->sumArray($data['perquisites'] ?? []);
        $profitSal    = $this->sumArray($data['profit_salary'] ?? []);
        $gross        = $salaryIncome + $perquisites + $profitSal;

        return [
            'salary_income'    => $salaryIncome,
            'salaries'         => $salaryIncome,
            'perquisites'      => $perquisites,
            'profit_in_lieu'   => $profitSal,
            'profit_salary'    => $profitSal,
            'gross'            => $gross,
        ];
    }

    /**
     * House property: sum net income across all properties.
     * Net per property = Rent received - 30% standard deduction.
     */
    private function aggregateHousePropertyIncome(array $data): array
    {
        $rents = $data['rent_received'] ?? [];
        if (! is_array($rents)) {
            $rents = [$rents];
        }

        $propertyTypes = $data['property_type'] ?? [];
        if (! is_array($propertyTypes)) {
            $propertyTypes = [$propertyTypes];
        }

        $totalRent = 0;
        $totalStdDed = 0;
        $totalNet = 0;
        $properties = [];

        foreach ($rents as $i => $rent) {
            $r = $this->toFloat($rent);
            $sd = (int) round($r * 0.30);
            $net = $r - $sd;
            $totalRent += $r;
            $totalStdDed += $sd;
            $totalNet += $net;
            $properties[] = [
                'label'             => $this->formatPropertyLabel((string) ($propertyTypes[$i] ?? ''), $i + 1),
                'rent_received'     => $r,
                'annual_value'      => $r,
                'deduction_u_s_24'  => $sd,
                'net_income'        => $net,
            ];
        }

        return [
            'rent_received'     => $totalRent,
            'total_rent'        => $totalRent,
            'annual_value'      => $totalRent,
            'deduction_u_s_24'  => $totalStdDed,
            'std_deduction'     => $totalStdDed,
            'net'               => $totalNet,
            'properties'        => $properties,
        ];
    }

    /**
     * Presumptive income: aggregate based on business type (44AD, 44ADA, 44AE).
     */
    private function aggregatePresumptiveIncome(array $data): array
    {
        $totalIncome = 0;
        $totalCashTurnover = 0;
        $totalBankTurnover = 0;
        $entries = [];
        $natures = $data['business_nature'] ?? [];
        $financials = [
            'bank_balance'     => $this->toFloat($data['fin_bank_balance'] ?? 0),
            'cash_balance'     => $this->toFloat($data['fin_cash_balance'] ?? 0),
            'sundry_debtors'   => $this->toFloat($data['fin_sundry_debtors'] ?? 0),
            'sundry_creditors' => $this->toFloat($data['fin_sundry_creditors'] ?? 0),
        ];

        if (is_array($natures)) {
            foreach ($natures as $idx => $nature) {
                $section = $this->resolvePresumptiveSection((string) $nature);
                $entry = [
                    'nature'          => (string) $nature,
                    'section'         => $section,
                    'turnover_cash'   => 0,
                    'turnover_bank'   => 0,
                    'turnover_total'  => 0,
                    'presumptive_rate'=> '',
                    'declared_profit' => 0,
                ];

                switch ($section) {
                    case '44AD':
                        $bankTurnover = $this->toFloat($data['ad_turnover_bank'][$idx] ?? 0);
                        $cashTurnover = $this->toFloat($data['ad_turnover_cash'][$idx] ?? 0);
                        $bankIncome = $this->toFloat($data['ad_income_bank'][$idx] ?? 0);
                        $cashIncome = $this->toFloat($data['ad_income_cash'][$idx] ?? 0);
                        $entry['turnover_bank'] = $bankTurnover;
                        $entry['turnover_cash'] = $cashTurnover;
                        $entry['turnover_total'] = $bankTurnover + $cashTurnover;
                        $entry['presumptive_rate'] = '6% / 8%';
                        $entry['declared_profit'] = $bankIncome + $cashIncome;
                        break;

                    case '44ADA':
                        $bankTurnover = $this->toFloat($data['ada_turnover_bank'][$idx] ?? 0);
                        $cashTurnover = $this->toFloat($data['ada_turnover_cash'][$idx] ?? 0);
                        $entry['turnover_bank'] = $bankTurnover;
                        $entry['turnover_cash'] = $cashTurnover;
                        $entry['turnover_total'] = $bankTurnover + $cashTurnover;
                        $entry['presumptive_rate'] = '50%';
                        $entry['declared_profit'] = $this->toFloat($data['ada_total_presumptive'][$idx] ?? 0);
                        break;

                    case '44AE':
                        // 44AE: Each heavy vehicle = ₹1,000/ton/month or actual, whichever higher
                        $vehicleIncomes = $data['vehicle_income'][$idx] ?? [];
                        $vehiclePeriods = $data['vehicle_period'][$idx] ?? [];
                        if (is_array($vehicleIncomes)) {
                            foreach ($vehicleIncomes as $vi => $income) {
                                $months = $this->toFloat($vehiclePeriods[$vi] ?? 12);
                                $entry['declared_profit'] += $this->toFloat($income) * $months;
                            }
                        }
                        $entry['presumptive_rate'] = 'Deemed';
                        break;
                }

                $totalIncome += $entry['declared_profit'];
                $totalBankTurnover += $entry['turnover_bank'];
                $totalCashTurnover += $entry['turnover_cash'];
                $entries[] = $entry;
            }
        }

        $schemes = array_values(array_unique(array_filter(array_column($entries, 'section'))));
        $rates = array_values(array_unique(array_filter(array_column($entries, 'presumptive_rate'))));

        return [
            'turnover_cash'      => $totalCashTurnover,
            'turnover_bank'      => $totalBankTurnover,
            'turnover_total'     => $totalCashTurnover + $totalBankTurnover,
            'presumptive_scheme' => implode(', ', $schemes),
            'presumptive_rate'   => implode(', ', $rates),
            'entries'            => $entries,
            'financials'         => $financials,
            'net'                => $totalIncome,
        ];
    }

    private function resolvePresumptiveSection(string $nature): string
    {
        if ($nature === '44AD' || $nature === '44ADA' || $nature === '44AE') {
            return $nature;
        }

        if (in_array($nature, self::PRESUMPTIVE_44AE_CODES, true)) {
            return '44AE';
        }

        if (in_array($nature, self::PRESUMPTIVE_44ADA_CODES, true)) {
            return '44ADA';
        }

        return '44AD';
    }

    /**
     * Other income: interest + dividends + other + family pension (net).
     */
    private function aggregateOtherIncome(array $data): array
    {
        $savingsInterest = 0;
        $refundInterest = 0;
        $fdInterest = 0;
        if (($data['interests_has'] ?? '0') === '1') {
            $savingsInterest = $this->toFloat($data['interests_savings'] ?? 0);
            $refundInterest = $this->toFloat($data['interests_refund'] ?? 0);
            $fdInterest = $this->toFloat($data['interests_fd'] ?? 0);
        }

        $dividend = 0;
        if (($data['dividend_has'] ?? '0') === '1') {
            $dividend += $this->toFloat($data['div_q1_upto_15jun'] ?? 0);
            $dividend += $this->toFloat($data['div_q2_16jun_15sep'] ?? 0);
            $dividend += $this->toFloat($data['div_q3_16sep_15dec'] ?? 0);
            $dividend += $this->toFloat($data['div_q4_16dec_15mar'] ?? 0);
            $dividend += $this->toFloat($data['div_q5_16mar_31mar'] ?? 0);
        }

        $other = 0;
        if (($data['other_has'] ?? '0') === '1') {
            $other = $this->toFloat($data['other_amount'] ?? 0);
        }

        $familyPension = 0;
        if (($data['family_has'] ?? '0') === '1') {
            // Net pension after 57(iia) deduction
            $received = $this->toFloat($data['family_pension_received'] ?? 0);
            $deduction57 = $this->toFloat($data['family_deduction_57iia'] ?? 0);
            // If net field is filled, use it; otherwise compute
            $net = $this->toFloat($data['family_net_pension'] ?? 0);
            if ($net > 0) {
                $familyPension = $net;
            } else {
                $familyPension = max(0, $received - $deduction57);
            }
        }

        $exemptIncome = 0;
        $exemptType = '';
        if (($data['exempt_has'] ?? '0') === '1') {
            $exemptIncome = $this->toFloat($data['exempt_amount'] ?? 0);
            $exemptType = (string) ($data['exempt_type'] ?? '');
        }

        $interest = $savingsInterest + $refundInterest + $fdInterest;
        $total = $interest + $dividend + $other + $familyPension;

        return [
            'interest_savings' => $savingsInterest,
            'interest_refund'  => $refundInterest,
            'interest_fd'      => $fdInterest,
            'interest_total'   => $interest,
            'interest'       => $interest,
            'dividend'       => $dividend,
            'other'          => $other,
            'family_pension' => $familyPension,
            'exempt_income'  => $exemptIncome,
            'exempt_type'    => $exemptType,
            'net'            => $total,
        ];
    }

    /**
     * Deductions: Only New Regime allowed sections (80CCD(2), 80JJAA).
     */
    private function aggregateDeductions(array $data): array
    {
        $sec80c = $this->sumMatchingKeys($data, '/^ded_80c(?!cd2)/i');
        $sec80d = $this->sumMatchingKeys($data, '/^ded_80d(?!db)/i');
        $sec80ccd2 = $this->toFloat($data['ded_80ccd2_employer'] ?? 0);
        $sec80jjaa = $this->toFloat($data['ded_80jjaa'] ?? 0);
        $otherTotal = $sec80jjaa;

        return [
            'section_80c'          => $sec80c,
            'section_80d'          => $sec80d,
            'ded_80ccd2_employer' => $sec80ccd2,
            'ded_80jjaa'          => $sec80jjaa,
            'other_deductions_total' => $otherTotal,
            'line_items'          => [
                ['label' => '80C', 'amount' => $sec80c],
                ['label' => '80D', 'amount' => $sec80d],
                ['label' => '80CCD(2)', 'amount' => $sec80ccd2],
                ['label' => 'Other deductions', 'amount' => $otherTotal],
            ],
            'total'               => $sec80c + $sec80d + $sec80ccd2 + $otherTotal,
        ];
    }

    /**
     * Taxes already paid: TDS from salary + advance tax + self-assessment + TDS other + TCS.
     */
    private function aggregateTaxesPaid(array $prepaid, array $salary): array
    {
        // TDS on salary (from salary form)
        $tdsSalary = $this->sumArray($salary['tds'] ?? []);

        // Advance/self-assessment tax (sec1)
        $advanceTax = 0;
        if (($prepaid['sec1_has'] ?? '0') === '1') {
            $advanceTax = $this->toFloat($prepaid['sec1_tax_amt'] ?? 0);
        }

        // Tax on updated return u/s 140B (sec2)
        $sec140b = 0;
        if (($prepaid['sec2_has'] ?? '0') === '1') {
            $sec140b = $this->toFloat($prepaid['sec2_tax_amt'] ?? 0);
        }

        // TDS on other income (sec3)
        $tdsOther = 0;
        if (($prepaid['sec3_has'] ?? '0') === '1') {
            $tdsOther = $this->toFloat($prepaid['sec3_tds_total'] ?? 0);
        }

        // TDS on rental income (sec4)
        $tdsRental = 0;
        if (($prepaid['sec4_has'] ?? '0') === '1') {
            $tdsRental = $this->toFloat($prepaid['sec4_tds_total'] ?? 0);
        }

        // TCS (sec5)
        $tcs = 0;
        if (($prepaid['sec5_has'] ?? '0') === '1') {
            $tcs = $this->toFloat($prepaid['sec5_tcs_total'] ?? 0);
        }

        $selfAssessmentTax = 0;
        $total = $tdsSalary + $advanceTax + $selfAssessmentTax + $sec140b + $tdsOther + $tdsRental + $tcs;

        return [
            'tds_salary'   => $tdsSalary,
            'advance_tax'  => $advanceTax,
            'self_assessment_tax' => $selfAssessmentTax,
            'sec140b'      => $sec140b,
            'tds_other'    => $tdsOther,
            'tds_rental'   => $tdsRental,
            'tcs'          => $tcs,
            'total'        => $total,
        ];
    }

    // ─── TAX CALCULATION HELPERS ───────────────────────────────────

    /**
     * Apply New Regime slab rates.
     */
    private function computeSlabTax(int $income): int
    {
        if ($income <= 0) {
            return 0;
        }

        $tax = 0;
        $prev = 0;

        foreach (self::SLABS as $slab) {
            if ($income <= $slab['limit']) {
                $tax += (int) round(($income - $prev) * $slab['rate']);
                break;
            }
            $tax += (int) round(($slab['limit'] - $prev) * $slab['rate']);
            $prev = $slab['limit'];
        }

        return $tax;
    }

    /**
     * Rebate u/s 87A — New Regime.
     * Full rebate if total income ≤ ₹12,00,000.
     * Marginal relief if income between ₹12,00,001 and ₹12,75,000:
     *   Tax cannot exceed (income - 12,00,000).
     */
    private function computeRebate(int $totalIncome, int $taxOnIncome): int
    {
        if ($totalIncome <= self::REBATE_INCOME_LIMIT) {
            return $taxOnIncome; // Full rebate — zero tax
        }

        if ($totalIncome <= self::REBATE_MARGINAL_LIMIT) {
            // Marginal relief: tax payable should not exceed income above 12L
            $excess = $totalIncome - self::REBATE_INCOME_LIMIT;
            $marginalTax = min($taxOnIncome, $excess);
            return max(0, $taxOnIncome - $marginalTax);
        }

        return 0; // No rebate
    }

    /**
     * Surcharge based on income slabs.
     * New Regime caps surcharge at 25% even for income > ₹2Cr.
     */
    private function computeSurcharge(int $totalIncome, int $taxAfterRebate): int
    {
        if ($taxAfterRebate <= 0) {
            return 0;
        }

        $rate = 0.0;
        foreach (self::SURCHARGE_SLABS as $slab) {
            if ($totalIncome <= $slab['limit']) {
                $rate = $slab['rate'];
                break;
            }
        }

        if ($rate <= 0) {
            return 0;
        }

        $surcharge = (int) round($taxAfterRebate * $rate);

        // Marginal relief on surcharge: surcharge should not exceed income above threshold
        $thresholds = [5000000, 10000000, 20000000];
        foreach ($thresholds as $threshold) {
            if ($totalIncome > $threshold && $totalIncome <= $threshold + $surcharge) {
                $marginalSurcharge = $totalIncome - $threshold;
                $surcharge = min($surcharge, $marginalSurcharge);
            }
        }

        return $surcharge;
    }

    // ─── UTILITY ───────────────────────────────────────────────────

    /**
     * Sum numeric values in an array, handling string inputs.
     */
    private function sumArray(array $arr): float
    {
        $total = 0;
        foreach ($arr as $val) {
            $total += $this->toFloat($val);
        }
        return $total;
    }

    private function sumMatchingKeys(array $data, string $pattern): float
    {
        $total = 0.0;

        foreach ($data as $key => $value) {
            if (preg_match($pattern, (string) $key) !== 1) {
                continue;
            }

            if (is_array($value)) {
                $total += $this->sumArray($value);
                continue;
            }

            $total += $this->toFloat($value);
        }

        return $total;
    }

    private function formatPropertyLabel(string $propertyType, int $fallbackIndex): string
    {
        $propertyType = trim($propertyType);
        if ($propertyType === '') {
            return 'Property ' . $fallbackIndex;
        }

        return ucwords(str_replace(['-', '_'], ' ', $propertyType));
    }

    /**
     * Safely convert a value to float, stripping commas and non-numeric chars.
     */
    private function toFloat($val): float
    {
        if (is_numeric($val)) {
            return (float) $val;
        }
        if (is_string($val)) {
            $cleaned = preg_replace('/[^0-9.\-]/', '', $val);
            return $cleaned !== '' ? (float) $cleaned : 0.0;
        }
        return 0.0;
    }
}
