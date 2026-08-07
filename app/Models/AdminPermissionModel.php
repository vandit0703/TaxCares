<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminPermissionModel extends Model
{
    protected $table = 'admin_permissions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = ['slug', 'name', 'module', 'description'];
}