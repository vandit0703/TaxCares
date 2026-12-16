<?php

require __DIR__ . '/app/Services/GstDashboardPresenter.php';

$presenter = new App\Services\GstDashboardPresenter();

$dataset = [
    'b2b' => [
        ['supplier_gstin' => '24AAAAA', 'supplier_name' => 'Supplier A', 'taxable_value' => 100, 'cgst' => 9, 'sgst' => 9, 'igst' => 0, 'cess' => 0],
    ],
    'cdnr' => [],
    'credit_notes' => [
        ['note_type' => 'Credit', 'taxable_value' => 50, 'cgst' => 4, 'sgst' => 4, 'igst' => 0, 'cess' => 0],
    ],
    'debit_notes' => [
        ['note_type' => 'Debit', 'taxable_value' => 25, 'cgst' => 2, 'sgst' => 2, 'igst' => 0, 'cess' => 0],
    ],
    'imports' => [
        ['taxable_value' => 10, 'igst' => 1, 'cess' => 0],
    ],
    'summary' => [
        'total_invoices' => 42,
        'total_taxable_amount' => 1234.56,
        'total_cgst' => 88.88,
        'total_sgst' => 77.77,
        'total_igst' => 66.66,
        'total_suppliers' => 9,
        'credit_notes_count' => 7,
        'debit_notes_count' => 11,
    ],
];

$overview = $presenter->buildGstr2bOverview($dataset);
$cards = $overview['summaryCards'];

$expected = [
    'Total invoices' => 42,
    'Taxable amount' => 1234.56,
    'Total CGST' => 88.88,
    'Total SGST' => 77.77,
    'Total IGST' => 66.66,
    'Total suppliers' => 9,
    'Credit notes' => 7,
    'Debit notes' => 11,
];

foreach ($cards as $card) {
    if (isset($expected[$card['label']])) {
        $actual = $card['value'];
        if ((string) $actual !== (string) $expected[$card['label']]) {
            fwrite(STDERR, "MISMATCH label={$card['label']} expected={$expected[$card['label']]} actual={$actual}\n");
            exit(1);
        }
    }
}

echo json_encode([
    'status' => 'ok',
    'summary_cards' => $expected,
], JSON_PRETTY_PRINT);
