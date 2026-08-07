<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminSessionModel extends Model
{
    protected $table = 'admin_sessions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = [
        'admin_user_id',
        'session_token_hash',
        'ip_address',
        'user_agent',
        'last_activity_at',
        'expires_at',
        'revoked_at',
    ];

    public function createSession(int $adminUserId, string $plainToken, ?string $ipAddress, ?string $userAgent, string $expiresAt): int
    {
        $this->insert([
            'admin_user_id' => $adminUserId,
            'session_token_hash' => hash('sha256', $plainToken),
            'ip_address' => $ipAddress,
            'user_agent' => mb_substr((string) $userAgent, 0, 255),
            'last_activity_at' => date('Y-m-d H:i:s'),
            'expires_at' => $expiresAt,
        ]);

        return (int) $this->getInsertID();
    }

    public function findActiveByToken(string $plainToken): ?array
    {
        return $this->where('session_token_hash', hash('sha256', $plainToken))
            ->where('revoked_at', null)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->first();
    }

    public function touchSession(int $id): bool
    {
        return $this->update($id, ['last_activity_at' => date('Y-m-d H:i:s')]);
    }

    public function revokeByToken(string $plainToken): bool
    {
        return $this->where('session_token_hash', hash('sha256', $plainToken))
            ->set(['revoked_at' => date('Y-m-d H:i:s')])
            ->update();
    }
}