<?php

namespace App\Models;

use CodeIgniter\Model;

class UserDocumentModel extends Model
{
    protected $table            = 'user_documents';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'user_id',
        'itr_party_id',
        'file_name',
        'file_path',
        'file_size',
        'file_type',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get all documents for a specific user.
     */
    public function getDocumentsForUser(int $userId): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get count of uploaded documents for a user.
     */
    public function getUserDocumentsCount(int $userId): int
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    /**
     * Delete a document verifying ownership.
     */
    public function deleteDocument(int $id, int $userId): bool
    {
        $doc = $this->where('id', $id)
                    ->where('user_id', $userId)
                    ->first();

        if (!$doc) {
            return false;
        }

        // Delete the physical file if it exists
        $filePath = FCPATH . $doc['file_path'];
        if (file_exists($filePath)) {
            @unlink($filePath);
        }

        return $this->delete($id);
    }
}
