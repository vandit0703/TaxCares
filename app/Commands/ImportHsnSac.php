<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportHsnSac extends BaseCommand
{
    protected $group       = 'GST';
    protected $name        = 'hsn:import';
    protected $description = 'Import HSN & SAC codes from an Excel file into the hsn_sac_codes table.';
    protected $usage       = 'hsn:import [<filepath>]';
    protected $arguments   = [
        'filepath' => 'Path to the Excel file. Defaults to writable/uploads/HSN_SAC_list.xlsx',
    ];

    public function run(array $params)
    {
        $filepath = $params[0] ?? WRITEPATH . 'uploads/HSN_SAC_list.xlsx';

        if (! is_file($filepath)) {
            CLI::error("File not found: {$filepath}");
            return;
        }

        CLI::write('Loading Excel file...', 'yellow');

        $spreadsheet = IOFactory::load($filepath);
        $sheetCount  = $spreadsheet->getSheetCount();

        if ($sheetCount < 2) {
            CLI::error('Expected at least 2 sheets (HSN + SAC). Found: ' . $sheetCount);
            return;
        }

        $db = db_connect();

        // Truncate existing data for a clean import
        $db->table('hsn_sac_codes')->truncate();
        CLI::write('Truncated hsn_sac_codes table.', 'yellow');

        $totalInserted = 0;

        // Sheet 0: HSN codes (Goods)
        $totalInserted += $this->importSheet($db, $spreadsheet->getSheet(0), 'Goods');

        // Sheet 1: SAC codes (Services)
        $totalInserted += $this->importSheet($db, $spreadsheet->getSheet(1), 'Services');

        CLI::write("Done! Total rows imported: {$totalInserted}", 'green');
    }

    private function importSheet($db, $sheet, string $type): int
    {
        $sheetName = $sheet->getTitle();
        $highRow   = $sheet->getHighestRow();

        CLI::write("Processing sheet \"{$sheetName}\" ({$type}) — {$highRow} rows...", 'cyan');

        $batch    = [];
        $inserted = 0;
        $now      = date('Y-m-d H:i:s');

        // Start from row 2 (skip header)
        for ($row = 2; $row <= $highRow; $row++) {
            $code = trim((string) $sheet->getCell('A' . $row)->getValue());
            $desc = trim((string) $sheet->getCell('B' . $row)->getValue());

            // Skip empty rows
            if ($code === '' && $desc === '') {
                continue;
            }

            $batch[] = [
                'code'        => $code,
                'type'        => $type,
                'description' => mb_substr($desc, 0, 500),
                'gst_rate'    => null,
                'uqc'         => $type === 'Services' ? 'OTH' : 'KGS',
                'created_at'  => $now,
                'updated_at'  => $now,
            ];

            // Insert in chunks of 500
            if (count($batch) >= 500) {
                $db->table('hsn_sac_codes')->insertBatch($batch);
                $inserted += count($batch);
                $batch = [];
                CLI::showProgress($inserted, $highRow - 1);
            }
        }

        // Insert remaining rows
        if (! empty($batch)) {
            $db->table('hsn_sac_codes')->insertBatch($batch);
            $inserted += count($batch);
        }

        CLI::showProgress($inserted, $inserted); // Complete the progress bar
        CLI::write(''); // Newline after progress bar
        CLI::write("  → {$inserted} {$type} codes imported from \"{$sheetName}\".", 'green');

        return $inserted;
    }
}
