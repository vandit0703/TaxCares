<?php

namespace App\Controllers\Pricing;

use App\Controllers\BaseController;

class PricingController extends BaseController
{
    public function index()
    {
        $data['title'] = 'Pricing';

        return view('layout/header', $data)
            . view('pricing/pricing_page', $data)
            . view('layout/footer');
    }
}