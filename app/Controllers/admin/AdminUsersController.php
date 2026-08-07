<?php

namespace App\Controllers\admin;

use App\Models\AdminRoleModel;
use App\Models\AdminUserModel;
use App\Models\AdminUserRoleModel;
use App\Services\AdminActivityLogger;

class AdminUsersController extends AdminBaseController
{
    private AdminUserModel $adminUserModel;
    private AdminRoleModel $adminRoleModel;
    private AdminUserRoleModel $adminUserRoleModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->adminUserModel = new AdminUserModel();
        $this->adminRoleModel = new AdminRoleModel();
        $this->adminUserRoleModel = new AdminUserRoleModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('admin_users.view')) {
            return $redirect;
        }

        $query = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));
        $builder = $this->adminUserModel
            ->select('admin_users.*, GROUP_CONCAT(DISTINCT admin_roles.name ORDER BY admin_roles.name SEPARATOR ", ") AS role_names')
            ->join('admin_user_roles', 'admin_user_roles.admin_user_id = admin_users.id', 'left')
            ->join('admin_roles', 'admin_roles.id = admin_user_roles.admin_role_id', 'left')
            ->groupBy('admin_users.id')
            ->orderBy('admin_users.created_at', 'DESC');

        if ($query !== '') {
            $builder->groupStart()
                ->like('admin_users.email', $query)
                ->orLike('admin_users.name', $query)
                ->groupEnd();
        }
        if ($status !== '') {
            $builder->where('admin_users.status', $status);
        }

        $admins = $builder->paginate($this->perPage());
        if ($this->request->getGet('export') === 'csv') {
            return $this->csvResponse('admin-users.csv', array_map(static function (array $row): array {
                return [
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'status' => $row['status'],
                    'roles' => $row['role_names'] ?? '',
                    'last_login_at' => $row['last_login_at'] ?? '',
                ];
            }, $builder->findAll()));
        }

        return $this->render('admin/admin_users/index', [
            'pageTitle' => 'Admin Users',
            'breadcrumb' => [['label' => 'Admin Users', 'url' => '']],
            'admins' => $admins,
            'pager' => $this->adminUserModel->pager,
            'roles' => $this->adminRoleModel->orderBy('name', 'ASC')->findAll(),
            'filters' => ['q' => $query, 'status' => $status],
        ]);
    }

    public function create()
    {
        if ($redirect = $this->authorize('admin_users.manage')) {
            return $redirect;
        }

        return $this->render('admin/admin_users/form', [
            'pageTitle' => 'Create Admin User',
            'breadcrumb' => [['label' => 'Admin Users', 'url' => 'admin/admin-users'], ['label' => 'Create', 'url' => '']],
            'adminUser' => null,
            'roles' => $this->adminRoleModel->orderBy('name', 'ASC')->findAll(),
            'selectedRoles' => [],
        ]);
    }

    public function store()
    {
        if ($redirect = $this->authorize('admin_users.manage')) {
            return $redirect;
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $name = trim((string) $this->request->getPost('name'));
        $status = trim((string) $this->request->getPost('status')) ?: 'active';
        $password = (string) $this->request->getPost('password');
        $roleIds = array_map('intval', (array) $this->request->getPost('role_ids'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($name) < 2 || mb_strlen($password) < 10 || $roleIds === []) {
            return redirect()->back()->withInput()->with('error', 'Complete all required fields, choose at least one role, and use a password with at least 10 characters.');
        }

        $adminId = (int) $this->adminUserModel->insert([
            'email' => $email,
            'name' => $name,
            'status' => $status,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        foreach ($roleIds as $roleId) {
            $this->adminUserRoleModel->insert(['admin_user_id' => $adminId, 'admin_role_id' => $roleId]);
        }

        $this->activityLogger->log('create', 'admin_users', 'Created admin user ' . $email . '.', 'admin_user', $adminId, ['roles' => $roleIds]);

        return redirect()->to(site_url('admin/admin-users'))->with('success', 'Admin user created successfully.');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->authorize('admin_users.manage')) {
            return $redirect;
        }

        $adminUser = $this->adminUserModel->find($id);
        if ($adminUser === null) {
            return redirect()->to(site_url('admin/admin-users'))->with('error', 'Admin user not found.');
        }

        return $this->render('admin/admin_users/form', [
            'pageTitle' => 'Edit Admin User',
            'breadcrumb' => [['label' => 'Admin Users', 'url' => 'admin/admin-users'], ['label' => 'Edit', 'url' => '']],
            'adminUser' => $adminUser,
            'roles' => $this->adminRoleModel->orderBy('name', 'ASC')->findAll(),
            'selectedRoles' => array_column($this->adminUserRoleModel->where('admin_user_id', $id)->findAll(), 'admin_role_id'),
        ]);
    }

    public function update(int $id)
    {
        if ($redirect = $this->authorize('admin_users.manage')) {
            return $redirect;
        }

        $adminUser = $this->adminUserModel->find($id);
        if ($adminUser === null) {
            return redirect()->to(site_url('admin/admin-users'))->with('error', 'Admin user not found.');
        }

        $data = [
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'name' => trim((string) $this->request->getPost('name')),
            'status' => trim((string) $this->request->getPost('status')) ?: 'active',
        ];
        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->adminUserModel->update($id, $data);
        $this->adminUserRoleModel->where('admin_user_id', $id)->delete();
        $roleIds = array_map('intval', (array) $this->request->getPost('role_ids'));
        foreach ($roleIds as $roleId) {
            $this->adminUserRoleModel->insert(['admin_user_id' => $id, 'admin_role_id' => $roleId]);
        }

        $this->activityLogger->log('update', 'admin_users', 'Updated admin user ' . $data['email'] . '.', 'admin_user', $id, ['roles' => $roleIds]);

        return redirect()->to(site_url('admin/admin-users'))->with('success', 'Admin user updated successfully.');
    }

    public function updateStatus(int $id)
    {
        if ($redirect = $this->authorize('admin_users.manage')) {
            return $redirect;
        }

        $status = trim((string) $this->request->getPost('status'));
        if (! in_array($status, ['active', 'inactive'], true)) {
            return redirect()->back()->with('error', 'Invalid status provided.');
        }

        $this->adminUserModel->update($id, ['status' => $status]);
        $this->activityLogger->log('status_change', 'admin_users', 'Updated admin user status to ' . $status . '.', 'admin_user', $id);

        return redirect()->to(site_url('admin/admin-users'))->with('success', 'Admin user status updated.');
    }
}