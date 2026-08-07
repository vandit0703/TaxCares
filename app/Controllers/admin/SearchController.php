<?php

namespace App\Controllers\admin;

use Config\Database;

class SearchController extends AdminBaseController
{
    public function index()
    {
        if ($redirect = $this->authorize('dashboard.view')) {
            return $redirect;
        }

        $query = trim((string) $this->request->getGet('q'));
        $db = Database::connect();
        $results = [
            'adminUsers' => [],
            'users' => [],
            'inquiries' => [],
            'itrFilings' => [],
        ];

        if ($query !== '') {
            $results['adminUsers'] = $db->table('admin_users')
                ->like('email', $query)
                ->orLike('name', $query)
                ->limit(5)
                ->get()
                ->getResultArray();

            $results['users'] = $db->table('users')
                ->groupStart()
                    ->like('email', $query)
                    ->orLike('name', $query)
                    ->orLike('phone', $query)
                ->groupEnd()
                ->limit(5)
                ->get()
                ->getResultArray();

            $results['inquiries'] = $db->table('website_inquiries')
                ->groupStart()
                    ->like('full_name', $query)
                    ->orLike('email', $query)
                    ->orLike('service_interest', $query)
                ->groupEnd()
                ->limit(5)
                ->get()
                ->getResultArray();

            $results['itrFilings'] = $db->table('itr_filings')
                ->select('itr_filings.*, users.email')
                ->join('users', 'users.id = itr_filings.user_id', 'left')
                ->groupStart()
                    ->like('itr_filings.financial_year', $query)
                    ->orLike('users.email', $query)
                ->groupEnd()
                ->limit(5)
                ->get()
                ->getResultArray();
        }

        return $this->render('admin/search/index', [
            'pageTitle' => 'Search',
            'breadcrumb' => [['label' => 'Search', 'url' => '']],
            'query' => $query,
            'results' => $results,
        ]);
    }
}