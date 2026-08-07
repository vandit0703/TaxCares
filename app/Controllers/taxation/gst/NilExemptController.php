<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstFilingTableModel;

class NilExemptController extends BaseController
{
    public function index()
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        $rows = [];

        if ($filingId > 0) {
            $tableModel = new GstFilingTableModel();
            $rows = $tableModel->loadTableData($filingId, 'nil');
        }

        $data['rows']        = $rows;
        $data['pageTitle']   = 'Nil / Exempt Supplies';
        $data['contentView'] = 'taxation/gst/nil_exempt_table';
        $data['breadcrumb']  = [['label' => 'GST Filing', 'url' => 'tax/gst-invoice'], ['label' => 'Nil / Exempt', 'url' => '']];

        return view('layout/panel', $data);
    }
}