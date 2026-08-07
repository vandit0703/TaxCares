<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminPasswordResetModel extends Model
{
    protected $table = 'admin_password_resets';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['email', 'token_hash', 'expires_at', 'used_at', 'created_at'];
    protected $useTimestamps = false;

    public function createReset(string $email, string $token, string $expiresAt): int
    {
        $this->insert([
            'email' => strtolower(trim($email)),
            'token_hash' => hash('sha256', $token),
            'expires_at' => $expiresAt,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->getInsertID();
    }

    public function findValidToken(string $token): ?array
    {
        return $this->where('token_hash', hash('sha256', $token))
            ->where('used_at', null)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->first();
    }
}