<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SyncAdminCatalog extends Migration
{
    public function up()
    {
        $now = date('Y-m-d H:i:s');

        if ($this->hasTable('admin_roles')) {
            $roles = [
                ['slug' => 'super_admin', 'name' => 'Super Admin', 'description' => 'Full system access.'],
                ['slug' => 'admin', 'name' => 'Admin', 'description' => 'Full operational access with limited governance changes.'],
                ['slug' => 'manager', 'name' => 'Manager', 'description' => 'Operational oversight across customer and filing modules.'],
                ['slug' => 'staff', 'name' => 'Staff', 'description' => 'Operational execution for day-to-day tasks.'],
                ['slug' => 'editor', 'name' => 'Editor', 'description' => 'Content and communication management access.'],
                ['slug' => 'accountant', 'name' => 'Accountant', 'description' => 'Finance and filing access.'],
                ['slug' => 'support', 'name' => 'Support', 'description' => 'Customer support and inquiry management access.'],
            ];

            foreach ($roles as $role) {
                $existing = $this->db->table('admin_roles')->where('slug', $role['slug'])->get()->getRowArray();
                if ($existing) {
                    $this->db->table('admin_roles')->where('id', $existing['id'])->update([
                        'name' => $role['name'],
                        'description' => $role['description'],
                        'updated_at' => $now,
                    ]);
                } else {
                    $this->db->table('admin_roles')->insert($role + ['created_at' => $now, 'updated_at' => $now]);
                }
            }
        }

        if ($this->hasTable('admin_permissions')) {
            $permissions = [
                ['slug' => 'dashboard.view', 'name' => 'View dashboard', 'module' => 'dashboard'],
                ['slug' => 'admin_users.view', 'name' => 'View admin users', 'module' => 'admin_users'],
                ['slug' => 'admin_users.manage', 'name' => 'Manage admin users', 'module' => 'admin_users'],
                ['slug' => 'roles.view', 'name' => 'View roles', 'module' => 'roles'],
                ['slug' => 'roles.manage', 'name' => 'Manage roles and permissions', 'module' => 'roles'],
                ['slug' => 'users.view', 'name' => 'View customers', 'module' => 'users'],
                ['slug' => 'users.manage_roles', 'name' => 'Manage customer roles', 'module' => 'users'],
                ['slug' => 'inquiries.view', 'name' => 'View inquiries', 'module' => 'inquiries'],
                ['slug' => 'inquiries.manage', 'name' => 'Manage inquiries', 'module' => 'inquiries'],
                ['slug' => 'subscribers.view', 'name' => 'View subscribers', 'module' => 'subscribers'],
                ['slug' => 'subscribers.manage', 'name' => 'Manage subscribers', 'module' => 'subscribers'],
                ['slug' => 'notifications.view', 'name' => 'View notifications', 'module' => 'notifications'],
                ['slug' => 'notifications.manage', 'name' => 'Broadcast notifications', 'module' => 'notifications'],
                ['slug' => 'itr.view', 'name' => 'View ITR filings', 'module' => 'itr'],
                ['slug' => 'itr.manage', 'name' => 'Manage ITR filing status', 'module' => 'itr'],
                ['slug' => 'gst.view', 'name' => 'View GST records', 'module' => 'gst'],
                ['slug' => 'gst.manage', 'name' => 'Manage GST record status', 'module' => 'gst'],
                ['slug' => 'activity_logs.view', 'name' => 'View activity logs', 'module' => 'activity_logs'],
                ['slug' => 'settings.view', 'name' => 'View settings', 'module' => 'settings'],
                ['slug' => 'settings.manage', 'name' => 'Manage settings', 'module' => 'settings'],
            ];

            foreach ($permissions as $permission) {
                $existing = $this->db->table('admin_permissions')->where('slug', $permission['slug'])->get()->getRowArray();
                if ($existing) {
                    $this->db->table('admin_permissions')->where('id', $existing['id'])->update([
                        'name' => $permission['name'],
                        'module' => $permission['module'],
                        'updated_at' => $now,
                    ]);
                } else {
                    $this->db->table('admin_permissions')->insert($permission + ['created_at' => $now, 'updated_at' => $now]);
                }
            }
        }

        if ($this->hasTable('admin_roles') && $this->hasTable('admin_permissions') && $this->hasTable('admin_role_permissions')) {
            $roleMap = [];
            foreach ($this->db->table('admin_roles')->get()->getResultArray() as $role) {
                $roleMap[$role['slug']] = (int) $role['id'];
            }

            $permissionMap = [];
            foreach ($this->db->table('admin_permissions')->get()->getResultArray() as $permission) {
                $permissionMap[$permission['slug']] = (int) $permission['id'];
            }

            $defaults = [
                'admin' => ['dashboard.view', 'admin_users.view', 'roles.view', 'users.view', 'inquiries.view', 'inquiries.manage', 'subscribers.view', 'subscribers.manage', 'notifications.view', 'notifications.manage', 'itr.view', 'itr.manage', 'gst.view', 'gst.manage', 'activity_logs.view', 'settings.view'],
                'manager' => ['dashboard.view', 'users.view', 'inquiries.view', 'inquiries.manage', 'subscribers.view', 'notifications.view', 'itr.view', 'itr.manage', 'gst.view', 'gst.manage', 'activity_logs.view'],
                'staff' => ['dashboard.view', 'users.view', 'inquiries.view', 'inquiries.manage', 'subscribers.view', 'itr.view', 'gst.view'],
                'editor' => ['dashboard.view', 'subscribers.view', 'subscribers.manage', 'notifications.view', 'notifications.manage'],
                'accountant' => ['dashboard.view', 'users.view', 'itr.view', 'itr.manage', 'gst.view', 'gst.manage'],
                'support' => ['dashboard.view', 'users.view', 'inquiries.view', 'inquiries.manage', 'subscribers.view', 'notifications.view'],
            ];

            foreach ($defaults as $roleSlug => $permissionSlugs) {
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
                        ->get()
                        ->getRowArray();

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

        if ($this->hasTable('admin_settings')) {
            $settings = [
                ['setting_key' => 'platform_name', 'setting_value' => '1 TaxCares Admin', 'setting_type' => 'text', 'setting_group' => 'general'],
                ['setting_key' => 'support_email', 'setting_value' => 'support@1taxcares.com', 'setting_type' => 'email', 'setting_group' => 'general'],
                ['setting_key' => 'default_items_per_page', 'setting_value' => '15', 'setting_type' => 'number', 'setting_group' => 'general'],
                ['setting_key' => 'security_max_failed_attempts', 'setting_value' => '5', 'setting_type' => 'number', 'setting_group' => 'security'],
            ];

            foreach ($settings as $setting) {
                $existing = $this->db->table('admin_settings')->where('setting_key', $setting['setting_key'])->get()->getRowArray();
                if (! $existing) {
                    $this->db->table('admin_settings')->insert($setting + ['created_at' => $now, 'updated_at' => $now]);
                }
            }
        }
    }

    public function down()
    {
    }

    private function hasTable(string $table): bool
    {
        return $this->db->query('SHOW TABLES LIKE ' . $this->db->escape($table))->getNumRows() > 0;
    }
}