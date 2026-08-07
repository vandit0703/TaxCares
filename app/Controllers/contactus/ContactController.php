<?php

namespace App\Controllers\contactus;

use App\Controllers\BaseController;

class ContactController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'Contact Us | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('contact/contact', $data)
            . view('layout/footer');
    }
}
