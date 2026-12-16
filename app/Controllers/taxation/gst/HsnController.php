<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstFilingTableModel;

class HsnController extends BaseController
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
            $rows = $tableModel->loadTableData($filingId, 'hsn');
        }

        $data['rows']        = $rows;
        $data['returnType']  = $returnType;
        $data['gstBaseUrl']  = site_url($returnType === 'GSTR1A' ? 'gst/gstr1a' : 'gst');
        $data['pageTitle']   = 'HSN Summary';
        $data['contentView'] = 'taxation/gst/hsn_table';
        $data['breadcrumb']  = [['label' => 'GST Filing', 'url' => 'tax/gst-invoice'], ['label' => 'HSN Summary', 'url' => '']];

        return view('layout/panel', $data);
    }
}