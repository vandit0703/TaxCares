<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminUserRoleModel extends Model
{
    protected $table = 'admin_user_roles';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = ['admin_user_id', 'admin_role_id'];
}