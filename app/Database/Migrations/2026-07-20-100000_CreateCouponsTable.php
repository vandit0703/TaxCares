<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCouponsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'coupon_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'discount_percentage' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => 0.00,
            ],
            'coupon_type' => [
                'type'       => 'ENUM',
                'constraint' => ['itr', 'gstr'],
                'default'    => 'itr',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default'    => 'active',
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('coupon_code');
        $this->forge->addKey('coupon_type');
        $this->forge->addKey('status');
        $this->forge->createTable('coupons');

        // Insert admin permissions for coupons
        if ($this->hasTable('admin_permissions')) {
            $now = date('Y-m-d H:i:s');
            $permissions = [
                ['slug' => 'coupons.view', 'name' => 'View coupons & discounts', 'module' => 'coupons'],
                ['slug' => 'coupons.manage', 'name' => 'Manage coupons & discounts', 'module' => 'coupons'],
            ];

            foreach ($permissions as $permission) {
                $existing = $this->db->table('admin_permissions')->where('slug', $permission['slug'])->get()->getRowArray();
                if (! $existing) {
                    $this->db->table('admin_permissions')->insert($permission + ['created_at' => $now, 'updated_at' => $now]);
                }
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('coupons');

        if ($this->hasTable('admin_permissions')) {
            $this->db->table('admin_permissions')->whereIn('slug', ['coupons.view', 'coupons.manage'])->delete();
        }
    }

    private function hasTable(string $table): bool
    {
        return $this->db->tableExists($table);
    }
}
