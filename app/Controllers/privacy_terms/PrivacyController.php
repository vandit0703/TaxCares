<?php

namespace App\Controllers\privacy_terms;

use App\Controllers\BaseController;

class PrivacyController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'Privacy Policy | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('privacy_terms/privacy_policy', $data)
            . view('layout/footer');
    }
}
