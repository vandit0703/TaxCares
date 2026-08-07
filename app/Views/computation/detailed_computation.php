<?php
helper('computation');

$headerData = is_array($headerData ?? null) ? $headerData : [];
$salaryData = is_array($salaryData ?? null) ? $salaryData : [];
$housePropertyData = is_array($housePropertyData ?? null) ? $housePropertyData : [];
$businessData = is_array($businessData ?? null) ? $businessData : [];
$otherIncomeData = is_array($otherIncomeData ?? null) ? $otherIncomeData : [];
$deductionData = is_array($deductionData ?? null) ? $deductionData : [];
$totalIncomeData = is_array($totalIncomeData ?? null) ? $totalIncomeData : [];
$taxData = is_array($taxData ?? null) ? $taxData : [];
$taxesPaidData = is_array($taxesPaidData ?? null) ? $taxesPaidData : [];
$finalTaxData = is_array($finalTaxData ?? null) ? $finalTaxData : [];
$tdsDetailRows = is_array($tdsDetailRows ?? null) ? $tdsDetailRows : [];
$bankDetailRows = is_array($bankDetailRows ?? null) ? $bankDetailRows : [];
$advanceTaxRows = is_array($advanceTaxRows ?? null) ? $advanceTaxRows : [];
$isDownload = (bool) ($isDownload ?? false);

$deductionRows = is_array($deductionData['line_items'] ?? null) ? $deductionData['line_items'] : [];
$finalLabel = (string) ($finalTaxData['label'] ?? 'Nil');
$finalAmount = (int) round((float) ($finalTaxData['amount'] ?? abs((float) ($finalTaxData['balance'] ?? 0))));

$sectionRows = [
    'salary' => [
        ['label' => 'Salary', 'amount' => $salaryData['gross'] ?? 0, 'force' => true],
        ['label' => 'Less: Standard Deduction', 'amount' => $salaryData['standard_deduction'] ?? 0, 'indent' => true, 'force' => true],
        ['label' => 'Net Salary', 'amount' => $salaryData['net'] ?? 0, 'total' => true],
    ],
    'house' => [
        ['label' => 'Rent Received', 'amount' => $housePropertyData['rent'] ?? 0, 'force' => true],
        ['label' => 'Annual Value', 'amount' => $housePropertyData['annual_value'] ?? 0, 'force' => true],
        ['label' => 'Less: Deduction u/s 24', 'amount' => $housePropertyData['deduction'] ?? 0, 'indent' => true, 'force' => true],
        ['label' => 'Net Income from House Property', 'amount' => $housePropertyData['net'] ?? 0, 'total' => true],
    ],
    'business' => [
        ['label' => 'Gross Receipts / Turnover', 'amount' => $businessData['turnover'] ?? 0, 'force' => true],
        ['label' => 'Presumptive Percentage', 'text' => $businessData['percentage'] ?? '—', 'indent' => true, 'force' => true],
        ['label' => 'Declared Profit', 'amount' => $businessData['profit'] ?? 0, 'total' => true],
    ],
    'other' => [
        ['label' => 'Interest on Savings Account', 'amount' => $otherIncomeData['interest_savings'] ?? 0],
        ['label' => 'Interest on Fixed Deposits', 'amount' => $otherIncomeData['interest_fd'] ?? 0],
        ['label' => 'Interest on Income Tax Refund', 'amount' => $otherIncomeData['interest_refund'] ?? 0],
        ['label' => 'Dividend Income', 'amount' => $otherIncomeData['dividend'] ?? 0],
        ['label' => 'Family Pension', 'amount' => $otherIncomeData['family_pension'] ?? 0],
        ['label' => 'Other Income', 'amount' => $otherIncomeData['other'] ?? 0],
        ['label' => 'Net Income from Other Sources', 'amount' => $otherIncomeData['net'] ?? 0, 'total' => true],
    ],
    'gross' => [
        ['label' => 'Gross Total Income', 'amount' => $totalIncomeData['gross_total_income'] ?? 0, 'total' => true],
    ],
    'total' => [
        ['label' => 'Total Income Before Rounding', 'amount' => $totalIncomeData['total_income'] ?? 0],
        ['label' => 'Rounded Total Income', 'amount' => $totalIncomeData['rounded_total_income'] ?? 0, 'total' => true],
    ],
    'tax' => [
        ['label' => 'Tax as per Slab', 'amount' => $taxData['tax_as_per_slab'] ?? 0],
        ['label' => 'Less: Rebate u/s 87A', 'amount' => $taxData['rebate_87a'] ?? 0, 'indent' => true],
        ['label' => 'Tax after Rebate', 'amount' => $taxData['tax_after_rebate'] ?? 0],
        ['label' => 'Surcharge', 'amount' => $taxData['surcharge'] ?? 0],
        ['label' => 'Health and Education Cess', 'amount' => $taxData['cess'] ?? 0],
        ['label' => 'Total Tax Liability', 'amount' => $taxData['total_tax'] ?? 0, 'total' => true],
    ],
    'paid' => [
        ['label' => 'TDS', 'amount' => $taxesPaidData['tds'] ?? 0],
        ['label' => 'Advance Tax', 'amount' => $taxesPaidData['advance_tax'] ?? 0],
        ['label' => 'Self Assessment Tax', 'amount' => $taxesPaidData['self_assessment_tax'] ?? 0],
        ['label' => 'Tax on Updated Return u/s 140B', 'amount' => $taxesPaidData['updated_return_tax'] ?? 0],
        ['label' => 'Total Taxes Paid', 'amount' => $taxesPaidData['total'] ?? 0, 'total' => true],
    ],
];

$renderRows = static function (array $rows): string {
    ob_start();
    foreach ($rows as $row) {
        $amount = $row['amount'] ?? null;
        $text = (string) ($row['text'] ?? '');
        $hasAmount = $amount !== null;
        $hasText = $text !== '';
        if ($hasAmount && (float) $amount === 0.0 && !($row['force'] ?? false) && !($row['total'] ?? false)) {
            continue;
        }
        ?>
        <tr class="<?= !empty($row['total']) ? 'is-total' : '' ?>">
            <td class="<?= !empty($row['indent']) ? 'indent' : '' ?>"><?= esc((string) ($row['label'] ?? '')) ?></td>
            <td class="amount"><?= $hasText ? esc($text) : esc(formatCurrency($amount ?? 0)) ?></td>
        </tr>
        <?php
    }
    return (string) ob_get_clean();
};
?>
<style>
    @page { margin: 14mm 10mm; }
    .ca-shell {
        color: #111;
        font-family: 'Times New Roman', Georgia, serif;
        font-size: 12px;
    }
    .ca-page {
        background: #fff;
        box-shadow: <?= $isDownload ? 'none' : '0 10px 24px rgba(0,0,0,.08)' ?>;
        margin: 0 auto 1.5rem;
        max-width: 920px;
        padding: 26px 30px;
    }
    .ca-title {
        border-bottom: 2px solid #000;
        font-size: 18px;
        font-weight: 700;
        letter-spacing: .04em;
        margin-bottom: 16px;
        padding-bottom: 8px;
        text-align: center;
        text-transform: uppercase;
    }
    .header-table,
    .statement-table,
    .detail-table {
        border-collapse: collapse;
        width: 100%;
    }
    .header-table {
        margin-bottom: 20px;
    }
    .header-table td {
        border: 1px solid #000;
        padding: 6px 8px;
        vertical-align: top;
        width: 50%;
    }
    .header-table .wide {
        width: 100%;
    }
    .header-label {
        display: block;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .05em;
        margin-bottom: 2px;
        text-transform: uppercase;
    }
    .report-section {
        margin-bottom: 18px;
        page-break-inside: avoid;
    }
    .section-title {
        font-size: 13px;
        font-weight: 700;
        margin: 0 0 7px;
        text-transform: uppercase;
    }
    .statement-table td {
        border-bottom: 1px solid #000;
        padding: 6px 4px;
        vertical-align: top;
    }
    .statement-table .amount,
    .detail-table .amount {
        text-align: right;
        white-space: nowrap;
        width: 185px;
    }
    .statement-table .indent {
        padding-left: 24px;
    }
    .statement-table .is-total td {
        border-top: 1px solid #000;
        font-weight: 700;
    }
    .detail-table {
        margin-top: 8px;
    }
    .detail-table th,
    .detail-table td {
        border: 1px solid #000;
        padding: 6px 8px;
        vertical-align: top;
    }
    .detail-table th {
        background: #efefef;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
    }
    .note {
        border-top: 1px solid #000;
        font-size: 11px;
        line-height: 1.45;
        margin-top: 22px;
        padding-top: 10px;
    }
</style>

<div class="ca-shell">
    <div class="ca-page">
        <div class="ca-title">Detailed Computation of Total Income and Tax Liability</div>

        <table class="header-table">
            <tbody>
                <tr>
                    <td>
                        <span class="header-label">Name of Assessee</span>
                        <?= esc($headerData['name'] ?: '—') ?>
                    </td>
                    <td>
                        <span class="header-label">PAN</span>
                        <?= esc($headerData['pan'] ?: '—') ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <span class="header-label">Assessment Year</span>
                        <?= esc($headerData['assessment_year'] ?: '—') ?>
                    </td>
                    <td>
                        <span class="header-label">Financial Year</span>
                        <?= esc($headerData['financial_year'] ?: '—') ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <span class="header-label">Status</span>
                        <?= esc($headerData['status'] ?: '—') ?>
                    </td>
                    <td>
                        <span class="header-label">Date of Birth</span>
                        <?= esc($headerData['date_of_birth'] ?: '—') ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <span class="header-label">Filing Status</span>
                        <?= esc($headerData['filing_status'] ?: '—') ?>
                    </td>
                    <td>
                        <span class="header-label">Aadhaar</span>
                        <?= esc($headerData['aadhaar'] ?: '—') ?>
                    </td>
                </tr>
                <tr>
                    <td class="wide" colspan="2">
                        <span class="header-label">Address</span>
                        <?= esc($headerData['address'] ?: '—') ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <section class="report-section">
            <div class="section-title">Income from Salary</div>
            <table class="statement-table"><tbody><?= $renderRows($sectionRows['salary']) ?></tbody></table>
        </section>

        <section class="report-section">
            <div class="section-title">Income from House Property</div>
            <table class="statement-table"><tbody><?= $renderRows($sectionRows['house']) ?></tbody></table>
        </section>

        <section class="report-section">
            <div class="section-title">Income from Business or Profession</div>
            <table class="statement-table"><tbody><?= $renderRows($sectionRows['business']) ?></tbody></table>
        </section>

        <section class="report-section">
            <div class="section-title">Income from Other Sources</div>
            <table class="statement-table"><tbody><?= $renderRows($sectionRows['other']) ?></tbody></table>
        </section>

        <section class="report-section">
            <div class="section-title">Gross Total Income</div>
            <table class="statement-table"><tbody><?= $renderRows($sectionRows['gross']) ?></tbody></table>
        </section>

        <section class="report-section">
            <div class="section-title">Deductions under Chapter VI-A</div>
            <table class="statement-table">
                <tbody>
                    <?= $renderRows($deductionRows) ?>
                    <tr class="is-total"><td>Total Deductions</td><td class="amount"><?= esc(formatCurrency($deductionData['total'] ?? 0)) ?></td></tr>
                </tbody>
            </table>
        </section>

        <section class="report-section">
            <div class="section-title">Total Income</div>
            <table class="statement-table"><tbody><?= $renderRows($sectionRows['total']) ?></tbody></table>
        </section>

        <section class="report-section">
            <div class="section-title">Tax Calculation</div>
            <table class="statement-table"><tbody><?= $renderRows($sectionRows['tax']) ?></tbody></table>
        </section>

        <section class="report-section">
            <div class="section-title">Taxes Paid</div>
            <table class="statement-table"><tbody><?= $renderRows($sectionRows['paid']) ?></tbody></table>
        </section>

        <section class="report-section">
            <div class="section-title">Final Tax Payable or Refund</div>
            <table class="statement-table">
                <tbody>
                    <tr class="is-total"><td><?= esc($finalLabel) ?></td><td class="amount"><?= esc(formatCurrency($finalAmount)) ?></td></tr>
                </tbody>
            </table>
        </section>

        <?php if ($tdsDetailRows !== []): ?>
            <section class="report-section">
                <div class="section-title">TDS Details</div>
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th>Nature</th>
                            <th>Deductor</th>
                            <th>Reference</th>
                            <th class="amount">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tdsDetailRows as $row): ?>
                            <tr>
                                <td><?= esc($row['section'] ?? '') ?></td>
                                <td><?= esc($row['deductor'] ?? '—') ?></td>
                                <td><?= esc($row['reference'] ?? '—') ?></td>
                                <td class="amount"><?= esc(formatCurrency($row['amount'] ?? 0)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        <?php endif; ?>

        <?php if ($bankDetailRows !== []): ?>
            <section class="report-section">
                <div class="section-title">Bank Details</div>
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th>Bank Name</th>
                            <th>Account Number</th>
                            <th>IFSC</th>
                            <th>Account Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bankDetailRows as $row): ?>
                            <tr>
                                <td><?= esc($row['bank_name'] ?: '—') ?></td>
                                <td><?= esc($row['account_number'] ?: '—') ?></td>
                                <td><?= esc($row['ifsc'] ?: '—') ?></td>
                                <td><?= esc($row['account_type'] ?: '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        <?php endif; ?>

        <?php if ($advanceTaxRows !== []): ?>
            <section class="report-section">
                <div class="section-title">Advance Tax Challan Details</div>
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th>Nature</th>
                            <th>BSR Code</th>
                            <th>Date</th>
                            <th>Challan No.</th>
                            <th class="amount">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($advanceTaxRows as $row): ?>
                            <tr>
                                <td><?= esc($row['nature'] ?? '') ?></td>
                                <td><?= esc($row['bsr_code'] ?: '—') ?></td>
                                <td><?= esc($row['date'] ?: '—') ?></td>
                                <td><?= esc($row['challan_no'] ?: '—') ?></td>
                                <td class="amount"><?= esc(formatCurrency($row['amount'] ?? 0)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        <?php endif; ?>

        <div class="note">
            <strong>Notes:</strong><br>
            1. This computation is generated dynamically from the filing data captured in the ITR workflow.<br>
            2. Total income is rounded down to the nearest Rs. 10 as per the configured computation rules.<br>
            3. Business and tax computations remain unchanged; only report structure and presentation have been refined.
        </div>
    </div>
</div>