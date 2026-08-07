<?php
$allData = is_array($allData ?? null) ? $allData : [];
$filing = is_array($filing ?? null) ? $filing : [];
$tax = is_array($tax ?? null) ? $tax : [];

$basic = is_array($allData['basic'] ?? null) ? $allData['basic'] : [];
$financial = is_array($allData['financial'] ?? null) ? $allData['financial'] : [];

$name = trim(implode(' ', array_filter([
    trim((string) ($basic['first_name'] ?? '')),
    trim((string) ($basic['middle_name'] ?? '')),
    trim((string) ($basic['last_name'] ?? '')),
], static fn ($value): bool => $value !== '')));
$name = $name !== '' ? $name : 'Taxpayer';

$pan = (string) ($financial['pan'] ?? '-');
$financialYear = (string) ($financial['financial_year'] ?? ($filing['financial_year'] ?? '-'));
$assessmentYear = (string) ($filing['assessment_year'] ?? '-');
$fmt = static function ($value): string {
    return number_format((int) round((float) ($value ?? 0)));
};
$netPayable = (float) ($tax['net_payable'] ?? 0);
$netLabel = $netPayable < 0 ? 'Refund Due' : ($netPayable > 0 ? 'Tax Payable' : 'Nil');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ITR Computation</title>
    <style>
        @page { margin: 12mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; margin: 0 0 8px; text-align: center; }
        p { margin: 0 0 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 5px 6px; text-align: left; }
        th:last-child, td:last-child { text-align: right; }
    </style>
</head>
<body>
    <h1>ITR Computation Statement</h1>
    <p><strong>Name:</strong> <?= esc($name) ?></p>
    <p><strong>PAN:</strong> <?= esc($pan) ?></p>
    <p><strong>Financial Year:</strong> <?= esc($financialYear) ?></p>
    <p><strong>Assessment Year:</strong> <?= esc($assessmentYear) ?></p>

    <table>
        <thead>
            <tr>
                <th>Particular</th>
                <th>Amount (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Income from Salary</td><td><?= esc($fmt($tax['salary_net'] ?? 0)) ?></td></tr>
            <tr><td>Income from House Property</td><td><?= esc($fmt($tax['house_property_net'] ?? 0)) ?></td></tr>
            <tr><td>Income from Business / Profession</td><td><?= esc($fmt($tax['presumptive_net'] ?? 0)) ?></td></tr>
            <tr><td>Income from Other Sources</td><td><?= esc($fmt($tax['other_income_net'] ?? 0)) ?></td></tr>
            <tr><td>Gross Total Income</td><td><?= esc($fmt($tax['gross_total_income'] ?? 0)) ?></td></tr>
            <tr><td>Total Deductions</td><td><?= esc($fmt($tax['total_deductions'] ?? 0)) ?></td></tr>
            <tr><td>Total Income</td><td><?= esc($fmt($tax['total_income'] ?? 0)) ?></td></tr>
            <tr><td>Tax on Total Income</td><td><?= esc($fmt($tax['tax_on_income'] ?? 0)) ?></td></tr>
            <tr><td>Rebate u/s 87A</td><td><?= esc($fmt($tax['rebate'] ?? 0)) ?></td></tr>
            <tr><td>Total Tax Liability</td><td><?= esc($fmt($tax['total_tax_liability'] ?? 0)) ?></td></tr>
            <tr><td>Taxes Paid</td><td><?= esc($fmt($tax['taxes_paid'] ?? 0)) ?></td></tr>
            <tr><td><?= esc($netLabel) ?></td><td><?= esc($fmt(abs($netPayable))) ?></td></tr>
        </tbody>
    </table>
</body>
</html>