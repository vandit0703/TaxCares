<?php

namespace App\Controllers\services\aofr;

use App\Controllers\BaseController;

class AnyOtherFirmRegistrationController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'Any Other Firm Registration | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('services/afr/afr', $data)
            . view('layout/footer');
    }
}
