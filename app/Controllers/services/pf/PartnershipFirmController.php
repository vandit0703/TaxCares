<?php

namespace App\Controllers\services\pf;

use App\Controllers\BaseController;

class PartnershipFirmController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'Partnership Firm | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('services/pf/partnership_firm', $data)
            . view('layout/footer');
    }
}
