<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstFilingTableModel;

class DocumentsIssuedController extends BaseController
{
    public function index()
    {
        $filingId = (int) session()->get('gst_active_filing_id');
        $rows = [];

        if ($filingId > 0) {
            $tableModel = new GstFilingTableModel();
            $rows = $tableModel->loadTableData($filingId, 'doc_issue');
        }

        $data['rows']        = $rows;
        $data['pageTitle']   = 'Documents Issued';
        $data['contentView'] = 'taxation/gst/documents_issued_table';
        $data['breadcrumb']  = [['label' => 'GST Filing', 'url' => 'tax/gst-invoice'], ['label' => 'Documents Issued', 'url' => '']];

        return view('layout/panel', $data);
    }
}