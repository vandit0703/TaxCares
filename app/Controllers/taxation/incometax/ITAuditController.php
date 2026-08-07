<?php

namespace App\Controllers\taxation\incometax;

use App\Controllers\BaseController;

class ITAuditController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'Income Tax Audit | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('taxation/incometax/it_audit', $data)
            . view('layout/footer');
    }
}
