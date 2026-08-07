<?php

namespace App\Controllers\admin;

use App\Models\NotificationModel;
use App\Models\UserModel;
use App\Services\AdminActivityLogger;
use Config\Database;

class NotificationsController extends AdminBaseController
{
    private NotificationModel $notificationModel;
    private UserModel $userModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->notificationModel = new NotificationModel();
        $this->userModel = new UserModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('notifications.view')) {
            return $redirect;
        }

        $query = trim((string) $this->request->getGet('q'));
        $type = trim((string) $this->request->getGet('type'));
        $builder = $this->notificationModel
            ->select('notifications.*, users.email, users.name')
            ->join('users', 'users.id = notifications.user_id', 'left')
            ->orderBy('notifications.created_at', 'DESC');

        if ($query !== '') {
            $builder->groupStart()
                ->like('notifications.title', $query)
                ->orLike('notifications.message', $query)
                ->orLike('users.email', $query)
                ->groupEnd();
        }
        if ($type !== '') {
            $builder->where('notifications.type', $type);
        }

        $notifications = $builder->paginate($this->perPage());

        return $this->render('admin/notifications/index', [
            'pageTitle' => 'Notifications',
            'breadcrumb' => [['label' => 'Notifications', 'url' => '']],
            'notifications' => $notifications,
            'pager' => $this->notificationModel->pager,
            'filters' => ['q' => $query, 'type' => $type],
        ]);
    }

    public function create()
    {
        if ($redirect = $this->authorize('notifications.manage')) {
            return $redirect;
        }

        return $this->render('admin/notifications/create', [
            'pageTitle' => 'Create Notification',
            'breadcrumb' => [['label' => 'Notifications', 'url' => 'admin/notifications'], ['label' => 'Create', 'url' => '']],
            'users' => $this->userModel->orderBy('email', 'ASC')->findAll(100),
        ]);
    }

    public function store()
    {
        if ($redirect = $this->authorize('notifications.manage')) {
            return $redirect;
        }

        $type = trim((string) $this->request->getPost('type')) ?: 'info';
        $title = trim((string) $this->request->getPost('title'));
        $message = trim((string) $this->request->getPost('message'));
        $link = trim((string) $this->request->getPost('link')) ?: null;
        $target = trim((string) $this->request->getPost('target')) ?: 'all';

        if ($title === '' || $message === '') {
            return redirect()->back()->withInput()->with('error', 'Notification title and message are required.');
        }

        $count = 0;
        if ($target === 'all') {
            foreach ($this->userModel->findAll() as $user) {
                $this->notificationModel->createNotification((int) $user['id'], $type, $title, $message, $link);
                $count++;
            }
        } else {
            $userId = (int) $target;
            $this->notificationModel->createNotification($userId, $type, $title, $message, $link);
            $count = 1;
        }

        $this->activityLogger->log('create', 'notifications', 'Created notification broadcast.', 'notification', null, ['count' => $count, 'type' => $type]);

        return redirect()->to(site_url('admin/notifications'))->with('success', 'Notification sent to ' . $count . ' recipient(s).');
    }
}