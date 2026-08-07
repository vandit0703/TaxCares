<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteInquiryModel extends Model
{
    protected $table            = 'website_inquiries';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'user_id',
        'full_name',
        'email',
        'mobile',
        'company_name',
        'state',
        'preferred_time',
        'service_interest',
        'message',
        'attachment_name',
        'attachment_path',
        'source_page',
        'source_form',
        'source_route',
        'status',
        'callback_answered',
        'callback_answer',
        'assigned_to',
        'last_updated_by',
        'itr_username',
        'itr_password',
        'is_spam',
        'reviewed_at',
        'admin_notes',
        'ip_address',
        'user_agent',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function createInquiry(array $data): int
    {
        $this->insert($data);

        return (int) $this->getInsertID();
    }

    public function getRecent(int $limit = 50): array
    {
        return $this->orderBy('created_at', 'DESC')->findAll($limit);
    }

    public function getByStatus(string $status, int $limit = 50): array
    {
        return $this->where('status', $status)
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }

    public function markStatus(int $id, string $status, ?string $adminNotes = null): bool
    {
        $data = ['status' => $status];

        if ($adminNotes !== null) {
            $data['admin_notes'] = $adminNotes;
        }

        if (in_array($status, ['reviewed', 'contacted', 'closed'], true)) {
            $data['reviewed_at'] = date('Y-m-d H:i:s');
        }

        return $this->update($id, $data);
    }
}