<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminCoreTables extends Migration
{
    public function up()
    {
        if (! $this->hasTable('admin_users')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'email' => ['type' => 'VARCHAR', 'constraint' => 255],
                'name' => ['type' => 'VARCHAR', 'constraint' => 255],
                'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
                'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
                'mfa_channel' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'email'],
                'last_login_at' => ['type' => 'DATETIME', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('email');
            $this->forge->createTable('admin_users');
        }

        if (! $this->hasTable('admin_roles')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'slug' => ['type' => 'VARCHAR', 'constraint' => 60],
                'name' => ['type' => 'VARCHAR', 'constraint' => 120],
                'description' => ['type' => 'TEXT', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('slug');
            $this->forge->createTable('admin_roles');
        }

        if (! $this->hasTable('admin_user_roles')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'admin_user_id' => ['type' => 'INT', 'unsigned' => true],
                'admin_role_id' => ['type' => 'INT', 'unsigned' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['admin_user_id', 'admin_role_id']);
            $this->forge->addForeignKey('admin_user_id', 'admin_users', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('admin_role_id', 'admin_roles', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('admin_user_roles');
        }

        if (! $this->hasTable('admin_sessions')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'admin_user_id' => ['type' => 'INT', 'unsigned' => true],
                'session_token_hash' => ['type' => 'CHAR', 'constraint' => 64],
                'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
                'user_agent' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'last_activity_at' => ['type' => 'DATETIME', 'null' => true],
                'expires_at' => ['type' => 'DATETIME'],
                'revoked_at' => ['type' => 'DATETIME', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('session_token_hash');
            $this->forge->addKey(['admin_user_id', 'expires_at']);
            $this->forge->addForeignKey('admin_user_id', 'admin_users', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('admin_sessions');
        }

        if (! $this->hasTable('admin_login_attempts')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'email' => ['type' => 'VARCHAR', 'constraint' => 255],
                'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
                'was_successful' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'failure_reason' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
                'attempted_at' => ['type' => 'DATETIME'],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['email', 'attempted_at']);
            $this->forge->addKey(['ip_address', 'attempted_at']);
            $this->forge->createTable('admin_login_attempts');
        }

        if (! $this->hasTable('admin_password_resets')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'email' => ['type' => 'VARCHAR', 'constraint' => 255],
                'token_hash' => ['type' => 'CHAR', 'constraint' => 64],
                'expires_at' => ['type' => 'DATETIME'],
                'used_at' => ['type' => 'DATETIME', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('token_hash');
            $this->forge->addKey(['email', 'expires_at']);
            $this->forge->createTable('admin_password_resets');
        }

        if (! $this->hasTable('admin_otp_challenges')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'admin_user_id' => ['type' => 'INT', 'unsigned' => true],
                'email' => ['type' => 'VARCHAR', 'constraint' => 255],
                'challenge_key' => ['type' => 'VARCHAR', 'constraint' => 64],
                'otp_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
                'attempts' => ['type' => 'INT', 'default' => 0],
                'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
                'expires_at' => ['type' => 'DATETIME'],
                'verified_at' => ['type' => 'DATETIME', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('challenge_key');
            $this->forge->addKey(['admin_user_id', 'expires_at']);
            $this->forge->addForeignKey('admin_user_id', 'admin_users', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('admin_otp_challenges');
        }
    }

    public function down()
    {
        foreach (['admin_otp_challenges', 'admin_password_resets', 'admin_login_attempts', 'admin_sessions', 'admin_user_roles', 'admin_roles', 'admin_users'] as $table) {
            if ($this->hasTable($table)) {
                $this->forge->dropTable($table, true);
            }
        }
    }

    private function hasTable(string $table): bool
    {
        return $this->db->query('SHOW TABLES LIKE ' . $this->db->escape($table))->getNumRows() > 0;
    }
}