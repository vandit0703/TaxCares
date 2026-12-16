<?php

namespace App\Models;

use CodeIgniter\Model;

class CaAssistanceRequestModel extends Model
{
    public const SERVICES = [
        'income-tax' => 'Income Tax',
        'capital-gains-tax' => 'Capital Gains Tax',
        'gst' => 'GST',
        'service-tax' => 'Service Tax',
        'vat' => 'VAT',
        'corporate-tax' => 'Corporate Tax',
        'property-tax' => 'Property Tax',
        'audit' => 'Audit',
        'professional-tax' => 'Professional Tax',
    ];

    public const PREFERRED_TIMES = [
        'morning' => 'Morning (9 AM - 12 PM)',
        'midday' => 'Midday (12 PM - 3 PM)',
        'afternoon' => 'Afternoon (3 PM - 6 PM)',
        'evening' => 'Evening (6 PM - 8 PM)',
    ];

    protected $table = 'ca_assistance_requests';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'customer_name',
        'mobile',
        'service_key',
        'description',
        'preferred_time',
        'availability',
        'status',
        'admin_notes',
        'ip_address',
        'user_agent',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function createRequest(array $data): int
    {
        $this->insert($data);

        return (int) $this->getInsertID();
    }
}