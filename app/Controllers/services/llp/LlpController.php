<?php

namespace App\Controllers\services\llp;

use App\Controllers\BaseController;

class LlpController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'LLP Registration | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('services/llp/llp', $data)
            . view('layout/footer');
    }
}
