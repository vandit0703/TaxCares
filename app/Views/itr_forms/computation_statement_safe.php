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
$presumptive = is_array($allData['presumptive'] ?? null) ? $allData['presumptive'] : [];

if ($salaryData === []) {
    $salaryData = [
        'gross' => (float) ($tax['salary_gross'] ?? 0),
        'standard_deduction' => (float) ($tax['salary_std_deduction'] ?? 0),
        'net' => (float) ($tax['salary_net'] ?? 0),
    ];
}

if ($housePropertyData === []) {
    $housePropertyData = [
        'rent' => (float) ($tax['house_detail']['rent_received'] ?? 0),
        'annual_value' => (float) ($tax['house_detail']['annual_value'] ?? 0),
        'deduction' => (float) ($tax['house_detail']['deduction_u_s_24'] ?? 0),
        'net' => (float) ($tax['house_property_net'] ?? 0),
    ];
}

if ($businessData === []) {
    $businessData = [
        'turnover' => (float) ($tax['presumptive_detail']['turnover_total'] ?? 0),
        'percentage' => (string) ($tax['presumptive_detail']['presumptive_rate'] ?? ''),
        'profit' => (float) ($tax['presumptive_net'] ?? 0),
    ];
}

if ($otherIncomeData === []) {
    $otherIncomeData = [
        'interest_savings' => (float) ($tax['other_detail']['interest_savings'] ?? 0),
        'interest_fd' => (float) ($tax['other_detail']['interest_fd'] ?? 0),
        'interest_refund' => (float) ($tax['other_detail']['interest_refund'] ?? 0),
        'dividend' => (float) ($tax['other_detail']['dividend'] ?? 0),
        'family_pension' => (float) ($tax['other_detail']['family_pension'] ?? 0),
        'other' => (float) ($tax['other_detail']['other'] ?? 0),
        'net' => (float) ($tax['other_income_net'] ?? 0),
    ];
}

if ($deductionData === []) {
    $deductionData = [
        'total' => (float) ($tax['total_deductions'] ?? 0),
    ];
}

if ($totalIncomeData === []) {
    $totalIncomeData = [
        'gross_total_income' => (float) ($tax['gross_total_income'] ?? 0),
        'rounded_total_income' => (float) ($tax['total_income'] ?? 0),
    ];
}

if ($taxData === []) {
    $taxData = [
        'tax_as_per_slab' => (float) ($tax['tax_on_income'] ?? 0),
        'rebate_87a' => (float) ($tax['rebate'] ?? 0),
        'tax_after_rebate' => (float) ($tax['tax_after_rebate'] ?? 0),
        'surcharge' => (float) ($tax['surcharge'] ?? 0),
        'cess' => (float) ($tax['cess'] ?? 0),
        'total_tax' => (float) ($tax['total_tax_liability'] ?? 0),
    ];
}

if ($taxesPaidData === []) {
    $taxesPaidData = [
        'tds' => (float) (($tax['taxes_paid_detail']['tds_salary'] ?? 0) + ($tax['taxes_paid_detail']['tds_other'] ?? 0) + ($tax['taxes_paid_detail']['tds_rental'] ?? 0)),
        'advance_tax' => (float) ($tax['taxes_paid_detail']['advance_tax'] ?? 0),
        'self_assessment_tax' => (float) ($tax['taxes_paid_detail']['self_assessment_tax'] ?? 0),
        'updated_return_tax' => (float) ($tax['taxes_paid_detail']['sec140b'] ?? 0),
    ];
}

if ($finalTaxData === []) {
    $finalTaxData = [
        'balance' => (float) ($tax['net_payable'] ?? 0),
    ];
}

$name = (string) ($headerData['name'] ?? trim((string) ($user_name ?? '')) ?: '-');
$pan = (string) ($headerData['pan'] ?? ($financial['pan'] ?? '-'));
$assessmentYear = (string) ($headerData['assessment_year'] ?? ($filing['assessment_year'] ?? '-'));
$financialYear = (string) ($headerData['financial_year'] ?? ($financial['financial_year'] ?? ($filing['financial_year'] ?? '-')));
$dateOfBirth = (string) ($headerData['date_of_birth'] ?? ($financial['dob_dmy'] ?? ($financial['dob_iso'] ?? '-')));
$filingStatus = (string) ($headerData['filing_status'] ?? ucfirst((string) ($filing['status'] ?? 'draft')));
$aadhaar = (string) ($headerData['aadhaar'] ?? '');
$addressText = (string) ($headerData['address'] ?? trim(implode(', ', array_filter([
    $address['flat'] ?? '',
    $address['area'] ?? '',
    $address['landmark'] ?? '',
    $address['city'] ?? '',
    $address['state'] ?? '',
    $address['pincode'] ?? '',
    $address['country'] ?? '',
], static fn ($value) => $value !== null && $value !== ''))));
$fatherName = trim((string) ($basic['father_name'] ?? '-')) ?: '-';
$mobile = trim((string) ($basic['mobile'] ?? '-')) ?: '-';
$email = trim((string) ($basic['email'] ?? '-')) ?: '-';
$contactDetails = $mobile . ($email !== '-' ? ' | Email: ' . $email : '');
$businessNature = $presumptive['business_nature'] ?? [];
if (is_array($businessNature)) {
    $businessNature = implode(', ', array_filter(array_map('strval', $businessNature), static fn ($value) => trim($value) !== ''));
}
$businessNature = trim((string) $businessNature) ?: 'NA';

$summaryTopLine = 'NAME OF ASSESSEE : ' . $name . '    A.Y. ' . $assessmentYear . '    PAN : ' . $pan;

$formatAmount = static function ($value): string {
    return number_format((int) round((float) ($value ?? 0)));
};

$profileRows = [
    ['Name of Assessee', $name, 'PAN', $pan],
    ["Father's Name", $fatherName, 'Date of Birth', $dateOfBirth],
    ['Financial Year', $financialYear, 'Assessment Year', $assessmentYear],
    ['Filing Status', $filingStatus, 'Aadhaar No.', $aadhaar !== '' ? $aadhaar : '-'],
    ['Nature of Business', $businessNature, 'Contact Details', $contactDetails],
    ['Address', $addressText !== '' ? $addressText : '-', '', ''],
];

$computationSections = [
    [
        'title' => 'Income From Salary',
        'reference' => 'Chapter IV-A',
        'rows' => [
            ['Salary / Pension', '', $salaryData['gross'] ?? 0, true],
            ['Less: Standard deduction u/s 16(ia)', '', $salaryData['standard_deduction'] ?? 0, false],
            ['Income chargeable under the head Salaries', '', $salaryData['net'] ?? 0, 'total'],
        ],
    ],
    [
        'title' => 'Income From House Property',
        'reference' => 'Chapter IV-C',
        'rows' => [
            ['Rent receivable / annual letting value', '', $housePropertyData['rent'] ?? 0, true],
            ['Annual value u/s 23', '', $housePropertyData['annual_value'] ?? 0, true],
            ['Less: Deduction u/s 24(a)', '', $housePropertyData['deduction'] ?? 0, false],
            ['Income chargeable under the head House Property', '', $housePropertyData['net'] ?? 0, 'total'],
        ],
    ],
    [
        'title' => 'Profits and Gains of Business or Profession',
        'reference' => 'Chapter IV-D',
        'rows' => [
            ['Gross receipts / turnover', '', $businessData['turnover'] ?? 0, true],
            ['Presumptive rate', (string) ($businessData['percentage'] ?? 'NA'), null, 'text'],
            ['Declared presumptive profit', '', $businessData['profit'] ?? 0, 'total'],
        ],
    ],
    [
        'title' => 'Income From Other Sources',
        'reference' => 'Chapter IV-F',
        'rows' => [
            ['Interest from savings bank account', '', $otherIncomeData['interest_savings'] ?? 0, true],
            ['Interest on fixed deposits', '', $otherIncomeData['interest_fd'] ?? 0, true],
            ['Interest on income tax refund', '', $otherIncomeData['interest_refund'] ?? 0, true],
            ['Dividend income', '', $otherIncomeData['dividend'] ?? 0, true],
            ['Family pension', '', $otherIncomeData['family_pension'] ?? 0, true],
            ['Other income', '', $otherIncomeData['other'] ?? 0, true],
            ['Income chargeable under the head Other Sources', '', $otherIncomeData['net'] ?? 0, 'total'],
        ],
    ],
    [
        'title' => 'Tax Computation and Settlement',
        'reference' => 'Summary of total income, tax liability and taxes paid',
        'rows' => [
            ['Gross Total Income', '', $totalIncomeData['gross_total_income'] ?? 0, 'total'],
            ['Less: Deductions under Chapter VI-A', '', $deductionData['total'] ?? 0, true],
            ['Total Income (rounded)', '', $totalIncomeData['rounded_total_income'] ?? 0, 'total'],
            ['Tax as per slab / applicable rate', '', $taxData['tax_as_per_slab'] ?? 0, true],
            ['Less: Rebate u/s 87A', '', $taxData['rebate_87a'] ?? 0, true],
            ['Tax after rebate', '', $taxData['tax_after_rebate'] ?? 0, true],
            ['Surcharge', '', $taxData['surcharge'] ?? 0, true],
            ['Health and Education Cess @ 4%', '', $taxData['cess'] ?? 0, true],
            ['Total Tax Liability', '', $taxData['total_tax'] ?? 0, 'total'],
            ['TDS / TCS credit', '', $taxesPaidData['tds'] ?? 0, true],
            ['Advance tax', '', $taxesPaidData['advance_tax'] ?? 0, true],
            ['Self-assessment tax', '', $taxesPaidData['self_assessment_tax'] ?? 0, true],
            ['Tax on updated return u/s 140B', '', $taxesPaidData['updated_return_tax'] ?? 0, true],
            [((float) ($finalTaxData['balance'] ?? 0) < 0 ? 'Refund Due' : 'Tax Payable'), '', abs((float) ($finalTaxData['balance'] ?? 0)), 'highlight'],
        ],
    ],
];

$tdsSummaryRows = [];
if ($tdsDetailRows === []) {
    $tdsSummaryRows[] = ['TDS / TCS as per available data', '0'];
} else {
    foreach ($tdsDetailRows as $row) {
        $tdsSummaryRows[] = [trim((string) ($row['section'] ?? 'TDS')) ?: 'TDS', $formatAmount($row['amount'] ?? 0)];
    }
}

$advanceRows = [];
if ($advanceTaxRows === []) {
    $advanceRows[] = ['1', '-', '-', '-', '-', '0'];
} else {
    foreach ($advanceTaxRows as $index => $row) {
        $advanceRows[] = [
            (string) ($index + 1),
            (string) ($row['nature'] ?? '-'),
            (string) ($row['bsr_code'] ?? '-'),
            (string) ($row['date'] ?? '-'),
            (string) ($row['challan_no'] ?? '-'),
            $formatAmount($row['amount'] ?? 0),
        ];
    }
}

$bankRows = [];
if ($bankDetailRows === []) {
    $bankRows[] = ['1', '-', '-', '-', '-', 'No', 'No'];
} else {
    foreach ($bankDetailRows as $index => $row) {
        $bankRows[] = [
            (string) ($index + 1),
            (string) ($row['bank_name'] ?? '-'),
            (string) ($row['account_number'] ?? '-'),
            (string) ($row['ifsc'] ?? '-'),
            (string) ($row['account_type'] ?? '-'),
            'No',
            'No',
        ];
    }
}

$headWiseRows = [
    ['Salary', $formatAmount($salaryData['gross'] ?? 0), $formatAmount($salaryData['net'] ?? 0), $formatAmount($taxesPaidData['tds'] ?? 0)],
    ['House Property', $formatAmount($housePropertyData['annual_value'] ?? 0), $formatAmount($housePropertyData['net'] ?? 0), '0'],
    ['Business / Profession', $formatAmount($businessData['turnover'] ?? 0), $formatAmount($businessData['profit'] ?? 0), $formatAmount($taxesPaidData['tds'] ?? 0)],
    ['Other Sources', $formatAmount($otherIncomeData['net'] ?? 0), $formatAmount($otherIncomeData['net'] ?? 0), '0'],
    ['Total', $formatAmount($totalIncomeData['gross_total_income'] ?? 0), $formatAmount($totalIncomeData['gross_total_income'] ?? 0), $formatAmount($taxesPaidData['tds'] ?? 0)],
];

$liabilityRows = [
    ['Partner / Member capital', '0'],
    ['Secured loans', '0'],
    ['Unsecured loans', '0'],
    ['Advances', '0'],
    ['Sundry creditors', $formatAmount($presumptive['fin_sundry_creditors'] ?? 0)],
    ['Other liabilities', '0'],
];

$assetRows = [
    ['Fixed assets', '0'],
    ['Inventories', '0'],
    ['Sundry debtors', $formatAmount($presumptive['fin_sundry_debtors'] ?? 0)],
    ['Balance with banks', $formatAmount($presumptive['fin_bank_balance'] ?? 0)],
    ['Cash in hand', $formatAmount($presumptive['fin_cash_balance'] ?? 0)],
    ['Loans and advances', '0'],
    ['Other assets', '0'],
];

$tdsRows = [];
if ($tdsDetailRows === []) {
    $tdsRows[] = ['1', '-', '-', '0', '0', '0'];
} else {
    foreach ($tdsDetailRows as $index => $row) {
        $amount = $formatAmount($row['amount'] ?? 0);
        $tdsRows[] = [
            (string) ($index + 1),
            (string) ($row['deductor'] ?? '-'),
            (string) ($row['reference'] ?? '-'),
            $amount,
            $amount,
            $amount,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ITR Computation - <?= esc($name) ?></title>
    <?= view('layout/itr_computation_safe_styles') ?>
</head>
<body>
    <div class="document-header">
        <div class="document-header__line">Generated on <?= esc(date('d.m.Y h:i A')) ?></div>
        <div class="document-title">Statement of Computation of Total Income and Tax Liability</div>
        <div class="document-subtitle">Production-safe detailed layout for shared hosting PDF rendering</div>
    </div>

    <div class="document-banner"><?= esc($summaryTopLine) ?></div>

    <table>
        <tbody>
            <?php foreach ($profileRows as $row): ?>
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
        <div class="section-heading"><?= esc((string) $section['title']) ?></div>
        <div class="section-note"><?= esc((string) $section['reference']) ?></div>
        <table>
            <thead>
                <tr>
                    <th>Particulars</th>
                    <th class="reference">Reference</th>
                    <th class="amount">Amount (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($section['rows'] as $row): ?>
                    <?php
                    $mode = $row[3] ?? true;
                    $rowClass = $mode === 'highlight' ? 'is-highlight' : ($mode === 'total' ? 'is-total' : '');
                    ?>
                    <tr class="<?= esc($rowClass) ?>">
                        <td class="<?= $mode === false ? 'indent' : '' ?>"><?= esc((string) ($row[0] ?? '')) ?></td>
                        <td class="reference"><?= $mode === 'text' ? esc((string) ($row[1] ?? '')) : '' ?></td>
                        <td class="amount">
                            <?php if ($mode === 'text'): ?>
                                <?= esc((string) ($row[1] ?? '-')) ?>
                            <?php else: ?>
                                <?= esc($formatAmount($row[2] ?? 0)) ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>

    <div class="inline-note">Figures are rounded to the nearest rupee. Final processing remains subject to Income Tax Department validation.</div>

    <div class="page-break"></div>

    <div class="page-header"><?= esc($summaryTopLine) ?></div>
    <div class="annexure-heading">Annexure A - Taxes Paid and Banking Particulars</div>

    <div class="section-heading">TDS / TCS Summary</div>
    <table>
        <thead>
            <tr>
                <th>Nature of Credit</th>
                <th class="amount">Amount (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tdsSummaryRows as $row): ?>
                <tr>
                    <td><?= esc((string) $row[0]) ?></td>
                    <td class="amount"><?= esc((string) $row[1]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="section-heading">Prepaid Taxes (Advance Tax and Self-Assessment Tax)</div>
    <table>
        <thead>
            <tr>
                <th>Sr. No.</th>
                <th>Nature</th>
                <th>BSR Code</th>
                <th>Date</th>
                <th>Challan No.</th>
                <th class="amount">Amount (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($advanceRows as $row): ?>
                <tr>
                    <?php foreach ($row as $index => $value): ?>
                        <td class="<?= $index === 5 ? 'amount' : '' ?>"><?= esc((string) $value) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="section-heading">Bank Account Details</div>
    <table>
        <thead>
            <tr>
                <th>S. No.</th>
                <th>Bank</th>
                <th>Account No.</th>
                <th>IFSC Code</th>
                <th>Type</th>
                <th>Prevalidated</th>
                <th>Nominate for Refund</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bankRows as $row): ?>
                <tr>
                    <?php foreach ($row as $value): ?>
                        <td><?= esc((string) $value) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="section-heading">Details of TDS on Salary / Other Income</div>
    <table>
        <thead>
            <tr>
                <th>S. No.</th>
                <th>Name of Deductor</th>
                <th>TAN / Reference</th>
                <th class="amount">Amount Paid / Credited</th>
                <th class="amount">Total Tax Deducted</th>
                <th class="amount">Amount Claimed</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tdsRows as $row): ?>
                <tr>
                    <?php foreach ($row as $index => $value): ?>
                        <td class="<?= $index >= 3 ? 'amount' : '' ?>"><?= esc((string) $value) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="page-break"></div>

    <div class="page-header"><?= esc($summaryTopLine) ?></div>
    <div class="annexure-heading">Annexure B - Head Wise Summary and Financial Particulars</div>

    <div class="section-heading">Head Wise Summary on Income and TDS Thereon</div>
    <table>
        <thead>
            <tr>
                <th>Head</th>
                <th class="amount">Amount as per Source / 26AS</th>
                <th class="amount">Amount as per Computation</th>
                <th class="amount">TDS</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($headWiseRows as $row): ?>
                <tr>
                    <td><?= esc((string) $row[0]) ?></td>
                    <td class="amount"><?= esc((string) $row[1]) ?></td>
                    <td class="amount"><?= esc((string) $row[2]) ?></td>
                    <td class="amount"><?= esc((string) $row[3]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="section-heading">Statement of Liabilities</div>
    <table>
        <thead>
            <tr>
                <th>Liability</th>
                <th class="amount">Amount (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($liabilityRows as $row): ?>
                <tr>
                    <td><?= esc((string) $row[0]) ?></td>
                    <td class="amount"><?= esc((string) $row[1]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="section-heading">Statement of Assets</div>
    <table>
        <thead>
            <tr>
                <th>Asset</th>
                <th class="amount">Amount (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($assetRows as $row): ?>
                <tr>
                    <td><?= esc((string) $row[0]) ?></td>
                    <td class="amount"><?= esc((string) $row[1]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="signature-block">
        <div class="signature-line">Authorised Signatory</div><br>
        (<?= esc(strtoupper($name)) ?>)<br>
        Date: <?= esc(date('d.m.Y')) ?>
    </div>

    <div class="footer-note">This is a system-generated computation statement intended for review and filing support.</div>
</body>
</html>