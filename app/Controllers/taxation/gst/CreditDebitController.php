<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstFilingModel;
use App\Models\GstFilingTableModel;

class CreditDebitController extends BaseController
{
    public function index(string $returnType = 'GSTR1')
    {
        $returnType = strtoupper(trim($returnType)) === 'GSTR1A' ? 'GSTR1A' : 'GSTR1';
        $filingId = (int) session()->get('gst_active_filing_id_' . $returnType);
        if ($filingId <= 0 && $returnType === 'GSTR1') {
            $filingId = (int) session()->get('gst_active_filing_id');
        }
        $rows = [];
        $meta = ['gstin' => '', 'fp' => ''];

        if ($filingId > 0) {
            $tableModel = new GstFilingTableModel();
            $rows = $tableModel->loadTableData($filingId, 'cdnr');

            $filingModel = new GstFilingModel();
            $userId = (int) session()->get('user_id');
            $filing = $filingModel->getFilingForUser($filingId, $userId);
            if ($filing) {
                $meta = ['gstin' => $filing['gstin'] ?? '', 'fp' => $filing['filing_period'] ?? ''];
            }
        }

        $data['rows']        = $rows;
        $data['meta']        = $meta;
        $data['returnType']  = $returnType;
        $data['gstBaseUrl']  = site_url($returnType === 'GSTR1A' ? 'gst/gstr1a' : 'gst');
        $data['pageTitle']   = 'Credit / Debit Notes';
        $data['contentView'] = 'taxation/gst/credit_debit_table';
        $data['breadcrumb']  = [['label' => 'GST Filing', 'url' => 'tax/gst-invoice'], ['label' => 'Credit / Debit Notes', 'url' => '']];

        return view('layout/panel', $data);
    }
}