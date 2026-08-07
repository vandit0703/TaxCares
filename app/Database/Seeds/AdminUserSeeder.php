<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        // 1. Ensure the super_admin role exists and get its ID
        $role = $db->table('admin_roles')->where('slug', 'super_admin')->get()->getRowArray();
        if ($role === null) {
            $db->table('admin_roles')->insert([
                'slug'        => 'super_admin',
                'name'        => 'Super Admin',
                'description' => 'Full system access.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
            $roleId = $db->insertID();
        } else {
            $roleId = (int) $role['id'];
        }

        // 2. Check if the admin user already exists
        $email = '1taxcares@super.com';
        $adminUser = $db->table('admin_users')->where('email', $email)->get()->getRowArray();

        if ($adminUser === null) {
            // Insert the admin user
            $db->table('admin_users')->insert([
                'email'         => $email,
                'name'          => 'Super Admin',
                'status'        => 'active',
                'password_hash' => password_hash('admin@1taxcares123', PASSWORD_DEFAULT),
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $adminId = $db->insertID();

            // 3. Link the admin user to the super_admin role
            $db->table('admin_user_roles')->insert([
                'admin_user_id' => $adminId,
                'admin_role_id' => $roleId,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);

            echo "Admin user '{$email}' seeded successfully with Super Admin role.\n";
        } else {
            // Update password just in case they want to reset it
            $db->table('admin_users')->where('id', $adminUser['id'])->update([
                'password_hash' => password_hash('admin@1taxcares123', PASSWORD_DEFAULT),
                'updated_at'    => $now,
            ]);
            
            // Ensure they have the super_admin role relation
            $hasRole = $db->table('admin_user_roles')
                ->where('admin_user_id', $adminUser['id'])
                ->where('admin_role_id', $roleId)
                ->get()
                ->getRowArray();

            if ($hasRole === null) {
                $db->table('admin_user_roles')->insert([
                    'admin_user_id' => $adminUser['id'],
                    'admin_role_id' => $roleId,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }

            echo "Admin user '{$email}' already existed. Password updated and Super Admin role confirmed.\n";
        }
    }
}
