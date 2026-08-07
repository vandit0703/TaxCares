<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;

    protected $allowedFields = ['email', 'name', 'phone', 'pan', 'is_verified', 'document_limit'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $returnType = 'array';

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Create or get existing user by email
     */
    public function findOrCreate(string $email): array
    {
        $user = $this->findByEmail($email);

        if ($user) {
            // Mark as verified if not already
            if (!$user['is_verified']) {
                $this->update($user['id'], ['is_verified' => 1]);
                $user['is_verified'] = 1;
            }
            return $user;
        }

        // Create new user
        $id = $this->insert([
            'email'       => $email,
            'is_verified' => 1,
        ]);

        return $this->find($id);
    }
}
