<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminLoginAttemptModel extends Model
{
    protected $table = 'admin_login_attempts';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['email', 'ip_address', 'was_successful', 'failure_reason', 'attempted_at'];
    protected $useTimestamps = false;

    public function recordAttempt(string $email, ?string $ipAddress, bool $wasSuccessful, ?string $failureReason = null): int
    {
        $this->insert([
            'email' => strtolower(trim($email)),
            'ip_address' => $ipAddress,
            'was_successful' => $wasSuccessful ? 1 : 0,
            'failure_reason' => $failureReason,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->getInsertID();
    }

    public function countRecentFailures(string $email, ?string $ipAddress, int $minutes = 15): int
    {
        $threshold = date('Y-m-d H:i:s', time() - ($minutes * 60));

        return $this->groupStart()
                ->where('email', strtolower(trim($email)))
                ->orWhere('ip_address', $ipAddress)
            ->groupEnd()
            ->where('was_successful', 0)
            ->where('attempted_at >=', $threshold)
            ->countAllResults();
    }
}