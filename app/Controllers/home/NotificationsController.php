<?php

namespace App\Controllers\home;

use App\Controllers\BaseController;
use App\Models\NotificationModel;

class NotificationsController extends BaseController
{
    public function index()
    {
        helper('auth');

        $userId = current_user_id();
        $model  = new NotificationModel();

        $data = [
            'pageTitle'     => 'Notifications',
            'contentView'   => 'home/notifications',
            'breadcrumb'    => [['label' => 'Notifications', 'url' => '']],
            'notifications' => $model->getAllForUser($userId, 50),
            'unreadCount'   => $model->countUnread($userId),
        ];

        return view('layout/panel', $data);
    }
}
