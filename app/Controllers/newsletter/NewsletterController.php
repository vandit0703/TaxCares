<?php

namespace App\Controllers\newsletter;

use App\Controllers\BaseController;
use App\Models\NewsletterSubscriberModel;

class NewsletterController extends BaseController
{
    protected NewsletterSubscriberModel $subscriberModel;

    public function __construct()
    {
        $this->subscriberModel = new NewsletterSubscriberModel();
    }

    public function subscribe()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Please enter a valid newsletter email address.');
        }

        $payload = [
            'email'        => $email,
            'full_name'    => trim((string) $this->request->getPost('full_name')) ?: null,
            'source_page'  => trim((string) ($this->request->getPost('source_page') ?? $this->request->getUri()->getPath())) ?: null,
            'source_form'  => trim((string) ($this->request->getPost('source_form') ?? 'footer-newsletter')) ?: null,
            'source_route' => trim((string) ($this->request->getPost('source_route') ?? current_url())) ?: null,
            'ip_address'   => $this->request->getIPAddress(),
            'user_agent'   => substr((string) $this->request->getUserAgent(), 0, 65535),
        ];

        $this->subscriberModel->subscribeOrReactivate($payload);

        return redirect()->back()->with('success', 'You are subscribed to the newsletter.');
    }
}