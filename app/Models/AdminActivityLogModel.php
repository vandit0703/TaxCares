<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminActivityLogModel extends Model
{
    protected $table = 'admin_activity_logs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'admin_user_id',
        'action',
        'module',
        'entity_type',
        'entity_id',
        'description',
        'ip_address',
        'user_agent',
        'metadata',
        'created_at',
    ];
    protected $useTimestamps = false;

    public function recent(int $limit = 10): array
    {
        return $this->select('admin_activity_logs.*, admin_users.name AS admin_name')
            ->join('admin_users', 'admin_users.id = admin_activity_logs.admin_user_id', 'left')
            ->orderBy('admin_activity_logs.created_at', 'DESC')
            ->findAll($limit);
    }
}