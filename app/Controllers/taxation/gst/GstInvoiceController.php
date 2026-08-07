<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstFilingModel;
use App\Models\GstFilingTableModel;

class GstInvoiceController extends BaseController
{
    public function index()
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        $rows = [];
        $meta = ['gstin' => '', 'fp' => ''];

        if ($filingId > 0) {
            $tableModel = new GstFilingTableModel();
            $rows = $tableModel->loadTableData($filingId, 'b2b');

            $filingModel = new GstFilingModel();
            $userId = (int) session()->get('user_id');
            $filing = $filingModel->getFilingForUser($filingId, $userId);
            if ($filing) {
                $meta = ['gstin' => $filing['gstin'] ?? '', 'fp' => $filing['filing_period'] ?? ''];
            }
        }

        $data['rows']        = $rows;
        $data['meta']        = $meta;
        $data['pageTitle']   = 'B2B Invoices';
        $data['contentView'] = 'taxation/gst/b2b_invoice';
        $data['breadcrumb']  = [['label' => 'GST Filing', 'url' => 'tax/gst-invoice'], ['label' => 'B2B Invoices', 'url' => '']];

        return view('layout/panel', $data);
    }
}