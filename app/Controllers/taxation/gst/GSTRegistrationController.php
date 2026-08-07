<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;

class GSTRegistrationController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'GST Registration | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('taxation/gst/gst_registration', $data)
            . view('layout/footer');
    }
}
