<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCustomerRolesTables extends Migration
{
    public function up()
    {
        // 1. Create 'roles' table
        if (! $this->hasTable('roles')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'slug'        => ['type' => 'VARCHAR', 'constraint' => 60],
                'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
                'description' => ['type' => 'TEXT', 'null' => true],
                'is_system'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_at'  => ['type' => 'DATETIME', 'null' => true],
                'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('slug');
            $this->forge->createTable('roles');

            // Seed default customer business roles
            $now = date('Y-m-d H:i:s');
            $defaultRoles = [
                [
                    'slug'        => 'client',
                    'name'        => 'Client',
                    'description' => 'Standard customer filing taxes.',
                    'is_system'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'slug'        => 'accountant',
                    'name'        => 'Accountant',
                    'description' => 'External accountant managing filings.',
                    'is_system'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'slug'        => 'business_owner',
                    'name'        => 'Business Owner',
                    'description' => 'User managing multiple business profiles.',
                    'is_system'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'slug'        => 'partner',
                    'name'        => 'Partner',
                    'description' => 'Business associate with shared filing access.',
                    'is_system'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ];
            $this->db->table('roles')->insertBatch($defaultRoles);
        }

        // 2. Create 'user_roles' table
        if (! $this->hasTable('user_roles')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'role_id'     => ['type' => 'INT', 'unsigned' => true],
                'assigned_by' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'created_at'  => ['type' => 'DATETIME', 'null' => true],
                'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'role_id']);
            $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE');
            $this->forge->addForeignKey('assigned_by', 'admin_users', 'id', 'SET NULL', 'CASCADE');
            $this->forge->createTable('user_roles');
        }
    }

    public function down()
    {
        if ($this->hasTable('user_roles')) {
            $this->forge->dropTable('user_roles', true);
        }
        if ($this->hasTable('roles')) {
            $this->forge->dropTable('roles', true);
        }
    }

    private function hasTable(string $table): bool
    {
        return $this->db->query('SHOW TABLES LIKE ' . $this->db->escape($table))->getNumRows() > 0;
    }
}
