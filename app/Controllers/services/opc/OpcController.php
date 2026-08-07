<?php

namespace App\Controllers\services\opc;

use App\Controllers\BaseController;

class OpcController extends BaseController
{
    public function index()
    {
        // Minimal data (add more later if needed)
        $data['page_title'] = 'One Person Company | 1taxCAres';

        // Render layout
        return view('layout/header', $data)
            . view('services/opc/opc', $data)
            . view('layout/footer');
    }
}
