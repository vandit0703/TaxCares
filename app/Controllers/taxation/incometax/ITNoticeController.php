<?php

namespace App\Controllers\taxation\incometax;

use App\Controllers\BaseController;

class ITNoticeController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'Income Tax Notices | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('taxation/incometax/it_notice', $data)
            . view('layout/footer');
    }
}
