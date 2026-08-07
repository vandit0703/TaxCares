<?php

namespace App\Models;

use CodeIgniter\Model;

class ItrPartyModel extends Model
{
    protected $table = 'itr_parties';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'party_name',
        'pan',
        'dob',
        'email',
        'phone',
        'is_active',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getPartiesForUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->where('is_active', 1)
            ->orderBy('updated_at', 'DESC')
            ->findAll();
    }

    public function getPartyForUser(int $partyId, int $userId): ?array
    {
        return $this->where('id', $partyId)
            ->where('user_id', $userId)
            ->where('is_active', 1)
            ->first();
    }

    public function findByPan(int $userId, string $pan): ?array
    {
        $pan = strtoupper(trim($pan));
        if ($pan === '') {
            return null;
        }

        return $this->where('user_id', $userId)
            ->where('pan', $pan)
            ->where('is_active', 1)
            ->first();
    }

    public function getOrCreateDefaultForUser(array $user): array
    {
        $userId = (int) ($user['id'] ?? 0);
        $pan = strtoupper(trim((string) ($user['pan'] ?? '')));

        if ($pan !== '') {
            $existing = $this->findByPan($userId, $pan);
            if ($existing !== null) {
                return $existing;
            }
        }

        $existing = $this->where('user_id', $userId)
            ->where('is_active', 1)
            ->orderBy('updated_at', 'DESC')
            ->first();
        if ($existing !== null) {
            return $existing;
        }

        $this->insert([
            'user_id' => $userId,
            'party_name' => trim((string) ($user['name'] ?? 'Primary Taxpayer')),
            'pan' => $pan !== '' ? $pan : null,
            'dob' => null,
            'email' => trim((string) ($user['email'] ?? '')) ?: null,
            'phone' => trim((string) ($user['phone'] ?? '')) ?: null,
            'is_active' => 1,
        ]);

        return $this->find((int) $this->getInsertID()) ?? [];
    }
}
