<?php

namespace App\Controllers\admin;

use App\Models\AdminSettingModel;
use App\Services\AdminActivityLogger;

class SettingsController extends AdminBaseController
{
    private AdminSettingModel $settingModel;
    private AdminActivityLogger $activityLogger;

    public function __construct()
    {
        $this->settingModel = new AdminSettingModel();
        $this->activityLogger = new AdminActivityLogger();
    }

    public function index()
    {
        if ($redirect = $this->authorize('settings.view')) {
            return $redirect;
        }

        $settings = [];
        foreach ($this->settingModel->orderBy('setting_group', 'ASC')->orderBy('setting_key', 'ASC')->findAll() as $row) {
            $settings[$row['setting_group']][] = $row;
        }

        return $this->render('admin/settings/index', [
            'pageTitle' => 'Settings',
            'breadcrumb' => [['label' => 'Settings', 'url' => '']],
            'settings' => $settings,
        ]);
    }

    public function update()
    {
        if ($redirect = $this->authorize('settings.manage')) {
            return $redirect;
        }

        $payload = (array) $this->request->getPost('settings');
        foreach ($payload as $id => $value) {
            $this->settingModel->update((int) $id, ['setting_value' => is_array($value) ? json_encode($value) : (string) $value]);
        }
        $this->activityLogger->log('update', 'settings', 'Updated admin settings.', 'admin_setting', null, ['count' => count($payload)]);

        return redirect()->to(site_url('admin/settings'))->with('success', 'Settings updated successfully.');
    }
}