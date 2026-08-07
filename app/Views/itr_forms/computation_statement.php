<?php
helper('computation');

$allData = is_array($allData ?? null) ? $allData : [];
$filing = is_array($filing ?? null) ? $filing : [];
$tax = is_array($tax ?? null) ? $tax : [];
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

$basic = is_array($allData['basic'] ?? null) ? $allData['basic'] : [];
$financial = is_array($allData['financial'] ?? null) ? $allData['financial'] : [];
$address = is_array($allData['address'] ?? null) ? $allData['address'] : [];
$salary = is_array($allData['salary'] ?? null) ? $allData['salary'] : [];
$presumptive = is_array($allData['presumptive'] ?? null) ? $allData['presumptive'] : [];

$fullName = trim((string) ($user_name ?? trim(($basic['first_name'] ?? '') . ' ' . ($basic['middle_name'] ?? '') . ' ' . ($basic['last_name'] ?? ''))));
$name = $headerData['name'] ?? ($fullName !== '' ? $fullName : '-');
$pan = $headerData['pan'] ?? ($financial['pan'] ?? '-');
$assessmentYear = $headerData['assessment_year'] ?? ($filing['assessment_year'] ?? '-');
$status = $headerData['status'] ?? 'Individual';
$dateOfBirth = $headerData['date_of_birth'] ?? ($financial['dob_dmy'] ?? ($financial['dob_iso'] ?? '-'));
$filingStatus = $headerData['filing_status'] ?? ucfirst((string) ($filing['status'] ?? 'draft'));
$aadhaar = $headerData['aadhaar'] ?? '';
$addressText = $headerData['address'] ?? trim(implode(', ', array_filter([
    $address['flat'] ?? '',
    $address['area'] ?? '',
    $address['landmark'] ?? '',
    $address['city'] ?? '',
    $address['state'] ?? '',
    $address['pincode'] ?? '',
    $address['country'] ?? '',
], static fn ($value) => $value !== null && $value !== '')));

$yearEnded = '-';
if (preg_match('/^(\d{4})-(\d{4})$/', (string) $assessmentYear, $matches)) {
    $yearEnded = '31.3.' . $matches[2];
}

$fatherName = trim((string) ($basic['father_name'] ?? '-')) ?: '-';
$gender = ucfirst((string) ($basic['gender'] ?? '-'));
$mobile = trim((string) ($basic['mobile'] ?? '-')) ?: '-';
$email = trim((string) ($basic['email'] ?? '-')) ?: '-';
$residentialStatus = 'Resident';
$businessNature = $presumptive['business_nature'] ?? [];
if (is_array($businessNature)) {
    $businessNature = implode(', ', array_filter(array_map('strval', $businessNature), static fn ($value) => trim($value) !== ''));
}
$businessNature = trim((string) $businessNature) ?: 'NA';

$sharedBusinessName = $presumptive['shared_business_name'] ?? [];
if (is_array($sharedBusinessName)) {
    $sharedBusinessName = implode(', ', array_filter(array_map('strval', $sharedBusinessName), static fn ($value) => trim($value) !== ''));
}
$sharedBusinessName = trim((string) $sharedBusinessName) ?: 'NA';

$employerNames = $salary['employer_name'] ?? [];
if (!is_array($employerNames)) {
    $employerNames = [$employerNames];
}
$employerTans = $salary['tan'] ?? [];
if (!is_array($employerTans)) {
    $employerTans = [$employerTans];
}
$employerName = trim((string) ($employerNames[0] ?? '')) ?: '-';
$employerTan = trim((string) ($employerTans[0] ?? '')) ?: '-';

$bankRow = $bankDetailRows[0] ?? [];
$bankName = trim((string) ($bankRow['bank_name'] ?? '-')) ?: '-';
$bankAccount = trim((string) ($bankRow['account_number'] ?? '-')) ?: '-';
$bankIfsc = trim((string) ($bankRow['ifsc'] ?? '-')) ?: '-';
$bankType = trim((string) ($bankRow['account_type'] ?? '-')) ?: '-';
$bankSummary = trim($bankName . ', A/C No: ' . $bankAccount . ', Type: ' . $bankType . ', IFSC: ' . $bankIfsc, ' ,');
$bankSummary = $bankSummary !== '' ? $bankSummary : '-';

$fmtPlain = static function ($value): string {
    return number_format((int) round((float) ($value ?? 0)));
};

$summaryTopLine = 'NAME OF ASSESSEE : ' . $name . '    A.Y. ' . $assessmentYear . '    PAN : ' . $pan;

$deductionLines = is_array($deductionData['line_items'] ?? null) ? $deductionData['line_items'] : [];
$contactLine = $mobile;
if ($email !== '-') {
    $contactLine .= ' | Email: ' . $email;
}

$assesseeRows = [
    ['Name of Assessee', $name, 'PAN', $pan],
    ["Father's Name", $fatherName, 'Date of Birth', $dateOfBirth],
    ['Assessment Year', $assessmentYear, 'Status', $status],
    ['Residential Status', $residentialStatus, 'Filing Status', $filingStatus],
    ['Nature of Business', $businessNature, 'Aadhaar No.', $aadhaar !== '' ? $aadhaar : '-'],
    ['Primary Bank', $bankSummary, 'Contact Details', $contactLine],
    ['Address', $addressText !== '' ? $addressText : '-', 'Year Ended', $yearEnded],
];

$deductionDisplayRows = [];
if ($deductionLines !== []) {
    foreach ($deductionLines as $line) {
        $amount = (float) ($line['amount'] ?? 0);
        if ($amount === 0.0) {
            continue;
        }

        $deductionDisplayRows[] = [
            'label' => trim((string) ($line['label'] ?? '')) !== '' ? trim((string) ($line['label'] ?? '')) : 'Other deduction',
            'amount' => $amount,
            'force' => true,
        ];
    }
}

if ($deductionDisplayRows === []) {
    $deductionDisplayRows[] = ['label' => 'No deduction claimed under Chapter VI-A', 'text' => '-', 'force' => true];
}

$computationSections = [
    [
        'title' => 'Income From Salary',
        'reference' => 'Chapter IV-A',
        'notes' => array_filter([
            $employerName !== '-' ? 'Employer: ' . $employerName : '',
            $employerTan !== '-' ? 'Employer TAN: ' . $employerTan : '',
        ], static fn ($value) => trim((string) $value) !== ''),
        'rows' => [
            ['label' => 'Salary / Pension', 'amount' => $salaryData['gross'] ?? 0, 'force' => true],
            ['label' => 'Less: Standard deduction u/s 16(ia)', 'amount' => $salaryData['standard_deduction'] ?? 0, 'indent' => true, 'force' => true],
            ['label' => 'Income chargeable under the head "Salaries"', 'amount' => $salaryData['net'] ?? 0, 'total' => true],
        ],
    ],
    [
        'title' => 'Income From House Property',
        'reference' => 'Chapter IV-C',
        'notes' => array_filter([
            $addressText !== '' ? 'Property details as captured in filing workflow: ' . $addressText : '',
        ], static fn ($value) => trim((string) $value) !== ''),
        'rows' => [
            ['label' => 'Rent receivable / annual letting value', 'amount' => $housePropertyData['rent'] ?? 0, 'force' => true],
            ['label' => 'Annual value u/s 23', 'amount' => $housePropertyData['annual_value'] ?? 0, 'force' => true],
            ['label' => 'Less: Deduction u/s 24(a)', 'amount' => $housePropertyData['deduction'] ?? 0, 'indent' => true, 'force' => true],
            ['label' => 'Income chargeable under the head "House Property"', 'amount' => $housePropertyData['net'] ?? 0, 'total' => true],
        ],
    ],
    [
        'title' => 'Profits and Gains of Business or Profession',
        'reference' => 'Chapter IV-D',
        'notes' => array_filter([
            $sharedBusinessName !== 'NA' ? 'Business name: ' . $sharedBusinessName : '',
            $businessNature !== 'NA' ? 'Business nature: ' . $businessNature : '',
        ], static fn ($value) => trim((string) $value) !== ''),
        'rows' => [
            ['label' => 'Gross receipts / turnover', 'amount' => $businessData['turnover'] ?? 0, 'force' => true],
            ['label' => 'Presumptive rate', 'text' => trim((string) ($businessData['percentage'] ?? '')) !== '' ? trim((string) ($businessData['percentage'] ?? '')) : 'NA', 'indent' => true, 'force' => true],
            ['label' => 'Declared presumptive profit', 'amount' => $businessData['profit'] ?? 0, 'total' => true],
        ],
    ],
    [
        'title' => 'Income From Other Sources',
        'reference' => 'Chapter IV-F',
        'notes' => [],
        'rows' => [
            ['label' => 'Interest from savings bank account', 'amount' => $otherIncomeData['interest_savings'] ?? 0],
            ['label' => 'Interest on fixed deposits', 'amount' => $otherIncomeData['interest_fd'] ?? 0],
            ['label' => 'Interest on income tax refund', 'amount' => $otherIncomeData['interest_refund'] ?? 0],
            ['label' => 'Dividend income', 'amount' => $otherIncomeData['dividend'] ?? 0],
            ['label' => 'Family pension', 'amount' => $otherIncomeData['family_pension'] ?? 0],
            ['label' => 'Other income', 'amount' => $otherIncomeData['other'] ?? 0],
            ['label' => 'Income chargeable under the head "Other Sources"', 'amount' => $otherIncomeData['net'] ?? 0, 'total' => true],
        ],
    ],
    [
        'title' => 'Deductions Under Chapter VI-A',
        'reference' => 'Eligible deductions claimed',
        'notes' => [],
        'rows' => array_merge($deductionDisplayRows, [['label' => 'Total Deductions', 'amount' => $deductionData['total'] ?? 0, 'total' => true]]),
    ],
    [
        'title' => 'Tax Computation and Settlement',
        'reference' => 'Summary of total income, tax liability and taxes paid',
        'notes' => [],
        'rows' => [
            ['label' => 'Gross Total Income', 'amount' => $totalIncomeData['gross_total_income'] ?? 0, 'total' => true],
            ['label' => 'Less: Deductions under Chapter VI-A', 'amount' => $deductionData['total'] ?? 0, 'force' => true],
            ['label' => 'Total Income (rounded)', 'amount' => $totalIncomeData['rounded_total_income'] ?? 0, 'total' => true],
            ['label' => 'Tax as per slab / applicable rate', 'amount' => $taxData['tax_as_per_slab'] ?? 0, 'force' => true],
            ['label' => 'Less: Rebate u/s 87A', 'amount' => $taxData['rebate_87a'] ?? 0, 'indent' => true, 'force' => true],
            ['label' => 'Tax after rebate', 'amount' => $taxData['tax_after_rebate'] ?? 0, 'force' => true],
            ['label' => 'Surcharge', 'amount' => $taxData['surcharge'] ?? 0, 'force' => true],
            ['label' => 'Health and Education Cess @ 4%', 'amount' => $taxData['cess'] ?? 0, 'force' => true],
            ['label' => 'Total Tax Liability', 'amount' => $taxData['total_tax'] ?? 0, 'total' => true],
            ['label' => 'TDS / TCS credit', 'amount' => $taxesPaidData['tds'] ?? 0, 'force' => true],
            ['label' => 'Advance tax', 'amount' => $taxesPaidData['advance_tax'] ?? 0, 'force' => true],
            ['label' => 'Self-assessment tax', 'amount' => $taxesPaidData['self_assessment_tax'] ?? 0, 'force' => true],
            ['label' => 'Tax on updated return u/s 140B', 'amount' => $taxesPaidData['updated_return_tax'] ?? 0, 'force' => true],
            ['label' => 'Net ' . ((float) ($finalTaxData['balance'] ?? 0) < 0 ? 'Refund Due' : 'Tax Payable'), 'amount' => abs((float) ($finalTaxData['balance'] ?? 0)), 'highlight' => true],
        ],
    ],
];

$headWiseRows = [];
if (($salaryData['net'] ?? 0) > 0) {
    $headWiseRows[] = ['Salary', '192', $fmtPlain($salaryData['gross'] ?? 0), $fmtPlain($salaryData['net'] ?? 0), $employerName, $fmtPlain($taxesPaidData['tds'] ?? 0)];
}
if (($housePropertyData['net'] ?? 0) !== 0.0) {
    $headWiseRows[] = ['House Property', '-', $fmtPlain($housePropertyData['annual_value'] ?? 0), $fmtPlain($housePropertyData['net'] ?? 0), 'House Property', '0'];
}
if (($businessData['profit'] ?? 0) > 0) {
    $headWiseRows[] = ['Business / Profession', '44AD', $fmtPlain($businessData['turnover'] ?? 0), $fmtPlain($businessData['profit'] ?? 0), $sharedBusinessName !== 'NA' ? $sharedBusinessName : $businessNature, $fmtPlain($taxesPaidData['tds'] ?? 0)];
}
if (($otherIncomeData['net'] ?? 0) > 0) {
    $headWiseRows[] = ['Other Sources', '-', $fmtPlain($otherIncomeData['net'] ?? 0), $fmtPlain($otherIncomeData['net'] ?? 0), 'Interest / Other Sources', '0'];
}
$headWiseRows[] = ['Total', '', $fmtPlain($totalIncomeData['gross_total_income'] ?? 0), $fmtPlain($totalIncomeData['gross_total_income'] ?? 0), '', $fmtPlain($taxesPaidData['tds'] ?? 0)];

$liabilityRows = [
    ['1.', 'Partner / Member capital', '0'],
    ['2.', 'Secured loans', '0'],
    ['3.', 'Unsecured loans', '0'],
    ['4.', 'Advances', '0'],
    ['5.', 'Sundry creditors', $fmtPlain($presumptive['fin_sundry_creditors'] ?? 0)],
    ['6.', 'Other liabilities', '0'],
    ['', 'Total', $fmtPlain($presumptive['fin_sundry_creditors'] ?? 0)],
];

$assetRows = [
    ['1.', 'Fixed assets', '0'],
    ['2.', 'Inventories', '0'],
    ['3.', 'Sundry debtors', $fmtPlain($presumptive['fin_sundry_debtors'] ?? 0)],
    ['4.', 'Balance with banks', $fmtPlain($presumptive['fin_bank_balance'] ?? 0)],
    ['5.', 'Cash in hand', $fmtPlain($presumptive['fin_cash_balance'] ?? 0)],
    ['6.', 'Loans and advances', '0'],
    ['7.', 'Other assets', '0'],
    ['', 'Total', $fmtPlain(($presumptive['fin_sundry_debtors'] ?? 0) + ($presumptive['fin_bank_balance'] ?? 0) + ($presumptive['fin_cash_balance'] ?? 0))],
];

$tdsSummaryRows = [];
if ($tdsDetailRows === []) {
    $tdsSummaryRows[] = ['TDS / TCS as per available data', '0'];
} else {
    foreach ($tdsDetailRows as $row) {
        $tdsSummaryRows[] = [trim((string) ($row['section'] ?? 'TDS')) !== '' ? (string) ($row['section'] ?? 'TDS') : 'TDS', $fmtPlain($row['amount'] ?? 0)];
    }
}

$advanceRows = [];
$advanceTotal = 0;
if ($advanceTaxRows === []) {
    $advanceRows[] = ['1', '-', '-', '-', '-', '0'];
} else {
    foreach ($advanceTaxRows as $index => $row) {
        $amount = (float) ($row['amount'] ?? 0);
        $advanceTotal += $amount;
        $advanceRows[] = [
            (string) ($index + 1),
            (string) ($row['nature'] ?? '-'),
            (string) ($row['bsr_code'] ?? '-'),
            (string) ($row['date'] ?? '-'),
            (string) ($row['challan_no'] ?? '-'),
            $fmtPlain($amount),
        ];
    }
    $advanceRows[] = ['', '', '', '', 'Total', $fmtPlain($advanceTotal)];
}

$bankRows = [];
if ($bankDetailRows === []) {
    $bankRows[] = ['1', '-', '-', '-', '-', '-', 'No', 'No'];
} else {
    foreach ($bankDetailRows as $index => $row) {
        $bankRows[] = [
            (string) ($index + 1),
            (string) ($row['bank_name'] ?? '-'),
            $addressText !== '' ? $addressText : '-',
            (string) ($row['account_number'] ?? '-'),
            (string) ($row['ifsc'] ?? '-'),
            (string) ($row['account_type'] ?? '-'),
            'No',
            'No',
        ];
    }
}

$tdsRows = [];
$claimedTotal = 0;
if ($tdsDetailRows === []) {
    $tdsRows[] = ['1', '-', '-', '0', '0', '0'];
} else {
    foreach ($tdsDetailRows as $index => $row) {
        $amount = (float) ($row['amount'] ?? 0);
        $claimedTotal += $amount;
        $tdsRows[] = [
            (string) ($index + 1),
            (string) ($row['deductor'] ?? '-'),
            (string) ($row['reference'] ?? '-'),
            $fmtPlain($amount),
            $fmtPlain($amount),
            $fmtPlain($amount),
        ];
    }
    $tdsRows[] = ['', 'Total', '', $fmtPlain($claimedTotal), $fmtPlain($claimedTotal), $fmtPlain($claimedTotal)];
}

$renderMoney = static function ($value): string {
    return esc(number_format((int) round((float) ($value ?? 0))));
};

$renderStatementSection = static function (array $section) use ($renderMoney): string {
    ob_start();
    ?>
    <section class="avoid-break">
        <div class="section-heading"><?= esc((string) ($section['title'] ?? '')) ?></div>
        <?php if (trim((string) ($section['reference'] ?? '')) !== ''): ?>
            <div class="section-reference"><?= esc((string) ($section['reference'] ?? '')) ?></div>
        <?php endif; ?>
        <?php foreach (($section['notes'] ?? []) as $note): ?>
            <?php if (trim((string) $note) === '') { continue; } ?>
            <div class="section-note"><?= esc((string) $note) ?></div>
        <?php endforeach; ?>
        <table class="statement-table">
            <thead>
                <tr>
                    <th>Particulars</th>
                    <th class="reference">Reference</th>
                    <th class="amount">Amount (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($section['rows'] ?? []) as $row): ?>
                    <?php
                    $text = trim((string) ($row['text'] ?? ''));
                    $hasText = $text !== '';
                    $amount = $row['amount'] ?? null;
                    $hasAmount = $amount !== null;
                    if ($hasAmount && (float) $amount === 0.0 && empty($row['force']) && empty($row['total']) && empty($row['highlight']) && ! $hasText) {
                        continue;
                    }
                    $rowClass = !empty($row['highlight']) ? 'is-highlight' : (!empty($row['total']) ? 'is-total' : '');
                    ?>
                    <tr class="<?= esc($rowClass) ?>">
                        <td class="<?= !empty($row['indent']) ? 'indent' : '' ?>"><?= esc((string) ($row['label'] ?? '')) ?></td>
                        <td class="reference"><?= esc((string) ($row['reference'] ?? '')) ?></td>
                        <td class="amount"><?= $hasText ? esc($text) : $renderMoney($amount) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
    <?php
    return (string) ob_get_clean();
};

$renderSimpleTable = static function (array $headers, array $rows, array $amountColumns = []): string {
    ob_start();
    ?>
    <table class="data-table">
        <thead>
            <tr>
                <?php foreach ($headers as $index => $header): ?>
                    <th class="<?= in_array($index, $amountColumns, true) ? 'amount' : '' ?>"><?= esc((string) $header) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($headers as $index => $_header): ?>
                        <td class="<?= in_array($index, $amountColumns, true) ? 'amount' : '' ?>"><?= esc((string) ($row[$index] ?? '-')) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php
    return (string) ob_get_clean();
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ITR Computation - <?= esc($name) ?></title>
    <?= view('layout/itr_computation_statement_styles') ?>
</head>
<body>
    <div class="document-header">
        <div class="document-header__line">Generated on <?= esc(date('d.m.Y h:i A')) ?></div>
        <div class="document-title">Statement of Computation of Total Income and Tax Liability</div>
        <div class="document-subtitle">Prepared under section 115BAC (New Tax Regime) on the basis of data furnished in the ITR workflow</div>
    </div>

    <div class="document-banner"><?= esc($summaryTopLine) ?></div>

    <table class="profile-table avoid-break">
        <tbody>
            <?php foreach ($assesseeRows as $row): ?>
                <tr>
                    <td class="profile-label"><?= esc((string) ($row[0] ?? '')) ?></td>
                    <td class="profile-value"><?= esc((string) ($row[1] ?? '-')) ?></td>
                    <td class="profile-label"><?= esc((string) ($row[2] ?? '')) ?></td>
                    <td class="profile-value"><?= esc((string) ($row[3] ?? '-')) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php foreach ($computationSections as $section): ?>
        <?= $renderStatementSection($section) ?>
    <?php endforeach; ?>

    <div class="inline-note">Figures are rounded to the nearest rupee. Total income is shown after the configured rounding rules, and the underlying tax calculation logic remains unchanged.</div>

    <div class="page-break"></div>

    <div class="page-header"><?= esc($summaryTopLine) ?></div>
    <div class="annexure-heading">Annexure A - Taxes Paid and Banking Particulars</div>

    <div class="annexure-block">
        <div class="section-heading">TDS / TCS Summary</div>
        <?= $renderSimpleTable(['Nature of Credit', 'Amount (Rs.)'], $tdsSummaryRows, [1]) ?>
    </div>

    <div class="annexure-block">
        <div class="section-heading">Prepaid Taxes (Advance Tax and Self-Assessment Tax)</div>
        <?= $renderSimpleTable(['Sr. No.', 'Nature', 'BSR Code', 'Date', 'Challan No.', 'Amount (Rs.)'], $advanceRows, [5]) ?>
    </div>

    <div class="annexure-block">
        <div class="section-heading">Bank Account Details</div>
        <?= $renderSimpleTable(['S. No.', 'Bank', 'Address', 'Account No.', 'IFSC Code', 'Type', 'Prevalidated', 'Nominate for Refund'], $bankRows, []) ?>
    </div>

    <div class="annexure-block">
        <div class="section-heading">Details of TDS on Salary / Other Income</div>
        <?= $renderSimpleTable(['S. No.', 'Name of Deductor', 'TAN / Reference', 'Amount Paid / Credited', 'Total Tax Deducted', 'Amount Claimed'], $tdsRows, [3, 4, 5]) ?>
    </div>

    <div class="page-break"></div>

    <div class="page-header"><?= esc($summaryTopLine) ?></div>
    <div class="annexure-heading">Annexure B - Head Wise Summary and Financial Particulars</div>

    <div class="annexure-block">
        <div class="section-heading">Head Wise Summary on Income and TDS Thereon</div>
        <?= $renderSimpleTable([
            'Head',
            'Section',
            'Amount as per Source / 26AS',
            'Amount as per Computation',
            'Location of Income for Comparison',
            'TDS',
        ], $headWiseRows, [2, 3, 5]) ?>
    </div>

    <div class="annexure-block avoid-break">
        <div class="section-heading">Statement of Assets and Liabilities</div>
        <div class="inline-note">Financial particulars are presented from the presumptive business details captured in the return.</div>
        <table class="balance-wrap">
            <tr>
                <td><?= $renderSimpleTable(['S. No.', 'Liabilities', 'Amount (Rs.)'], $liabilityRows, [2]) ?></td>
                <td><?= $renderSimpleTable(['S. No.', 'Assets', 'Amount (Rs.)'], $assetRows, [2]) ?></td>
            </tr>
        </table>
    </div>

    <div class="signature-block">
        <div class="signature-line">Authorised Signatory</div><br>
        (<?= esc(strtoupper($name)) ?>)<br>
        Date: <?= esc(date('d.m.Y')) ?>
    </div>

    <div class="footer-note">This is a system-generated computation statement intended for review and filing support. Final processing remains subject to the Income Tax Department records and validation.</div>
</body>
</html>
