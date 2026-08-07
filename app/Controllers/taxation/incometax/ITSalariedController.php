<?php

namespace App\Controllers\taxation\incometax;

use App\Controllers\BaseController;

class ITSalariedController extends BaseController
{
    public function index()
    {
        $data['page_title'] = 'Salaried Income Tax | 1taxCAres';
        $selectedPlan = strtolower((string) $this->request->getGet('plan'));
        $planMap = [
            'basic' => [
                'name' => 'ITR Basic',
                'badge' => 'For salaried filers',
                'summary' => 'A guided salaried filing flow with regime comparison, document review, and fast closure.',
                'highlight' => 'This page matches the Basic plan flow selected from Pricing.',
            ],
        ];
        $data['selectedPlanKey'] = isset($planMap[$selectedPlan]) ? $selectedPlan : null;
        $data['selectedPlan'] = $data['selectedPlanKey'] ? $planMap[$data['selectedPlanKey']] : null;

        return view('layout/header', $data)
            . view('taxation/incometax/it_salaried', $data)
            . view('layout/footer');
    }
}
