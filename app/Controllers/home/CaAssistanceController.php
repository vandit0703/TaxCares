<?php

namespace App\Controllers\home;

use App\Controllers\BaseController;
use App\Services\CaAssistanceRequestService;

class CaAssistanceController extends BaseController
{
    public function submit()
    {
        $input = $this->request->getPost();
        $result = (new CaAssistanceRequestService())->submit($input, [
            'user_id' => session()->get('user_id'),
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string) $this->request->getUserAgent(),
        ]);
        $redirect = site_url('/') . '#ca-assistance';

        if (! ($result['ok'] ?? false)) {
            return redirect()->to($redirect)
                ->withInput()
                ->with('ca_assistance_errors', $result['errors'] ?? [])
                ->with('ca_assistance_old', $input)
                ->with('ca_assistance_open', true);
        }

        return redirect()->to($redirect)
            ->with('ca_assistance_success', 'Your CA assistance request has been received. Our team will contact you shortly.');
    }
}