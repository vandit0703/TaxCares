<?php
$allData = is_array($allData ?? null) ? $allData : [];
$filing = is_array($filing ?? null) ? $filing : [];
$tax = is_array($tax ?? null) ? $tax : [];
$financial = $allData['financial'] ?? [];
$basic = $allData['basic'] ?? [];
$address = $allData['address'] ?? [];
$presumptive = $allData['presumptive'] ?? [];
$otherDetail = $tax['other_detail'] ?? [];
$deductionDetail = $tax['deduction_detail'] ?? [];
$taxesPaid = $tax['taxes_paid_detail'] ?? [];

$fullName = trim((string) ($user_name ?? trim(($basic['first_name'] ?? '') . ' ' . ($basic['middle_name'] ?? '') . ' ' . ($basic['last_name'] ?? ''))));
$panValue = (string) ($pan ?? ($financial['pan'] ?? ''));
$financialYear = (string) ($financial['financial_year'] ?? ($filing['financial_year'] ?? ''));
$assessmentYear = (string) ($filing['assessment_year'] ?? '');
$dateOfBirth = (string) ($financial['dob_dmy'] ?? ($financial['dob_iso'] ?? ''));
$addressText = trim(implode(', ', array_filter([
    $address['flat'] ?? '',
    $address['area'] ?? '',
    $address['landmark'] ?? '',
    $address['city'] ?? '',
    $address['state'] ?? '',
    $address['pincode'] ?? '',
    $address['country'] ?? '',
], static fn ($value) => $value !== null && $value !== '')));

$fmt = static function ($value): string {
    $amount = (int) round((float) ($value ?? 0));
    $sign = $amount < 0 ? '- ' : '';
    return $sign . 'Rs. ' . number_format(abs($amount));
};

$exemptTypeMap = [
    'AGRI' => 'Agriculture Income',
    '10(10BC)' => 'Compensation from Central/State Govt. for Disaster',
    '10(10D)' => 'Life Insurance Policy Proceeds',
    '10(11)' => 'Statutory Provident Fund',
    '10(12)' => 'Recognised Provident Fund',
    '10(12C)' => 'Agniveer Corpus Fund Payment',
    '10(13)' => 'Approved Superannuation Fund',
    '10(16)' => 'Education Scholarships',
    '10(17)' => 'MP/MLA/MLC Allowance',
    '10(17A)' => 'Government Award',
    '10(18)' => 'Param Vir Chakra Pension',
    'DMDP' => 'Defense Medical Disability Pension',
    '10(19)' => 'Armed Forces Family Pension (Death in Duty)',
    '10(26)' => 'Section 10(26) Income',
    '10(26AAA)' => 'Section 10(26AAA) Income',
    'OTH' => 'Other',
];

$exemptType = (string) ($otherDetail['exempt_type'] ?? '');
$exemptTypeLabel = $exemptTypeMap[$exemptType] ?? ($exemptType !== '' ? $exemptType : 'Not Reported');

$presumptiveEntries = [];
$natures = $presumptive['business_nature'] ?? [];
if (is_array($natures)) {
    foreach ($natures as $index => $nature) {
        $nature = (string) $nature;
        $section = '44AD';
        $label = $nature;

        if ($nature === '9999') {
            $section = '44AE';
            $label = 'Goods Carriage';
        } elseif (in_array($nature, ['16001','16002','16003','16004','16005','16007','16008','14001','14002','14003','14005','18001','18004','18010','18017'], true)) {
            $section = '44ADA';
        }

        if ($section === '44ADA') {
            $turnover = (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ada_turnover_bank'][$index] ?? 0))
                + (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ada_turnover_cash'][$index] ?? 0));
            $profit = (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ada_total_presumptive'][$index] ?? 0));
        } elseif ($section === '44AE') {
            $turnover = 0.0;
            $profit = 0.0;
            $vehicleIncome = $presumptive['vehicle_income'][$index] ?? [];
            $vehiclePeriod = $presumptive['vehicle_period'][$index] ?? [];
            if (is_array($vehicleIncome)) {
                foreach ($vehicleIncome as $vehicleIndex => $income) {
                    $months = (float) preg_replace('/[^0-9.\-]/', '', (string) ($vehiclePeriod[$vehicleIndex] ?? 0));
                    $profit += ((float) preg_replace('/[^0-9.\-]/', '', (string) $income)) * $months;
                }
            }
        } else {
            $turnover = (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ad_turnover_bank'][$index] ?? 0))
                + (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ad_turnover_cash'][$index] ?? 0));
            $profit = (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ad_income_bank'][$index] ?? 0))
                + (float) preg_replace('/[^0-9.\-]/', '', (string) ($presumptive['ad_income_cash'][$index] ?? 0));
        }

        $presumptiveEntries[] = [
            'section' => $section,
            'label' => $label,
            'turnover' => $turnover,
            'profit' => $profit,
        ];
    }
}

$netPayable = (int) ($tax['net_payable'] ?? 0);
$netLabel = $netPayable < 0 ? 'Refund Due' : ($netPayable > 0 ? 'Net Tax Payable' : 'No Tax Due');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ITR Computation - <?= esc($fullName ?: 'Taxpayer') ?></title>
    <?= view('layout/itr_computation_download_styles') ?>
</head>
<body>
    <div class="title">Statement of Computation of Total Income and Tax Liability</div>

    <table>
        <tr>
            <td><span class="meta-label">Name</span><?= esc($fullName ?: '—') ?></td>
            <td><span class="meta-label">PAN</span><?= esc($panValue ?: '—') ?></td>
        </tr>
        <tr>
            <td><span class="meta-label">Financial Year</span><?= esc($financialYear ?: '—') ?></td>
            <td><span class="meta-label">Assessment Year</span><?= esc($assessmentYear ?: '—') ?></td>
        </tr>
        <tr>
            <td><span class="meta-label">Date of Birth</span><?= esc($dateOfBirth ?: '—') ?></td>
            <td><span class="meta-label">Status</span><?= esc(ucfirst((string) ($filing['status'] ?? 'draft'))) ?></td>
        </tr>
    </table>

    <div class="note"><strong>Address:</strong> <?= esc($addressText ?: '—') ?></div>

    <table>
        <tr class="table-heading">
            <td>Particulars</td>
            <td class="amount">Amount (Rs.)</td>
        </tr>
            <tr><td>Income from Salary / Pension</td><td class="amount"><?= esc($fmt($tax['salary_net'] ?? 0)) ?></td></tr>
            <tr><td>Income from House Property</td><td class="amount"><?= esc($fmt($tax['house_property_net'] ?? 0)) ?></td></tr>
            <tr><td>Income from Business / Profession</td><td class="amount"><?= esc($fmt($tax['presumptive_net'] ?? 0)) ?></td></tr>
            <tr><td>Income from Other Sources</td><td class="amount"><?= esc($fmt($tax['other_income_net'] ?? 0)) ?></td></tr>
            <tr class="section-total"><td>Gross Total Income</td><td class="amount"><?= esc($fmt($tax['gross_total_income'] ?? 0)) ?></td></tr>
            <tr><td>Less: Deductions</td><td class="amount"><?= esc($fmt($tax['total_deductions'] ?? 0)) ?></td></tr>
            <tr class="section-total"><td>Total Income</td><td class="amount"><?= esc($fmt($tax['total_income'] ?? 0)) ?></td></tr>
            <tr><td>Tax on Total Income</td><td class="amount"><?= esc($fmt($tax['tax_on_income'] ?? 0)) ?></td></tr>
            <tr><td>Less: Rebate u/s 87A</td><td class="amount"><?= esc($fmt($tax['rebate'] ?? 0)) ?></td></tr>
            <?php if ((int) ($tax['surcharge'] ?? 0) > 0): ?>
                <tr><td>Surcharge</td><td class="amount"><?= esc($fmt($tax['surcharge'])) ?></td></tr>
            <?php endif; ?>
            <tr><td>Tax Liability (after rebate)</td><td class="amount"><?= esc($fmt($tax['tax_liability'] ?? 0)) ?></td></tr>
            <tr><td>Health &amp; Education Cess</td><td class="amount"><?= esc($fmt($tax['cess'] ?? 0)) ?></td></tr>
            <tr class="section-total"><td>Total Tax Liability</td><td class="amount"><?= esc($fmt($tax['total_tax_liability'] ?? 0)) ?></td></tr>
            <tr><td>Taxes Already Paid</td><td class="amount"><?= esc($fmt($tax['taxes_paid'] ?? 0)) ?></td></tr>
            <tr class="result"><td><?= esc($netLabel) ?></td><td class="amount"><?= esc($fmt($netPayable)) ?></td></tr>
    </table>

    <div class="note">
        <strong>Notes:</strong><br>
        1. This computation is prepared based on the details furnished in the ITR workflow and the new regime tax rules currently configured in the application.<br>
        2. Figures are rounded to the nearest rupee and the total income is rounded down to the nearest ten rupees wherever applicable.<br>
        3. The final tax payable or refundable remains subject to processing by the Income Tax Department.
    </div>

    <div class="footer">Generated on <?= esc(date('d M Y, h:i A')) ?></div>

    <div class="page-break"></div>

    <div class="title">Detailed Schedules and Tax Payment Summary</div>

    <div class="section-title">Salary and House Property</div>
    <table>
        <tr class="table-heading"><td>Particulars</td><td class="amount">Amount (Rs.)</td></tr>
            <tr><td>Gross Salary</td><td class="amount"><?= esc($fmt($tax['salary_gross'] ?? 0)) ?></td></tr>
            <tr><td>Standard Deduction</td><td class="amount"><?= esc($fmt($tax['salary_std_deduction'] ?? 0)) ?></td></tr>
            <tr><td>Net Salary</td><td class="amount"><?= esc($fmt($tax['salary_net'] ?? 0)) ?></td></tr>
            <tr><td>House Property Income</td><td class="amount"><?= esc($fmt($tax['house_property_net'] ?? 0)) ?></td></tr>
    </table>

    <div class="section-title">Other Income, Exempt Income and Deductions</div>
    <table>
        <tr class="table-heading"><td>Particulars</td><td class="amount">Amount (Rs.)</td></tr>
            <tr><td>Interest Income</td><td class="amount"><?= esc($fmt($otherDetail['interest'] ?? 0)) ?></td></tr>
            <tr><td>Dividend Income</td><td class="amount"><?= esc($fmt($otherDetail['dividend'] ?? 0)) ?></td></tr>
            <tr><td>Other Income</td><td class="amount"><?= esc($fmt($otherDetail['other'] ?? 0)) ?></td></tr>
            <tr><td>Family Pension</td><td class="amount"><?= esc($fmt($otherDetail['family_pension'] ?? 0)) ?></td></tr>
            <tr><td>Exempt Income Type</td><td><?= esc($exemptTypeLabel) ?></td></tr>
            <tr><td>Exempt Income Amount</td><td class="amount"><?= esc($fmt($otherDetail['exempt_income'] ?? 0)) ?></td></tr>
            <tr><td>80CCD(2) Employer Contribution</td><td class="amount"><?= esc($fmt($deductionDetail['ded_80ccd2_employer'] ?? 0)) ?></td></tr>
            <tr><td>80JJAA</td><td class="amount"><?= esc($fmt($deductionDetail['ded_80jjaa'] ?? 0)) ?></td></tr>
            <tr class="section-total"><td>Total Deductions</td><td class="amount"><?= esc($fmt($tax['total_deductions'] ?? 0)) ?></td></tr>
    </table>

    <div class="section-title">Business / Profession Schedule</div>
    <table>
        <tr class="column-heading">
            <td>Nature</td>
            <td class="amount">Turnover / Receipts</td>
            <td class="amount">Declared Profit</td>
        </tr>
            <?php if ($presumptiveEntries === []): ?>
                <tr><td colspan="3">No presumptive business details available.</td></tr>
            <?php else: ?>
                <?php foreach ($presumptiveEntries as $entry): ?>
                    <tr>
                        <td><?= esc($entry['section'] . ' - ' . $entry['label']) ?></td>
                        <td class="amount"><?= esc($fmt($entry['turnover'])) ?></td>
                        <td class="amount"><?= esc($fmt($entry['profit'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="section-total"><td>Total Presumptive Income</td><td class="amount"></td><td class="amount"><?= esc($fmt($tax['presumptive_net'] ?? 0)) ?></td></tr>
            <?php endif; ?>
    </table>

    <div class="section-title">Presumptive Financial Particulars</div>
    <table>
        <tr class="table-heading"><td>Particulars</td><td class="amount">Amount (Rs.)</td></tr>
            <tr><td>Balance with Banks</td><td class="amount"><?= esc($fmt($presumptive['fin_bank_balance'] ?? 0)) ?></td></tr>
            <tr><td>Cash Balance</td><td class="amount"><?= esc($fmt($presumptive['fin_cash_balance'] ?? 0)) ?></td></tr>
            <tr><td>Sundry Debtors</td><td class="amount"><?= esc($fmt($presumptive['fin_sundry_debtors'] ?? 0)) ?></td></tr>
            <tr><td>Sundry Creditors</td><td class="amount"><?= esc($fmt($presumptive['fin_sundry_creditors'] ?? 0)) ?></td></tr>
    </table>

    <div class="section-title">Taxes Paid Summary</div>
    <table>
        <tr class="table-heading"><td>Particulars</td><td class="amount">Amount (Rs.)</td></tr>
            <tr><td>TDS from Salary</td><td class="amount"><?= esc($fmt($taxesPaid['tds_salary'] ?? 0)) ?></td></tr>
            <tr><td>Advance Tax</td><td class="amount"><?= esc($fmt($taxesPaid['advance_tax'] ?? 0)) ?></td></tr>
            <tr><td>Tax on Updated Return u/s 140B</td><td class="amount"><?= esc($fmt($taxesPaid['sec140b'] ?? 0)) ?></td></tr>
            <tr><td>TDS on Other Income</td><td class="amount"><?= esc($fmt($taxesPaid['tds_other'] ?? 0)) ?></td></tr>
            <tr><td>TDS on Rental Income</td><td class="amount"><?= esc($fmt($taxesPaid['tds_rental'] ?? 0)) ?></td></tr>
            <tr><td>TCS</td><td class="amount"><?= esc($fmt($taxesPaid['tcs'] ?? 0)) ?></td></tr>
            <tr class="section-total"><td>Total Taxes Paid</td><td class="amount"><?= esc($fmt($tax['taxes_paid'] ?? 0)) ?></td></tr>
    </table>

    <div class="footer">1TaxCares Computation Statement</div>
</body>
</html>