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

$method = new ReflectionMethod($service, 'normalizeDataset');
$method->setAccessible(true);

$data = [
    'cdnr' => [[
        'ctin' => '24AADCJ6739M1Z5',
        'trdnm' => 'JSW Paints Limited',
        'nt' => [[
            'nt_num' => 'GJ2006400688',
            'ntty' => 'D',
            'nt_dt' => '03-08-2026',
            'txval' => 274.42,
            'camt' => 24.70,
            'samt' => 24.70,
            'iamt' => 0.00,
            'inv_typ' => 'R',
        ]],
    ]],
    'cdnra' => [[
        'ctin' => '24AADCJ6739M1Z5',
        'trdnm' => 'JSW Paints Limited',
        'nt' => [[
            'nt_num' => 'GJ2006400689',
            'note_type' => 'Credit',
            'nt_dt' => '03-08-2026',
            'txval' => 100,
            'camt' => 9,
            'samt' => 9,
            'iamt' => 0,
        ]],
    ]],
];

$result = $method->invoke($service, $data, '082026');

$debitNotes = array_map(static fn (array $row): string => (string) ($row['note_type'] ?? ''), $result['debit_notes'] ?? []);
$creditNotes = array_map(static fn (array $row): string => (string) ($row['note_type'] ?? ''), $result['credit_notes'] ?? []);

printf("debit_count=%d\n", count($result['debit_notes'] ?? []));
printf("credit_count=%d\n", count($result['credit_notes'] ?? []));
printf("summary_debit_count=%d\n", $result['summary']['debit_notes_count'] ?? 0);
printf("summary_credit_count=%d\n", $result['summary']['credit_notes_count'] ?? 0);
printf("debit_note_types=%s\n", json_encode($debitNotes));
printf("credit_note_types=%s\n", json_encode($creditNotes));
