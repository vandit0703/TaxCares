<?php

namespace App\Models;

use CodeIgniter\Model;

class GstFilingTableModel extends Model
{
    protected $table         = 'gst_filing_tables';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $allowedFields = [
        'filing_id',
        'table_key',
        'data',
        'row_count',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Load table data for a filing. Returns decoded array of rows.
     */
    public function loadTableData(int $filingId, string $tableKey): array
    {
        $row = $this->where('filing_id', $filingId)
                    ->where('table_key', $tableKey)
                    ->first();

        if (! $row) {
            return [];
        }

        $data = json_decode($row['data'] ?? '[]', true);
        return is_array($data) ? $data : [];
    }

    /**
     * Save (upsert) table data for a filing.
     */
    public function saveTableData(int $filingId, string $tableKey, array $rows): bool
    {
        $existing = $this->where('filing_id', $filingId)
                         ->where('table_key', $tableKey)
                         ->first();

        $now = date('Y-m-d H:i:s');
        $json = json_encode($rows, JSON_UNESCAPED_UNICODE);

        if ($existing) {
            return $this->update($existing['id'], [
                'data'       => $json,
                'row_count'  => count($rows),
                'updated_at' => $now,
            ]);
        }

        $this->insert([
            'filing_id'  => $filingId,
            'table_key'  => $tableKey,
            'data'       => $json,
            'row_count'  => count($rows),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $this->getInsertID() > 0;
    }

    /**
     * Delete table data for a filing (single table).
     */
    public function deleteTableData(int $filingId, string $tableKey): bool
    {
        return $this->where('filing_id', $filingId)
                    ->where('table_key', $tableKey)
                    ->delete();
    }

    /**
     * Delete all table data for a filing.
     */
    public function deleteAllForFiling(int $filingId): bool
    {
        return $this->where('filing_id', $filingId)->delete();
    }

    /**
     * Get row counts for all tables in a filing (for dashboard status).
     */
    public function getTableCounts(int $filingId): array
    {
        $rows = $this->where('filing_id', $filingId)
                     ->select('table_key, row_count')
                     ->findAll();

        $counts = [];
        foreach ($rows as $r) {
            $counts[$r['table_key']] = (int) $r['row_count'];
        }
        return $counts;
    }
}
