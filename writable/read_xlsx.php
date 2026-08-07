<?php
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$filePath = $argv[1] ?? (__DIR__ . '/../ManagedDocument/Authentication Document/Otp Managed.xlsx');

try {
    $spreadsheet = IOFactory::load($filePath);
    foreach ($spreadsheet->getSheetNames() as $sheetName) {
        echo "=== Sheet: $sheetName ===\n";
        $sheet = $spreadsheet->getSheetByName($sheetName);
        $rows = $sheet->toArray(null, true, true, true);
        foreach ($rows as $rowNum => $row) {
            $nonEmpty = array_filter($row, fn($v) => $v !== null && trim((string)$v) !== '');
            if (empty($nonEmpty)) continue;
            echo "Row $rowNum: " . implode(" | ", array_map(fn($k, $v) => "$k: " . trim((string)$v), array_keys($row), $row)) . "\n";
        }
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
