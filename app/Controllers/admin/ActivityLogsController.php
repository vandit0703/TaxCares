<?php

namespace App\Controllers\admin;

use App\Models\AdminActivityLogModel;

class ActivityLogsController extends AdminBaseController
{
    private AdminActivityLogModel $activityLogModel;

    public function __construct()
    {
        $this->activityLogModel = new AdminActivityLogModel();
    }

    public function index()
    {
        if ($redirect = $this->authorize('activity_logs.view')) {
            return $redirect;
        }

        $module = trim((string) $this->request->getGet('module'));
        $action = trim((string) $this->request->getGet('action'));
        $builder = $this->activityLogModel
            ->select('admin_activity_logs.*, admin_users.name AS admin_name')
            ->join('admin_users', 'admin_users.id = admin_activity_logs.admin_user_id', 'left')
            ->orderBy('admin_activity_logs.created_at', 'DESC');

        if ($module !== '') {
            $builder->where('admin_activity_logs.module', $module);
        }
        if ($action !== '') {
            $builder->where('admin_activity_logs.action', $action);
        }

        $logs = $builder->paginate($this->perPage());
        if ($this->request->getGet('export') === 'csv') {
            return $this->csvResponse('admin-activity-logs.csv', array_map(static function (array $row): array {
                return [
                    'created_at' => $row['created_at'] ?? '',
                    'admin_name' => $row['admin_name'] ?? '',
                    'module' => $row['module'],
                    'action' => $row['action'],
                    'description' => $row['description'],
                ];
            }, $builder->findAll()));
        }

        return $this->render('admin/activity_logs/index', [
            'pageTitle' => 'Activity Logs',
            'breadcrumb' => [['label' => 'Activity Logs', 'url' => '']],
            'logs' => $logs,
            'pager' => $this->activityLogModel->pager,
            'filters' => ['module' => $module, 'action' => $action],
        ]);
    }
}