<?php

namespace App\Models;

use CodeIgniter\Model;

class GstRegistrationInquiryModel extends Model
{
    protected $table            = 'gst_registration_inquiries';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'firm_name',
        'address',
        'state',
        'pan_number',
        'mobile',
        'email',
        'nature_of_business',
        'pan_card',
        'aadhaar_card',
        'passport_photo',
        'rent_agreement',
        'business_proof',
        'status',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function createInquiry(array $data): int
    {
        $this->insert($data);
        return (int) $this->getInsertID();
    }

    public function markStatus(int $id, string $status): bool
    {
        return $this->update($id, ['status' => $status]);
    }
}
