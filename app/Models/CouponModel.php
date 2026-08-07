<?php

namespace App\Models;

use CodeIgniter\Model;

class CouponModel extends Model
{
    protected $table            = 'coupons';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'coupon_code',
        'discount_percentage',
        'coupon_type',
        'status',
        'description',
    ];

    public function searchAndPaginate(array $filters = [], int $perPage = 15): array
    {
        $builder = $this;

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder = $builder->groupStart()
                ->like('coupon_code', $q)
                ->orLike('description', $q)
                ->groupEnd();
        }

        if (! empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'], true)) {
            $builder = $builder->where('status', $filters['status']);
        }

        if (! empty($filters['type']) && in_array($filters['type'], ['itr', 'gstr'], true)) {
            $builder = $builder->where('coupon_type', $filters['type']);
        }

        return [
            'coupons' => $builder->orderBy('created_at', 'DESC')->paginate($perPage),
            'pager'   => $builder->pager,
        ];
    }
}
