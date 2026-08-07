<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class HardenOtpVerificationsTable extends Migration
{
    /**
     * Two schema changes required for OTP security hardening:
     *
     * 1. Widen `otp` from VARCHAR(10) → VARCHAR(255).
     *    Plaintext 6-digit OTPs fit in 10 chars; bcrypt hashes are 60 chars.
     *    PASSWORD_DEFAULT may grow beyond 60 in future PHP versions — 255 is future-safe.
     *
     * 2. Add `verify_attempts` TINYINT UNSIGNED DEFAULT 0.
     *    Tracks failed verification attempts per OTP record.
     *    OtpVerificationModel::verifyOtp() refuses verification once this reaches 5,
     *    closing the brute-force window even within the 5-minute expiry window.
     *
     * Both changes are idempotent: column-existence checks guard against re-run errors.
     */
    public function up(): void
    {
        // Widen otp column to fit bcrypt hash (60 chars; 255 is future-safe)
        $this->db->query(
            "ALTER TABLE otp_verifications MODIFY COLUMN otp VARCHAR(255) NOT NULL DEFAULT ''"
        );

        // Add verify_attempts only if it doesn't already exist
        if (! $this->db->fieldExists('verify_attempts', 'otp_verifications')) {
            $this->db->query(
                'ALTER TABLE otp_verifications ADD COLUMN verify_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER is_used'
            );
        }
    }

    public function down(): void
    {
        // Restore original narrow column — existing hashes will be truncated/lost,
        // but all active OTPs are invalidated anyway during the rollback deploy.
        $this->db->query(
            "ALTER TABLE otp_verifications MODIFY COLUMN otp VARCHAR(10) NOT NULL DEFAULT ''"
        );

        if ($this->db->fieldExists('verify_attempts', 'otp_verifications')) {
            $this->db->query(
                'ALTER TABLE otp_verifications DROP COLUMN verify_attempts'
            );
        }
    }
}
