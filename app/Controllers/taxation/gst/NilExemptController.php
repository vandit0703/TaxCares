<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstFilingTableModel;

class NilExemptController extends BaseController
{
    public function index(string $returnType = 'GSTR1')
    {
        $returnType = strtoupper(trim($returnType)) === 'GSTR1A' ? 'GSTR1A' : 'GSTR1';
        $filingId = (int) session()->get('gst_active_filing_id_' . $returnType);
        if ($filingId <= 0 && $returnType === 'GSTR1') {
            $filingId = (int) session()->get('gst_active_filing_id');
        }
        $rows = [];

        if ($filingId > 0) {
            $tableModel = new GstFilingTableModel();
            $rows = $tableModel->loadTableData($filingId, 'nil');
        }

        $data['rows']        = $rows;
        $data['returnType']  = $returnType;
        $data['gstBaseUrl']  = site_url($returnType === 'GSTR1A' ? 'gst/gstr1a' : 'gst');
        $data['pageTitle']   = 'Nil / Exempt Supplies';
        $data['contentView'] = 'taxation/gst/nil_exempt_table';
        $data['breadcrumb']  = [['label' => 'GST Filing', 'url' => 'tax/gst-invoice'], ['label' => 'Nil / Exempt', 'url' => '']];

        return view('layout/panel', $data);
    }
}