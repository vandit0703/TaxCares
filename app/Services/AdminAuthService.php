<?php

namespace App\Services;

use App\Models\AdminLoginAttemptModel;
use App\Models\AdminPasswordResetModel;
use App\Models\AdminSessionModel;
use App\Models\AdminUserModel;
use Config\Services;

class AdminAuthService
{
    private AdminUserModel $adminUserModel;
    private AdminSessionModel $sessionModel;
    private AdminLoginAttemptModel $loginAttemptModel;
    private AdminPasswordResetModel $passwordResetModel;
    private AdminAuthorizationService $authorizationService;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->adminUserModel = new AdminUserModel();
        $this->sessionModel = new AdminSessionModel();
        $this->loginAttemptModel = new AdminLoginAttemptModel();
        $this->passwordResetModel = new AdminPasswordResetModel();
        $this->authorizationService = new AdminAuthorizationService();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function attemptLogin(string $email, string $password): array
    {
        $request = service('request');
        $email = strtolower(trim($email));
        $ipAddress = $request->getIPAddress();

        if ($this->loginAttemptModel->countRecentFailures($email, $ipAddress) >= 5) {
            return ['success' => false, 'message' => 'Too many failed attempts. Please try again in 15 minutes.'];
        }

        $adminUser = $this->adminUserModel->findByEmail($email);
        if ($adminUser === null || ! password_verify($password, (string) $adminUser['password_hash'])) {
            $this->loginAttemptModel->recordAttempt($email, $ipAddress, false, 'invalid_credentials');
            return ['success' => false, 'message' => 'Invalid admin credentials.'];
        }

        if (($adminUser['status'] ?? 'inactive') !== 'active') {
            $this->loginAttemptModel->recordAttempt($email, $ipAddress, false, 'inactive_account');
            return ['success' => false, 'message' => 'This admin account is inactive.'];
        }

        $plainToken = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + (60 * 60 * 8));
        $this->sessionModel->createSession(
            (int) $adminUser['id'],
            $plainToken,
            $ipAddress,
            (string) $request->getUserAgent(),
            $expiresAt
        );

        $this->adminUserModel->update((int) $adminUser['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
        $this->loginAttemptModel->recordAttempt($email, $ipAddress, true);

        session()->set([
            'admin_logged_in' => true,
            'admin_user_id' => (int) $adminUser['id'],
            'admin_email' => (string) $adminUser['email'],
            'admin_name' => (string) $adminUser['name'],
            'admin_status' => (string) $adminUser['status'],
            'admin_session_token' => $plainToken,
        ]);
        $this->authorizationService->syncSessionAccess((int) $adminUser['id']);
        $this->activityLogger->log('login', 'auth', 'Admin user signed in successfully.', 'admin_user', (int) $adminUser['id']);

        return ['success' => true, 'message' => 'Signed in successfully.'];
    }

    public function logout(): void
    {
        $token = (string) session()->get('admin_session_token');
        if ($token !== '') {
            $this->sessionModel->revokeByToken($token);
        }

        $this->activityLogger->log('logout', 'auth', 'Admin user signed out.');

        session()->remove([
            'admin_logged_in',
            'admin_user_id',
            'admin_email',
            'admin_name',
            'admin_status',
            'admin_roles',
            'admin_permissions',
            'admin_session_token',
            'admin_redirect_url',
        ]);
    }

    public function requestPasswordReset(string $email): array
    {
        $email = strtolower(trim($email));
        $adminUser = $this->adminUserModel->findByEmail($email);
        if ($adminUser === null) {
            return ['success' => true, 'message' => 'If the email exists, a reset link has been sent.'];
        }

        $token = bin2hex(random_bytes(24));
        $expiresAt = date('Y-m-d H:i:s', time() + 3600);
        $this->passwordResetModel->createReset($email, $token, $expiresAt);

        $resetUrl = site_url('admin/reset-password/' . $token);
        $emailService = Services::email();
        $emailService->setFrom(env('SMTP_FROM', env('SMTP_USER', 'noreply@1taxcares.com')), env('SMTP_FROM_NAME', '1 TaxCares'));
        $emailService->setTo($email);
        $emailService->setSubject('Admin Password Reset - 1 TaxCares');
        $emailService->setMailType('html');
        $emailService->setMessage(
            '<div style="font-family:Inter,Segoe UI,Arial,sans-serif;max-width:520px;margin:0 auto;padding:24px">'
            . '<h2 style="color:#172234;margin-bottom:12px">Reset your admin password</h2>'
            . '<p style="color:#485a71">Use the button below to choose a new password. This link expires in 60 minutes.</p>'
            . '<p style="margin:24px 0"><a href="' . esc($resetUrl) . '" style="display:inline-block;padding:12px 18px;border-radius:12px;background:linear-gradient(135deg,#5b7cfa,#2aa0ff);color:#fff;text-decoration:none;font-weight:700">Reset password</a></p>'
            . '<p style="color:#6b7280;font-size:13px">If you did not request this, you can ignore this email.</p>'
            . '</div>'
        );

        if (! $emailService->send()) {
            return ['success' => false, 'message' => 'The reset email could not be sent. Check your mail configuration.'];
        }

        $this->activityLogger->log('password_reset_requested', 'auth', 'Admin password reset requested.', 'admin_user', (int) $adminUser['id']);

        return ['success' => true, 'message' => 'If the email exists, a reset link has been sent.'];
    }

    public function resetPassword(string $token, string $password): array
    {
        $record = $this->passwordResetModel->findValidToken($token);
        if ($record === null) {
            return ['success' => false, 'message' => 'This reset link is invalid or expired.'];
        }

        $adminUser = $this->adminUserModel->findByEmail((string) $record['email']);
        if ($adminUser === null) {
            return ['success' => false, 'message' => 'Admin account not found.'];
        }

        $this->adminUserModel->update((int) $adminUser['id'], [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        $this->passwordResetModel->update((int) $record['id'], ['used_at' => date('Y-m-d H:i:s')]);
        $this->activityLogger->log('password_reset_completed', 'auth', 'Admin password reset completed.', 'admin_user', (int) $adminUser['id']);

        return ['success' => true, 'message' => 'Your password has been reset.'];
    }
}