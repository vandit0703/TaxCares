<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstFilingTableModel;

class DocumentsIssuedController extends BaseController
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
            $rows = $tableModel->loadTableData($filingId, 'doc_issue');
        }

        $data['rows']        = $rows;
        $data['returnType']  = $returnType;
        $data['gstBaseUrl']  = site_url($returnType === 'GSTR1A' ? 'gst/gstr1a' : 'gst');
        $data['pageTitle']   = 'Documents Issued';
        $data['contentView'] = 'taxation/gst/documents_issued_table';
        $data['breadcrumb']  = [['label' => 'GST Filing', 'url' => 'tax/gst-invoice'], ['label' => 'Documents Issued', 'url' => '']];

        return view('layout/panel', $data);
    }
}