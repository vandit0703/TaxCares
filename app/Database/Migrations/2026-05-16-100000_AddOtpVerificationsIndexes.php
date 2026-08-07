<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOtpVerificationsIndexes extends Migration
{
    /**
     * DB1: Composite index (email, created_at) for OTP rate-limit queries.
     *   Query: WHERE email = ? AND created_at >= ?
     *   Without index: email index used, then range-scan on unindexed created_at.
     *   With index: index covers both columns — no extra filter pass.
     *
     * DB2: Composite index (email, is_used, expires_at) for OTP verification queries.
     *   Query: WHERE email = ? AND otp = ? AND is_used = 0 AND expires_at >= NOW()
     *   Without index: email index used, then is_used + expires_at filtered in memory.
     *   With index: index covers email + is_used + expires_at, dramatically narrowing the row set.
     *
     * Both indexes are created with idempotency guards so the migration is safe
     * to run on a database that already has them (e.g., re-run after rollback).
     */
    public function up(): void
    {
        if (! $this->indexExists('otp_verifications', 'idx_otp_email_created_at')) {
            $this->db->query(
                'ALTER TABLE otp_verifications ADD INDEX idx_otp_email_created_at (email, created_at)'
            );
        }

        if (! $this->indexExists('otp_verifications', 'idx_otp_email_used_expires')) {
            $this->db->query(
                'ALTER TABLE otp_verifications ADD INDEX idx_otp_email_used_expires (email, is_used, expires_at)'
            );
        }
    }

    public function down(): void
    {
        if ($this->indexExists('otp_verifications', 'idx_otp_email_created_at')) {
            $this->db->query(
                'ALTER TABLE otp_verifications DROP INDEX idx_otp_email_created_at'
            );
        }

        if ($this->indexExists('otp_verifications', 'idx_otp_email_used_expires')) {
            $this->db->query(
                'ALTER TABLE otp_verifications DROP INDEX idx_otp_email_used_expires'
            );
        }
    }

    /**
     * Check whether a named index exists on a table.
     * Uses INFORMATION_SCHEMA for portability across MySQL/MariaDB versions.
     */
    private function indexExists(string $table, string $indexName): bool
    {
        $dbName = $this->db->getDatabase();

        $result = $this->db->query(
            "SELECT COUNT(*) AS cnt
             FROM information_schema.STATISTICS
             WHERE table_schema = ?
               AND table_name   = ?
               AND index_name   = ?",
            [$dbName, $table, $indexName]
        );

        $row = $result->getRowArray();
        return ((int) ($row['cnt'] ?? 0)) > 0;
    }
}
