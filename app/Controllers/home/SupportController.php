<?php

namespace App\Controllers\home;

use App\Controllers\BaseController;

class SupportController extends BaseController
{
    public function index()
    {
        helper('auth');

        $data = [
            'pageTitle'   => 'Support',
            'contentView' => 'home/support',
            'breadcrumb'  => [['label' => 'Support', 'url' => '']],
        ];

        return view('layout/panel', $data);
    }
}
