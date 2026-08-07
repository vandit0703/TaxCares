<?php

if (! function_exists('admin_is_logged_in')) {
    function admin_is_logged_in(): bool
    {
        return (bool) session()->get('admin_logged_in');
    }
}

if (! function_exists('current_admin_id')) {
    function current_admin_id(): ?int
    {
        $adminId = session()->get('admin_user_id');

        return $adminId ? (int) $adminId : null;
    }
}

if (! function_exists('current_admin')) {
    function current_admin(): ?array
    {
        if (! admin_is_logged_in()) {
            return null;
        }

        return [
            'id' => (int) session()->get('admin_user_id'),
            'email' => (string) session()->get('admin_email'),
            'name' => (string) session()->get('admin_name'),
            'status' => (string) session()->get('admin_status'),
            'roles' => session()->get('admin_roles') ?: [],
            'permissions' => session()->get('admin_permissions') ?: [],
        ];
    }
}

if (! function_exists('admin_has_role')) {
    function admin_has_role(string $roleSlug): bool
    {
        $roles = session()->get('admin_roles') ?: [];

        return in_array($roleSlug, $roles, true);
    }
}

if (! function_exists('admin_can')) {
    function admin_can(string $permissionSlug): bool
    {
        $permissions = session()->get('admin_permissions') ?: [];

        return in_array('*', $permissions, true) || in_array($permissionSlug, $permissions, true);
    }
}