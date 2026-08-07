<?php

namespace App\Services;

class AdminAuthorizationService
{
    public function getRolesForAdmin(int $adminUserId): array
    {
        $roleModel = new \App\Models\AdminRoleModel();
        $userRoleModel = new \App\Models\AdminUserRoleModel();

        $roleIds = array_column(
            $userRoleModel->where('admin_user_id', $adminUserId)->findAll(),
            'admin_role_id'
        );

        if ($roleIds === []) {
            return [];
        }

        return array_column($roleModel->whereIn('id', $roleIds)->findAll(), 'slug');
    }

    public function getPermissionSlugsForAdmin(int $adminUserId): array
    {
        $roles = $this->getRolesForAdmin($adminUserId);
        if (in_array('super_admin', $roles, true)) {
            return ['*'];
        }

        $roleModel = new \App\Models\AdminRoleModel();
        $permissionModel = new \App\Models\AdminPermissionModel();
        $rolePermissionModel = new \App\Models\AdminRolePermissionModel();

        $roleRows = $roles === [] ? [] : $roleModel->whereIn('slug', $roles)->findAll();
        $roleIds = array_column($roleRows, 'id');
        if ($roleIds === []) {
            return [];
        }

        $permissionIds = array_unique(array_column(
            $rolePermissionModel->whereIn('admin_role_id', $roleIds)->findAll(),
            'admin_permission_id'
        ));

        if ($permissionIds === []) {
            return [];
        }

        return array_column($permissionModel->whereIn('id', $permissionIds)->findAll(), 'slug');
    }

    public function syncSessionAccess(int $adminUserId): void
    {
        session()->set([
            'admin_roles' => $this->getRolesForAdmin($adminUserId),
            'admin_permissions' => $this->getPermissionSlugsForAdmin($adminUserId),
        ]);
    }
}