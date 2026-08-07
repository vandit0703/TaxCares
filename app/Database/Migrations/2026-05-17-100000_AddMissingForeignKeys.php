<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Enterprise FK Hardening Migration
 * Date: 2026-05-17
 *
 * PRE-EXISTING FK INVENTORY (already enforced — not touched here):
 *   itr_filing_data.filing_id    → itr_filings.id       CASCADE/CASCADE  fk_filing_data_filing
 *   notifications.user_id        → users.id              CASCADE/CASCADE  (auto-named)
 *   gst_party_auth.party_id      → gst_parties.id        CASCADE/CASCADE  fk_party_auth_party
 *   gst_filings.party_id         → gst_parties.id        CASCADE/CASCADE  fk_gst_filings_party
 *   gst_filing_tables.filing_id  → gst_filings.id        CASCADE/CASCADE  fk_filing_tables_filing
 *   admin_user_roles.*           → admin_users/roles      CASCADE/CASCADE  (auto-named)
 *   admin_sessions.admin_user_id → admin_users.id         CASCADE/CASCADE  (auto-named)
 *   admin_otp_challenges.*       → admin_users.id         CASCADE/CASCADE  (auto-named)
 *   admin_role_permissions.*     → admin_roles/perms      CASCADE/CASCADE  (auto-named)
 *   admin_activity_logs.*        → admin_users.id         SET NULL/CASCADE (auto-named)
 *   website_inquiries.user_id    → users.id               SET NULL/CASCADE (auto-named)
 *   itr_payments.user_id         → users.id               RESTRICT/CASCADE fk_itrpay_user
 *   itr_payments.filing_id       → itr_filings.id         RESTRICT/CASCADE fk_itrpay_filing
 *   payment_logs.payment_id      → itr_payments.id        CASCADE/CASCADE  fk_paylog_payment
 *
 * MISSING FKs ADDED BY THIS MIGRATION:
 *   itr_filings.user_id   → users.id        RESTRICT/CASCADE  fk_itr_filings_user
 *   itr_filings.party_id  → itr_parties.id  SET NULL/CASCADE  fk_itr_filings_party
 *   itr_parties.user_id   → users.id        RESTRICT/CASCADE  fk_itr_parties_user
 *   gst_parties.user_id   → users.id        RESTRICT/CASCADE  fk_gst_parties_user
 *   gst_filings.user_id   → users.id        RESTRICT/CASCADE  fk_gst_filings_user
 *
 * CASCADE STRATEGY RATIONALE:
 *   - RESTRICT on user deletion: Tax/GST filings and party records are regulatory data.
 *     Preventing accidental cascade deletion enforces explicit cleanup before user removal.
 *     Consistent with itr_payments.user_id → users.id RESTRICT already in place.
 *   - SET NULL on itr_filings.party_id: party_id is nullable. Parties use soft-delete
 *     (is_active=0); hard deletes are rare. If a party is hard-deleted, the filing
 *     record must be preserved — the party reference is cleared to NULL, not cascaded.
 *
 * MIGRATION PHASES:
 *   Phase 1 — Create orphan archive table (idempotent, IF NOT EXISTS)
 *   Phase 2 — Detect and repair orphan records before adding constraints
 *   Phase 3 — Add supporting index on itr_filings.party_id
 *   Phase 4 — Add 5 missing FK constraints (idempotent, fkExists() guard)
 *
 * ROLLBACK:
 *   down() drops the 5 FK constraints in reverse order and removes the supporting index.
 *   The orphan archive table is intentionally NOT dropped — audit records must persist.
 *
 * IDEMPOTENCY:
 *   Safe to re-run after partial failure. Every operation checks existence before acting.
 */
class AddMissingForeignKeys extends Migration
{
    private array $foreignKeys = [
        [
            'name'      => 'fk_itr_filings_user',
            'table'     => 'itr_filings',
            'column'    => 'user_id',
            'refTable'  => 'users',
            'refColumn' => 'id',
            'onDelete'  => 'RESTRICT',
            'onUpdate'  => 'CASCADE',
        ],
        [
            'name'      => 'fk_itr_filings_party',
            'table'     => 'itr_filings',
            'column'    => 'party_id',
            'refTable'  => 'itr_parties',
            'refColumn' => 'id',
            'onDelete'  => 'SET NULL',
            'onUpdate'  => 'CASCADE',
        ],
        [
            'name'      => 'fk_itr_parties_user',
            'table'     => 'itr_parties',
            'column'    => 'user_id',
            'refTable'  => 'users',
            'refColumn' => 'id',
            'onDelete'  => 'RESTRICT',
            'onUpdate'  => 'CASCADE',
        ],
        [
            'name'      => 'fk_gst_parties_user',
            'table'     => 'gst_parties',
            'column'    => 'user_id',
            'refTable'  => 'users',
            'refColumn' => 'id',
            'onDelete'  => 'RESTRICT',
            'onUpdate'  => 'CASCADE',
        ],
        [
            'name'      => 'fk_gst_filings_user',
            'table'     => 'gst_filings',
            'column'    => 'user_id',
            'refTable'  => 'users',
            'refColumn' => 'id',
            'onDelete'  => 'RESTRICT',
            'onUpdate'  => 'CASCADE',
        ],
    ];

    // =========================================================================
    // UP
    // =========================================================================

    public function up(): void
    {
        $this->ensureOrphanArchiveExists();

        // Order matters: clean child references before cleaning parents
        $this->repairItrFilingOrphans();   // cleans itr_filings (depends on users + itr_parties)
        $this->repairItrPartyOrphans();    // cleans itr_parties (depends on users)
        $this->repairGstPartyOrphans();    // cleans gst_parties (depends on users; cascades gst_filings)
        $this->repairGstFilingOrphans();   // cleans gst_filings (depends on users; after party pass)

        $this->addSupportingIndexes();
        $this->addForeignKeyConstraints();
    }

    // =========================================================================
    // DOWN
    // =========================================================================

    public function down(): void
    {
        // Drop in reverse order to respect dependency chain
        foreach (array_reverse($this->foreignKeys) as $fk) {
            if ($this->fkExists($fk['table'], $fk['name'])) {
                $this->db->query("ALTER TABLE `{$fk['table']}` DROP FOREIGN KEY `{$fk['name']}`");
            }
        }

        if ($this->indexExists('itr_filings', 'idx_itr_filings_party')) {
            $this->db->query('ALTER TABLE `itr_filings` DROP INDEX `idx_itr_filings_party`');
        }

        // _orphan_records_archive intentionally preserved for audit
    }

    // =========================================================================
    // PHASE 1 — ORPHAN ARCHIVE TABLE
    // =========================================================================

    private function ensureOrphanArchiveExists(): void
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `_orphan_records_archive` (
                `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `source_table`  VARCHAR(100) NOT NULL,
                `source_id`     INT UNSIGNED NOT NULL,
                `orphan_column` VARCHAR(100) NOT NULL,
                `orphan_value`  VARCHAR(255) NULL DEFAULT NULL,
                `reason`        VARCHAR(500) NOT NULL,
                `raw_data`      JSON         NOT NULL,
                `archived_at`   DATETIME     NOT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_orphan_src`  (`source_table`, `source_id`),
                KEY `idx_orphan_time` (`archived_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
              COMMENT='Pre-FK-migration orphan records — DO NOT DROP, audit evidence'
        ");
    }

    // =========================================================================
    // PHASE 2 — ORPHAN DETECTION AND REPAIR
    // =========================================================================

    /**
     * Repair itr_filings orphans.
     *
     * 2a. Filings whose user_id references a non-existent user.
     *     Impact: Would block fk_itr_filings_user addition.
     *     Action: Archive to _orphan_records_archive, then delete.
     *             Payments for orphan filings are deleted first (fk_itrpay_filing RESTRICT).
     *             itr_filing_data cascades automatically (existing fk_filing_data_filing).
     *
     * 2b. Filings whose party_id references a non-existent itr_party.
     *     Impact: Would block fk_itr_filings_party addition.
     *     Action: SET party_id = NULL (column is nullable; filing is preserved).
     */
    private function repairItrFilingOrphans(): void
    {
        $now = date('Y-m-d H:i:s');

        // 2a — orphan filings (missing user)
        $orphanFilings = $this->db->query("
            SELECT f.*
            FROM   itr_filings f
            LEFT JOIN users u ON u.id = f.user_id
            WHERE  u.id IS NULL
        ")->getResultArray();

        foreach ($orphanFilings as $row) {
            $filingId = (int) $row['id'];

            // Delete associated payments first (fk_itrpay_filing is RESTRICT)
            // payment_logs cascade automatically from itr_payments (existing FK)
            $payments = $this->db->query(
                'SELECT * FROM itr_payments WHERE filing_id = ?',
                [$filingId]
            )->getResultArray();

            foreach ($payments as $pay) {
                $this->archiveRecord(
                    'itr_payments', (int) $pay['id'], 'filing_id',
                    (string) $pay['filing_id'],
                    'parent itr_filing is orphaned — user does not exist',
                    $pay, $now
                );
                $this->db->query('DELETE FROM payment_logs  WHERE payment_id = ?', [$pay['id']]);
                $this->db->query('DELETE FROM itr_payments  WHERE id          = ?', [$pay['id']]);
            }

            $this->archiveRecord(
                'itr_filings', $filingId, 'user_id',
                (string) $row['user_id'],
                'user_id references non-existent user',
                $row, $now
            );

            // itr_filing_data auto-cascades via existing fk_filing_data_filing
            $this->db->query('DELETE FROM itr_filings WHERE id = ?', [$filingId]);
        }

        // 2b — invalid party_id references (party was hard-deleted without clearing filings)
        $this->db->query("
            UPDATE itr_filings f
            LEFT JOIN itr_parties p ON p.id = f.party_id
            SET    f.party_id = NULL
            WHERE  f.party_id IS NOT NULL
              AND  p.id IS NULL
        ");
    }

    /**
     * Repair itr_parties orphans.
     *
     * Parties whose user_id references a non-existent user.
     * Impact: Would block fk_itr_parties_user addition.
     * Action: First null out itr_filings.party_id for filings linked to these orphan parties
     *         (no FK exists yet for that reference, so must be done manually).
     *         Then archive + delete the orphan party.
     */
    private function repairItrPartyOrphans(): void
    {
        $now = date('Y-m-d H:i:s');

        $orphanParties = $this->db->query("
            SELECT p.*
            FROM   itr_parties p
            LEFT JOIN users u ON u.id = p.user_id
            WHERE  u.id IS NULL
        ")->getResultArray();

        foreach ($orphanParties as $row) {
            $partyId = (int) $row['id'];

            // Clear any filings referencing this orphan party
            $this->db->query(
                'UPDATE itr_filings SET party_id = NULL WHERE party_id = ?',
                [$partyId]
            );

            $this->archiveRecord(
                'itr_parties', $partyId, 'user_id',
                (string) $row['user_id'],
                'user_id references non-existent user',
                $row, $now
            );

            $this->db->query('DELETE FROM itr_parties WHERE id = ?', [$partyId]);
        }
    }

    /**
     * Repair gst_parties orphans.
     *
     * Parties whose user_id references a non-existent user.
     * Impact: Would block fk_gst_parties_user addition.
     * Action: Archive child gst_filings for audit trail, then delete gst_party.
     *         Existing FKs cascade automatically:
     *           gst_party_auth  ← fk_party_auth_party   CASCADE
     *           gst_filings     ← fk_gst_filings_party  CASCADE
     *           gst_filing_tables ← fk_filing_tables_filing CASCADE (via gst_filings)
     */
    private function repairGstPartyOrphans(): void
    {
        $now = date('Y-m-d H:i:s');

        $orphanParties = $this->db->query("
            SELECT gp.*
            FROM   gst_parties gp
            LEFT JOIN users u ON u.id = gp.user_id
            WHERE  u.id IS NULL
        ")->getResultArray();

        foreach ($orphanParties as $row) {
            $partyId = (int) $row['id'];

            // Archive child gst_filings before they cascade-delete
            $filings = $this->db->query(
                'SELECT * FROM gst_filings WHERE party_id = ?',
                [$partyId]
            )->getResultArray();

            foreach ($filings as $filing) {
                $this->archiveRecord(
                    'gst_filings', (int) $filing['id'], 'party_id',
                    (string) $filing['party_id'],
                    'parent gst_party is orphaned — user does not exist',
                    $filing, $now
                );
            }

            $this->archiveRecord(
                'gst_parties', $partyId, 'user_id',
                (string) $row['user_id'],
                'user_id references non-existent user',
                $row, $now
            );

            // Cascade chain handled by existing FKs:
            //   gst_parties DELETE → gst_party_auth, gst_filings CASCADE
            //   gst_filings DELETE → gst_filing_tables CASCADE
            $this->db->query('DELETE FROM gst_parties WHERE id = ?', [$partyId]);
        }
    }

    /**
     * Repair gst_filings orphans (residual after party pass).
     *
     * Filings whose user_id references a non-existent user but whose party may
     * still be valid (user deleted without cascade, party belongs to another user etc.).
     * Impact: Would block fk_gst_filings_user addition.
     * Action: Archive + delete. gst_filing_tables cascades via existing FK.
     */
    private function repairGstFilingOrphans(): void
    {
        $now = date('Y-m-d H:i:s');

        $orphanFilings = $this->db->query("
            SELECT gf.*
            FROM   gst_filings gf
            LEFT JOIN users u ON u.id = gf.user_id
            WHERE  u.id IS NULL
        ")->getResultArray();

        foreach ($orphanFilings as $row) {
            $filingId = (int) $row['id'];

            $this->archiveRecord(
                'gst_filings', $filingId, 'user_id',
                (string) $row['user_id'],
                'user_id references non-existent user',
                $row, $now
            );

            // gst_filing_tables auto-cascades via existing fk_filing_tables_filing
            $this->db->query('DELETE FROM gst_filings WHERE id = ?', [$filingId]);
        }
    }

    // =========================================================================
    // PHASE 3 — SUPPORTING INDEXES
    // =========================================================================

    /**
     * itr_filings.party_id was added by LinkItrFilingsToParties migration
     * without a supporting index. MySQL requires an index on the FK column
     * for efficient JOIN and ON DELETE SET NULL operations.
     */
    private function addSupportingIndexes(): void
    {
        if (! $this->indexExists('itr_filings', 'idx_itr_filings_party')) {
            $this->db->query(
                'ALTER TABLE `itr_filings` ADD INDEX `idx_itr_filings_party` (`party_id`)'
            );
        }
    }

    // =========================================================================
    // PHASE 4 — FK CONSTRAINT ADDITION
    // =========================================================================

    private function addForeignKeyConstraints(): void
    {
        foreach ($this->foreignKeys as $fk) {
            if ($this->fkExists($fk['table'], $fk['name'])) {
                continue; // already exists — migration replay safety
            }

            $this->db->query("
                ALTER TABLE `{$fk['table']}`
                ADD CONSTRAINT `{$fk['name']}`
                FOREIGN KEY (`{$fk['column']}`)
                REFERENCES `{$fk['refTable']}` (`{$fk['refColumn']}`)
                ON DELETE {$fk['onDelete']}
                ON UPDATE {$fk['onUpdate']}
            ");
        }
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    private function archiveRecord(
        string $table,
        int    $id,
        string $column,
        string $value,
        string $reason,
        array  $data,
        string $now
    ): void {
        $this->db->query(
            "INSERT INTO _orphan_records_archive
                (source_table, source_id, orphan_column, orphan_value, reason, raw_data, archived_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$table, $id, $column, $value, $reason, json_encode($data, JSON_UNESCAPED_UNICODE), $now]
        );
    }

    /**
     * Check whether a named FK constraint exists on a table.
     * Uses INFORMATION_SCHEMA for MySQL 5.7+ / MariaDB 10.2+ portability.
     */
    private function fkExists(string $table, string $constraintName): bool
    {
        $result = $this->db->query(
            "SELECT COUNT(*) AS cnt
             FROM   information_schema.TABLE_CONSTRAINTS
             WHERE  CONSTRAINT_SCHEMA = DATABASE()
               AND  TABLE_NAME        = ?
               AND  CONSTRAINT_NAME   = ?
               AND  CONSTRAINT_TYPE   = 'FOREIGN KEY'",
            [$table, $constraintName]
        );
        return ((int) ($result->getRowArray()['cnt'] ?? 0)) > 0;
    }

    /**
     * Check whether a named index exists on a table.
     * Uses INFORMATION_SCHEMA for portability.
     */
    private function indexExists(string $table, string $indexName): bool
    {
        $result = $this->db->query(
            "SELECT COUNT(*) AS cnt
             FROM   information_schema.STATISTICS
             WHERE  table_schema = DATABASE()
               AND  table_name   = ?
               AND  index_name   = ?",
            [$table, $indexName]
        );
        return ((int) ($result->getRowArray()['cnt'] ?? 0)) > 0;
    }
}
