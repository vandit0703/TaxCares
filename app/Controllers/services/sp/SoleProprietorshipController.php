<?php

namespace App\Controllers\services\sp;

use App\Controllers\BaseController;

class SoleProprietorshipController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'Sole Proprietorship | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('services/sp/sole_proprietorship', $data)
            . view('layout/footer');
    }
}
