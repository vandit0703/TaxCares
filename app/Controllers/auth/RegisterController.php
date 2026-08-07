<?php

namespace App\Controllers\auth;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\OtpVerificationModel;

class RegisterController extends BaseController
{
    protected UserModel $userModel;
    protected OtpVerificationModel $otpModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->otpModel  = new OtpVerificationModel();
        helper('auth');
    }

    public function index()
    {
        if (is_logged_in()) {
            return redirect()->to(site_url('dashboard'));
        }

        $data = [
            'title'    => 'Welcome',
            'subtitle' => 'Join us for hassle-free tax filing',
            'view'     => 'auth/register/email',
        ];

        return view('layout/auth_layout', $data);
    }

    public function email()
    {
        $email = trim($this->request->getPost('email') ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to(site_url('register'))->with('error', 'Please enter a valid email address.');
        }

        // Rate limit: max 5 OTP requests per email per 15 minutes
        if ($this->otpModel->getRecentRequestCount($email) >= 5) {
            return redirect()->to(site_url('register'))
                ->with('error', 'Too many verification attempts. Please wait 15 minutes before requesting a new code.');
        }

        // Generate OTP
        $otp  = $this->otpModel->generateOtp($email);
        $sent = $this->sendOtpEmail($email, $otp);

        session()->set('otp_email', $email);

        $data = [
            'title'    => 'Verify Email',
            'subtitle' => 'Enter the 6-digit code sent to your email',
            'view'     => 'auth/register/otp',
            'email'    => $email,
        ];

        if (!$sent) {
            $data['warning'] = 'Could not send email. Please check your email configuration.';
        }

        return view('layout/auth_layout', $data);
    }

    public function verifyOtp()
    {
        $email = trim($this->request->getPost('email') ?? '');
        $otp   = trim($this->request->getPost('otp') ?? '');

        if (empty($email) || empty($otp)) {
            return redirect()->to(site_url('register'))->with('error', 'Invalid request.');
        }

        $isValid = $this->otpModel->verifyOtp($email, $otp);

        if (!$isValid) {
            $data = [
                'title'    => 'Verify Email',
                'subtitle' => 'Enter the 6-digit code sent to your email',
                'view'     => 'auth/register/otp',
                'email'    => $email,
                'error'    => 'Invalid or expired OTP. Please try again.',
            ];
            return view('layout/auth_layout', $data);
        }

        // Create or get user
        $user = $this->userModel->findOrCreate($email);

        session()->set('otp_verified_email', $email);
        session()->set('otp_verified_user_id', $user['id']);

        $data = [
            'title'    => 'Complete Profile',
            'subtitle' => 'Tell us about yourself',
            'view'     => 'auth/register/profile',
            'email'    => $email,
        ];

        return view('layout/auth_layout', $data);
    }

    public function store()
    {
        $email  = session()->get('otp_verified_email');
        $userId = session()->get('otp_verified_user_id');

        if (empty($email) || empty($userId)) {
            return redirect()->to(site_url('register'))->with('error', 'Session expired. Please start again.');
        }

        $name  = trim($this->request->getPost('name') ?? '');
        $phone = trim($this->request->getPost('phone') ?? '');
        $pan   = strtoupper(trim($this->request->getPost('pan') ?? ''));

        // Server-side validation
        $errors = [];
        if (empty($name) || mb_strlen($name) < 2) {
            $errors['name'] = 'Please enter your full name (at least 2 characters).';
        }
        if (empty($phone) || !preg_match('/^[6-9]\d{9}$/', $phone)) {
            $errors['phone'] = 'Please enter a valid 10-digit Indian phone number.';
        }
        if (!empty($pan) && !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan)) {
            $errors['pan'] = 'PAN must be in format: ABCDE1234F';
        }

        if (!empty($errors)) {
            $data = [
                'title'    => 'Complete Profile',
                'subtitle' => 'Tell us about yourself',
                'view'     => 'auth/register/profile',
                'email'    => $email,
                'errors'   => $errors,
                'old'      => ['name' => $name, 'phone' => $phone, 'pan' => $pan],
                'error'    => 'Please fix the errors below.',
            ];
            return view('layout/auth_layout', $data);
        }

        $this->userModel->update($userId, [
            'name'  => $name,
            'phone' => $phone,
            'pan'   => $pan,
        ]);

        $user = $this->userModel->find($userId);

        session()->remove(['otp_verified_email', 'otp_verified_user_id', 'otp_email']);

        session()->set([
            'user_id'   => (int) $user['id'],
            'email'     => $user['email'],
            'name'      => $user['name'] ?? '',
            'logged_in' => true,
        ]);

        $redirectUrl = session()->get('redirect_url');
        session()->remove('redirect_url');

        if (!empty($redirectUrl)) {
            return redirect()->to($redirectUrl);
        }

        return redirect()->to(site_url('dashboard'));
    }

    public function resendOtp()
    {
        $email = trim($this->request->getPost('email') ?? '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to(site_url('register'))->with('error', 'Invalid email.');
        }

        // Rate limit: max 5 OTP requests per email per 15 minutes
        if ($this->otpModel->getRecentRequestCount($email) >= 5) {
            $data = [
                'title'    => 'Verify Email',
                'subtitle' => 'Enter the 6-digit code sent to your email',
                'view'     => 'auth/register/otp',
                'email'    => $email,
                'error'    => 'Too many verification attempts. Please wait 15 minutes before requesting a new code.',
            ];
            return view('layout/auth_layout', $data);
        }

        $otp  = $this->otpModel->generateOtp($email);
        $sent = $this->sendOtpEmail($email, $otp);

        $data = [
            'title'    => 'Verify Email',
            'subtitle' => 'Enter the 6-digit code sent to your email',
            'view'     => 'auth/register/otp',
            'email'    => $email,
        ];

        if ($sent) {
            $data['success'] = 'A new OTP has been sent to your email.';
        } else {
            $data['warning'] = 'Could not send email. Please try again.';
        }

        return view('layout/auth_layout', $data);
    }

    private function sendOtpEmail(string $email, string $otp): bool
    {
        try {
            $emailService = \Config\Services::email();

            $emailService->setFrom(
                env('SMTP_FROM', env('SMTP_USER', 'noreply@1taxcares.com')),
                env('SMTP_FROM_NAME', '1 TaxCares')
            );
            $emailService->setTo($email);
            $emailService->setSubject('Your Verification OTP - 1 TaxCares');
            $emailService->setMailType('html');

            $message = '
            <div style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif; max-width: 480px; margin: 0 auto; padding: 2rem;">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <h2 style="color: #172234; margin: 0;">1 TaxCares</h2>
                </div>
                <div style="background: #ffffff; border-radius: 12px; padding: 2rem; border: 1px solid #e5e7eb;">
                    <h3 style="color: #172234; margin-top: 0;">Your Verification Code</h3>
                    <p style="color: #485a71;">Use the following OTP to complete your registration:</p>
                    <div style="text-align: center; margin: 1.5rem 0;">
                        <span style="font-size: 2rem; font-weight: 700; letter-spacing: 0.5rem; color: #172234; background: #f3f4f6; padding: 0.75rem 1.5rem; border-radius: 8px; display: inline-block;">' . esc($otp) . '</span>
                    </div>
                    <p style="color: #6b7280; font-size: 0.9rem;">This code expires in <strong>5 minutes</strong>. Do not share it with anyone.</p>
                </div>
                <p style="text-align: center; color: #9ca3af; font-size: 0.8rem; margin-top: 1.5rem;">
                    If you did not request this code, you can safely ignore this email.
                </p>
            </div>';

            $emailService->setMessage($message);

            return $emailService->send();
        } catch (\Exception $e) {
            log_message('error', 'OTP Email Error: ' . $e->getMessage());
            return false;
        }
    }
}
