<?php

namespace App\Controllers\admin;

use App\Models\NewsletterSubscriberModel;
use App\Services\AdminActivityLogger;

class SubscribersController extends AdminBaseController
{
    private NewsletterSubscriberModel $subscriberModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->subscriberModel = new NewsletterSubscriberModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('subscribers.view')) {
            return $redirect;
        }

        $query = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));

        $builder = $this->subscriberModel->orderBy('created_at', 'DESC');
        if ($query !== '') {
            $builder->groupStart()->like('email', $query)->orLike('full_name', $query)->groupEnd();
        }
        if ($status !== '') {
            $builder->where('status', $status);
        }

        $subscribers = $builder->paginate($this->perPage());
        if ($this->request->getGet('export') === 'csv') {
            return $this->csvResponse('newsletter-subscribers.csv', array_map(static function (array $row): array {
                return [
                    'email' => $row['email'],
                    'full_name' => $row['full_name'] ?? '',
                    'status' => $row['status'],
                    'source_page' => $row['source_page'] ?? '',
                    'subscribed_at' => $row['subscribed_at'] ?? '',
                ];
            }, $builder->findAll()));
        }

        return $this->render('admin/subscribers/index', [
            'pageTitle' => 'Newsletter Subscribers',
            'breadcrumb' => [['label' => 'Newsletter Subscribers', 'url' => '']],
            'subscribers' => $subscribers,
            'pager' => $this->subscriberModel->pager,
            'filters' => ['q' => $query, 'status' => $status],
        ]);
    }

    public function updateStatus(int $id)
    {
        if ($redirect = $this->authorize('subscribers.manage')) {
            return $redirect;
        }

        $subscriber = $this->subscriberModel->find($id);
        if ($subscriber === null) {
            return redirect()->to(site_url('admin/subscribers'))->with('error', 'Subscriber not found.');
        }

        $status = trim((string) $this->request->getPost('status'));
        if (! in_array($status, ['subscribed', 'unsubscribed'], true)) {
            return redirect()->to(site_url('admin/subscribers'))->with('error', 'Invalid subscriber status.');
        }

        $update = ['status' => $status];
        $update[$status === 'subscribed' ? 'subscribed_at' : 'unsubscribed_at'] = date('Y-m-d H:i:s');
        $this->subscriberModel->update($id, $update);
        $this->activityLogger->log('status_change', 'subscribers', 'Updated subscriber ' . $subscriber['email'] . ' to ' . $status . '.', 'newsletter_subscriber', $id);

        return redirect()->to(site_url('admin/subscribers'))->with('success', 'Subscriber updated successfully.');
    }
}