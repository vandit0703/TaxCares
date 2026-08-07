<?php

/**
 * Auth Helper - Reusable authentication functions
 */

if (!function_exists('is_logged_in')) {
    /**
     * Check if the current user is logged in
     */
    function is_logged_in(): bool
    {
        return (bool) session()->get('logged_in');
    }
}

if (!function_exists('current_user')) {
    /**
     * Get current logged-in user data from session
     * Returns array with user_id, email, name or null if not logged in
     */
    function current_user(): ?array
    {
        if (!is_logged_in()) {
            return null;
        }

        return [
            'user_id' => session()->get('user_id'),
            'email'   => session()->get('email'),
            'name'    => session()->get('name'),
        ];
    }
}

if (!function_exists('current_user_id')) {
    /**
     * Get current user ID
     */
    function current_user_id(): ?int
    {
        return session()->get('user_id');
    }
}

if (!function_exists('require_login')) {
    /**
     * Redirect to login if not authenticated.
     * Stores current URL for post-login redirect.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|null
     */
    function require_login()
    {
        if (!is_logged_in()) {
            session()->set('redirect_url', current_url());
            return redirect()->to(site_url('login'))->with('message', 'Please sign in to continue.');
        }
        return null;
    }
}


