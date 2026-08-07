<?php

namespace App\Controllers\admin;

use App\Models\CouponModel;
use App\Services\AdminActivityLogger;

class CouponsController extends AdminBaseController
{
    private CouponModel $couponModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->couponModel = new CouponModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('coupons.view')) {
            return $redirect;
        }

        $filters = [
            'q'      => trim((string) $this->request->getGet('q')),
            'status' => trim((string) $this->request->getGet('status')),
            'type'   => trim((string) $this->request->getGet('type')),
        ];

        $result = $this->couponModel->searchAndPaginate($filters, $this->perPage());

        if ($this->request->getGet('export') === 'csv') {
            $exportBuilder = clone $this->couponModel;
            if (! empty($filters['q'])) {
                $q = $filters['q'];
                $exportBuilder->groupStart()
                    ->like('coupon_code', $q)
                    ->orLike('description', $q)
                    ->groupEnd();
            }
            if (! empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'], true)) {
                $exportBuilder->where('status', $filters['status']);
            }
            if (! empty($filters['type']) && in_array($filters['type'], ['itr', 'gstr'], true)) {
                $exportBuilder->where('coupon_type', $filters['type']);
            }

            $rows = $exportBuilder->orderBy('created_at', 'DESC')->findAll();

            return $this->csvResponse('coupons.csv', array_map(static function (array $row): array {
                return [
                    'id'                  => $row['id'],
                    'coupon_code'         => $row['coupon_code'],
                    'discount_percentage' => $row['discount_percentage'] . '%',
                    'coupon_type'         => strtoupper($row['coupon_type']),
                    'status'              => ucfirst($row['status']),
                    'description'         => $row['description'] ?? '',
                    'created_at'          => $row['created_at'] ?? '',
                ];
            }, $rows));
        }

        return $this->render('admin/coupons/index', [
            'pageTitle'  => 'Coupons & Discounts',
            'breadcrumb' => [['label' => 'Coupons & Discounts', 'url' => '']],
            'coupons'    => $result['coupons'],
            'pager'      => $result['pager'],
            'filters'    => $filters,
        ]);
    }

    public function create()
    {
        if ($redirect = $this->authorize('coupons.manage')) {
            return $redirect;
        }

        return $this->render('admin/coupons/form', [
            'pageTitle'  => 'Create Coupon',
            'breadcrumb' => [
                ['label' => 'Coupons & Discounts', 'url' => 'admin/coupons'],
                ['label' => 'Create', 'url' => ''],
            ],
            'coupon'     => null,
        ]);
    }

    public function store()
    {
        if ($redirect = $this->authorize('coupons.manage')) {
            return $redirect;
        }

        $code        = strtoupper(trim((string) $this->request->getPost('coupon_code')));
        $discount    = (float) $this->request->getPost('discount_percentage');
        $type        = strtolower(trim((string) $this->request->getPost('coupon_type')));
        $status      = strtolower(trim((string) $this->request->getPost('status'))) ?: 'active';
        $description = trim((string) $this->request->getPost('description'));

        if ($code === '' || mb_strlen($code) < 2 || mb_strlen($code) > 50) {
            return redirect()->back()->withInput()->with('error', 'Coupon code is required and must be between 2 and 50 characters.');
        }

        $existing = $this->couponModel->where('coupon_code', $code)->first();
        if ($existing !== null) {
            return redirect()->back()->withInput()->with('error', 'Coupon code "' . $code . '" already exists.');
        }

        if ($discount <= 0 || $discount > 100) {
            return redirect()->back()->withInput()->with('error', 'Discount percentage must be greater than 0 and up to 100%.');
        }

        if (! in_array($type, ['itr', 'gstr'], true)) {
            return redirect()->back()->withInput()->with('error', 'Select a valid coupon type (ITR or GSTR).');
        }

        if (! in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }

        $couponId = (int) $this->couponModel->insert([
            'coupon_code'         => $code,
            'discount_percentage' => $discount,
            'coupon_type'         => $type,
            'status'              => $status,
            'description'         => $description,
        ]);

        $this->activityLogger->log('create', 'coupons', 'Created coupon ' . $code . ' (' . $discount . '% ' . strtoupper($type) . ').', 'coupon', $couponId);

        return redirect()->to(site_url('admin/coupons'))->with('success', 'Coupon created successfully.');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->authorize('coupons.manage')) {
            return $redirect;
        }

        $coupon = $this->couponModel->find($id);
        if ($coupon === null) {
            return redirect()->to(site_url('admin/coupons'))->with('error', 'Coupon not found.');
        }

        return $this->render('admin/coupons/form', [
            'pageTitle'  => 'Edit Coupon',
            'breadcrumb' => [
                ['label' => 'Coupons & Discounts', 'url' => 'admin/coupons'],
                ['label' => 'Edit', 'url' => ''],
            ],
            'coupon'     => $coupon,
        ]);
    }

    public function update(int $id)
    {
        if ($redirect = $this->authorize('coupons.manage')) {
            return $redirect;
        }

        $coupon = $this->couponModel->find($id);
        if ($coupon === null) {
            return redirect()->to(site_url('admin/coupons'))->with('error', 'Coupon not found.');
        }

        $code        = strtoupper(trim((string) $this->request->getPost('coupon_code')));
        $discount    = (float) $this->request->getPost('discount_percentage');
        $type        = strtolower(trim((string) $this->request->getPost('coupon_type')));
        $status      = strtolower(trim((string) $this->request->getPost('status'))) ?: 'active';
        $description = trim((string) $this->request->getPost('description'));

        if ($code === '' || mb_strlen($code) < 2 || mb_strlen($code) > 50) {
            return redirect()->back()->withInput()->with('error', 'Coupon code is required and must be between 2 and 50 characters.');
        }

        $existing = $this->couponModel->where('coupon_code', $code)->where('id !=', $id)->first();
        if ($existing !== null) {
            return redirect()->back()->withInput()->with('error', 'Coupon code "' . $code . '" already exists.');
        }

        if ($discount <= 0 || $discount > 100) {
            return redirect()->back()->withInput()->with('error', 'Discount percentage must be greater than 0 and up to 100%.');
        }

        if (! in_array($type, ['itr', 'gstr'], true)) {
            return redirect()->back()->withInput()->with('error', 'Select a valid coupon type (ITR or GSTR).');
        }

        if (! in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }

        $this->couponModel->update($id, [
            'coupon_code'         => $code,
            'discount_percentage' => $discount,
            'coupon_type'         => $type,
            'status'              => $status,
            'description'         => $description,
        ]);

        $this->activityLogger->log('update', 'coupons', 'Updated coupon ' . $code . ' (' . $discount . '% ' . strtoupper($type) . ').', 'coupon', $id);

        return redirect()->to(site_url('admin/coupons'))->with('success', 'Coupon updated successfully.');
    }

    public function updateStatus(int $id)
    {
        if ($redirect = $this->authorize('coupons.manage')) {
            return $redirect;
        }

        $coupon = $this->couponModel->find($id);
        if ($coupon === null) {
            return redirect()->to(site_url('admin/coupons'))->with('error', 'Coupon not found.');
        }

        $status = trim((string) $this->request->getPost('status'));
        if (! in_array($status, ['active', 'inactive'], true)) {
            return redirect()->back()->with('error', 'Invalid status provided.');
        }

        $this->couponModel->update($id, ['status' => $status]);
        $this->activityLogger->log('status_change', 'coupons', 'Updated coupon ' . $coupon['coupon_code'] . ' status to ' . $status . '.', 'coupon', $id);

        return redirect()->to(site_url('admin/coupons'))->with('success', 'Coupon status updated successfully.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->authorize('coupons.manage')) {
            return $redirect;
        }

        $coupon = $this->couponModel->find($id);
        if ($coupon === null) {
            return redirect()->to(site_url('admin/coupons'))->with('error', 'Coupon not found.');
        }

        $this->couponModel->delete($id);
        $this->activityLogger->log('delete', 'coupons', 'Deleted coupon ' . $coupon['coupon_code'] . '.', 'coupon', $id);

        return redirect()->to(site_url('admin/coupons'))->with('success', 'Coupon deleted successfully.');
    }
}
