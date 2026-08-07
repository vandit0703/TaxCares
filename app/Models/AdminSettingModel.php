<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminSettingModel extends Model
{
    protected $table = 'admin_settings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = ['setting_key', 'setting_value', 'setting_type', 'setting_group', 'is_public'];

    public function getValue(string $key, $default = null)
    {
        $row = $this->where('setting_key', $key)->first();

        return $row['setting_value'] ?? $default;
    }
}