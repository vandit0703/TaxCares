<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;

class GSTReportsController extends BaseController
{
    public function index()
    {
        $data['pageTitle'] = 'GST Reports';
        $data['contentView'] = 'taxation/gst/gst_reports';
        $data['breadcrumb'] = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Reports', 'url' => ''],
        ];

        return view('layout/panel', $data);
    }
}