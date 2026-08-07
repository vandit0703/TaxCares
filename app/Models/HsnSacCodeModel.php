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
                    ->select('code, type, description, gst_rate')
                    ->orderBy('code', 'ASC')
                    ->limit($limit)
                    ->find();
    }
}
