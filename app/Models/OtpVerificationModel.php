<?php

namespace App\Models;

use CodeIgniter\Model;

class OtpVerificationModel extends Model
{
    protected $table            = 'otp_verifications';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $allowedFields = ['email', 'otp', 'is_used', 'expires_at', 'verify_attempts'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $returnType = 'array';

    /**
     * Maximum failed verification attempts before an OTP record is permanently locked.
     * Closes the brute-force window within the 5-minute expiry period.
     * With 10^6 possible OTPs and a 5-attempt cap, the success probability per OTP
     * is 5/1,000,000 = 0.0005% — negligible.
     */
    private const MAX_VERIFY_ATTEMPTS = 5;

    /**
     * Generate a 6-digit OTP, hash it with bcrypt, and store the hash.
     *
     * Returns the PLAINTEXT OTP so the caller can send it to the user.
     * The plaintext is NEVER persisted — only the bcrypt hash is stored.
     *
     * Invalidates any previous unused OTPs for the same email before inserting.
     */
    public function generateOtp(string $email): string
    {
        // Invalidate previous unused OTPs for this email
        $this->where('email', $email)
             ->where('is_used', 0)
             ->set(['is_used' => 1])
             ->update();

        // Cryptographically secure 6-digit OTP (PHP's CSPRNG)
        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Store bcrypt hash — never the plaintext value
        $this->insert([
            'email'           => $email,
            'otp'             => password_hash($otp, PASSWORD_BCRYPT),
            'is_used'         => 0,
            'verify_attempts' => 0,
            'expires_at'      => date('Y-m-d H:i:s', strtotime('+5 minutes')),
        ]);

        return $otp; // plaintext returned to caller for email delivery only
    }

    /**
     * Verify an OTP submitted by the user.
     *
     * Security properties:
     * - Fetches the active record by email only (not by OTP value), then uses
     *   password_verify() for the comparison — timing-safe by design.
     * - Increments verify_attempts on each failure; locks after MAX_VERIFY_ATTEMPTS.
     * - Marks the record as used on success (prevents replay).
     * - Rejects expired records even if the hash matches.
     *
     * Returns true only when the OTP is valid, unexpired, unused, and within
     * the attempt budget.
     */
    public function verifyOtp(string $email, string $otp): bool
    {
        // Fetch the most recent active, unexpired OTP for this email.
        // We do NOT filter by OTP value at the DB level — comparison happens in PHP.
        $record = $this->where('email', $email)
                       ->where('is_used', 0)
                       ->where('expires_at >=', date('Y-m-d H:i:s'))
                       ->where('verify_attempts <', self::MAX_VERIFY_ATTEMPTS)
                       ->orderBy('created_at', 'DESC')
                       ->first();

        if (! $record) {
            return false;
        }

        // password_verify() is constant-time with respect to the input length.
        // This prevents timing-based enumeration of OTP values.
        if (! password_verify($otp, (string) $record['otp'])) {
            $this->update($record['id'], [
                'verify_attempts' => (int) $record['verify_attempts'] + 1,
            ]);
            return false;
        }

        // Mark as used to prevent replay attacks
        $this->update($record['id'], ['is_used' => 1]);

        return true;
    }

    /**
     * Count OTP generation requests for this email in the last $minutes minutes.
     * Used for generation-side rate limiting (max 5 requests per 15 minutes).
     */
    public function getRecentRequestCount(string $email, int $minutes = 15): int
    {
        $since = date('Y-m-d H:i:s', strtotime("-{$minutes} minutes"));

        return (int) $this->where('email', $email)
                          ->where('created_at >=', $since)
                          ->countAllResults();
    }

    /**
     * Delete expired OTP records (call periodically via a scheduled command).
     */
    public function cleanExpired(): void
    {
        $this->where('expires_at <', date('Y-m-d H:i:s'))
             ->delete();
    }
}
