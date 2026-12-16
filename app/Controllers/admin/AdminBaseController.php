<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\AdminActivityLogModel;
use App\Models\AdminSettingModel;
use App\Models\WebsiteInquiryModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

abstract class AdminBaseController extends BaseController
{
    protected function authorize(string $permission): RedirectResponse|ResponseInterface|null
    {
        helper('admin_auth');

        if (! admin_can($permission)) {
            return redirect()->to(site_url('admin/dashboard'))
                ->with('error', 'You do not have permission to access that section.');
        }

        return null;
    }

    protected function perPage(): int
    {
        $settingModel = new AdminSettingModel();
        $default = (int) $settingModel->getValue('default_items_per_page', 15);
        $requested = (int) $this->request->getGet('per_page');
        $value = $requested > 0 ? $requested : $default;

        return max(10, min($value, 100));
    }

    protected function render(string $contentView, array $data = []): string
    {
        helper('admin_auth');

        $activityModel = new AdminActivityLogModel();
        $inquiryModel = new WebsiteInquiryModel();
        $db = \Config\Database::connect();
        $admin = current_admin() ?? [];

        $viewData = array_merge([
            'title' => $data['pageTitle'] ?? 'Admin Panel',
            'pageTitle' => $data['pageTitle'] ?? 'Admin Panel',
            'breadcrumb' => $data['breadcrumb'] ?? [],
            'contentView' => $contentView,
            'adminUser' => $admin,
            'adminAlerts' => [
                [
                    'label' => 'New inquiries',
                    'count' => $inquiryModel->where('status', 'new')->countAllResults(),
                    'url' => site_url('admin/inquiries'),
                ],
                [
                    'label' => 'CA assistance requests',
                    'count' => $db->tableExists('ca_assistance_requests')
                        ? (int) $db->table('ca_assistance_requests')->where('status', 'new')->countAllResults()
                        : 0,
                    'url' => site_url('admin/ca-assistance-requests'),
                ],
            ],
            'recentAdminActivities' => $activityModel->recent(8),
        ], $data);

        return view('layout/admin_panel', $viewData);
    }

    protected function csvResponse(string $filename, array $rows): ResponseInterface
    {
        $handle = fopen('php://temp', 'r+');
        if ($rows !== []) {
            fputcsv($handle, array_keys($rows[0]));
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
        }
        rewind($handle);
        $csv = stream_get_contents($handle) ?: '';
        fclose($handle);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }
}