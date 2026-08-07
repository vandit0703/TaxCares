<?php
/**
 * Tax Computation Engine — Unit Tests
 * Tests the TaxCalculator library with various income scenarios.
 *
 * Usage: C:\xampp\php\php.exe tests/tax_calculator_test.php
 */

// Bootstrap: just load the TaxCalculator directly (no framework needed)
require_once __DIR__ . '/../app/Libraries/TaxCalculator.php';

use App\Libraries\TaxCalculator;

$passed = 0;
$failed = 0;
$results = [];

function test(string $id, string $name, bool $result, string $detail = ''): void
{
    global $passed, $failed, $results;
    $status = $result ? 'PASS' : 'FAIL';
    if ($result) $passed++; else $failed++;
    $entry = "  [$status] $id: $name";
    if ($detail) $entry .= " — $detail";
    $results[] = $entry;
    echo $entry . "\n";
}

function section(string $title): void
{
    global $results;
    $line = "\n═══ $title ═══";
    $results[] = $line;
    echo $line . "\n";
}

$calc = new TaxCalculator();

// ═══════════════════════════════════════════════════
// T1: Zero income
// ═══════════════════════════════════════════════════
section('T1: Zero Income — No Data');
$r = $calc->compute([]);
test('T1a', 'Gross total income = 0', $r['gross_total_income'] === 0.0 || $r['gross_total_income'] === 0,
    "Got: {$r['gross_total_income']}");
test('T1b', 'Tax on income = 0', $r['tax_on_income'] === 0, "Got: {$r['tax_on_income']}");
test('T1c', 'Total tax liability = 0', $r['total_tax_liability'] === 0, "Got: {$r['total_tax_liability']}");
test('T1d', 'Net payable = 0', $r['net_payable'] === 0, "Got: {$r['net_payable']}");

// ═══════════════════════════════════════════════════
// T2: Salary below exemption limit (₹4L) — zero tax
// ═══════════════════════════════════════════════════
section('T2: Salary ₹3,50,000 — Below Exemption');
$r = $calc->compute([
    'salary' => ['salary_income' => ['350000']],
]);
test('T2a', 'Gross salary = 350000', (int) $r['salary_gross'] === 350000, "Got: {$r['salary_gross']}");
test('T2b', 'Standard deduction capped at salary', (int) $r['salary_std_deduction'] === 75000 || (int) $r['salary_std_deduction'] <= 350000,
    "Got: {$r['salary_std_deduction']}");
$expectedNet = 350000 - min(75000, 350000);
test('T2c', 'Net salary = 275000', (int) $r['salary_net'] === $expectedNet, "Got: {$r['salary_net']}");
test('T2d', 'Total income below 4L = 0 tax', $r['tax_on_income'] === 0, "Got: {$r['tax_on_income']}");

// ═══════════════════════════════════════════════════
// T3: Salary ₹6,00,000 — Falls in 5% slab
// ═══════════════════════════════════════════════════
section('T3: Salary ₹6,00,000 — 5% Slab');
$r = $calc->compute([
    'salary' => ['salary_income' => ['600000']],
]);
// Net salary: 600000 - 75000 = 525000
// Tax: 0-400000 @ 0% = 0, 400001-525000 @ 5% = 6250
test('T3a', 'Net salary = 525000', (int) $r['salary_net'] === 525000, "Got: {$r['salary_net']}");
test('T3b', 'Tax on income = 6250', $r['tax_on_income'] === 6250, "Got: {$r['tax_on_income']}");
// 525000 ≤ 1200000, so full rebate
test('T3c', 'Rebate = full tax (≤12L)', $r['rebate'] === 6250, "Got: {$r['rebate']}");
test('T3d', 'Total tax liability = 0 after rebate', $r['total_tax_liability'] === 0, "Got: {$r['total_tax_liability']}");

// ═══════════════════════════════════════════════════
// T4: Salary ₹10,00,000 — Multiple slabs
// ═══════════════════════════════════════════════════
section('T4: Salary ₹10,00,000 — Multi-Slab');
$r = $calc->compute([
    'salary' => ['salary_income' => ['1000000']],
]);
// Net salary: 1000000 - 75000 = 925000
// Slabs: 0-4L @ 0% = 0, 4L-8L @ 5% = 20000, 8L-9.25L @ 10% = 12500
// Total tax = 32500
// 925000 ≤ 1200000, so full rebate
test('T4a', 'Net salary = 925000', (int) $r['salary_net'] === 925000, "Got: {$r['salary_net']}");
test('T4b', 'Tax on income = 32500', $r['tax_on_income'] === 32500, "Got: {$r['tax_on_income']}");
test('T4c', 'Full rebate (income ≤ 12L)', $r['rebate'] === 32500, "Got: {$r['rebate']}");
test('T4d', 'Total tax liability = 0', $r['total_tax_liability'] === 0, "Got: {$r['total_tax_liability']}");

// ═══════════════════════════════════════════════════
// T5: Salary ₹15,00,000 — Above rebate limit
// ═══════════════════════════════════════════════════
section('T5: Salary ₹15,00,000 — Above Rebate Limit');
$r = $calc->compute([
    'salary' => ['salary_income' => ['1500000']],
]);
// Net salary: 1500000 - 75000 = 1425000
// Slabs: 0-4L=0, 4-8L @5%=20000, 8-12L @10%=40000, 12-14.25L @15%=33750
// Total tax = 93750
// 1425000 > 1275000, no rebate
test('T5a', 'Net salary = 1425000', (int) $r['salary_net'] === 1425000, "Got: {$r['salary_net']}");
test('T5b', 'Tax on income = 93750', $r['tax_on_income'] === 93750, "Got: {$r['tax_on_income']}");
test('T5c', 'No rebate (income > 12.75L)', $r['rebate'] === 0, "Got: {$r['rebate']}");
// Cess: 93750 * 4% = 3750
test('T5d', 'Cess = 3750', $r['cess'] === 3750, "Got: {$r['cess']}");
test('T5e', 'Total tax = 97500', $r['total_tax_liability'] === 97500, "Got: {$r['total_tax_liability']}");

// ═══════════════════════════════════════════════════
// T6: Marginal relief zone (₹12,75,000 total income)
// ═══════════════════════════════════════════════════
section('T6: Salary ₹13,40,000 — Marginal Relief');
// Net = 1340000 - 75000 = 1265000 (in marginal range 12L to 12.75L)
$r = $calc->compute([
    'salary' => ['salary_income' => ['1340000']],
]);
// Tax on 1265000: 0-4L=0, 4-8L @5%=20000, 8-12L @10%=40000, 12-12.65L @15%=9750
// Total slab tax = 69750
// Marginal: excess = 1265000 - 1200000 = 65000
// Tax payable = min(69750, 65000) = 65000 → rebate = 69750 - 65000 = 4750
test('T6a', 'Total income = 1265000', (int) $r['total_income'] === 1265000,
    "Got: {$r['total_income']}");
test('T6b', 'Tax on income = 69750', $r['tax_on_income'] === 69750, "Got: {$r['tax_on_income']}");
// After marginal relief: tax_after_rebate = 65000
$expectedTaxAfterRebate = 65000;
test('T6c', 'Tax after rebate = 65000 (marginal)', $r['tax_after_rebate'] === $expectedTaxAfterRebate,
    "Got: {$r['tax_after_rebate']}");
// Cess: 65000 * 4% = 2600
test('T6d', 'Cess = 2600', $r['cess'] === 2600, "Got: {$r['cess']}");
test('T6e', 'Total = 67600', $r['total_tax_liability'] === 67600, "Got: {$r['total_tax_liability']}");

// ═══════════════════════════════════════════════════
// T7: High income with surcharge (₹55L)
// ═══════════════════════════════════════════════════
section('T7: Income ₹55,00,000 — Surcharge 10%');
$r = $calc->compute([
    'salary' => ['salary_income' => ['5575000']],
]);
// Net salary: 5575000 - 75000 = 5500000
// Slabs: 0-4L=0, 4-8L @5%=20000, 8-12L @10%=40000, 12-16L @15%=60000, 16-20L @20%=80000, 20-24L @25%=100000, 24L-55L @30%=930000
// Tax = 1230000
// Surcharge 10% of 1230000 = 123000
// Cess 4% of (1230000+123000) = 54120
test('T7a', 'Total income = 5500000', (int) $r['total_income'] === 5500000, "Got: {$r['total_income']}");
test('T7b', 'Tax on income = 1230000', $r['tax_on_income'] === 1230000, "Got: {$r['tax_on_income']}");
test('T7c', 'Surcharge = 123000', $r['surcharge'] === 123000, "Got: {$r['surcharge']}");
test('T7d', 'Cess = 54120', $r['cess'] === 54120, "Got: {$r['cess']}");
$expected = 1230000 + 123000 + 54120;
test('T7e', "Total tax = $expected", $r['total_tax_liability'] === $expected, "Got: {$r['total_tax_liability']}");

// ═══════════════════════════════════════════════════
// T8: Multiple income sources
// ═══════════════════════════════════════════════════
section('T8: Salary + House Property + Other Income');
$r = $calc->compute([
    'salary' => [
        'salary_income' => ['800000'],
        'perquisites'   => ['50000'],
        'profit_salary' => ['0'],
        'tds'           => ['80000'],
    ],
    'house_property' => [
        'rent_received' => ['240000'],
    ],
    'other_income' => [
        'interests_has'    => '1',
        'interests_savings' => '30000',
        'interests_refund'  => '5000',
        'interests_fd'      => '15000',
        'dividend_has'      => '0',
        'other_has'         => '0',
        'family_has'        => '0',
        'exempt_has'        => '0',
    ],
]);

// Salary gross: 800000 + 50000 + 0 = 850000, std_ded = 75000, net = 775000
test('T8a', 'Salary gross = 850000', (int) $r['salary_gross'] === 850000, "Got: {$r['salary_gross']}");
test('T8b', 'Salary net = 775000', (int) $r['salary_net'] === 775000, "Got: {$r['salary_net']}");

// HP: rent 240000, std_ded(30%) = 72000, net = 168000
test('T8c', 'HP net = 168000', (int) $r['house_property_net'] === 168000,
    "Got: {$r['house_property_net']}");

// Other: 30000 + 5000 + 15000 = 50000
test('T8d', 'Other income = 50000', (int) $r['other_income_net'] === 50000,
    "Got: {$r['other_income_net']}");

// Gross total: 775000 + 168000 + 50000 = 993000
test('T8e', 'Gross total = 993000', (int) $r['gross_total_income'] === 993000,
    "Got: {$r['gross_total_income']}");

// Below 12L → full rebate
test('T8f', 'Full rebate (≤12L)', $r['total_tax_liability'] === 0,
    "Got: {$r['total_tax_liability']}");

// TDS paid = 80000
test('T8g', 'Taxes paid = 80000', (int) $r['taxes_paid'] === 80000,
    "Got: {$r['taxes_paid']}");

// Net payable is negative (refund)
test('T8h', 'Net payable negative (refund)', $r['net_payable'] < 0,
    "Got: {$r['net_payable']}");

// ═══════════════════════════════════════════════════
// T9: Deductions (80CCD2, 80JJAA)
// ═══════════════════════════════════════════════════
section('T9: Deductions Under New Regime');
$r = $calc->compute([
    'salary' => ['salary_income' => ['1600000']],
    'deduction' => [
        'ded_80ccd2_employer' => '100000',
        'ded_80jjaa'          => '50000',
    ],
]);
// Net salary: 1600000 - 75000 = 1525000
// Deductions: 100000 + 50000 = 150000
// Total income: 1525000 - 150000 = 1375000
test('T9a', 'Deductions = 150000', (int) $r['total_deductions'] === 150000,
    "Got: {$r['total_deductions']}");
test('T9b', 'Total income = 1375000', (int) $r['total_income'] === 1375000,
    "Got: {$r['total_income']}");
// 1375000 > 1275000, no rebate
test('T9c', 'No rebate', $r['rebate'] === 0, "Got: {$r['rebate']}");

// ═══════════════════════════════════════════════════
// T10: Prepaid taxes with TDS + advance tax
// ═══════════════════════════════════════════════════
section('T10: Taxes Paid Offset');
$r = $calc->compute([
    'salary' => [
        'salary_income' => ['2000000'],
        'tds'           => ['150000', '50000'],
    ],
    'prepaid_taxes' => [
        'sec1_has'     => '1',
        'sec1_tax_amt' => '30000',
        'sec2_has'     => '0',
        'sec3_has'     => '1',
        'sec3_tds_total' => '10000',
        'sec4_has'     => '0',
        'sec5_has'     => '0',
    ],
]);
// TDS salary = 150000 + 50000 = 200000
// Advance tax = 30000
// TDS other = 10000 
// Total paid = 240000
test('T10a', 'Total taxes paid = 240000', (int) $r['taxes_paid'] === 240000,
    "Got: {$r['taxes_paid']}");
$detail = $r['taxes_paid_detail'];
test('T10b', 'TDS salary = 200000', (int) $detail['tds_salary'] === 200000,
    "Got: {$detail['tds_salary']}");
test('T10c', 'Advance tax = 30000', (int) $detail['advance_tax'] === 30000,
    "Got: {$detail['advance_tax']}");
test('T10d', 'TDS other = 10000', (int) $detail['tds_other'] === 10000,
    "Got: {$detail['tds_other']}");

// ═══════════════════════════════════════════════════
// T11: Presumptive income (44AD)
// ═══════════════════════════════════════════════════
section('T11: Presumptive Income 44AD');
$r = $calc->compute([
    'presumptive' => [
        'business_nature' => [1 => '44AD'],
        'ad_income_bank'  => [1 => '400000'],
        'ad_income_cash'  => [1 => '100000'],
    ],
]);
// Presumptive net = 400000 + 100000 = 500000
test('T11a', 'Presumptive net = 500000', (int) $r['presumptive_net'] === 500000,
    "Got: {$r['presumptive_net']}");
// 500000 ≤ 12L → zero tax after rebate
test('T11b', 'Total tax = 0 (≤ 12L, full rebate)', $r['total_tax_liability'] === 0,
    "Got: {$r['total_tax_liability']}");

// ═══════════════════════════════════════════════════
// T12: Presumptive income 44ADA
// ═══════════════════════════════════════════════════
section('T12: Presumptive Income 44ADA');
$r = $calc->compute([
    'presumptive' => [
        'business_nature'       => [1 => '44ADA'],
        'ada_total_presumptive' => [1 => '750000'],
    ],
]);
test('T12a', 'Presumptive net = 750000', (int) $r['presumptive_net'] === 750000,
    "Got: {$r['presumptive_net']}");

// ═══════════════════════════════════════════════════
// T13: Family pension + dividends
// ═══════════════════════════════════════════════════
section('T12b: Presumptive Income with Stored Numeric Codes');
$r = $calc->compute([
    'presumptive' => [
        'business_nature'       => [1 => '14001'],
        'ada_total_presumptive' => [1 => '500000'],
    ],
]);
test('T12b1', 'Numeric 44ADA code computes presumptive net = 500000', (int) $r['presumptive_net'] === 500000,
    "Got: {$r['presumptive_net']}");

$r = $calc->compute([
    'presumptive' => [
        'business_nature' => [1 => '9999'],
        'vehicle_income'  => [1 => ['100000']],
        'vehicle_period'  => [1 => ['6']],
    ],
]);
test('T12b2', 'Numeric 44AE code computes presumptive net = 600000', (int) $r['presumptive_net'] === 600000,
    "Got: {$r['presumptive_net']}");

// ═══════════════════════════════════════════════════
// T13: Family pension + dividends
// ═══════════════════════════════════════════════════
section('T13: Family Pension + Dividends');
$r = $calc->compute([
    'other_income' => [
        'interests_has'        => '0',
        'dividend_has'         => '1',
        'div_q1_upto_15jun'    => '10000',
        'div_q2_16jun_15sep'   => '15000',
        'div_q3_16sep_15dec'   => '20000',
        'div_q4_16dec_15mar'   => '5000',
        'div_q5_16mar_31mar'   => '0',
        'other_has'            => '0',
        'family_has'           => '1',
        'family_pension_received' => '300000',
        'family_deduction_57iia'  => '15000',
        'family_net_pension'      => '0',
        'exempt_has'           => '0',
    ],
]);
$otherDetail = $r['other_detail'];
// Dividends: 10000+15000+20000+5000+0 = 50000
test('T13a', 'Dividends = 50000', (int) $otherDetail['dividend'] === 50000,
    "Got: {$otherDetail['dividend']}");
// Family pension: 300000 - 15000 = 285000 (net_pension=0, so fallback to received-deduction)
test('T13b', 'Family pension net = 285000', (int) $otherDetail['family_pension'] === 285000,
    "Got: {$otherDetail['family_pension']}");
// Total other = 50000 + 285000 = 335000
test('T13c', 'Other income total = 335000', (int) $r['other_income_net'] === 335000,
    "Got: {$r['other_income_net']}");

// ═══════════════════════════════════════════════════
// T14: Standard deduction capped at gross salary
// ═══════════════════════════════════════════════════
section('T14: Std Deduction Cap ≤ Gross Salary');
$r = $calc->compute([
    'salary' => ['salary_income' => ['50000']],
]);
// Gross = 50000, std_ded should be 50000 (not 75000)
test('T14a', 'Std ded capped at 50000', (int) $r['salary_std_deduction'] === 50000,
    "Got: {$r['salary_std_deduction']}");
test('T14b', 'Net salary = 0', (int) $r['salary_net'] === 0,
    "Got: {$r['salary_net']}");

// ═══════════════════════════════════════════════════
// T15: Exact rebate boundary (₹12,00,000 total income)
// ═══════════════════════════════════════════════════
section('T15: Exact ₹12L — Full Rebate Boundary');
// Need net salary = 1200000, so gross = 1275000
$r = $calc->compute([
    'salary' => ['salary_income' => ['1275000']],
]);
// Net: 1275000 - 75000 = 1200000
// Tax: 0-4L=0, 4-8L @5%=20000, 8-12L @10%=40000 = 60000
// Full rebate since exactly 12L
test('T15a', 'Total income = 1200000', (int) $r['total_income'] === 1200000,
    "Got: {$r['total_income']}");
test('T15b', 'Tax = 60000', $r['tax_on_income'] === 60000, "Got: {$r['tax_on_income']}");
test('T15c', 'Rebate = 60000 (full)', $r['rebate'] === 60000, "Got: {$r['rebate']}");
test('T15d', 'Total tax liability = 0', $r['total_tax_liability'] === 0,
    "Got: {$r['total_tax_liability']}");

// ═══════════════════════════════════════════════════
// T16: All slab boundaries — ₹30L
// ═══════════════════════════════════════════════════
section('T16: All Slabs — ₹30L Income');
// Need net = 3000000, gross = 3075000
$r = $calc->compute([
    'salary' => ['salary_income' => ['3075000']],
]);
// Net: 3075000 - 75000 = 3000000
// Slabs: 0-4L=0, 4-8L @5%=20000, 8-12L @10%=40000, 12-16L @15%=60000, 16-20L @20%=80000, 20-24L @25%=100000, 24-30L @30%=180000
// Total = 480000
test('T16a', 'Total income = 3000000', (int) $r['total_income'] === 3000000,
    "Got: {$r['total_income']}");
test('T16b', 'Tax on income = 480000', $r['tax_on_income'] === 480000,
    "Got: {$r['tax_on_income']}");
test('T16c', 'No rebate', $r['rebate'] === 0, "Got: {$r['rebate']}");
// Cess = 480000 * 0.04 = 19200
test('T16d', 'Cess = 19200', $r['cess'] === 19200, "Got: {$r['cess']}");
test('T16e', 'Total = 499200', $r['total_tax_liability'] === 499200, "Got: {$r['total_tax_liability']}");

// ═══════════════════════════════════════════════════
// T17: String inputs with commas
// ═══════════════════════════════════════════════════
section('T17: Input Sanitization (commas, spaces)');
$r = $calc->compute([
    'salary' => ['salary_income' => ['10,00,000']],
]);
test('T17a', 'Handles Indian comma format', (int) $r['salary_gross'] === 1000000,
    "Got: {$r['salary_gross']}");

// ═══════════════════════════════════════════════════
// T18: House property with multiple properties
// ═══════════════════════════════════════════════════
section('T18: Multiple House Properties');
$r = $calc->compute([
    'house_property' => [
        'rent_received' => ['200000', '300000'],
    ],
]);
// HP1: 200000 - 60000(30%) = 140000
// HP2: 300000 - 90000(30%) = 210000
// Total = 350000
test('T18a', 'HP total net = 350000', (int) $r['house_property_net'] === 350000,
    "Got: {$r['house_property_net']}");

// ═══════════════════════════════════════════════════
// T19: Combined realistic scenario
// ═══════════════════════════════════════════════════
section('T19: Realistic Combined — ₹20L Salary + HP + Other - TDS');
$r = $calc->compute([
    'salary' => [
        'salary_income' => ['2000000'],
        'perquisites'   => ['100000'],
        'tds'           => ['250000'],
    ],
    'house_property' => [
        'rent_received' => ['360000'],
    ],
    'other_income' => [
        'interests_has'     => '1',
        'interests_savings' => '10000',
        'interests_fd'      => '40000',
        'interests_refund'  => '0',
        'dividend_has'      => '0',
        'other_has'         => '0',
        'family_has'        => '0',
        'exempt_has'        => '0',
    ],
    'deduction' => [
        'ded_80ccd2_employer' => '100000',
        'ded_80jjaa'          => '0',
    ],
]);

// Salary: 2000000+100000 = 2100000, std_ded=75000, net=2025000
// HP: 360000 * 0.7 = 252000
// Other: 10000+40000 = 50000
// Gross total: 2025000 + 252000 + 50000 = 2327000
// Deductions: 100000
// Total income: 2227000
test('T19a', 'Gross total = 2327000', (int) $r['gross_total_income'] === 2327000,
    "Got: {$r['gross_total_income']}");
test('T19b', 'Total income = 2227000', (int) $r['total_income'] === 2227000,
    "Got: {$r['total_income']}");

// Tax: 0-4L=0, 4-8L=20000, 8-12L=40000, 12-16L=60000, 16-20L=80000, 20-22.27L=56750
// Total = 256750 (let me verify: 20000+40000+60000+80000+56750 = 256750)
// Actually 20-24L @25%, so 20L-22.27L = 2.27L @25% = 56750
test('T19c', 'Tax on income = 256750', $r['tax_on_income'] === 256750,
    "Got: {$r['tax_on_income']}");

// No rebate (>12.75L)
test('T19d', 'No rebate', $r['rebate'] === 0, "Got: {$r['rebate']}");

// Cess: 256750 * 4% = 10270
test('T19e', 'Cess = 10270', $r['cess'] === 10270, "Got: {$r['cess']}");

// Total tax = 256750 + 10270 = 267020
test('T19f', 'Total tax = 267020', $r['total_tax_liability'] === 267020,
    "Got: {$r['total_tax_liability']}");

// TDS paid = 250000
// Net payable = 267020 - 250000 = 17020
test('T19g', 'Net payable = 17020', $r['net_payable'] === 17020,
    "Got: {$r['net_payable']}");

// ═══════════════════════════════════════════════════
// Summary
// ═══════════════════════════════════════════════════
echo "\n\n╔══════════════════════════════════════════╗\n";
echo "║   TAX CALCULATOR TEST RESULTS            ║\n";
echo "╠══════════════════════════════════════════╣\n";
printf("║   Passed: %-5d                          ║\n", $passed);
printf("║   Failed: %-5d                          ║\n", $failed);
printf("║   Total:  %-5d                          ║\n", $passed + $failed);
echo "╚══════════════════════════════════════════╝\n";

exit($failed > 0 ? 1 : 0);
