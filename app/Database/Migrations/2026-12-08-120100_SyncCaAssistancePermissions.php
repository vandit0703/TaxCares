<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SyncCaAssistancePermissions extends Migration
{
    public function up()
    {
        $now = date('Y-m-d H:i:s');

        if (! $this->db->tableExists('admin_permissions')) {
            return;
        }

        $permissions = [
            ['slug' => 'ca_assistance.view', 'name' => 'View CA assistance requests', 'module' => 'ca_assistance'],
            ['slug' => 'ca_assistance.manage', 'name' => 'Manage CA assistance requests', 'module' => 'ca_assistance'],
        ];

        foreach ($permissions as $permission) {
            $existing = $this->db->table('admin_permissions')->where('slug', $permission['slug'])->get()->getRowArray();
            if ($existing) {
                $this->db->table('admin_permissions')->where('id', (int) $existing['id'])->update([
                    'name' => $permission['name'],
                    'module' => $permission['module'],
                    'updated_at' => $now,
                ]);
            } else {
                $this->db->table('admin_permissions')->insert($permission + ['created_at' => $now, 'updated_at' => $now]);
            }
        }

        if (! $this->db->tableExists('admin_roles') || ! $this->db->tableExists('admin_role_permissions')) {
            return;
        }

        $roleMap = [];
        foreach ($this->db->table('admin_roles')->get()->getResultArray() as $role) {
            $roleMap[$role['slug']] = (int) $role['id'];
        }

        $permissionMap = [];
        foreach ($this->db->table('admin_permissions')->whereIn('slug', ['ca_assistance.view', 'ca_assistance.manage'])->get()->getResultArray() as $permission) {
            $permissionMap[$permission['slug']] = (int) $permission['id'];
        }

        foreach ([
            'admin' => ['ca_assistance.view', 'ca_assistance.manage'],
            'manager' => ['ca_assistance.view', 'ca_assistance.manage'],
            'staff' => ['ca_assistance.view', 'ca_assistance.manage'],
            'support' => ['ca_assistance.view', 'ca_assistance.manage'],
        ] as $roleSlug => $permissionSlugs) {
            if (! isset($roleMap[$roleSlug])) {
                continue;
            }
            foreach ($permissionSlugs as $permissionSlug) {
                if (! isset($permissionMap[$permissionSlug])) {
                    continue;
                }
                $exists = $this->db->table('admin_role_permissions')
                    ->where('admin_role_id', $roleMap[$roleSlug])
                    ->where('admin_permission_id', $permissionMap[$permissionSlug])
                    ->get()->getRowArray();
                if (! $exists) {
                    $this->db->table('admin_role_permissions')->insert([
                        'admin_role_id' => $roleMap[$roleSlug],
                        'admin_permission_id' => $permissionMap[$permissionSlug],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        if (! $this->db->tableExists('admin_permissions')) {
            return;
        }
        $permissionIds = array_column(
            $this->db->table('admin_permissions')->whereIn('slug', ['ca_assistance.view', 'ca_assistance.manage'])->get()->getResultArray(),
            'id'
        );
        if ($permissionIds === []) {
            return;
        }
        if ($this->db->tableExists('admin_role_permissions')) {
            $this->db->table('admin_role_permissions')->whereIn('admin_permission_id', $permissionIds)->delete();
        }
        $this->db->table('admin_permissions')->whereIn('slug', ['ca_assistance.view', 'ca_assistance.manage'])->delete();
    }
}
