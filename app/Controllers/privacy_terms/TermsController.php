<?php

namespace App\Controllers\privacy_terms;

use App\Controllers\BaseController;

class TermsController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'Terms & Conditions | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('privacy_terms/terms_condition', $data)
            . view('layout/footer');
    }
}
