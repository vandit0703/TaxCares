<?php

namespace App\Models;

use CodeIgniter\Model;

class GstFilingLogModel extends Model
{
    protected $table            = 'gst_filing_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'filing_id',
        'step',
        'status',
        'request_url',
        'request_headers',
        'request_payload',
        'response_headers',
        'response_body',
        'response_time',
        'error_code',
        'error_message',
        'reference_id',
        'arn',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}
