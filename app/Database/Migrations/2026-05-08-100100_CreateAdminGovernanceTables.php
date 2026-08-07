<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminGovernanceTables extends Migration
{
    public function up()
    {
        if (! $this->hasTable('admin_permissions')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'slug' => ['type' => 'VARCHAR', 'constraint' => 120],
                'name' => ['type' => 'VARCHAR', 'constraint' => 160],
                'module' => ['type' => 'VARCHAR', 'constraint' => 80],
                'description' => ['type' => 'TEXT', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('slug');
            $this->forge->addKey('module');
            $this->forge->createTable('admin_permissions');
        }

        if (! $this->hasTable('admin_role_permissions')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'admin_role_id' => ['type' => 'INT', 'unsigned' => true],
                'admin_permission_id' => ['type' => 'INT', 'unsigned' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['admin_role_id', 'admin_permission_id']);
            $this->forge->addForeignKey('admin_role_id', 'admin_roles', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('admin_permission_id', 'admin_permissions', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('admin_role_permissions');
        }

        if (! $this->hasTable('admin_activity_logs')) {
            $this->forge->addField([
                'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'admin_user_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'action' => ['type' => 'VARCHAR', 'constraint' => 100],
                'module' => ['type' => 'VARCHAR', 'constraint' => 100],
                'entity_type' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
                'entity_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'description' => ['type' => 'TEXT'],
                'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
                'user_agent' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'metadata' => ['type' => 'JSON', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['module', 'created_at']);
            $this->forge->addKey(['admin_user_id', 'created_at']);
            $this->forge->addForeignKey('admin_user_id', 'admin_users', 'id', 'SET NULL', 'CASCADE');
            $this->forge->createTable('admin_activity_logs');
        }

        if (! $this->hasTable('admin_settings')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'setting_key' => ['type' => 'VARCHAR', 'constraint' => 120],
                'setting_value' => ['type' => 'LONGTEXT', 'null' => true],
                'setting_type' => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'text'],
                'setting_group' => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'general'],
                'is_public' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('setting_key');
            $this->forge->addKey(['setting_group', 'setting_key']);
            $this->forge->createTable('admin_settings');
        }
    }

    public function down()
    {
        foreach (['admin_settings', 'admin_activity_logs', 'admin_role_permissions', 'admin_permissions'] as $table) {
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