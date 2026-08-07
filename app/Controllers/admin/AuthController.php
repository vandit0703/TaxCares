<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Services\AdminAuthService;

class AuthController extends BaseController
{
    private AdminAuthService $authService;

    public function __construct()
    {
        $this->authService = new AdminAuthService();
    }

    public function login()
    {
        helper('admin_auth');
        if (admin_is_logged_in()) {
            return redirect()->to(site_url('admin/dashboard'));
        }

        return view('layout/auth_layout', [
            'title' => 'Admin Login',
            'subtitle' => 'Secure access for administrators only',
            'view' => 'admin/auth/login',
        ]);
    }

    public function attemptLogin()
    {
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Enter a valid admin email and password.');
        }

        $result = $this->authService->attemptLogin($email, $password);
        if (! $result['success']) {
            return redirect()->back()->withInput()->with('error', $result['message']);
        }

        $redirectUrl = session()->get('admin_redirect_url') ?: site_url('admin/dashboard');
        session()->remove('admin_redirect_url');

        return redirect()->to($redirectUrl)->with('success', $result['message']);
    }

    public function forgotPassword()
    {
        return view('layout/auth_layout', [
            'title' => 'Forgot Password',
            'subtitle' => 'Send a secure reset link to your admin email',
            'view' => 'admin/auth/forgot_password',
        ]);
    }

    public function sendResetLink()
    {
        $email = trim((string) $this->request->getPost('email'));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Enter a valid email address.');
        }

        $result = $this->authService->requestPasswordReset($email);
        $key = $result['success'] ? 'success' : 'error';

        return redirect()->to(site_url('admin/login'))->with($key, $result['message']);
    }

    public function resetPassword(string $token)
    {
        return view('layout/auth_layout', [
            'title' => 'Reset Password',
            'subtitle' => 'Choose a new admin password',
            'view' => 'admin/auth/reset_password',
            'token' => $token,
        ]);
    }

    public function updatePassword(string $token)
    {
        $password = (string) $this->request->getPost('password');
        $confirm = (string) $this->request->getPost('password_confirmation');

        if (mb_strlen($password) < 10 || $password !== $confirm) {
            return redirect()->back()->with('error', 'Use a password with at least 10 characters and confirm it correctly.');
        }

        $result = $this->authService->resetPassword($token, $password);
        $key = $result['success'] ? 'success' : 'error';
        $target = $result['success'] ? site_url('admin/login') : site_url('admin/reset-password/' . $token);

        return redirect()->to($target)->with($key, $result['message']);
    }

    public function logout()
    {
        $this->authService->logout();

        return redirect()->to(site_url('admin/login'))->with('success', 'You have been signed out.');
    }
}