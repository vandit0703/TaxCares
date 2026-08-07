<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;

class GSTNoticesController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'GST Notices | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('taxation/gst/gst_notices', $data)
            . view('layout/footer');
    }
}
