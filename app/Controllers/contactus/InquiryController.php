<?php

namespace App\Controllers\contactus;

use App\Controllers\BaseController;
use App\Models\WebsiteInquiryModel;

class InquiryController extends BaseController
{
    protected WebsiteInquiryModel $inquiryModel;

    public function __construct()
    {
        helper('auth');
        $this->inquiryModel = new WebsiteInquiryModel();
    }

    public function submit()
    {
        $normalized = $this->normalizeSubmission();
        $errors     = $this->validateSubmission($normalized);

        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', $errors)->with('error', 'Please fix the highlighted inquiry details.');
        }

        $attachment = $this->storeAttachment();
        if (isset($attachment['error'])) {
            return redirect()->back()->withInput()->with('error', $attachment['error']);
        }

        if (isset($attachment['attachment_name'])) {
            $normalized['attachment_name'] = $attachment['attachment_name'];
            $normalized['attachment_path'] = $attachment['attachment_path'];
        }

        $inquiryId = $this->inquiryModel->createInquiry($normalized);
        $this->sendInquiryNotification($inquiryId, $normalized);

        return redirect()->back()->with('success', 'Your inquiry has been submitted. Our team will contact you shortly.');
    }

    private function normalizeSubmission(): array
    {
        $post = $this->request->getPost();
        $fullName = trim((string) ($post['full_name'] ?? $post['name'] ?? ''));
        $email = strtolower(trim((string) ($post['email'] ?? '')));
        $mobile = trim((string) ($post['mobile'] ?? $post['phone'] ?? ''));
        $serviceInterest = trim((string) ($post['service_interest'] ?? $post['service'] ?? ''));
        $message = trim((string) ($post['message'] ?? ''));
        $companyName = $this->detectCompanyName($post);
        $extraLines = $this->collectExtraDetails($post);

        if ($extraLines !== []) {
            $message = trim($message . "\n\nAdditional details:\n" . implode("\n", $extraLines));
        }

        return [
            'user_id'          => function_exists('current_user_id') ? current_user_id() : null,
            'full_name'        => $fullName,
            'email'            => $email,
            'mobile'           => $mobile,
            'company_name'     => $companyName,
            'state'            => trim((string) ($post['state'] ?? '')) ?: null,
            'preferred_time'   => trim((string) ($post['preferred_time'] ?? '')) ?: null,
            'service_interest' => $serviceInterest ?: null,
            'message'          => $message !== '' ? $message : null,
            'source_page'      => trim((string) ($post['source_page'] ?? $this->request->getUri()->getPath())) ?: null,
            'source_form'      => trim((string) ($post['source_form'] ?? 'public-inquiry-form')) ?: null,
            'source_route'     => trim((string) ($post['source_route'] ?? current_url())) ?: null,
            'status'           => 'new',
            'is_spam'          => $this->isSpamSubmission($post) ? 1 : 0,
            'ip_address'       => $this->request->getIPAddress(),
            'user_agent'       => substr((string) $this->request->getUserAgent(), 0, 65535),
        ];
    }

    private function validateSubmission(array $normalized): array
    {
        $errors = [];

        if ($normalized['full_name'] === '' || mb_strlen($normalized['full_name']) < 2) {
            $errors['full_name'] = 'Please enter your full name.';
        }

        if (!filter_var($normalized['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($normalized['mobile'] === '' || preg_match('/^[0-9+\-\s()]{8,20}$/', $normalized['mobile']) !== 1) {
            $errors['mobile'] = 'Please enter a valid phone number.';
        }

        return $errors;
    }

    private function detectCompanyName(array $post): ?string
    {
        $knownKeys = [
            'company_name',
            'llp_name',
            'opc_name',
            'firm_name',
            'business_name',
            'trade_name',
            'entity_name',
        ];

        foreach ($knownKeys as $key) {
            $value = trim((string) ($post[$key] ?? ''));
            if ($value !== '') {
                return $value;
            }
        }

        foreach ($post as $key => $value) {
            if (!is_scalar($value)) {
                continue;
            }

            if ($key !== 'full_name' && str_ends_with($key, '_name')) {
                $candidate = trim((string) $value);
                if ($candidate !== '') {
                    return $candidate;
                }
            }
        }

        return null;
    }

    private function collectExtraDetails(array $post): array
    {
        $skipKeys = [
            'full_name',
            'name',
            'email',
            'mobile',
            'phone',
            'company_name',
            'llp_name',
            'opc_name',
            'firm_name',
            'business_name',
            'trade_name',
            'entity_name',
            'state',
            'preferred_time',
            'service',
            'service_interest',
            'message',
            'website',
            'honeypot',
            'source_page',
            'source_form',
            'source_route',
        ];

        $lines = [];
        foreach ($post as $key => $value) {
            if (in_array($key, $skipKeys, true) || !is_scalar($value)) {
                continue;
            }

            $text = trim((string) $value);
            if ($text === '') {
                continue;
            }

            $label = ucwords(str_replace('_', ' ', $key));
            $lines[] = $label . ': ' . $text;
        }

        $uploadedFile = $this->request->getFile('notice_pdf');
        if ($uploadedFile !== null && $uploadedFile->isValid() && !$uploadedFile->hasMoved()) {
            $lines[] = 'Attachment Provided: ' . $uploadedFile->getClientName();
        }

        return $lines;
    }

    private function isSpamSubmission(array $post): bool
    {
        $website = trim((string) ($post['website'] ?? ''));
        $honeypot = trim((string) ($post['honeypot'] ?? ''));

        return $website !== '' || $honeypot !== '';
    }

    private function storeAttachment(): array
    {
        $file = $this->request->getFile('notice_pdf');
        if ($file === null || !$file->isValid() || $file->getName() === '') {
            return [];
        }

        if ($file->getClientExtension() !== 'pdf') {
            return ['error' => 'Only PDF notice uploads are supported.'];
        }

        $targetDir = WRITEPATH . 'uploads/inquiries';
        if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
            return ['error' => 'Could not prepare the inquiry upload directory.'];
        }

        $storedName = $file->getRandomName();
        $file->move($targetDir, $storedName);

        return [
            'attachment_name' => $file->getClientName(),
            'attachment_path' => 'uploads/inquiries/' . $storedName,
        ];
    }

    private function sendInquiryNotification(int $inquiryId, array $normalized): void
    {
        try {
            $recipient = env('INQUIRY_NOTIFICATION_TO', env('SMTP_FROM', 'icaretaxadvisory@gmail.com'));
            if ($recipient === '') {
                return;
            }

            $emailService = 
                \Config\Services::email();
            $emailService->setFrom(
                env('SMTP_FROM', env('SMTP_USER', 'noreply@1taxcares.com')),
                env('SMTP_FROM_NAME', '1 TaxCares')
            );
            $emailService->setTo($recipient);
            $emailService->setSubject('New Website Inquiry #' . $inquiryId);
            $emailService->setMailType('html');

            $message = '<div style="font-family:Segoe UI,Arial,sans-serif;max-width:620px">'
                . '<h2 style="margin-bottom:8px;color:#172234">New inquiry received</h2>'
                . '<p style="color:#4b5563">A new website inquiry has been submitted.</p>'
                . '<table style="width:100%;border-collapse:collapse">'
                . $this->buildEmailRow('Name', esc($normalized['full_name']))
                . $this->buildEmailRow('Email', esc($normalized['email']))
                . $this->buildEmailRow('Phone', esc($normalized['mobile']))
                . $this->buildEmailRow('Service', esc($normalized['service_interest'] ?? '-'))
                . $this->buildEmailRow('Source', esc($normalized['source_page'] ?? '-'))
                . $this->buildEmailRow('Attachment', esc($normalized['attachment_name'] ?? '-'))
                . $this->buildEmailRow('Message', nl2br(esc($normalized['message'] ?? '-')))
                . '</table></div>';

            $emailService->setMessage($message);
            $emailService->send();
        } catch (\Throwable $exception) {
            log_message('error', 'Inquiry notification email failed: ' . $exception->getMessage());
        }
    }

    private function buildEmailRow(string $label, string $value): string
    {
        return '<tr>'
            . '<th style="text-align:left;padding:10px;border:1px solid #e5e7eb;background:#f8fafc;width:180px">' . esc($label) . '</th>'
            . '<td style="padding:10px;border:1px solid #e5e7eb">' . $value . '</td>'
            . '</tr>';
    }
}