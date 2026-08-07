<?php

namespace App\Controllers\developer;

use App\Controllers\BaseController;
use App\Models\AdminSettingModel;

class DeveloperController extends BaseController
{
    private function checkAuth()
    {
        if (session()->get('is_developer_logged_in') !== true) {
            return false;
        }
        return true;
    }

    public function login()
    {
        if (session()->get('is_developer_logged_in') === true) {
            return redirect()->to(site_url('developer/settings'));
        }

        return view('developer/login');
    }

    public function processLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Developer Credentials
        $devUser = 'developer';
        $devPass = 'dev@1taxcares123';

        if ($username === $devUser && $password === $devPass) {
            session()->set('is_developer_logged_in', true);
            return redirect()->to(site_url('developer/settings'))->with('success', 'Logged in as Developer successfully.');
        }

        return redirect()->to(site_url('developer/login'))->withInput()->with('error', 'Invalid developer credentials.');
    }

    public function settings()
    {
        if (!$this->checkAuth()) {
            return redirect()->to(site_url('developer/login'))->with('error', 'Please log in to access developer settings.');
        }

        $settingModel = new AdminSettingModel();

        $data = [
            'razorpay_env'            => $settingModel->getValue('razorpay_env', 'testing'),
            'razorpay_test_key_id'     => $settingModel->getValue('razorpay_test_key_id', 'rzp_test_Sx8Gf7SvXEuzAz'),
            'razorpay_test_key_secret' => $settingModel->getValue('razorpay_test_key_secret', 'n3PzIoqG0MC7otiTfdH340PA'),
            'razorpay_live_key_id'     => $settingModel->getValue('razorpay_live_key_id', 'rzp_live_TBl9H1a3k0slh5'),
            'razorpay_live_key_secret' => $settingModel->getValue('razorpay_live_key_secret', 'mksDGRaX6q5ORFEI3sVRc1ib'),
            'razorpay_webhook_secret'  => $settingModel->getValue('razorpay_webhook_secret', ''),
            'itr_business_plan_price'  => $settingModel->getValue('itr_business_plan_price', '10'),
            'itr_standard_plan_price'  => $settingModel->getValue('itr_standard_plan_price', '10'),
        ];

        return view('developer/settings', $data);
    }

    public function saveSettings()
    {

    

        if (!$this->checkAuth()) {
            return redirect()->to(site_url('developer/login'))->with('error', 'Please log in to save settings.');
        }

        $settingModel = new AdminSettingModel();

        $keys = [
            'razorpay_env',
            'razorpay_test_key_id',
            'razorpay_test_key_secret',
            'razorpay_live_key_id',
            'razorpay_live_key_secret',
            'razorpay_webhook_secret',
            'itr_business_plan_price',
            'itr_standard_plan_price',
        ];

        foreach ($keys as $key) {
            $value = trim((string) $this->request->getPost($key));
            $existing = $settingModel->where('setting_key', $key)->first();
            
            if ($existing) {
                $settingModel->update($existing['id'], ['setting_value' => $value]);
            } else {
                $settingModel->insert([
                    'setting_key'   => $key,
                    'setting_value' => $value,
                    'setting_type'  => 'string',
                    'setting_group' => 'developer',
                    'is_public'     => 0
                ]);
            }
        }

        return redirect()->to(site_url('developer/settings'))->with('success', 'Developer settings saved successfully.');
    }

    public function logout()
    {
        session()->remove('is_developer_logged_in');
        return redirect()->to(site_url('developer/login'))->with('success', 'Logged out from developer panel.');
    }
}
