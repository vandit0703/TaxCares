<?php

namespace App\Models;

use CodeIgniter\Model;

class GstPartyModel extends Model
{
    protected $table         = 'gst_parties';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id',
        'party_name',
        'party_gstin',
        'state_code',
        'username',
        'contact_name',
        'phone',
        'is_active',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get all active parties for a user.
     */
    public function getPartiesForUser(int $userId): array
    {
        return $this->where('user_id', $userId)
                    ->where('is_active', 1)
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Find a party by ID, verifying ownership.
     */
    public function getPartyForUser(int $partyId, int $userId): ?array
    {
        return $this->where('id', $partyId)
                    ->where('user_id', $userId)
                    ->where('is_active', 1)
                    ->first();
    }

    /**
     * Find an active party by GSTIN for a specific user.
     */
    public function findByGstin(int $userId, string $gstin): ?array
    {
        return $this->where('user_id', $userId)
                    ->where('party_gstin', strtoupper($gstin))
                    ->where('is_active', 1)
                    ->first();
    }

    /**
     * Find any party by GSTIN (active or soft-deleted).
     */
    public function findByGstinAny(int $userId, string $gstin): ?array
    {
        return $this->where('user_id', $userId)
                    ->where('party_gstin', strtoupper($gstin))
                    ->first();
    }

    /**
     * Soft-delete a party (set is_active = 0).
     */
    public function deactivate(int $partyId): bool
    {
        return $this->update($partyId, ['is_active' => 0]);
    }
}
