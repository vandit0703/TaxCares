<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;

class GSTR9Controller extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'GSTR-9 Filing | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('taxation/gst/gstr9', $data)
            . view('layout/footer');
    }
}
