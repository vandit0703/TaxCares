<?php

require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('127.0.0.1', 'taxcares_app', 'TaxCares@2026', '1taxcares', 3306);
$db->set_charset('utf8mb4');

$databaseName = $db->query('SELECT DATABASE() AS name')->fetch_assoc()['name'];
$columns = [];
$result = $db->query('SHOW COLUMNS FROM hsn_sac_codes');
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

if (!in_array('uqc', $columns, true)) {
    $db->query("ALTER TABLE hsn_sac_codes ADD COLUMN uqc VARCHAR(8) NULL AFTER gst_rate");
}

$spreadsheet = IOFactory::load(__DIR__ . '/../writable/uploads/HSN_SAC_list.xlsx');
$db->query('TRUNCATE TABLE hsn_sac_codes');

$inserted = 0;
foreach ($spreadsheet->getWorksheetIterator() as $index => $sheet) {
    $type = $index === 0 ? 'Goods' : 'Services';
    $uqc = $type === 'Goods' ? 'KGS' : 'OTH';
    $stmt = $db->prepare('INSERT INTO hsn_sac_codes (code, type, description, gst_rate, uqc, created_at, updated_at) VALUES (?, ?, ?, NULL, ?, NOW(), NOW())');

    for ($row = 2; $row <= $sheet->getHighestRow(); $row++) {
        $code = trim((string) $sheet->getCell('A' . $row)->getValue());
        $description = trim((string) $sheet->getCell('B' . $row)->getValue());
        if ($code === '' || $description === '') {
            continue;
        }
        $code = preg_replace('/[^0-9]/', '', $code);
        if ($code === '') {
            continue;
        }
        $description = mb_substr($description, 0, 500);
        $stmt->bind_param('ssss', $code, $type, $description, $uqc);
        $stmt->execute();
        $inserted++;
    }
}

$exact = $db->prepare('SELECT code, type, description, gst_rate, uqc FROM hsn_sac_codes WHERE BINARY TRIM(code) = ? LIMIT 2');
$input = '8302';
$exact->bind_param('s', $input);
$exact->execute();
$matches = $exact->get_result()->fetch_all(MYSQLI_ASSOC);
$count = $db->query('SELECT COUNT(*) AS total FROM hsn_sac_codes')->fetch_assoc()['total'];

$report = [
    'database' => $databaseName,
    'input' => $input,
    'match_count' => count($matches),
    'imported' => $inserted,
    'total_rows' => (int) $count,
    'matches' => $matches,
];
file_put_contents(__DIR__ . '/../writable/runtime_hsn_verify.json', json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
