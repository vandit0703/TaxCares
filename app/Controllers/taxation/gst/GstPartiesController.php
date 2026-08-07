<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstPartyModel;
use App\Models\GstPartyAuthModel;
use App\Services\GstApiAuthService;
use App\Services\GstPublicSearchService;
use Config\GstApi;

class GstPartiesController extends BaseController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();
        $authModel  = new GstPartyAuthModel();

        $parties = $partyModel->getPartiesForUser($userId);

        // Merge latest auth data into each party for view rendering
        foreach ($parties as &$party) {
            $auth = $authModel->getLatestAuth((int) $party['id']);
            $party['auth_token']    = (string) ($auth['auth_token'] ?? '');
            $party['sek']           = (string) ($auth['sek'] ?? '');
            $party['return_period'] = (string) ($auth['return_period'] ?? '');
            $expiresAt = $auth['expires_at'] ?? null;
            $party['auth_expiry']   = $expiresAt !== null ? strtotime((string) $expiresAt) : null;
        }
        unset($party);

        $data['parties']     = $parties;
        $data['pageTitle']   = 'GST Parties';
        $data['contentView'] = 'taxation/gst/gst_party_list';
        $data['breadcrumb']  = [['label' => 'GST Filing', 'url' => 'tax/gst-parties'], ['label' => 'Parties', 'url' => '']];

        return view('layout/panel', $data);
    }
    public function ledger_balance(string $partyId)
    {
        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();
        $party = $partyModel->getPartyForUser((int) $partyId, $userId);

        if ($party === null) {
            return redirect()->to(site_url('tax/gst-parties'))
                ->with('error', 'GST Party not found.');
        }

        $authModel = new GstPartyAuthModel();
        $auth = $authModel->getLatestAuth((int) $party['id']);
        $party['auth_token']    = (string) ($auth['auth_token'] ?? '');
        $party['sek']           = (string) ($auth['sek'] ?? '');
        $party['return_period'] = (string) ($auth['return_period'] ?? '');
        $expiresAt = $auth['expires_at'] ?? null;
        $party['auth_expiry']   = $expiresAt !== null ? strtotime((string) $expiresAt) : null;

        $cashFile = WRITEPATH . 'api_mock/cash_ledger_details.json';
        $itcFile  = WRITEPATH . 'api_mock/itc_ledger.json';
        $liabFile = WRITEPATH . 'api_mock/liability_ledger.json';

        $cashData = file_exists($cashFile) ? json_decode(file_get_contents($cashFile), true) : [];
        $itcData  = file_exists($itcFile) ? json_decode(file_get_contents($itcFile), true) : [];
        $liabData = file_exists($liabFile) ? json_decode(file_get_contents($liabFile), true) : [];

        $data['party']        = $party;
        $data['apiResponses'] = [
            'cash'      => $cashData,
            'itc'       => $itcData['itcLdgDtls'] ?? $itcData,
            'liability' => $liabData,
        ];
        $data['pageTitle']   = 'Ledger Balance';
        $data['contentView'] = 'taxation/gst/gst_ledger_balances';
        $data['breadcrumb']  = [
            ['label' => 'GST Filing', 'url' => 'tax/gst-parties'],
            ['label' => esc($party['party_name']), 'url' => ''],
        ];

        return view('layout/panel', $data);
    }
    public function sendOtp()
    {
        if (! $this->request->isAJAX()) {
            return $this->jsonResponse(['ok' => false, 'error' => 'Bad request'], 400);
        }

        $gstin = strtoupper(trim((string) $this->request->getPost('party_gstin')));
        $username = trim((string) $this->request->getPost('username'));
        $stateCode = trim((string) $this->request->getPost('state_code'));
        $returnPeriod = trim((string) $this->request->getPost('return_period'));
        $reauthPartyId = trim((string) $this->request->getPost('reauth_party_id'));

        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/', $gstin)) {
            return $this->jsonResponse(['ok' => false, 'error' => 'Invalid GSTIN number. Enter a valid 15-character GSTIN.']);
        }

        if (strlen($username) < 3) {
            return $this->jsonResponse(['ok' => false, 'error' => 'Username must be at least 3 characters.']);
        }

        if (! preg_match('/^[0-9]{2}$/', $stateCode)) {
            return $this->jsonResponse(['ok' => false, 'error' => 'Enter a valid 2-digit state code.']);
        }

        if ($stateCode !== substr($gstin, 0, 2)) {
            return $this->jsonResponse(['ok' => false, 'error' => 'State code must match the first 2 digits of the GSTIN number.']);
        }

        if (! preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/', $returnPeriod)) {
            return $this->jsonResponse(['ok' => false, 'error' => 'Enter return period in MMYYYY format.']);
        }

        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();
        $authModel = new GstPartyAuthModel();
        $existingParty = $partyModel->findByGstin($userId, $gstin);
        $existingAuthStatus = null;
        $existingAuthRecord = null;
        if ($existingParty !== null) {
            if ($reauthPartyId === '' || (string) ($existingParty['id'] ?? '') !== $reauthPartyId) {
                return $this->jsonResponse(['ok' => false, 'error' => 'This GSTIN number is already added.']);
            }

            $existingAuthRecord = $authModel->getLatestAuth((int) ($existingParty['id'] ?? 0));
            $existingAuthStatus = $authModel->buildAuthStatus($existingParty);
            if (($existingAuthStatus['is_authenticated'] ?? false) === true) {
                $this->activateExistingAuthSession($existingParty, $existingAuthRecord, $username, $stateCode, $returnPeriod);
                return $this->jsonResponse($this->buildActiveAuthResponse($existingParty, $existingAuthStatus));
            }
        }

        $ctx = $this->buildApiContext($gstin, $username, $stateCode, $returnPeriod);
        $tradeName = $existingParty !== null
            ? (string) ($existingParty['party_name'] ?? $username)
            : '';

        if ($existingParty === null) {
            $lookup = $this->resolvePartyNameByGstin($gstin);
            if (! ($lookup['ok'] ?? false)) {
                return $this->jsonResponse([
                    'ok' => false,
                    'error' => (string) ($lookup['error'] ?? 'Unable to fetch trade name from GSTIN.'),
                    'error_code' => (string) ($lookup['error_code'] ?? ''),
                ], (int) (($lookup['status_code'] ?? 0) > 0 ? $lookup['status_code'] : 200));
            }

            $tradeName = (string) ($lookup['trade_name'] ?? '');
        }

        if ($ctx['app_key'] === '') {
            return $this->jsonResponse(['ok' => false, 'error' => 'GST API app key is missing. Check your .env configuration.'], 500);
        }

        $service = new GstApiAuthService();
        $result = $service->requestOtp($ctx);

        if (! ($result['ok'] ?? false)) {
            if ($this->shouldReuseExistingAuthSession($result)
                && is_array($existingParty)
                && $this->hasReusableAuthRecord($existingAuthRecord)
            ) {
                $existingAuthStatus = $this->activateExistingAuthSession($existingParty, $existingAuthRecord, $username, $stateCode, $returnPeriod);

                return $this->jsonResponse($this->buildActiveAuthResponse($existingParty, $existingAuthStatus));
            }

            if ($this->shouldAllowManualOtpFallback($result)) {
                session()->set($this->getOtpSessionKey(), [
                    'gstin' => $gstin,
                    'party_name' => $tradeName,
                    'username' => $username,
                    'state_code' => $stateCode,
                    'return_period' => $returnPeriod,
                    'reauth_party_id' => $reauthPartyId,
                    'requested_at' => time(),
                    'otp_response' => $result['data'] ?? [],
                    'otp_cookies' => $result['cookies'] ?? [],
                    'otp_fallback' => true,
                ]);

                return $this->jsonResponse([
                    'ok' => true,
                    'message' => 'OTP request accepted. Continue with OTP verification if you received the code.',
                    'trade_name' => $tradeName,
                    'provisional' => true,
                    'warning' => $this->buildOtpFallbackMessage($result),
                ]);
            }

            return $this->jsonResponse([
                'ok' => false,
                'error' => $this->buildOtpRequestErrorMessage($result),
                'error_code' => (string) ($result['error_code'] ?? ''),
            ], (int) (($result['status_code'] ?? 0) > 0 ? $result['status_code'] : 200));
        }

        session()->set($this->getOtpSessionKey(), [
            'gstin' => $gstin,
            'party_name' => $tradeName,
            'username' => $username,
            'state_code' => $stateCode,
            'return_period' => $returnPeriod,
            'reauth_party_id' => $reauthPartyId,
            'requested_at' => time(),
            'otp_response' => $result['data'] ?? [],
            'otp_cookies' => $result['cookies'] ?? [],
        ]);

        return $this->jsonResponse([
            'ok' => true,
            'message' => 'OTP sent successfully.',
            'trade_name' => $tradeName,
        ]);
    }

    public function searchGstin()
    {
        $gstin = strtoupper(trim((string) $this->request->getGet('gstin')));

        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/', $gstin)) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok' => false,
                'message' => 'Enter a valid 15-character GSTIN.',
                'trade_name' => '',
                'legal_name' => '',
            ]);
        }

        $lookup = $this->resolvePartyNameByGstin($gstin);
        if (! ($lookup['ok'] ?? false)) {
            return $this->response->setStatusCode((int) (($lookup['status_code'] ?? 0) > 0 ? $lookup['status_code'] : 200))->setJSON([
                'ok' => false,
                'message' => (string) ($lookup['error'] ?? 'Unable to fetch GST details.'),
                'trade_name' => '',
                'legal_name' => '',
                'error_code' => (string) ($lookup['error_code'] ?? ''),
            ]);
        }

        return $this->response->setJSON([
            'ok' => true,
            'message' => 'GST details fetched successfully.',
            'trade_name' => (string) ($lookup['trade_name'] ?? ''),
            'legal_name' => (string) ($lookup['legal_name'] ?? ''),
        ]);
    }

    public function verifyOtp()
    {
        if (! $this->request->isAJAX()) {
            return $this->jsonResponse(['ok' => false, 'error' => 'Bad request'], 400);
        }

        $otp = trim((string) $this->request->getPost('otp'));
        if (! preg_match('/^[0-9]{6}$/', $otp)) {
            return $this->jsonResponse(['ok' => false, 'error' => 'Enter a valid 6-digit OTP.']);
        }

        $otpData = session()->get($this->getOtpSessionKey());
        if (! is_array($otpData)) {
            return $this->jsonResponse(['ok' => false, 'error' => 'No OTP found. Please request a new OTP.']);
        }

        if (time() > ((int) ($otpData['requested_at'] ?? 0) + 600)) {
            session()->remove($this->getOtpSessionKey());
            return $this->jsonResponse(['ok' => false, 'error' => 'OTP session expired. Please request a new OTP.']);
        }

        $gstin = (string) $otpData['gstin'];
        $tradeName = trim((string) ($otpData['party_name'] ?? ''));
        $username = (string) $otpData['username'];
        $stateCode = (string) ($otpData['state_code'] ?? substr($gstin, 0, 2));
        $returnPeriod = (string) ($otpData['return_period'] ?? '');
        $reauthPartyId = (string) ($otpData['reauth_party_id'] ?? '');

        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();
        $authModel  = new GstPartyAuthModel();

        // Use findByGstinAny so soft-deleted parties are also detected,
        // preventing a duplicate-key crash on insert.
        $existingParty = $partyModel->findByGstinAny($userId, $gstin);
        if ($existingParty !== null) {
            $existingPartyId = (string) ($existingParty['id'] ?? '');
            $isActiveParty   = (int) ($existingParty['is_active'] ?? 1) === 1;
            // Block re-adding an active party unless this is an explicit reauth
            if ($isActiveParty && ($reauthPartyId === '' || $existingPartyId !== $reauthPartyId)) {
                session()->remove($this->getOtpSessionKey());
                return $this->jsonResponse(['ok' => false, 'error' => 'This GSTIN number is already added.']);
            }
        }

        $otpResponse = is_array($otpData['otp_response'] ?? null) ? $otpData['otp_response'] : [];
        $txn = (string) ($otpResponse['txn'] ?? ($otpResponse['data']['txn'] ?? ''));
        $otpCookies = is_array($otpData['otp_cookies'] ?? null) ? $otpData['otp_cookies'] : [];

        $ctx = $this->buildApiContext($gstin, $username, $stateCode, $returnPeriod);
        $service = (new GstApiAuthService())->setCookieHeaders($otpCookies);
        $result = $service->requestAuthToken($ctx, $otp, $txn);

        if (! ($result['ok'] ?? false)) {
            return $this->jsonResponse([
                'ok' => false,
                'error' => (string) ($result['error'] ?? 'OTP verification failed.'),
                'error_code' => (string) ($result['error_code'] ?? ''),
            ], (int) (($result['status_code'] ?? 0) > 0 ? $result['status_code'] : 200));
        }

        $authData = is_array($result['data'] ?? null) ? $result['data'] : [];
        $authToken = $this->findFirstStringByKeys($authData, ['auth_token', 'authToken']);
        $sek = $this->findFirstStringByKeys($authData, ['sek', 'session_key', 'sessionKey']);
        $expiryMinutes = max(0, (int) ($authData['expiry'] ?? ($authData['data']['z'] ?? 0)));
        if ($expiryMinutes > 0 && $expiryMinutes < 20) {
            $expiryMinutes = $expiryMinutes * 60;
        }
        $expiryMinutes = max(20, $expiryMinutes);

        if ($authToken === '' || $sek === '') {
            return $this->jsonResponse([
                'ok' => false,
                'error' => 'GST authentication completed without the required session credentials. Please request a fresh OTP and try again.',
                'error_code' => 'INCOMPLETE_AUTH',
            ], 502);
        }

        $expiresAt = $expiryMinutes > 0 ? time() + ($expiryMinutes * 60) : null;

        $isReauth = $existingParty !== null;

        if ($isReauth) {
            // Update existing party (reactivate if it was soft-deleted)
            $partyModel->update($existingParty['id'], [
                'party_name'  => $tradeName !== '' ? $tradeName : $username,
                'state_code'  => $stateCode,
                'username'    => $username,
                'is_active'   => 1,
            ]);
            $partyId = (int) $existingParty['id'];
        } else {
            // Create new party
            $partyModel->insert([
                'user_id'      => $userId,
                'party_name'   => $tradeName !== '' ? $tradeName : $username,
                'party_gstin'  => $gstin,
                'state_code'   => $stateCode,
                'username'     => $username,
                'contact_name' => '',
                'phone'        => '',
            ]);
            $partyId = (int) $partyModel->getInsertID();
        }

        // Resolve client IP for ip-usr header (mandated by GSTN)
        $ip = '';
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($parts[0]);
        } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        }
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            $ip = '';
        }
        if (empty($ip) || $ip === '127.0.0.1' || $ip === '::1' || strpos($ip, '192.168.') === 0 || strpos($ip, '10.') === 0 || preg_match('/^172\.(1[6-9]|2[0-9]|3[0-1])\./', $ip)) {
            $ip = '103.241.12.1'; // Public IP fallback for local dev/testing
        }

        // Save auth record to DB
        $authModel->saveAuth($partyId, [
            'auth_token'    => $authToken,
            'sek'           => $sek,
            'return_period' => $returnPeriod,
            'expiry'        => $expiryMinutes,
            'ip_usr'        => $ip,
        ]);

        // Keep session mirror for active API calls
        session()->set($this->getAuthSessionKey($gstin), [
            'auth_token'  => $authToken,
            'sek'         => $sek,
            'expiry'      => $expiryMinutes,
            'expires_at'  => $expiresAt,
            'party_name'  => $tradeName,
            'username'    => $username,
            'gstin'       => $gstin,
            'ret_period'  => $returnPeriod,
            'state_code'  => $stateCode,
            'ip_usr'      => $ip,
            'raw'         => $authData,
        ]);
        session()->remove($this->getOtpSessionKey());

        // Build party array for JSON response (view compatibility)
        $party = $partyModel->find($partyId);
        $party['auth_token']    = $authToken;
        $party['sek']           = $sek;
        $party['auth_expiry']   = $expiresAt;
        $party['return_period'] = $returnPeriod;

        return $this->jsonResponse([
            'ok' => true,
            'message' => $isReauth ? 'GST authentication refreshed successfully.' : 'OTP verified successfully.',
            'party' => $party,
            'is_reauth' => $isReauth,
        ]);
    }

    public function save()
    {
        $rules = [
            'party_name' => 'required|min_length[2]|max_length[120]',
            'party_gstin' => 'required|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/]',
            'state_code' => 'required|regex_match[/^[0-9]{2}$/]',
            'contact_name' => 'permit_empty|max_length[80]',
            'phone' => 'permit_empty|regex_match[/^[0-9]{10}$/]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('tax/gst-parties'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();

        // Check for duplicate GSTIN
        $gstin = strtoupper(trim((string) $this->request->getPost('party_gstin')));
        if ($partyModel->findByGstin($userId, $gstin) !== null) {
            return redirect()->to(site_url('tax/gst-parties'))
                ->withInput()
                ->with('error', 'This GSTIN number is already added.');
        }

        $partyModel->insert([
            'user_id'      => $userId,
            'party_name'   => strtoupper(trim((string) $this->request->getPost('party_name'))),
            'party_gstin'  => $gstin,
            'state_code'   => trim((string) $this->request->getPost('state_code')),
            'contact_name' => trim((string) $this->request->getPost('contact_name')),
            'phone'        => trim((string) $this->request->getPost('phone')),
        ]);

        return redirect()->to(site_url('tax/gst-parties'))->with('success', 'Party added successfully.');
    }

    public function logoutPortal()
    {
        $userId = (int) session()->get('user_id');
        $partyId = (int) session()->get('gst_active_party_id');

        if ($userId <= 0 || $partyId <= 0) {
            session()->remove(['gst_active_party_id', 'gst_active_party_gstin', 'gst_active_filing_id']);
            return redirect()->to(site_url('tax/gst-parties'))->with('error', 'No active GST portal session was found.');
        }

        $partyModel = new GstPartyModel();
        $party = $partyModel->getPartyForUser($partyId, $userId);
        if ($party === null) {
            session()->remove(['gst_active_party_id', 'gst_active_party_gstin', 'gst_active_filing_id']);
            return redirect()->to(site_url('tax/gst-parties'))->with('error', 'Active GST party could not be resolved.');
        }

        $authModel = new GstPartyAuthModel();
        $authModel->clearAuth($partyId);

        session()->remove($this->getAuthSessionKey((string) ($party['party_gstin'] ?? '')));
        session()->remove(['gst_active_party_id', 'gst_active_party_gstin', 'gst_active_filing_id']);

        return redirect()->to(site_url('tax/gst-parties'))->with('success', 'Logged out from GST portal for ' . ((string) ($party['party_gstin'] ?? 'selected party')) . '.');
    }

    private function getOtpSessionKey(): string
    {
        $userId = (int) session()->get('user_id');

        return 'gst_party_otp_' . $userId;
    }

    private function getAuthSessionKey(string $gstin): string
    {
        $userId = (int) session()->get('user_id');

        return 'gst_party_auth_' . $userId . '_' . strtoupper($gstin);
    }

    private function shouldAllowManualOtpFallback(array $result): bool
    {
        $errorCode = strtoupper(trim((string) ($result['error_code'] ?? '')));
        $errorMessage = strtolower(trim((string) ($result['error'] ?? '')));

        return $errorCode === 'TEC4001'
            || str_contains($errorMessage, 'otp server is down');
    }

    private function shouldReuseExistingAuthSession(array $result): bool
    {
        $errorCode = strtoupper(trim((string) ($result['error_code'] ?? '')));

        return $errorCode === 'AUTH4037';
    }

    // private function hasReusableAuthRecord(?array $authRecord): bool
    // {
    //     if (! is_array($authRecord)) {
    //         return false;
    //     }

    //     return trim((string) ($authRecord['auth_token'] ?? '')) !== ''
    //         && trim((string) ($authRecord['sek'] ?? '')) !== '';
    // }

    private function hasReusableAuthRecord(?array $authRecord): bool
{
    if (!is_array($authRecord)) {
        return false;
    }

    if (empty($authRecord['auth_token']) || empty($authRecord['sek'])) {
        return false;
    }

    if (
        !empty($authRecord['expires_at']) &&
        strtotime($authRecord['expires_at']) <= time()
    ) {
        return false;
    }

    return true;
}

    private function activateExistingAuthSession(array $party, ?array $authRecord, string $username, string $stateCode, string $returnPeriod): array
    {
        $partyId = (int) ($party['id'] ?? 0);
        $gstin = strtoupper(trim((string) ($party['party_gstin'] ?? '')));
        $authToken = trim((string) ($authRecord['auth_token'] ?? ''));
        $sek = trim((string) ($authRecord['sek'] ?? ''));
        $effectiveReturnPeriod = $returnPeriod !== ''
            ? $returnPeriod
            : (string) ($authRecord['return_period'] ?? ($party['return_period'] ?? ''));
        $expiresAt = date('Y-m-d H:i:s', time() + 1800);

        if ($partyId > 0 && $authToken !== '' && $sek !== '') {
            $authModel = new GstPartyAuthModel();
            if (! empty($authRecord['id'])) {
                $authModel->update((int) $authRecord['id'], [
                    'return_period' => $effectiveReturnPeriod,
                    'expires_at' => $expiresAt,
                ]);
            }

            session()->set($this->getAuthSessionKey($gstin), [
                'auth_token' => $authToken,
                'sek' => $sek,
                'expiry' => 30,
                'expires_at' => strtotime($expiresAt),
                'party_name' => (string) ($party['party_name'] ?? ''),
                'username' => $username !== '' ? $username : (string) ($party['username'] ?? ''),
                'gstin' => $gstin,
                'ret_period' => $effectiveReturnPeriod,
                'state_code' => $stateCode !== '' ? $stateCode : (string) ($party['state_code'] ?? ''),
                'raw' => is_array($authRecord) ? $authRecord : [],
            ]);

            $party['auth_token'] = $authToken;
            $party['sek'] = $sek;
            $party['auth_expiry'] = strtotime($expiresAt);
            $party['return_period'] = $effectiveReturnPeriod;
        }

        return [
            'party' => $party,
            'auth_token' => $authToken,
            'sek' => $sek,
            'expires_at' => strtotime($expiresAt),
            'expires_at_label' => date('d M Y, h:i A', strtotime($expiresAt)),
            'return_period' => $effectiveReturnPeriod,
            'return_period_label' => $this->formatReturnPeriodLabel($effectiveReturnPeriod),
            'is_authenticated' => $authToken !== '' && $sek !== '',
            'is_expired' => false,
            'message' => 'GST authentication is active.',
        ];
    }

    private function formatReturnPeriodLabel(string $returnPeriod): string
    {
        if (! preg_match('/^(\d{2})(\d{4})$/', $returnPeriod, $m)) {
            return '';
        }

        $months = [
            '01' => 'January', '02' => 'February', '03' => 'March',
            '04' => 'April',   '05' => 'May',      '06' => 'June',
            '07' => 'July',    '08' => 'August',   '09' => 'September',
            '10' => 'October', '11' => 'November', '12' => 'December',
        ];

        return ($months[$m[1]] ?? $m[1]) . ' ' . $m[2];
    }

    private function buildOtpRequestErrorMessage(array $result): string
    {
        $errorCode = strtoupper(trim((string) ($result['error_code'] ?? '')));

        if ($errorCode === 'AUTH4037') {
            return 'GST portal login is already active for this party. Use the existing session, or wait for it to expire before requesting a fresh OTP.';
        }

        return (string) ($result['error'] ?? 'Unable to send OTP.');
    }

    private function buildActiveAuthResponse(array $party, array $authStatus): array
    {
        return [
            'ok' => true,
            'already_authenticated' => true,
            'message' => 'GST portal login is already active for this party.',
            'trade_name' => (string) ($party['party_name'] ?? ''),
            'party' => [
                'id' => (int) ($party['id'] ?? 0),
                'party_gstin' => (string) ($party['party_gstin'] ?? ''),
                'party_name' => (string) ($party['party_name'] ?? ''),
            ],
            'warning' => 'Existing GST session is active until ' . (string) ($authStatus['expires_at_label'] ?? 'the current provider expiry') . '. No OTP is required right now.',
        ];
    }

    private function buildOtpFallbackMessage(array $result): string
    {
        $errorCode = strtoupper(trim((string) ($result['error_code'] ?? '')));

        if ($errorCode === 'TEC4001') {
            return 'GSTCafe reported an OTP server issue, but if the OTP was delivered to the registered mobile/email you can still enter it now and continue verification.';
        }

        return 'If you already received the OTP, enter it now and continue verification. Otherwise go back and request a fresh OTP.';
    }

    private function buildApiContext(string $gstin, string $username, string $stateCode, string $returnPeriod): array
    {
        /** @var GstApi $config */
        $config = config('GstApi');

        return [
            'api_id' => $config->apiId,
            'api_secret' => $config->apiSecret,
            'customer_id' => $config->customerId,
            'client_id' => $config->clientId,
            'client_secret' => $config->clientSecret,
            'app_key' => $config->appKey,
            'username' => $username,
            'gstin' => $gstin,
            'ret_period' => $returnPeriod,
            'state_cd' => $stateCode,
        ];
    }

    private function resolvePartyNameByGstin(string $gstin): array
    {
        $service = new GstPublicSearchService();
        if (! $service->hasCredentials()) {
            return [
                'ok' => false,
                'status_code' => 500,
                'error' => 'GST public search API credentials are missing in .env.',
                'error_code' => 'CONFIG',
            ];
        }

        $result = $service->searchByGstin($gstin);
        if (! ($result['ok'] ?? false)) {
            return [
                'ok' => false,
                'status_code' => (int) ($result['status_code'] ?? 0),
                'error' => (string) ($result['error'] ?? 'Unable to fetch GST details.'),
                'error_code' => (string) ($result['error_code'] ?? ''),
            ];
        }

        $payload = is_array($result['data'] ?? null) ? $result['data'] : [];
        $tradeName = $this->findFirstStringByKeys($payload, ['trade_name', 'tradeName', 'tradename', 'tradeNam']);
        $legalName = $this->findFirstStringByKeys($payload, ['legal_name', 'legalName', 'legalname', 'lgnm', 'legalNam']);
        
        if ($tradeName === '') {
            $tradeName = $legalName;
        }
        $partyName = $tradeName;

        if ($tradeName === '') {
            return [
                'ok' => false,
                'status_code' => 404,
                'error' => 'GST details were found but no trade name or legal name was returned by the API.',
                'error_code' => 'NAME_NOT_FOUND',
            ];
        }

        return [
            'ok' => true,
            'status_code' => (int) ($result['status_code'] ?? 200),
            'party_name' => $partyName,
            'trade_name' => $tradeName,
            'legal_name' => $legalName,
        ];
    }

    private function findFirstStringByKeys(array $payload, array $keys): string
    {
        $normalizedKeys = array_map('strtolower', $keys);

        foreach ($payload as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), $normalizedKeys, true) && is_scalar($value)) {
                $candidate = trim((string) $value);
                if ($candidate !== '') {
                    return $candidate;
                }
            }

            if (is_array($value)) {
                $candidate = $this->findFirstStringByKeys($value, $keys);
                if ($candidate !== '') {
                    return $candidate;
                }
            }
        }

        return '';
    }

    private function jsonResponse(array $payload, int $statusCode = 200)
    {
        $payload['csrfHash'] = csrf_hash();

        return $this->response->setStatusCode($statusCode)->setJSON($payload);
    }

    public function ajax_get_ledger_data()
    {
        if (!$this->request->isAJAX()) {
            return $this->jsonResponse(['ok' => false, 'error' => 'Bad request'], 400);
        }

        $partyId = (int) $this->request->getPost('party_id');
        $periodCode = (string) $this->request->getPost('period_code');

        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();
        $party = $partyModel->getPartyForUser($partyId, $userId);

        if ($party === null) {
            return $this->jsonResponse(['ok' => false, 'error' => 'Party not found'], 404);
        }

        // Fetch auth details
        $authModel = new GstPartyAuthModel();
        $auth = $authModel->getLatestAuth($partyId);

        $authToken = (string) ($auth['auth_token'] ?? '');
        $sek = (string) ($auth['sek'] ?? '');

        // If we don't have valid session keys, we fallback to mock/excel response data immediately
        if (empty($authToken) || empty($sek)) {
            return $this->jsonResponse([
                'ok' => true,
                'source' => 'mock_fallback',
                'data' => $this->getMockLedgerData($periodCode)
            ]);
        }

        // We have keys, let's call the live MyGSTCafe API!
        try {
            $apiService = new \App\Services\GSTApiService();
            $config = config('GstApi');
            
            $month = substr($periodCode, 0, 2);
            $year = substr($periodCode, 2, 4);
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year);
            
            $fr_dt = "01-{$month}-{$year}";
            $to_dt = "{$daysInMonth}-{$month}-{$year}";

            $baseUrl = $config->useSandbox ? $config->sandboxBaseUrl : $config->productionBaseUrl;
            $ledgersBaseUrl = preg_replace('#/v[0-9\.]+$#', '/v0.3/ledgers', $baseUrl);

            $ctx = [
                'username'   => $party['username'],
                'gstin'      => $party['party_gstin'],
                'ret_period' => $periodCode,
                'state_cd'   => substr($party['party_gstin'], 0, 2),
                'auth_token' => $authToken,
                'sek'        => $sek,
            ];

            // 1. CASH DETAILS
            $cashUrl = $ledgersBaseUrl . "?action=CASH&gstin=" . $party['party_gstin'] . "&fr_dt=" . $fr_dt . "&to_dt=" . $to_dt;
            $cashResponse = $apiService->executeRequest('GET', $cashUrl, $ctx, null, 'GET_CASH_LEDGER');

            // 2. ITC DETAILS
            $itcUrl = $ledgersBaseUrl . "?action=ITC&fr_dt=" . $fr_dt . "&to_dt=" . $to_dt . "&gstin=" . $party['party_gstin'];
            $itcResponse = $apiService->executeRequest('GET', $itcUrl, $ctx, null, 'GET_ITC_LEDGER');

            // 3. LIABILITY DETAILS
            $liabUrl = $ledgersBaseUrl . "?action=TAX&ret_period=" . $periodCode . "&gstin=" . $party['party_gstin'];
            $liabResponse = $apiService->executeRequest('GET', $liabUrl, $ctx, null, 'GET_LIABILITY_LEDGER');

            // Extract data or fallback if failed
            $cash = ($cashResponse['success'] && !empty($cashResponse['data'])) ? $cashResponse['data'] : null;
            $itc = ($itcResponse['success'] && !empty($itcResponse['data'])) ? ($itcResponse['data']['itcLdgDtls'] ?? $itcResponse['data']) : null;
            $liability = ($liabResponse['success'] && !empty($liabResponse['data'])) ? $liabResponse['data'] : null;

            if ($cash || $itc || $liability) {
                return $this->jsonResponse([
                    'ok' => true,
                    'source' => 'live_api',
                    'data' => [
                        'cash' => $cash ?? $this->getMockLedgerData($periodCode)['cash'],
                        'itc' => $itc ?? $this->getMockLedgerData($periodCode)['itc'],
                        'liability' => $liability ?? $this->getMockLedgerData($periodCode)['liability']
                    ]
                ]);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error calling ledgers API: ' . $e->getMessage());
        }

        return $this->jsonResponse([
            'ok' => true,
            'source' => 'mock_fallback',
            'data' => $this->getMockLedgerData($periodCode)
        ]);
    }

    private function getMockLedgerData(string $periodCode): array
    {
        $cashFile = WRITEPATH . 'api_mock/cash_ledger_details.json';
        $itcFile  = WRITEPATH . 'api_mock/itc_ledger.json';
        $liabFile = WRITEPATH . 'api_mock/liability_ledger.json';

        $cash = file_exists($cashFile) ? json_decode(file_get_contents($cashFile), true) : [];
        $itc = file_exists($itcFile) ? json_decode(file_get_contents($itcFile), true) : [];
        $liability = file_exists($liabFile) ? json_decode(file_get_contents($liabFile), true) : [];

        return [
            'cash' => $cash,
            'itc' => $itc['itcLdgDtls'] ?? $itc,
            'liability' => $liability
        ];
    }
}




