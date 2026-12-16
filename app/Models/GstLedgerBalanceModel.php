<?php

namespace App\Models;

use CodeIgniter\Model;

class GstLedgerBalanceModel extends Model
{
    protected $table = 'gst_ledger_balances';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'party_id',
        'gstin',
        'client_id',
        'ledger_type',
        'period_code',
        'from_date',
        'to_date',
        'registration_date',
        'igst_balance',
        'cgst_balance',
        'sgst_balance',
        'cess_balance',
        'provider_http_status',
        'provider_status',
        'response_payload',
        'fetched_at',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = false;
}