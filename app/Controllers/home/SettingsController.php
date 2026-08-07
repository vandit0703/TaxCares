<?php

namespace App\Controllers\home;

use App\Controllers\BaseController;
use App\Models\NotificationModel;
use App\Models\UserModel;

class SettingsController extends BaseController
{
    public function index()
    {
        helper('auth');

        $userId = current_user_id();
        $userRecord = (new UserModel())->find($userId);
        $unreadCount = (new NotificationModel())->countUnread($userId);

        $data = [
            'pageTitle'   => 'Settings',
            'contentView' => 'home/settings',
            'breadcrumb'  => [['label' => 'Settings', 'url' => '']],
            'user' => current_user(),
            'userRecord' => $userRecord,
            'unreadCount' => $unreadCount,
        ];

        return view('layout/panel', $data);
    }
}
