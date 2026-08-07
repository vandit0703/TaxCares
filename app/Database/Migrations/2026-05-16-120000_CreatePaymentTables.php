<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentTables extends Migration
{
    public function up(): void
    {
        // Main payment record per filing
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `itr_payments` (
                `id`                    INT UNSIGNED     NOT NULL AUTO_INCREMENT,
                `user_id`               INT UNSIGNED     NOT NULL,
                `filing_id`             INT UNSIGNED     NOT NULL,
                `razorpay_order_id`     VARCHAR(60)      NOT NULL,
                `razorpay_payment_id`   VARCHAR(60)      NULL DEFAULT NULL,
                `razorpay_signature`    VARCHAR(128)     NULL DEFAULT NULL,
                `amount_paise`          INT UNSIGNED     NOT NULL COMMENT 'Amount in paise (100 = ₹1)',
                `currency`              VARCHAR(5)       NOT NULL DEFAULT 'INR',
                `payment_status`        ENUM('pending','captured','failed','cancelled') NOT NULL DEFAULT 'pending',
                `receipt_id`            VARCHAR(100)     NOT NULL,
                `failure_reason`        TEXT             NULL DEFAULT NULL,
                `raw_response`          JSON             NULL DEFAULT NULL,
                `created_at`            DATETIME         NOT NULL,
                `updated_at`            DATETIME         NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_razorpay_order_id` (`razorpay_order_id`),
                UNIQUE KEY `uq_receipt_id` (`receipt_id`),
                KEY `idx_filing_id` (`filing_id`),
                KEY `idx_user_id` (`user_id`),
                KEY `idx_payment_status` (`payment_status`),
                KEY `idx_user_filing` (`user_id`, `filing_id`),
                CONSTRAINT `fk_itrpay_user`   FOREIGN KEY (`user_id`)   REFERENCES `users` (`id`)        ON DELETE RESTRICT ON UPDATE CASCADE,
                CONSTRAINT `fk_itrpay_filing` FOREIGN KEY (`filing_id`) REFERENCES `itr_filings` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Immutable audit log — every payment event appended here
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `payment_logs` (
                `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `payment_id`    INT UNSIGNED NOT NULL,
                `event`         VARCHAR(100) NOT NULL,
                `data`          JSON         NULL DEFAULT NULL,
                `ip_address`    VARCHAR(45)  NULL DEFAULT NULL,
                `created_at`    DATETIME     NOT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_paylog_payment_id` (`payment_id`),
                KEY `idx_paylog_event`      (`event`),
                CONSTRAINT `fk_paylog_payment` FOREIGN KEY (`payment_id`) REFERENCES `itr_payments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Raw webhook store for idempotency and replay protection
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `payment_webhooks` (
                `id`                    INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `razorpay_order_id`     VARCHAR(60)  NULL DEFAULT NULL,
                `event_type`            VARCHAR(100) NOT NULL,
                `payload`               LONGTEXT     NOT NULL,
                `signature_valid`       TINYINT(1)   NOT NULL DEFAULT 0,
                `processed`             TINYINT(1)   NOT NULL DEFAULT 0,
                `created_at`            DATETIME     NOT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_webhook_order_id` (`razorpay_order_id`),
                KEY `idx_webhook_event`    (`event_type`),
                KEY `idx_webhook_proc`     (`processed`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public function down(): void
    {
        $this->db->query('DROP TABLE IF EXISTS `payment_logs`');
        $this->db->query('DROP TABLE IF EXISTS `payment_webhooks`');
        $this->db->query('DROP TABLE IF EXISTS `itr_payments`');
    }
}
