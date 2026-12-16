<?php

$_SERVER['CI_ENVIRONMENT'] = 'development';
define('ENVIRONMENT', 'development');
define('CI_DEBUG', true);

require __DIR__ . '/app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';

CodeIgniter\Boot::bootConsole($paths);

$config = new Config\GstApi();
$service = new App\Services\Gstr2bManagedService($config);

$result = $service->fetchReturn([
    'gstin' => '24FNHPM5444R1Z9',
    'ret_period' => '082026',
    'email' => $config->email,
]);

if (! ($result['ok'] ?? false)) {
    echo "FETCH_FAILED\n";
    echo json_encode([
        'status_code' => $result['status_code'] ?? null,
        'error' => $result['error'] ?? '',
        'error_code' => $result['error_code'] ?? '',
    ], JSON_PRETTY_PRINT);
    exit(1);
}

$dataset = $result['dataset'];
$summary = $dataset['summary'] ?? [];
$presenter = new App\Services\GstDashboardPresenter();
$overview = $presenter->buildGstr2bOverview($dataset);

function sumRows(array $rows, string $field): float
{
    $sum = 0.0;
    foreach ($rows as $row) {
        $sum += (float) ($row[$field] ?? 0);
    }
    return $sum;
}

function uniqueSuppliers(array $rows): array
{
    $keys = [];
    foreach ($rows as $row) {
        $key = strtoupper(trim((string) ($row['supplier_gstin'] ?? $row['isd_gstin'] ?? '')));
        if ($key === '') {
            $key = 'SUP-' . md5((string) ($row['supplier_name'] ?? ''));
        }
        $keys[$key] = true;
    }
    return array_keys($keys);
}

$b2b = $dataset['b2b'] ?? [];
$creditNotes = $dataset['credit_notes'] ?? [];
$debitNotes = $dataset['debit_notes'] ?? [];
$cdnr = $dataset['cdnr'] ?? [];
$cdnra = $dataset['cdnra'] ?? [];

$counts = [
    'b2b_count' => count($b2b),
    'credit_notes_count' => count($creditNotes),
    'debit_notes_count' => count($debitNotes),
    'cdnr_count' => count($cdnr),
    'cdnra_count' => count($cdnra),
];

$totals = [
    'b2b' => [
        'taxable_value' => sumRows($b2b, 'taxable_value'),
        'cgst' => sumRows($b2b, 'cgst'),
        'sgst' => sumRows($b2b, 'sgst'),
        'igst' => sumRows($b2b, 'igst'),
        'cess' => sumRows($b2b, 'cess'),
    ],
    'credit_notes' => [
        'taxable_value' => sumRows($creditNotes, 'taxable_value'),
        'cgst' => sumRows($creditNotes, 'cgst'),
        'sgst' => sumRows($creditNotes, 'sgst'),
        'igst' => sumRows($creditNotes, 'igst'),
        'cess' => sumRows($creditNotes, 'cess'),
    ],
    'debit_notes' => [
        'taxable_value' => sumRows($debitNotes, 'taxable_value'),
        'cgst' => sumRows($debitNotes, 'cgst'),
        'sgst' => sumRows($debitNotes, 'sgst'),
        'igst' => sumRows($debitNotes, 'igst'),
        'cess' => sumRows($debitNotes, 'cess'),
    ],
];

$actualSupplierCount = count(uniqueSuppliers(array_merge($b2b, $cdnr)));

$summaryOutput = [
    'summary_total_invoices' => $summary['total_invoices'] ?? null,
    'summary_total_taxable_amount' => $summary['total_taxable_amount'] ?? null,
    'summary_total_cgst' => $summary['total_cgst'] ?? null,
    'summary_total_sgst' => $summary['total_sgst'] ?? null,
    'summary_total_igst' => $summary['total_igst'] ?? null,
    'summary_total_cess' => $summary['total_cess'] ?? null,
    'summary_total_suppliers' => $summary['total_suppliers'] ?? null,
    'summary_credit_notes_count' => $summary['credit_notes_count'] ?? null,
    'summary_debit_notes_count' => $summary['debit_notes_count'] ?? null,
];

$cards = $overview['summaryCards'] ?? [];
$cardValues = [];
foreach ($cards as $card) {
    $cardValues[$card['label']] = $card['value'];
}

$rows = [
    'b2b_rows' => array_map(static fn (array $row): array => [
        'supplier_gstin' => $row['supplier_gstin'] ?? '',
        'supplier_name' => $row['supplier_name'] ?? '',
        'invoice_no' => $row['invoice_no'] ?? '',
        'invoice_date' => $row['invoice_date'] ?? '',
        'taxable_value' => $row['taxable_value'] ?? 0,
        'invoice_value' => $row['invoice_value'] ?? 0,
        'cgst' => $row['cgst'] ?? 0,
        'sgst' => $row['sgst'] ?? 0,
        'igst' => $row['igst'] ?? 0,
        'cess' => $row['cess'] ?? 0,
    ], $b2b),
    'debit_notes_rows' => array_map(static fn (array $row): array => [
        'supplier_gstin' => $row['supplier_gstin'] ?? '',
        'note_no' => $row['note_no'] ?? '',
        'note_date' => $row['note_date'] ?? '',
        'note_type' => $row['note_type'] ?? '',
        'taxable_value' => $row['taxable_value'] ?? 0,
        'invoice_value' => $row['invoice_value'] ?? 0,
        'cgst' => $row['cgst'] ?? 0,
        'sgst' => $row['sgst'] ?? 0,
        'igst' => $row['igst'] ?? 0,
        'cess' => $row['cess'] ?? 0,
    ], $debitNotes),
    'credit_notes_rows' => array_map(static fn (array $row): array => [
        'supplier_gstin' => $row['supplier_gstin'] ?? '',
        'note_no' => $row['note_no'] ?? '',
        'note_date' => $row['note_date'] ?? '',
        'note_type' => $row['note_type'] ?? '',
        'taxable_value' => $row['taxable_value'] ?? 0,
        'invoice_value' => $row['invoice_value'] ?? 0,
        'cgst' => $row['cgst'] ?? 0,
        'sgst' => $row['sgst'] ?? 0,
        'igst' => $row['igst'] ?? 0,
        'cess' => $row['cess'] ?? 0,
    ], $creditNotes),
];

$payload = [
    'gstin' => '24FNHPM5444R1Z9',
    'period' => '082026',
    'normalized_counts' => $counts,
    'normalized_totals' => $totals,
    'summary' => $summaryOutput,
    'presenter_summary_cards' => $cardValues,
    'actual_supplier_count' => $actualSupplierCount,
    'rows' => $rows,
];

echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
