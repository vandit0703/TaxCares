<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstPartyModel;
use App\Models\GstPartyAuthModel;
use App\Services\GstApiAuthService;
use App\Services\GstLedgerBalanceService;
use App\Services\GstIpResolver;
use App\Services\GstPublicSearchService;
use App\Services\GstRequestContextResolver;
use Config\GstApi;
use Config\Services;
use Throwable;

class GstPartiesController extends BaseController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');
        $partyModel = new GstPartyModel();
        $authModel  = new GstPartyAuthModel();

        $parties = $partyModel->getPartiesForUser($userId);

        // Merge latest GST authentication status into each party.
        // New WhiteBooks API uses status_cd=1, NOT auth_token/sek.
        foreach ($parties as &$party) {

            $auth = $authModel->getLatestAuth((int) $party['id']);

            $party['auth_token'] = '';
            $party['sek'] = '';

            $party['return_period'] =
                (string) ($auth['return_period'] ?? '');

            $expiresAt = $auth['expires_at'] ?? null;

            $party['auth_expiry'] = $expiresAt !== null
                ? strtotime((string) $expiresAt)
                : null;

            $raw = json_decode(
                (string) ($auth['raw_response'] ?? ''),
                true
            );

            $raw = is_array($raw) ? $raw : [];

            $statusCd = (string) ($raw['status_cd'] ?? '');

            $isExpired = $party['auth_expiry'] !== null
                && $party['auth_expiry'] <= time();
            $hasTxn = trim((string) ($raw['txn'] ?? '')) !== '';
            $hasIp = trim((string) ($raw['ip_usr'] ?? '')) !== '';

            $party['is_authenticated'] =
                $statusCd === '1' && ! $isExpired && $hasTxn && $hasIp;

            $party['auth_status_cd'] = $statusCd;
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

        // New API does not use auth_token / sek
        $party['auth_token'] = '';
        $party['sek'] = '';

        $party['return_period'] = (string) ($auth['return_period'] ?? '');

        $returnPeriod = $party['return_period'];
        $startMonth = (int) date('n');
        $startYear = (int) date('Y');
        if (preg_match('/^(0[1-9]|1[0-2])([0-9]{4})$/D', $returnPeriod, $matches)) {
            $startMonth = (int) $matches[1];
            $startYear = (int) $matches[2];
        }
        if (($startYear * 100 + $startMonth) > ((int) date('Y') * 100 + (int) date('n'))) {
            $startMonth = (int) date('n');
            $startYear = (int) date('Y');
        }

        $periods = [];
        for ($offset = 4; $offset >= 0; $offset--) {
            $time = mktime(0, 0, 0, $startMonth - $offset, 1, $startYear);
            $periods[] = [
                'code' => date('mY', $time),
                'label' => date('M-Y', $time),
            ];
        }
        $data['periods'] = $periods;
        $data['periodsByType'] = [
            'GSTR1' => $periods,
            'GSTR1A' => $periods,
            'GSTR3B' => $periods,
        ];

        $expiresAt = $auth['expires_at'] ?? null;

        $party['auth_expiry'] = $expiresAt !== null
            ? strtotime((string) $expiresAt)
            : null;

        $data['party'] = $party;
        $ledgerService = new GstLedgerBalanceService();
        $data['cachedLedger'] = $ledgerService->loadSavedBalances(
            $userId,
            (int) $party['id'],
            (string) ($party['party_gstin'] ?? ''),
            (string) ($party['return_period'] ?? ''),
            86400,
            (string) config('GstApi')->clientId
        );


        $data['pageTitle'] = 'Ledger Balance';

        $data['contentView'] = 'taxation/gst/gst_ledger_balances';

        $data['breadcrumb'] = [
            [
                'label' => 'GST Filing',
                'url' => 'tax/gst-parties'
            ],
            [
                'label' => esc($party['party_name']),
                'url' => ''
            ],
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

        // Resolve the provider IP exactly once, here. This same value is stored
        // in the pending-OTP session and replayed verbatim on the auth-token
        // request; WhiteBooks binds the OTP session to it (AUTH4033 otherwise).
        $ipAddress = GstIpResolver::resolve();

        if ($ipAddress === '') {
            return $this->jsonResponse([
                'ok' => false,
                'error' => 'No public IP address is configured for the GST API. Set GST_PUBLIC_IP in .env and try again.',
                'error_code' => 'CONFIG_IP_MISSING',
            ], 500);
        }

        $ctx['ip_address'] = $ipAddress;

        $authService = new GstApiAuthService();
        $result = $authService->requestOtp([
            'email' => (string) ($ctx['email'] ?? ''),
            'username' => $username,
            'state_cd' => $stateCode,
            'ip_address' => $ipAddress,
            'client_id' => (string) ($ctx['client_id'] ?? ''),
            'client_secret' => (string) ($ctx['client_secret'] ?? ''),
        ]);

        if (! ($result['ok'] ?? false)) {
            if ($this->shouldReuseExistingAuthSession($result)
                && is_array($existingParty)
                && $this->hasReusableAuthRecord($existingAuthRecord)
            ) {
                $existingAuthStatus = $this->activateExistingAuthSession($existingParty, $existingAuthRecord, $username, $stateCode, $returnPeriod);

                return $this->jsonResponse($this->buildActiveAuthResponse($existingParty, $existingAuthStatus));
            }

            return $this->jsonResponse([
                'ok' => false,
                'error' => $this->buildOtpRequestErrorMessage($result),
                'error_code' => (string) ($result['error_code'] ?? ''),
            ], (int) (($result['status_code'] ?? 0) > 0 ? $result['status_code'] : 200));
        }

        $txn = trim((string) ($result['txn'] ?? ''));

        if ($txn === '') {
            log_message('error', sprintf(
                'GST OTP request succeeded but returned no txn (gstin=%s, user_id=%d). Auth-token cannot proceed.',
                substr($gstin, 0, 2) . '**********' . substr($gstin, -3),
                $userId
            ));

            return $this->jsonResponse([
                'ok' => false,
                'error' => 'The GST provider did not return a valid authentication flow. Please request a fresh OTP.',
                'error_code' => 'FLOW_MISSING',
            ], 502);
        }

        session()->set($this->getOtpSessionKey(), [
            'email' => (string) ($ctx['email'] ?? config('GstApi')->email),
            'gstin' => $gstin,
            'party_name' => $tradeName,
            'username' => $username,
            'state_code' => $stateCode,
            'return_period' => $returnPeriod,
            'reauth_party_id' => $reauthPartyId,
            'requested_at' => time(),
            'flow_ref' => $txn,
            'txn' => $txn,
            'ip_address' => $ipAddress,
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

        $txn = trim((string) ($otpData['txn'] ?? ($otpData['flow_ref'] ?? '')));

        if ($txn === '') {
            session()->remove($this->getOtpSessionKey());

            return $this->jsonResponse([
                'ok' => false,
                'error' => 'Authentication flow is missing. Please request a new OTP.',
                'error_code' => 'FLOW_MISSING',
            ], 502);
        }

        $ip = trim((string) ($otpData['ip_address'] ?? ''));
        $cookieCount = is_array($otpData['otp_cookies'] ?? null) ? count($otpData['otp_cookies']) : 0;
        $cookieNames = is_array($otpData['otp_cookies'] ?? null)
            ? implode(',', array_map(static fn ($cookie) => is_string($cookie) ? trim(strtok($cookie, '=')) : '', $otpData['otp_cookies']))
            : '';

        log_message('debug', 'VERIFY OTP: flow_ref_present=' . ($txn !== '' ? '1' : '0')
            . ' txn_present=' . ($txn !== '' ? '1' : '0')
            . ' otp_len=' . strlen($otp)
            . ' ip_present=' . ($ip !== '' ? '1' : '0')
            . ' cookie_count=' . $cookieCount
            . ' cookie_names=' . ($cookieNames !== '' ? $cookieNames : 'none'));

        $authService = new GstApiAuthService();
        $authService->setCookieHeaders(is_array($otpData['otp_cookies'] ?? null) ? $otpData['otp_cookies'] : []);
        $result = $authService->requestAuthToken([
            'email' => (string) ($otpData['email'] ?? config('GstApi')->email),
            'username' => $username,
            'state_cd' => $stateCode,
            'ip_address' => $ip,
            'txn' => $txn,
            'client_id' => (string) (config('GstApi')->clientId),
            'client_secret' => (string) (config('GstApi')->clientSecret),
        ], $otp, $txn);

        if (! ($result['ok'] ?? false)) {
            $errorCode = (string) ($result['error_code'] ?? '');
            $errorMessage = match ($errorCode) {
                'OTP_VERIFICATION_FAILED' => 'OTP verification failed. Please enter the correct OTP.',
                'INVALID_FLOW' => 'Your OTP session has expired. Please request a new OTP.',
                'AUTH_SERVICE_UNAVAILABLE' => 'GST authentication service is temporarily unavailable. Please try again.',
                'AUTH_RESPONSE_UNMAPPED' => 'Unable to verify OTP. Please try again.',
                'LOCAL_VERIFICATION_ERROR' => 'Unable to verify OTP. Please try again.',
                default => 'Unable to verify OTP. Please try again.',
            };

            log_message('debug', 'VERIFY OTP FAILED: status_code=' . ((int) ($result['status_code'] ?? 0))
                . ' error_code=' . ($errorCode !== '' ? $errorCode : 'none')
                . ' txn_present=' . ($txn !== '' ? '1' : '0'));

            return $this->jsonResponse([
                'ok' => false,
                'error' => $errorMessage,
                'error_code' => $errorCode,
            ], (int) (($result['status_code'] ?? 0) > 0 ? $result['status_code'] : 200));
        }

        $authData = $result;
        log_message('debug', 'VERIFY OTP SUCCESS: status_code=' . ((int) ($result['status_code'] ?? 0))
            . ' has_auth_token=' . ((trim((string) ($authData['auth_token'] ?? '')) !== '') ? '1' : '0')
            . ' has_sek=' . ((trim((string) ($authData['sek'] ?? '')) !== '') ? '1' : '0')
            . ' expiry_present=' . ((isset($authData['expiry']) || isset($authData['data']['z'])) ? '1' : '0'));
        $authToken = trim((string) ($authData['auth_token'] ?? ''));
        $sek = trim((string) ($authData['sek'] ?? ''));
        $expiryMinutes = max(0, (int) ($authData['expiry'] ?? ($authData['data']['z'] ?? 0)));
        if ($expiryMinutes > 0 && $expiryMinutes < 20) {
            $expiryMinutes = $expiryMinutes * 60;
        }
        $expiryMinutes = max(20, $expiryMinutes);

        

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

        // The IP this session was authenticated against — the same one used for
        // both the OTP request and the auth-token request. Persisted so later
        // taxpayer API calls send an ip-usr consistent with the auth token.
        $ip = trim((string) ($otpData['ip_address'] ?? ''));
        if ($ip === '') {
            return $this->jsonResponse([
                'ok' => false,
                'error' => 'Authentication flow is missing its original IP address. Please request a fresh OTP.',
                'error_code' => 'IP_MISSING',
            ], 502);
        }

        // Save auth record to DB
        $authModel->saveAuth($partyId, [
            'auth_token' => $authToken,
            'sek' => $sek,

            // New API authentication result
            'status_cd' => (string) ($authData['status_cd'] ?? ''),
             
            'status_desc' => (string) ($authData['status_desc'] ?? ''),
            'txn' => (string) ($authData['txn'] ?? $txn),
            'gstin' => $gstin,
            'username' => $username,
            'state_cd' => $stateCode,
            'authenticated_at' => date('Y-m-d H:i:s'),

            'return_period' => $returnPeriod,
            'expiry' => $expiryMinutes,
            'ip_usr' => $ip,
        ]); 

        // Keep session mirror for active API calls
        session()->set($this->getAuthSessionKey($gstin, $partyId), [
            'user_id' => $userId,
            'party_id' => $partyId,
            'status_cd' => (string) ($authData['status_cd'] ?? ''),
            'authenticated_at' => date('Y-m-d H:i:s'),
            'auth_token'  => $authToken,
            'sek'         => $sek,

            'expiry'      => $expiryMinutes,
            'expires_at'  => $expiresAt,

            'party_name'  => $tradeName,
            'username'    => $username,
            'gstin'       => $gstin,
            'ret_period'  => $returnPeriod,
            'state_code'  => $stateCode,

            // IMPORTANT:
            // Same IP used during OTP authentication
            'ip_address'  => $ip,
            'ip_usr'      => $ip,

            // IMPORTANT:
            // Transaction ID generated during OTP authentication
            'txn'         => $txn,

        ]);
        session()->remove($this->getOtpSessionKey());

        // Build party array for JSON response (view compatibility)
        $party = $partyModel->find($partyId);
        $party['auth_token']    = $authToken;
        $party['sek']           = $sek;
        $party['auth_expiry']   = $expiresAt;
        $party['return_period'] = $returnPeriod;

        unset($party['auth_token'], $party['sek']);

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

        session()->remove($this->getAuthSessionKey((string) ($party['party_gstin'] ?? ''), $partyId));
        session()->remove(['gst_active_party_id', 'gst_active_party_gstin', 'gst_active_filing_id']);

        return redirect()->to(site_url('tax/gst-parties'))->with('success', 'Logged out from GST portal for ' . ((string) ($party['party_gstin'] ?? 'selected party')) . '.');
    }

    private function getOtpSessionKey(): string
    {
        $userId = (int) session()->get('user_id');

        return 'gst_party_otp_' . $userId;
    }

    private function getAuthSessionKey(string $gstin, int $partyId): string
    {
        $userId = (int) session()->get('user_id');

        return 'gst_party_auth_' . $userId . '_' . $partyId . '_' . strtoupper($gstin);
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

        // New API authentication is based on status_cd = 1.
        $raw = json_decode((string) ($authRecord['raw_response'] ?? ''), true);
        $statusCd = (string) ($raw['status_cd'] ?? '');

        if ($statusCd !== '1') {
            return false;
        }

        // Check local authentication expiry.
        $expiresAt = strtotime((string) ($authRecord['expires_at'] ?? ''));
        if ($expiresAt === false || $expiresAt <= time()) {
            return false;
        }

        if (trim((string) ($raw['txn'] ?? $authRecord['txn'] ?? '')) === ''
            || trim((string) ($raw['ip_usr'] ?? $authRecord['ip_usr'] ?? '')) === '') {
            return false;
        }

        return true;
    }

    private function activateExistingAuthSession(
        array $party,
        ?array $authRecord,
        string $username,
        string $stateCode,
        string $returnPeriod
    ): array {

        $partyId = (int) ($party['id'] ?? 0);

        $gstin = strtoupper(
            trim((string) ($party['party_gstin'] ?? ''))
        );

        $effectiveReturnPeriod = $returnPeriod !== ''
            ? $returnPeriod
            : (string) (
                $authRecord['return_period']
                ?? ($party['return_period'] ?? '')
            );

        /*
        * New WhiteBooks API does NOT use auth_token / sek.
        */
        $authToken = '';
        $sek = '';

        /*
        * Get txn from the saved authentication response.
        */
        $txn = '';
        $email = '';

        if (is_array($authRecord)) {

            $rawResponse = json_decode(
                (string) ($authRecord['raw_response'] ?? ''),
                true
            );

            if (is_array($rawResponse)) {
                $txn = (string) ($rawResponse['txn'] ?? '');
                $email = (string) ($rawResponse['email'] ?? '');
            }

            /*
            * Fallback if txn was already stored directly.
            */
            if ($txn === '') {
                $txn = (string) ($authRecord['txn'] ?? '');
            }
        }

        /*
        * Keep local GST authentication session alive for 30 minutes.
        */
        $expiresAt = (string) ($authRecord['expires_at'] ?? '');
        $expiresAtTs = strtotime($expiresAt);
        $ipAddress = '';
        if (is_array($authRecord)) {
            $rawResponse = json_decode((string) ($authRecord['raw_response'] ?? ''), true);
            $ipAddress = is_array($rawResponse) ? trim((string) ($rawResponse['ip_usr'] ?? '')) : '';
        }

        if ($partyId > 0) {

            $authModel = new GstPartyAuthModel();

            if (! empty($authRecord['id'])) {

                $authModel->update(
                    (int) $authRecord['id'],
                    [
                        'return_period' => $effectiveReturnPeriod,
                    ]
                );
            }

            session()->set(
                $this->getAuthSessionKey($gstin, $partyId),
                [
                    'user_id' => (int) session()->get('user_id'),
                    'party_id' => $partyId,
                    'status_cd' => '1',
                    'authenticated_at' => (string) ($rawResponse['authenticated_at'] ?? $authRecord['created_at'] ?? ''),
                    /*
                    * New API: no auth_token / sek.
                    */
                    'auth_token' => '',
                    'sek' => '',

                    'expiry' => 30,
                    'expires_at' => $expiresAtTs,

                    'party_name' => (string) (
                        $party['party_name'] ?? ''
                    ),

                    'username' => $username !== ''
                        ? $username
                        : (string) ($party['username'] ?? ''),

                    'gstin' => $gstin,

                    'ret_period' => $effectiveReturnPeriod,

                    'state_code' => $stateCode !== ''
                        ? $stateCode
                        : (string) ($party['state_code'] ?? ''),
                    'email' => $email !== '' ? $email : (string) config('GstApi')->email,
                    'ip_address' => $ipAddress,
                    'ip_usr' => $ipAddress,
                    'txn' => $txn,

                    /*
                    * Required by the new Ledger APIs.
                    */
                    /*
                    * Keep the original auth record for reference.
                    */
                    'raw' => is_array($authRecord)
                        ? $authRecord
                        : [],
                ]
            );

            $party['auth_token'] = '';
            $party['sek'] = '';
            $party['auth_expiry'] = $expiresAtTs;
            $party['return_period'] = $effectiveReturnPeriod;
        }

        return [
            'party' => $party,

            /*
            * Kept empty because the new API does not use them.
            */
            'auth_token' => '',
            'sek' => '',

            'expires_at' => $expiresAtTs,

            'expires_at_label' => date(
                'd M Y, h:i A',
                $expiresAtTs
            ),

            'return_period' => $effectiveReturnPeriod,

            'return_period_label' =>
                $this->formatReturnPeriodLabel(
                    $effectiveReturnPeriod
                ),

            /*
            * New API authentication is based on status_cd = 1.
            */
            'is_authenticated' => true,
            'is_expired' => false,

            'message' => 'GST authentication is active.',
        ];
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

    private function buildApiContext(string $gstin, string $username, string $stateCode, string $returnPeriod): array
    {
        /** @var GstApi $config */
        $config = config('GstApi');

        return [
            'client_id'     => $config->clientId,
            'client_secret' => $config->clientSecret,
            'email'         => $config->email,
            'username'      => $username,
            'gstin'         => $gstin,
            'ret_period'    => $returnPeriod,
            'state_cd'      => $stateCode,
        ];
    }

    private function callWhiteBooksAuthService(string $path, array $payload): array
    {
        /** @var GstApi $config */
        $config = config('GstApi');
        $body = json_encode($payload, JSON_UNESCAPED_SLASHES);

        if ($body === false) {
            return ['ok' => false, 'status_code' => 0, 'error' => 'Unable to prepare authentication request.', 'error_code' => 'REQUEST_ENCODING'];
        }

        $timestamp = (string) time();
        $nonce = bin2hex(random_bytes(16));
        $canonical = implode("\n", [
            'POST', $path, $timestamp, $nonce, hash('sha256', $body),
        ]);
        $signature = hash_hmac('sha256', $canonical, $config->whitebooksAuthHmacSecret);

        try {
            $response = Services::curlrequest()->post(
                $config->whitebooksAuthServiceUrl . $path,
                [
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                        'X-Internal-Timestamp' => $timestamp,
                        'X-Internal-Nonce' => $nonce,
                        'X-Internal-Signature' => $signature,
                    ],
                    'body' => $body,
                    'http_errors' => false,
                    'timeout' => $config->whitebooksAuthTimeout,
                    'verify' => $config->whitebooksAuthVerifySSL,
                ]
            );
            $data = json_decode((string) $response->getBody(), true);
            $data = is_array($data) ? $data : [];

            return array_merge($data, [
                'status_code' => $response->getStatusCode(),
                'error' => (string) ($data['message'] ?? $data['error'] ?? ''),
            ]);
        } catch (Throwable) {
            return [
                'ok' => false,
                'status_code' => 0,
                'error' => 'Unable to connect to the WhiteBooks authentication service.',
                'error_code' => 'NETWORK',
            ];
        }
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
            return $this->jsonResponse([
                'ok' => false,
                'error' => 'Bad request'
            ], 400);
        }

        $partyId = (int) $this->request->getPost('party_id');
        $periodCode = trim((string) $this->request->getPost('period_code'));

        $userId = (int) session()->get('user_id');

        $partyModel = new GstPartyModel();
        $party = $partyModel->getPartyForUser($partyId, $userId);

        if ($party === null) {
            return $this->jsonResponse([
                'ok' => false,
                'error' => 'Party not found'
            ], 404);
        }

        /*
        * New WhiteBooks Ledger API
        *
        * CASH      -> /ledgers/cashdtl
        * ITC       -> /ledgers/itc
        * LIABILITY -> /ledgers/tax
        *
        * No auth_token / sek required.
        */

        try {
            $resolved = (new GstRequestContextResolver($config = config('GstApi')))->resolve(
                $party,
                ['party_id' => $partyId, 'gstin' => (string) ($party['party_gstin'] ?? ''), 'filing_period' => $periodCode],
                $userId
            );
            if (! ($resolved['ok'] ?? false)) {
                return $this->jsonResponse([
                    'ok' => false,
                    'error' => (string) ($resolved['error'] ?? 'GST authentication is missing or expired.'),
                    'error_code' => (string) ($resolved['error_code'] ?? 'GST_AUTH_REQUIRED'),
                ], 401);
            }
            $context = $resolved['context'];
            $username = $context['gst_username'];
            $gstin = $context['gstin'];
            $stateCode = $context['state_cd'];
            $ip = $context['ip_address'];
            $txn = $context['txn'];
            $email = $context['email'];

            /*
            * Validate return period.
            *
            * Example:
            * 072026 -> July 2026
            */
            if (!preg_match('/^(0[1-9]|1[0-2])\d{4}$/', $periodCode)) {
                return $this->jsonResponse([
                    'ok' => false,
                    'error' => 'Invalid return period'
                ], 400);
            }

            /*
            * WhiteBooks configuration.
            */
            $baseUrl = rtrim($config->productionBaseUrl, '/');

            $clientId = $context['client_id'];
            $clientSecret = $context['client_secret'];

            /*
            * Common headers for all three APIs.
            */
            $headers = [
                'gst_username: ' . $username,
                'state_cd: ' . $stateCode,
                'ip_address: ' . $ip,
                'txn: ' . $txn,
                'client_id: ' . $clientId,
                'client_secret: ' . $clientSecret,
            ];

            $ledgerService = new GstLedgerBalanceService($config);
            $registrationDateResult = $ledgerService->resolveRegistrationDate($gstin);
            if (! ($registrationDateResult['ok'] ?? false)) {
                return $this->jsonResponse([
                    'ok' => false,
                    'error' => (string) ($registrationDateResult['error'] ?? 'Unable to verify the GST registration date.'),
                ], 502);
            }

            $ledgerResult = $ledgerService->fetch($gstin, $periodCode, $email, [
                'gst_username' => $username,
                'state_cd' => $stateCode,
                'ip_address' => $ip,
                'txn' => $txn,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
            ], $registrationDateResult['date']);
            $cashResponse = $ledgerResult['cash'];
            $itcResponse = $ledgerResult['itc'];

            /*
            * 3. LIABILITY LEDGER
            *
            * IMPORTANT:
            * /ledgers/tax expects frdt/todt as MMYYYY,
            * unlike cashdtl and itc which expect DD-MM-YYYY.
            */
            $liabilityUrl = $baseUrl . '/ledgers/tax'
                . '?gstin=' . urlencode($gstin)
                . '&frdt=' . urlencode($periodCode)
                . '&todt=' . urlencode($periodCode)
                . '&email=' . urlencode($email);

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => $liabilityUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_TIMEOUT => 60,
                CURLOPT_CONNECTTIMEOUT => 15,
            ]);

            $liabilityRaw = curl_exec($curl);

            $liabilityHttpCode = (int) curl_getinfo(
                $curl,
                CURLINFO_HTTP_CODE
            );

            $liabilityCurlError = curl_error($curl);

            curl_close($curl);

            if ($liabilityRaw === false || $liabilityCurlError !== '') {

                $liabilityResponse = [
                    'success' => false,
                    'http_status' => $liabilityHttpCode,
                    'error' => $liabilityCurlError,
                    'data' => null,
                ];

            } else {

                $liabilityData = json_decode(
                    $liabilityRaw,
                    true
                );

                if (json_last_error() !== JSON_ERROR_NONE) {

                    $liabilityResponse = [
                        'success' => false,
                        'http_status' => $liabilityHttpCode,
                        'error' => 'Invalid JSON response',
                        'data' => null,
                    ];

                } else {

                    $liabilityStatusCd = (string) ($liabilityData['status_cd'] ?? '');

                    $liabilityResponse = [
                        'success' =>
                            $liabilityHttpCode >= 200 &&
                            $liabilityHttpCode < 300 &&
                            $liabilityStatusCd === '1',
                        'http_status' => $liabilityHttpCode,
                        'status_cd' => $liabilityStatusCd,
                        'data' => $liabilityData,
                    ];
                }
            }

            /*
            * Log the three responses.
            */
            log_message('info', 'WHITEBOOKS LEDGER RESULTS: ' . json_encode([
                'cash' => [
                    'success' => $cashResponse['success'],
                    'http_status' => $cashResponse['http_status'],
                ],
                'itc' => [
                    'success' => $itcResponse['success'],
                    'http_status' => $itcResponse['http_status'],
                ],
                'liability' => [
                    'success' => $liabilityResponse['success'],
                    'http_status' => $liabilityResponse['http_status'],
                ],
            ]));

            /*
            * Return live API response.
            *
            * Do NOT use auth_token / sek.
            */
            $ledgerService->persistSuccessfulBalances(
                $userId,
                $partyId,
                $gstin,
                $periodCode,
                $ledgerResult,
                (string) $config->clientId
            );
            $savedLedger = $ledgerService->loadSavedBalances(
                $userId,
                $partyId,
                $gstin,
                $periodCode,
                86400,
                (string) $config->clientId
            );
            $displayCashResponse = ($cashResponse['success'] ?? false)
                ? $cashResponse
                : ($savedLedger['data']['cash'] ?? $cashResponse);
            $displayItcResponse = ($itcResponse['success'] ?? false)
                ? $itcResponse
                : ($savedLedger['data']['itc'] ?? $itcResponse);
            if (($displayCashResponse['success'] ?? false) && ! ($cashResponse['success'] ?? false)) {
                $displayCashResponse['from_saved'] = true;
            }
            if (($displayItcResponse['success'] ?? false) && ! ($itcResponse['success'] ?? false)) {
                $displayItcResponse['from_saved'] = true;
            }
            $displayBalances = [
                'cash' => ($cashResponse['success'] ?? false)
                    ? ($ledgerResult['balances']['cash'] ?? [])
                    : ($savedLedger['balances']['cash'] ?? ($ledgerResult['balances']['cash'] ?? [])),
                'itc' => ($itcResponse['success'] ?? false)
                    ? ($ledgerResult['balances']['itc'] ?? [])
                    : ($savedLedger['balances']['itc'] ?? ($ledgerResult['balances']['itc'] ?? [])),
            ];
            $displayDateRange = array_replace($savedLedger['date_range'] ?? [], $ledgerResult['date_range'] ?? []);
            $displayApiStatus = [
                'cash' => ($displayCashResponse['success'] ?? false) === true,
                'itc' => ($displayItcResponse['success'] ?? false) === true,
                'liability' => $liabilityResponse['success'],
            ];

            $hasSuccessfulLedger = $displayApiStatus['cash'] || $displayApiStatus['itc'];
            $responseStatus = $hasSuccessfulLedger
                ? 200
                : (
                    $ledgerResult['status_code'] >= 400
                        && $ledgerResult['status_code'] < 600
                    ? $ledgerResult['status_code']
                    : 502
                );

            return $this->jsonResponse([
                'ok' => $ledgerResult['ok'],
                'error' => $ledgerResult['error'],
                'source' => 'live_api',
                'data' => [
                    'cash' => $displayCashResponse,
                    'itc' => $displayItcResponse,
                    'liability' => $liabilityResponse['data'],
                ],
                'balances' => $displayBalances,
                'date_range' => $displayDateRange,
                'fetched_at' => $savedLedger['fetched_at'] ?? [],
                'api_status' => $displayApiStatus,
                'fetch_api_status' => [
                    'cash' => $cashResponse['success'],
                    'itc' => $itcResponse['success'],
                    'liability' => $liabilityResponse['success'],
                ],
            ], $responseStatus);

        } catch (\Throwable) {

            log_message(
                'error',
                'Unable to fetch WhiteBooks ledger data.'
            );

            return $this->jsonResponse([
                'ok' => false,
                'error' => 'Unable to fetch ledger data',
            ], 500);
        }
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

