<?php

namespace App\Controllers\home;

use App\Controllers\BaseController;

class HomeController extends BaseController
{
    public function index()
    {
        // Render layout - Header, content, footer
        return view('layout/header', ['title' => 'Home'])
            . view('home/home')
            . view('layout/footer');
    }
}
