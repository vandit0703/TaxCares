<?php

namespace App\Controllers\aboutus;

use App\Controllers\BaseController;

class AboutController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'About Us | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('aboutus/about', $data)
            . view('layout/footer');
    }
}
