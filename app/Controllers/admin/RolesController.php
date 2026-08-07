<?php

namespace App\Controllers\admin;

use App\Models\AdminPermissionModel;
use App\Models\AdminRoleModel;
use App\Models\AdminRolePermissionModel;
use App\Models\AdminUserRoleModel;
use App\Services\AdminActivityLogger;

class RolesController extends AdminBaseController
{
    private AdminRoleModel $roleModel;
    private AdminPermissionModel $permissionModel;
    private AdminRolePermissionModel $rolePermissionModel;
    private AdminUserRoleModel $userRoleModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->roleModel = new AdminRoleModel();
        $this->permissionModel = new AdminPermissionModel();
        $this->rolePermissionModel = new AdminRolePermissionModel();
        $this->userRoleModel = new AdminUserRoleModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('roles.view')) {
            return $redirect;
        }

        $roles = $this->roleModel->orderBy('name', 'ASC')->findAll();
        foreach ($roles as &$role) {
            $role['permission_count'] = $this->rolePermissionModel->where('admin_role_id', $role['id'])->countAllResults();
            $role['assignment_count'] = $this->userRoleModel->where('admin_role_id', $role['id'])->countAllResults();
        }

        return $this->render('admin/roles/index', [
            'pageTitle' => 'Roles & Permissions',
            'breadcrumb' => [['label' => 'Roles & Permissions', 'url' => '']],
            'roles' => $roles,
        ]);
    }

    public function create()
    {
        if ($redirect = $this->authorize('roles.manage')) {
            return $redirect;
        }

        return $this->render('admin/roles/form', [
            'pageTitle' => 'Create Role',
            'breadcrumb' => [['label' => 'Roles & Permissions', 'url' => 'admin/roles'], ['label' => 'Create', 'url' => '']],
            'role' => null,
            'permissions' => $this->groupPermissions(),
            'selectedPermissions' => [],
        ]);
    }

    public function store()
    {
        if ($redirect = $this->authorize('roles.manage')) {
            return $redirect;
        }

        $slug = trim((string) $this->request->getPost('slug'));
        $name = trim((string) $this->request->getPost('name'));
        $description = trim((string) $this->request->getPost('description'));
        $permissionIds = array_map('intval', (array) $this->request->getPost('permission_ids'));

        if ($slug === '' || $name === '') {
            return redirect()->back()->withInput()->with('error', 'Role name and slug are required.');
        }

        $roleId = (int) $this->roleModel->insert([
            'slug' => $slug,
            'name' => $name,
            'description' => $description,
        ]);
        $this->syncRolePermissions($roleId, $permissionIds);

        $this->activityLogger->log('create', 'roles', 'Created admin role ' . $slug . '.', 'admin_role', $roleId, ['permissions' => $permissionIds]);

        return redirect()->to(site_url('admin/roles'))->with('success', 'Role created successfully.');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->authorize('roles.manage')) {
            return $redirect;
        }

        $role = $this->roleModel->find($id);
        if ($role === null) {
            return redirect()->to(site_url('admin/roles'))->with('error', 'Role not found.');
        }

        return $this->render('admin/roles/form', [
            'pageTitle' => 'Edit Role',
            'breadcrumb' => [['label' => 'Roles & Permissions', 'url' => 'admin/roles'], ['label' => 'Edit', 'url' => '']],
            'role' => $role,
            'permissions' => $this->groupPermissions(),
            'selectedPermissions' => array_column($this->rolePermissionModel->where('admin_role_id', $id)->findAll(), 'admin_permission_id'),
        ]);
    }

    public function update(int $id)
    {
        if ($redirect = $this->authorize('roles.manage')) {
            return $redirect;
        }

        $role = $this->roleModel->find($id);
        if ($role === null) {
            return redirect()->to(site_url('admin/roles'))->with('error', 'Role not found.');
        }

        $data = [
            'slug' => trim((string) $this->request->getPost('slug')),
            'name' => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
        ];

        $this->roleModel->update($id, $data);
        $permissionIds = array_map('intval', (array) $this->request->getPost('permission_ids'));
        $this->syncRolePermissions($id, $permissionIds);

        $this->activityLogger->log('update', 'roles', 'Updated admin role ' . $data['slug'] . '.', 'admin_role', $id, ['permissions' => $permissionIds]);

        return redirect()->to(site_url('admin/roles'))->with('success', 'Role updated successfully.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->authorize('roles.manage')) {
            return $redirect;
        }

        $role = $this->roleModel->find($id);
        if ($role === null || $role['slug'] === 'super_admin') {
            return redirect()->to(site_url('admin/roles'))->with('error', 'That role cannot be deleted.');
        }

        if ($this->userRoleModel->where('admin_role_id', $id)->countAllResults() > 0) {
            return redirect()->to(site_url('admin/roles'))->with('error', 'Remove assigned admin users before deleting this role.');
        }

        $this->rolePermissionModel->where('admin_role_id', $id)->delete();
        $this->roleModel->delete($id);
        $this->activityLogger->log('delete', 'roles', 'Deleted admin role ' . $role['slug'] . '.', 'admin_role', $id);

        return redirect()->to(site_url('admin/roles'))->with('success', 'Role deleted successfully.');
    }

    private function syncRolePermissions(int $roleId, array $permissionIds): void
    {
        $this->rolePermissionModel->where('admin_role_id', $roleId)->delete();
        foreach ($permissionIds as $permissionId) {
            $this->rolePermissionModel->insert(['admin_role_id' => $roleId, 'admin_permission_id' => $permissionId]);
        }
    }

    private function groupPermissions(): array
    {
        $permissions = $this->permissionModel->orderBy('module', 'ASC')->orderBy('name', 'ASC')->findAll();
        $grouped = [];
        foreach ($permissions as $permission) {
            $grouped[$permission['module']][] = $permission;
        }

        return $grouped;
    }
}