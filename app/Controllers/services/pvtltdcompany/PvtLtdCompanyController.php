<?php

namespace App\Controllers\services\pvtltdcompany;

use App\Controllers\BaseController;

class PvtLtdCompanyController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Private Limited Company Registration',
        ];
        
        // Render layout
        return view('layout/header', $data)
            . view('services/pvtltdcompany/pvtltd_company', $data)
            . view('layout/footer');
    }
}
