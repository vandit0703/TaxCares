<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;

class GSTFilingController extends BaseController
{
    public function index()
    {
        $data['page_title'] = 'GST Filing | 1taxCAres';
        $selectedPlan = strtolower((string) $this->request->getGet('plan'));
        $planMap = [
            'bronze' => [
                'name' => 'Bronze',
                'badge' => 'Starter',
                'summary' => 'Essential GST compliance with dashboard visibility and dependable monthly execution.',
                'highlight' => 'Best for lean filing operations and predictable compliance routines.',
            ],
            'gold' => [
                'name' => 'Gold',
                'badge' => 'Growth',
                'summary' => 'Deeper reporting, stronger reconciliation, and better visibility for growing businesses.',
                'highlight' => 'Most popular choice for businesses that need richer GST analysis and support.',
            ],
            'platinum' => [
                'name' => 'Platinum',
                'badge' => 'Scale',
                'summary' => 'Advanced GST workflows with invoice generation, executive visibility, and premium support.',
                'highlight' => 'Best for high-volume or multi-layer operations that need deeper oversight.',
            ],
        ];
        $data['selectedPlanKey'] = isset($planMap[$selectedPlan]) ? $selectedPlan : null;
        $data['selectedPlan'] = $data['selectedPlanKey'] ? $planMap[$data['selectedPlanKey']] : null;

        return view('layout/header', $data)
            . view('taxation/gst/gst_coming_soon', $data)
            . view('layout/footer');
    }
}
