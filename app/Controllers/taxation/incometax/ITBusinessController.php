<?php

namespace App\Controllers\taxation\incometax;

use App\Controllers\BaseController;

class ITBusinessController extends BaseController
{
    public function index()
    {
        $data['page_title'] = 'Business Income Tax | 1taxCAres';
        $selectedPlan = strtolower((string) $this->request->getGet('plan'));
        $planMap = [
            'premium' => [
                'name' => 'ITR Premium',
                'badge' => 'Most Popular',
                'summary' => 'Premium ITR support for business, professional, and more complex return scenarios.',
                'highlight' => 'This page matches the Premium plan route selected from Pricing.',
            ],
        ];
        $data['selectedPlanKey'] = isset($planMap[$selectedPlan]) ? $selectedPlan : null;
        $data['selectedPlan'] = $data['selectedPlanKey'] ? $planMap[$data['selectedPlanKey']] : null;

        return view('layout/header', $data)
            . view('taxation/incometax/it_business', $data)
            . view('layout/footer');
    }
}
