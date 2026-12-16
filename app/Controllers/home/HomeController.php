<?php

namespace App\Controllers\home;

use App\Controllers\BaseController;

class HomeController extends BaseController
{
    public function index()
    {
        // Render layout - Header, content, footer
        $homeData = [
            'caAssistanceSuccess' => session()->getFlashdata('ca_assistance_success'),
            'caAssistanceErrors' => session()->getFlashdata('ca_assistance_errors') ?? [],
            'caAssistanceOld' => session()->getFlashdata('ca_assistance_old') ?? [],
            'caAssistanceReopen' => (bool) session()->getFlashdata('ca_assistance_open'),
        ];

        return view('layout/header', ['title' => 'Home'])
            . view('home/home', $homeData)
            . view('layout/footer');
    }
}
