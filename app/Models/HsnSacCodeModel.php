<?php

namespace App\Models;

use CodeIgniter\Model;

class HsnSacCodeModel extends Model
{
    protected $table         = 'hsn_sac_codes';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $allowedFields = [
        'code',
        'type',
        'description',
        'gst_rate',
        'uqc',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Search HSN/SAC codes by prefix match.
     *
     * @param string $query  Partial code typed by user (2+ digits)
     * @param int    $limit  Max results to return
     * @return array
     */
    public function searchByCode(string $query, int $limit = 15): array
    {
        return $this->like('code', $query, 'after')
                    ->select('code, type, description, gst_rate, uqc')
                    ->orderBy('code', 'ASC')
                    ->limit($limit)
                    ->find();
    }

    public function findExactCode(string $code): ?array
    {
        $normalizedCode = preg_replace('/[^0-9]/', '', trim($code)) ?? '';
        $row = $this->where('code', $normalizedCode)
                    ->select('code, type, description, gst_rate, uqc')
                    ->first();

        return is_array($row) ? $row : null;
    }
}
