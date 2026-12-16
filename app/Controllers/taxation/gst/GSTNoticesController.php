<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstPartyAuthModel;
use App\Models\GstPartyModel;
use App\Services\GstNoticesService;

class GSTNoticesController extends BaseController
{
    public function index(?int $partyId = null)
    {
        $userId = (int) session()->get('user_id');
        if ($userId <= 0) {
            if ($partyId !== null) {
                return redirect()->to(site_url('login'));
            }

            $data['page_title'] = 'GST Notices | 1taxCAres';
            return view('layout/header', $data)
                . view('taxation/gst/gst_notices', $data)
                . view('layout/footer');
        }

        $partyModel = $this->partyModel();
        $parties = $partyModel->getPartiesForUser($userId);
        if ($partyId === null) {
            $activePartyId = (int) session()->get('gst_active_party_id');
            $partyId = $activePartyId > 0 ? $activePartyId : (int) ($parties[0]['id'] ?? 0);
        }

        $party = $partyId > 0 ? $partyModel->getPartyForUser($partyId, $userId) : null;
        if ($partyId > 0 && $party === null) {
            return $this->response->setStatusCode(404)->setBody('GST customer not found.');
        }

        $data['pageTitle'] = 'Notices & Orders';
        $data['contentView'] = 'taxation/gst/gst_notices_dashboard';
        $data['breadcrumb'] = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => 'Notices & Orders', 'url' => ''],
        ];
        $data['gstParties'] = $parties;
        $data['selectedParty'] = $party;

        return view('layout/panel', $data);
    }

    public function fetch(int $partyId)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'ok' => false,
                'error' => 'Invalid notices request.',
            ]);
        }

        $userId = (int) session()->get('user_id');
        if ($userId <= 0) {
            return $this->noticesJson(401, ['ok' => false, 'error' => 'Please sign in to view GST notices.']);
        }

        $partyModel = $this->partyModel();
        $party = $partyModel->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return $this->noticesJson(404, ['ok' => false, 'error' => 'GST customer not found.']);
        }

        $gstin = strtoupper(trim((string) ($party['party_gstin'] ?? '')));
        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/D', $gstin)) {
            return $this->noticesJson(422, ['ok' => false, 'error' => 'The selected GST customer does not have a valid GSTIN.']);
        }

        $auth = (new GstPartyAuthModel())->getLatestAuth($partyId);
        $authPayload = json_decode((string) ($auth['raw_response'] ?? ''), true);
        $authPayload = is_array($authPayload) ? $authPayload : [];
        $authExpiry = strtotime((string) ($auth['expires_at'] ?? ''));
        if (
            ! is_array($auth)
            || (string) ($authPayload['status_cd'] ?? '') !== '1'
            || $authExpiry === false
            || $authExpiry <= time()
        ) {
            return $this->noticesJson(401, [
                'ok' => false,
                'error' => 'GST authentication is missing or expired. Re-authenticate this customer and try again.',
                'error_code' => 'GST_AUTH_REQUIRED',
            ]);
        }

        $authSession = session()->get('gst_party_auth_' . $userId . '_' . $gstin);
        $authSession = is_array($authSession) ? $authSession : [];
        $email = trim((string) ($authPayload['email'] ?? $authSession['email'] ?? ''));
        if ($email === '') {
            $email = trim((string) config('GstApi')->email);
        }

        $config = config('GstApi');
        $result = (new GstNoticesService($config))->fetch($gstin, $email, [
            'gst_username' => (string) ($party['username'] ?? ''),
            'state_cd' => (string) ($party['state_code'] ?? ''),
            'ip_address' => (string) ($authPayload['ip_usr'] ?? $authSession['ip_address'] ?? ''),
            'txn' => (string) ($authPayload['txn'] ?? $authSession['txn'] ?? ''),
            'client_id' => $config->clientId,
            'client_secret' => $config->clientSecret,
        ]);

        return $this->noticesJson((int) $result['status_code'], $result + ['csrfHash' => csrf_hash()]);
    }

    private function noticesJson(int $statusCode, array $data)
    {
        return $this->response->setStatusCode($statusCode)->setJSON($data + ['csrfHash' => csrf_hash()]);
    }

    protected function partyModel(): GstPartyModel
    {
        return new GstPartyModel();
    }
}
