<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminRolePermissionModel extends Model
{
    protected $table = 'admin_role_permissions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = ['admin_role_id', 'admin_permission_id'];
}