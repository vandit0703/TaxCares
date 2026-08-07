<?php

namespace App\Controllers\admin;

use App\Models\PaymentModel;
use Config\Database;

class PaymentsController extends AdminBaseController
{
    public function index()
    {
        if ($redirect = $this->authorize('itr.view')) {
            return $redirect;
        }

        $paymentsModel = new PaymentModel();
        
        // Sum total captured earnings (in INR)
        $db = Database::connect();
        $totalPaise = $db->table('itr_payments')
            ->where('payment_status', 'captured')
            ->selectSum('amount_paise')
            ->get()
            ->getRowArray()['amount_paise'] ?? 0;
            
        $totalEarnings = (float)($totalPaise / 100);

        // Count captured payments
        $totalCount = $db->table('itr_payments')
            ->where('payment_status', 'captured')
            ->countAllResults();

        // Paginate payments list
        $payments = $paymentsModel->select('itr_payments.*, users.name as user_name, users.email as user_email, itr_filings.financial_year, itr_filings.assessment_year')
            ->join('users', 'users.id = itr_payments.user_id', 'left')
            ->join('itr_filings', 'itr_filings.id = itr_payments.filing_id', 'left')
            ->orderBy('itr_payments.created_at', 'DESC')
            ->paginate($this->perPage(), 'default');

        $data = [
            'pageTitle'     => 'Payments & Earnings',
            'totalEarnings' => $totalEarnings,
            'totalCount'    => $totalCount,
            'payments'      => $payments,
            'pager'         => $paymentsModel->pager,
            'breadcrumb'    => [
                ['label' => 'Dashboard', 'url' => site_url('admin/dashboard')],
                ['label' => 'Payments', 'url' => '']
            ]
        ];

        return $this->render('admin/payments/index', $data);
    }
}
