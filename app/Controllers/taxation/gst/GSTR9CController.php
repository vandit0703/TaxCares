<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;

class GSTR9CController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'GSTR-9C Audit | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('taxation/gst/gstr9c', $data)
            . view('layout/footer');
    }
}
