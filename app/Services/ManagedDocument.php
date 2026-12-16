<?php

namespace App\Services;

use App\Models\GstFilingModel;
use App\Models\GstPartyModel;
use App\Models\GstPartyAuthModel;
use Throwable;

class ManagedDocument
{
    protected GstFilingModel $filingModel;
    protected GstPartyModel $partyModel;
    protected GstPartyAuthModel $authModel;

    protected GSTReturnService $returnService;
    protected GSTUploadService $uploadService;
    protected GSTSummaryService $summaryService;
    protected GstApiAuthService $authService;
    protected GSTFileService $fileService;

    public function __construct()
    {
        $this->filingModel = new GstFilingModel();
        $this->partyModel = new GstPartyModel();
        $this->authModel = new GstPartyAuthModel();

        $this->returnService = new GSTReturnService();
        $this->uploadService = new GSTUploadService();
        $this->summaryService = new GSTSummaryService();
        $this->authService = new GstApiAuthService();
        $this->fileService = new GSTFileService();
    }

    /**
     * Helper to load/prepare context for API calls
     */
    /**
     * Helper to load/prepare context for API calls.
     *
     * New WhiteBooks API does not use auth_token / sek.
     */
    protected function prepareContext(array $filing, array $party): array
    {
        $config = config('GstApi');

        $auth = $this->authModel->buildAuthStatus($party);

        /*
        * GST username
        */
        $gstUsername = trim((string) (
            $party['username']
            ?? $party['gst_username']
            ?? ''
        ));

        /*
        * GSTIN
        */
        $gstin = strtoupper(trim((string) (
            $filing['gstin']
            ?? $party['party_gstin']
            ?? ''
        )));

        /*
        * State code
        */
        $stateCode = trim((string) (
            $party['state_code']
            ?? $party['state_cd']
            ?? ''
        ));

        /*
        * IP address used during GST authentication.
        *
        * IMPORTANT:
        * Reuse the same IP that was used for authentication.
        */
        $userId = (int) session()->get('user_id');

        $authSessionKey =
            'gst_party_auth_' .
            $userId .
            '_' .
            $gstin;

        $sessionAuth = session()->get($authSessionKey);

        $ipAddress = '';

        if (is_array($sessionAuth)) {
            $ipAddress = trim((string) (
                $sessionAuth['ip_address']
                ?? $sessionAuth['ip_usr']
                ?? ''
            ));
        }

        if ($ipAddress === '') {
            $ipAddress = trim((string) (
                $party['ip_address']
                ?? session()->get('gst_ip_address')
                ?? $auth['ip_address']
                ?? $auth['ip_usr']
                ?? ''
            ));
        }

        /*
        * Transaction returned by WhiteBooks authentication.
        */
        $txn = '';

        if (is_array($sessionAuth)) {
            $txn = trim((string) (
                $sessionAuth['txn']
                ?? ''
            ));
        }

        if ($txn === '') {
            $txn = trim((string) (
                $auth['txn']
                ?? ''
            ));
        }

        /*
        * Registered email.
        */
        $email = trim((string) (
            $party['email']
            ?? $party['party_email']
            ?? $config->email
            ?? ''
        ));

        return [
            /*
            * API credentials
            */
            'api_id'        => (string) $config->apiId,
            'api_secret'    => (string) $config->apiSecret,
            'customer_id'   => (string) $config->customerId,
            'client_id'     => (string) $config->clientId,
            'client_secret' => (string) $config->clientSecret,
            'app_key'       => (string) ($config->appKey ?? ''),

            /*
            * New WhiteBooks authentication fields
            */
            'username'      => $gstUsername,
            'gst_username'  => $gstUsername,
            'state_cd'      => $stateCode,
            'ip_address'    => $ipAddress,
            'txn'           => $txn,

            /*
            * GST details
            */
            'gstin'         => $gstin,
            'return_type'   => strtoupper((string) ($filing['return_type'] ?? 'GSTR1')),
            'ret_period'    => trim((string) (
                $filing['filing_period']
                ?? ''
            )),

            /*
            * EVC email
            */
            'email'         => $email,
        ];
    }

    /**
     * Increment the retry count on a filing
     */
    private function portalSummarySessionKey(array $filing, int $filingId): string
    {
        $returnType = strtolower((string) ($filing['return_type'] ?? 'GSTR1'));
        return 'gst_' . $returnType . '_portal_summary_' . $filingId;
    }

    private function evcFormType(string $returnType): string
    {
        return strtoupper(trim($returnType)) === 'GSTR1A' ? 'R1A' : 'R1';
    }

    protected function incrementRetryCount(int $filingId, array $filing): void
    {
        $count = (int) ($filing['retry_count'] ?? 0);
        $this->filingModel->update($filingId, ['retry_count' => $count + 1]);
    }

    /**
     * STEP 1: Generate & Upload Invoices (Save GSTR-1)
     */
    public function uploadInvoices(int $filingId, int $userId): array
    {
        $filing = $this->filingModel->getFilingForUser($filingId, $userId);
        if (!$filing) {
            return ['success' => false, 'message' => 'Filing session not found.', 'errors' => ['FILING_NOT_FOUND']];
        }

        if (($filing['provider_status'] ?? '') === 'filed' || ($filing['status'] ?? '') === 'filed') {
            return [
                'success'  => true,
                'status'   => 200,
                'message'  => 'GSTR-1 is already filed on the GST portal for this period.',
                'data'     => [],
                'is_filed' => true,
                'arn'      => $filing['filed_arn'] ?? '',
            ];
        }

        // 1. Generate local JSON
        $genResult = $this->returnService->generateGstr1Json($filingId, $userId);
        if (!$genResult['success']) {
            $this->incrementRetryCount($filingId, $filing);
            return $genResult;
        }

        $payload = $genResult['data']['json'];
        
        $party = $this->partyModel->getPartyForUser((int) $filing['party_id'], $userId);
        if (!$party) {
            return ['success' => false, 'message' => 'Party not found or inactive.', 'errors' => ['PARTY_NOT_FOUND']];
        }

        // 2. Prepare Context
        $ctx = $this->prepareContext($filing, $party);

        log_message('debug', 'GSTR-1 uploadInvoices: context prepared for filing ' . $filingId);

        // 3. Upload (Save) Return
        $uploadResult = $this->uploadService->uploadReturn(
            $ctx,
            $payload,
            $filingId,
            (string) ($ctx['return_type'] ?? 'GSTR1')
        );
        
        log_message(
            'debug',
            'GSTR-1 uploadInvoices response reference check: ' . json_encode([
                'upload_success' => $uploadResult['success'] ?? false,
                'reference_id_present' => !empty($uploadResult['reference_id'] ?? ''),
                'response_fields' => array_keys((array) ($uploadResult['data'] ?? [])),
            ])
        );

        // 4. Handle Save Result and Update DB
        $dbData = [
            'provider_synced_at'     => date('Y-m-d H:i:s'),
            'provider_response'      => json_encode($uploadResult['data'] ?? [], JSON_UNESCAPED_UNICODE),
            'provider_error_code'    => (string) ($uploadResult['data']['error']['error_cd'] ?? $uploadResult['errors'][0] ?? ''),
            'provider_error_message' => $uploadResult['message'] ?? '',
        ];

        if ($uploadResult['success']) {
            $dbData['upload_status'] = 'success';
            $dbData['provider_status'] = 'saved';
            $dbData['provider_reference'] = $uploadResult['reference_id'] !== '' ? $uploadResult['reference_id'] : $filing['provider_reference'];
            $this->filingModel->updateProviderState($filingId, $dbData);
            return $uploadResult;
        } else {
            if ($dbData['provider_error_code'] === 'AUTH117') {
                $dbData['status']          = 'filed';
                $dbData['upload_status']   = 'success';
                $dbData['summary_status']  = 'success';
                $dbData['proceed_status']  = 'success';
                $dbData['otp_status']      = 'success';
                $dbData['filed_status']    = 'success';
                $dbData['provider_status'] = 'filed';
                if (empty($filing['filed_at'])) {
                    $dbData['filed_at'] = date('Y-m-d H:i:s');
                }
                $this->filingModel->updateProviderState($filingId, $dbData);

                return [
                    'success'      => true,
                    'status'       => 200,
                    'message'      => 'GSTR-1 is already filed on the GST portal for this period.',
                    'data'         => $uploadResult['data'] ?? [],
                    'reference_id' => '',
                    'is_filed'     => true,
                    'arn'          => $filing['filed_arn'] ?? '',
                ];
            }

            $this->incrementRetryCount($filingId, $filing);
            $dbData['upload_status'] = 'failed';
            $dbData['provider_status'] = 'save_failed';
            $this->filingModel->updateProviderState($filingId, $dbData);
            return $uploadResult;
        }
    }

    /**
     * STEP 2: Generate Summary & Fetch Summary (Proceed to File)
     */
    public function generateAndFetchSummary(int $filingId, int $userId): array
    {
        try {
        $filing = $this->filingModel->getFilingForUser($filingId, $userId);

        if (!$filing) {
            return [
                'success' => false,
                'message' => 'Filing session not found.',
                'errors'  => ['FILING_NOT_FOUND'],
            ];
        }

        $party = $this->partyModel->getPartyForUser(
            (int) $filing['party_id'],
            $userId
        );

        if (!$party) {
            return [
                'success' => false,
                'message' => 'Party not found or inactive.',
                'errors'  => ['PARTY_NOT_FOUND'],
            ];
        }

        $ctx = $this->prepareContext($filing, $party);

        log_message(
            'debug',
            'GSTR-1 generateAndFetchSummary: context prepared for filing ' . $filingId
        );

        /*
        * ==========================================================
        * STEP 1: NEW WHITEBOOKS PROCEED TO FILE
        * GET /all/newproceedfile
        * ==========================================================
        */
        $proceedResult = $this->summaryService->generateSummary(
            $ctx,
            $filingId
        );

        $dbData = [
            'provider_synced_at' => date('Y-m-d H:i:s'),
            'provider_response'  => json_encode(
                $proceedResult['data'] ?? [],
                JSON_UNESCAPED_UNICODE
            ),
        ];

        /*
        * ==========================================================
        * PROCEED FAILED
        * ==========================================================
        */
        $proceedAlreadyReady = false;

        if (empty($proceedResult['success'])) {

            $errorCode = (string) (
                $proceedResult['data']['error']['errorCode']
                ?? $proceedResult['data']['error']['error_cd']
                ?? $proceedResult['data']['errorCode']
                ?? $proceedResult['data']['error_code']
                ?? $proceedResult['error_code']
                ?? ''
            );

            if ($errorCode === 'RET00003') {
                $proceedAlreadyReady = true;

                log_message('error', '[GST EVC DEBUG] PROCEED ALREADY READY: ' . json_encode([
                    'filing_id' => $filingId,
                    'error_code' => 'RET00003',
                    'message' => (string) (
                        $proceedResult['data']['error']['errorMessage']
                        ?? $proceedResult['message']
                        ?? 'Return Form already ready to be filed'
                    ),
                    'existing_refid_present' => !empty($filing['provider_reference']) ? 'YES' : 'NO',
                ], JSON_UNESCAPED_SLASHES));
            }

            /*
            * AUTH117 MUST NOT BE CONVERTED INTO "FILED".
            *
            * We do not have an ARN here and this endpoint is only
            * the Proceed-To-File stage.
            */
            if (!$proceedAlreadyReady && $errorCode === 'AUTH117') {

                $dbData['proceed_status']         = 'failed';
                $dbData['provider_status']        = 'proceed_failed';
                $dbData['provider_error_code']    = 'AUTH117';
                $dbData['provider_error_message'] =
                    $proceedResult['message'] ?? 'Provider returned AUTH117.';

                $this->filingModel->updateProviderState(
                    $filingId,
                    $dbData
                );

                return [
                    'success'    => false,
                    'status'     => $proceedResult['status'] ?? 400,
                    'message'    => $proceedResult['message']
                        ?? 'WhiteBooks returned AUTH117 during Proceed To File.',
                    'data'       => $proceedResult['data'] ?? [],
                    'error_code' => 'AUTH117',
                    'is_filed'   => false,
                    'arn'        => '',
                ];
            }

            /*
            * Portal is still processing previous upload.
            */
            if (!$proceedAlreadyReady && $errorCode === 'RET00009') {

                $dbData['proceed_status']      = 'pending';
                $dbData['provider_status']     = 'processing';
                $dbData['provider_error_code'] = 'RET00009';
                $dbData['provider_error_message'] =
                    $proceedResult['message'] ?? '';

                $this->filingModel->updateProviderState(
                    $filingId,
                    $dbData
                );

                return $proceedResult;
            }

            /*
            * Other Proceed-To-File failure.
            */
            if (!$proceedAlreadyReady) {
                $this->incrementRetryCount(
                    $filingId,
                    $filing
                );

                $dbData['proceed_status']       = 'failed';
                $dbData['provider_status']      = 'proceed_failed';
                $dbData['provider_error_code']  = $errorCode;
                $dbData['provider_error_message'] =
                    $proceedResult['message'] ?? '';

                $this->filingModel->updateProviderState(
                    $filingId,
                    $dbData
                );

                return $proceedResult;
            }
        }

        /*
        * ==========================================================
        * STEP 1 SUCCESS
        * ==========================================================
        */

        $providerReference = trim((string) (
            $proceedResult['reference_id']
            ?? ''
        ));

        if ($providerReference === '' && $proceedAlreadyReady) {
            $providerReference = trim((string) (
                $filing['provider_reference']
                ?? ''
            ));

            if ($providerReference !== '') {
                log_message('error', '[GST EVC DEBUG] REUSING EXISTING PROCEED REFID: ' . json_encode([
                    'filing_id' => $filingId,
                    'refid_present' => 'YES',
                ], JSON_UNESCAPED_SLASHES));
            } else {
                log_message('error', '[GST EVC DEBUG] PROCEED ALREADY READY WITHOUT REFID: ' . json_encode([
                    'filing_id' => $filingId,
                    'action' => 'USE_ALREADY_READY_STATE',
                ], JSON_UNESCAPED_SLASHES));
            }
        }

        if ($providerReference === '' && !$proceedAlreadyReady) {
            $providerReference = trim((string) (
                $filing['provider_reference']
                ?? ''
            ));
        }

        if ($providerReference === '' && !$proceedAlreadyReady) {
            $providerReference = trim((string) (
                $proceedResult['reference_id']
            ?? ''
            ));
        }

        if ($providerReference === '' && !$proceedAlreadyReady) {
            $dbData['proceed_status'] = 'failed';
            $dbData['provider_status'] = 'proceed_failed';
            $dbData['provider_error_code'] = 'MISSING_PROCEED_REFERENCE';
            $dbData['provider_error_message'] = 'WhiteBooks did not return a reference ID for Proceed To File.';
            $this->filingModel->updateProviderState($filingId, $dbData);

            return [
                'success' => false,
                'status' => 502,
                'message' => $dbData['provider_error_message'],
                'data' => $proceedResult['data'] ?? [],
                'error_code' => 'MISSING_PROCEED_REFERENCE',
            ];
        }

        if ($providerReference !== '') {
            $postProceedStatus = $this->summaryService->pollProceedStatusUntilComplete(
                $ctx,
                $providerReference,
                $filingId
            );

            if (empty($postProceedStatus['success'])) {
                $dbData['proceed_status'] = 'pending';
                $dbData['provider_status'] = 'processing';
                $dbData['provider_error_code'] = (string) ($postProceedStatus['error_code'] ?? 'POST_PROCEED_STATUS_PENDING');
                $dbData['provider_error_message'] = (string) ($postProceedStatus['message'] ?? 'WhiteBooks Proceed To File status is not complete yet.');
                $this->filingModel->updateProviderState($filingId, $dbData);

                return $postProceedStatus;
            }
        }

        $dbData['proceed_status'] = 'success';
        $dbData['summary_status'] = 'pending';
        $dbData['provider_status'] = 'ready_to_file';

        if ($providerReference !== '') {
            $dbData['provider_reference'] = $providerReference;
        } elseif (!empty($filing['provider_reference'])) {
            $dbData['provider_reference'] = $filing['provider_reference'];
        }

        $this->filingModel->updateProviderState(
            $filingId,
            $dbData
        );

        /*
        * ==========================================================
        * STEP 2: POLL / FETCH PORTAL SUMMARY
        * ==========================================================
        */
        $pollResult = $this->summaryService->pollSummaryUntilComplete(
            $ctx,
            $filingId
        );

        log_message('error', '[GST EVC DEBUG] SUMMARY GENERATED AFTER PROCEED ' . json_encode([
            'filing_id' => $filingId,
            'summary_success' => (bool) ($pollResult['success'] ?? false),
            'summary_checksum_present' => !empty($pollResult['data']) ? 'YES' : 'NO',
        ], JSON_UNESCAPED_SLASHES));

        $dbData2 = [
            'provider_synced_at' => date('Y-m-d H:i:s'),
            'provider_response'  => json_encode(
                $pollResult['data'] ?? [],
                JSON_UNESCAPED_UNICODE
            ),
        ];

        /*
        * ==========================================================
        * SUMMARY SUCCESS
        * ==========================================================
        */
        if (!empty($pollResult['success'])) {

            /*
             * RETEVCFILE must receive the exact WhiteBooks summary returned
             * for this filing. provider_response is a rolling audit field and
             * is overwritten by later EVC calls, so retain this existing
             * filing-flow state in the current PHP session as well.
             */
            $summarySessionKey = $this->portalSummarySessionKey($filing, $filingId);
            session()->set(
                $summarySessionKey,
                [
                    'filing_id'  => $filingId,
                    'gstin'      => (string) ($ctx['gstin'] ?? ''),
                    'ret_period' => (string) ($ctx['ret_period'] ?? ''),
                    'summary'    => $pollResult['data'] ?? [],
                ]
            );

            $storedSummary = session()->get($summarySessionKey);
            $storedSummaryPresent = is_array($storedSummary) ? 'YES' : 'NO';
            $storedSummaryChecksum = is_array($storedSummary) && !empty($storedSummary['summary'])
                ? hash('sha256', json_encode($storedSummary['summary'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE))
                : '';
            $summaryGstinMatches = is_array($storedSummary)
                ? strtoupper(trim((string) ($storedSummary['gstin'] ?? ''))) === strtoupper(trim((string) ($ctx['gstin'] ?? '')))
                : false;
            $summaryPeriodMatches = is_array($storedSummary)
                ? trim((string) ($storedSummary['ret_period'] ?? '')) === trim((string) ($ctx['ret_period'] ?? ''))
                : false;

            log_message('debug', '[GST EVC DEBUG] ===== SUMMARY STORED ===== ' . json_encode([
                'filing_id' => $filingId,
                'session_key' => $summarySessionKey,
                'summary_filing_id' => is_array($storedSummary) ? (int) ($storedSummary['filing_id'] ?? 0) : 0,
                'summary_present' => $storedSummaryPresent,
                'summary_size' => is_array($storedSummary) ? count((array) ($storedSummary['summary'] ?? [])) : 0,
                'summary_checksum' => $storedSummaryChecksum !== '' ? $storedSummaryChecksum : '[MISSING]',
                'gstin_matches_filing' => $summaryGstinMatches ? 'YES' : 'NO',
                'return_period_matches_filing' => $summaryPeriodMatches ? 'YES' : 'NO',
                'session_readback_present' => is_array($storedSummary) ? 'YES' : 'NO',
            ], JSON_UNESCAPED_SLASHES));

            $dbData2['summary_status']  = 'success';
            $dbData2['provider_status'] = 'ready_to_file';

            $this->filingModel->updateProviderState(
                $filingId,
                $dbData2
            );

            return $pollResult;
        }

        /*
        * ==========================================================
        * SUMMARY FAILED
        * ==========================================================
        */
        $errorCode = (string) (
            $pollResult['data']['error']['error_cd']
            ?? $pollResult['data']['error_code']
            ?? $pollResult['error_code']
            ?? ''
        );

        /*
        * AUTH117 HERE ALSO MUST NOT MEAN "FILED".
        *
        * No final filing has happened yet.
        * No ARN has been received.
        */
        if ($errorCode === 'AUTH117') {

            $dbData2['summary_status']          = 'failed';
            $dbData2['provider_status']         = 'summary_failed';
            $dbData2['provider_error_code']     = 'AUTH117';
            $dbData2['provider_error_message']  =
                $pollResult['message']
                ?? 'Provider returned AUTH117 while fetching summary.';

            $this->filingModel->updateProviderState(
                $filingId,
                $dbData2
            );

            return [
                'success'    => false,
                'status'     => $pollResult['status'] ?? 400,
                'message'    => $pollResult['message']
                    ?? 'WhiteBooks returned AUTH117 while fetching the GSTR-1 summary.',
                'data'       => $pollResult['data'] ?? [],
                'error_code' => 'AUTH117',
                'is_filed'   => false,
                'arn'        => '',
            ];
        }

        /*
        * Other summary failure.
        */
        $dbData2['summary_status']         = 'failed';
        $dbData2['provider_status']        = 'summary_failed';
        $dbData2['provider_error_code']    = $errorCode;
        $dbData2['provider_error_message'] =
            $pollResult['message'] ?? '';

        $this->filingModel->updateProviderState(
            $filingId,
            $dbData2
        );

        return $pollResult;
        } catch (Throwable $e) {
            log_message('error', '[GST EVC DEBUG] ===== EXCEPTION ===== ' . json_encode([
                'filing_id' => $filingId,
                'function' => 'generateAndFetchSummary',
                'exception_class' => get_class($e),
                'exception_message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString(),
            ], JSON_UNESCAPED_SLASHES));
            throw $e;
        }
    }

    /**
     * STEP 3: Request EVC OTP
     */
    public function requestFilingOtp(int $filingId, int $userId): array
    {
        $filing = $this->filingModel->getFilingForUser($filingId, $userId);
        if (!$filing) {
            return ['success' => false, 'message' => 'Filing session not found.', 'errors' => ['FILING_NOT_FOUND']];
        }

        /*
        * ==========================================
        * DO NOT PREVENT EVC OTP REQUEST BASED ON
        * LOCAL STATUS
        * ==========================================
        *
        * User is explicitly requesting a fresh EVC OTP.
        * The WhiteBooks provider will validate whether
        * the return is already filed and return AUTH117
        * if so. We must call the API regardless of
        * local "filed" status.
        */

        $party = $this->partyModel->getPartyForUser((int) $filing['party_id'], $userId);
        if (!$party) {
            return ['success' => false, 'message' => 'Party not found or inactive.', 'errors' => ['PARTY_NOT_FOUND']];
        }

        $gstin = strtoupper(trim((string) ($filing['gstin'] ?? '')));
        $pan = '';
        if (preg_match('/^[0-9]{2}([A-Z]{5}[0-9]{4}[A-Z])[1-9A-Z]Z[0-9A-Z]$/', $gstin, $matches)) {
            $pan = $matches[1];
        }

        if (empty($pan)) {
            return ['success' => false, 'message' => 'Invalid GSTIN, unable to derive PAN.', 'errors' => ['INVALID_GSTIN']];
        }

        $ctx = $this->prepareContext($filing, $party);
        $ctx['pan'] = $pan;
        $ctx['form_type'] = $this->evcFormType((string) ($filing['return_type'] ?? 'GSTR1'));

        log_message('debug', '[GST EVC DEBUG] ===== EVC OTP REQUEST ===== ' . json_encode([
            'filing_id' => $filingId,
            'gstin' => $this->maskGstin((string) ($ctx['gstin'] ?? '')),
            'return_period' => (string) ($ctx['ret_period'] ?? ''),
            'form_type' => $ctx['form_type'],
            'email' => $this->maskEmail((string) ($ctx['email'] ?? '')),
            'pan' => $this->maskPan($pan),
            'provider' => 'WhiteBooks',
            'endpoint' => '/authentication/otpforevc',
            'txn_present' => (($ctx['txn'] ?? '') !== '') ? 'YES' : 'NO',
        ], JSON_UNESCAPED_SLASHES));

        $otpResult = $this->authService->requestEvcOtp($ctx, $filingId);

        $otpData = is_array($otpResult['data'] ?? null) ? $otpResult['data'] : [];
        log_message('debug', '[GST EVC DEBUG] ===== EVC OTP RESPONSE ===== ' . json_encode([
            'filing_id' => $filingId,
            'http_status' => (int) ($otpResult['status'] ?? $otpResult['status_code'] ?? 0),
            'status_cd' => (string) ($otpData['status_cd'] ?? ''),
            'status_desc' => (string) ($otpData['status_desc'] ?? ''),
            'success' => (bool) ($otpResult['success'] ?? false),
            'response_top_level_keys' => array_keys($otpData),
            'reference_or_request_id_present' => (!empty($otpResult['reference_id'] ?? '') || !empty($otpData['reference_id'] ?? '') || !empty($otpData['txn'] ?? '')) ? 'YES' : 'NO',
            'response_body' => $this->sanitizeDebugPayload($otpData),
        ], JSON_UNESCAPED_SLASHES));

        $dbData = [
            'provider_synced_at' => date('Y-m-d H:i:s'),
            'provider_response'  => json_encode($otpResult['data'] ?? [], JSON_UNESCAPED_UNICODE),
        ];

        if (!empty($otpResult['success'])) {
            $dbData['otp_status'] = 'success';
            $dbData['provider_status'] = 'evc_requested';
            $this->filingModel->updateProviderState($filingId, $dbData);
            return $otpResult;
        } else {
            $errorCode = (string) ($otpResult['data']['error']['error_cd'] ?? '');
            
            /*
            * ==========================================
            * AUTH117: Return Already Filed
            * ==========================================
            *
            * If WhiteBooks confirms the return is already
            * filed (AUTH117), record this fact but return
            * the actual provider error response instead of
            * masking it as a success.
            *
            * The frontend should inform the user that
            * WhiteBooks says the return is already filed.
            */
            if ($errorCode === 'AUTH117') {
                $dbData['provider_error_code'] = 'AUTH117';
                $dbData['provider_error_message'] = $otpResult['message'] ?? '';
                
                // Only mark as filed if we know the user is aware
                $dbData['provider_status'] = 'already_filed_at_provider';
                $this->filingModel->updateProviderState($filingId, $dbData);

                // Return the actual provider response
                return $otpResult;
            }

            $this->incrementRetryCount($filingId, $filing);
            $dbData['otp_status'] = 'failed';
            $dbData['provider_status'] = 'evc_failed';
            $dbData['provider_error_code'] = (string) ($otpResult['data']['error']['error_cd'] ?? '');
            $dbData['provider_error_message'] = $otpResult['message'] ?? '';
            $this->filingModel->updateProviderState($filingId, $dbData);
            return $otpResult;
        }
    }

    /**
     * STEP 4: Submit OTP & File Return
     */
    public function submitOtpAndFile(
        int $filingId,
        int $userId,
        string $evcOtp
    ): array {

        try {
        $filing = $this->filingModel->getFilingForUser($filingId, $userId);

        if (!$filing) {
            return [
                'success' => false,
                'message' => 'Filing session not found.',
                'errors'  => ['FILING_NOT_FOUND']
            ];
        }

        /*
        * Only consider the return already filed when we have
        * an actual ARN saved.
        */
        $existingArn = trim((string) ($filing['filed_arn'] ?? ''));

        if (
            (
                ($filing['provider_status'] ?? '') === 'filed' ||
                ($filing['status'] ?? '') === 'filed'
            )
            && $existingArn !== ''
        ) {
            return [
                'success'  => true,
                'status'   => 200,
                'message'  => 'GSTR-1 is already filed on the GST portal for this period.',
                'data'     => [],
                'is_filed' => true,
                'arn'      => $existingArn,
            ];
        }

        $party = $this->partyModel->getPartyForUser(
            (int) $filing['party_id'],
            $userId
        );

        if (!$party) {
            return [
                'success' => false,
                'message' => 'Party not found or inactive.',
                'errors'  => ['PARTY_NOT_FOUND']
            ];
        }

        
        

        if (trim($evcOtp) === '') {
            return [
                'success' => false,
                'message' => 'EVC OTP is required.',
                'errors'  => ['INVALID_OTP']
            ];
        }

        /*
        * Build API context.
        */
        $ctx = $this->prepareContext(
            $filing,
            $party
        );

        $summarySessionKey = $this->portalSummarySessionKey($filing, $filingId);
        $storedSummary = session()->get($summarySessionKey);
        $storedSummaryPresent = is_array($storedSummary) ? 'YES' : 'NO';
        $storedSummarySize = is_array($storedSummary) && is_array($storedSummary['summary'] ?? null)
            ? count($storedSummary['summary'])
            : 0;
        $storedSummaryChecksum = is_array($storedSummary) && is_array($storedSummary['summary'] ?? null) && !empty($storedSummary['summary'])
            ? hash('sha256', json_encode($storedSummary['summary'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE))
            : '';
        $summaryGstinMatches = is_array($storedSummary)
            ? strtoupper(trim((string) ($storedSummary['gstin'] ?? ''))) === strtoupper(trim((string) ($ctx['gstin'] ?? '')))
            : false;
        $summaryPeriodMatches = is_array($storedSummary)
            ? trim((string) ($storedSummary['ret_period'] ?? '')) === trim((string) ($ctx['ret_period'] ?? ''))
            : false;
        $summaryFilingMatches = is_array($storedSummary)
            ? (int) ($storedSummary['filing_id'] ?? 0) === $filingId
            : false;

        log_message('debug', '[GST EVC DEBUG] ===== EVC OTP SUBMIT START ===== ' . json_encode([
            'filing_id' => $filingId,
            'gstin' => $this->maskGstin((string) ($ctx['gstin'] ?? '')),
            'return_period' => (string) ($ctx['ret_period'] ?? ''),
            'otp_present' => trim((string) $evcOtp) !== '' ? 'YES' : 'NO',
            'otp_length' => strlen(trim((string) $evcOtp)),
            'summary_present_in_session' => $storedSummaryPresent,
            'summary_size' => $storedSummarySize,
            'summary_checksum' => $storedSummaryChecksum !== '' ? $storedSummaryChecksum : '[MISSING]',
            'summary_filing_id_matches' => $summaryFilingMatches ? 'YES' : 'NO',
            'summary_gstin_matches_filing' => $summaryGstinMatches ? 'YES' : 'NO',
            'summary_return_period_matches_filing' => $summaryPeriodMatches ? 'YES' : 'NO',
        ], JSON_UNESCAPED_SLASHES));

        /*
        * ACTUAL FINAL EVC FILING
        *
        * This calls:
        * POST /gstr1/retevcfile
        */
        log_message(
            'error',
            '[GSTR1 EVC] Calling final filing API for filing ID: ' .
            $filingId
        );

        if (!is_array($storedSummary)) {
            return [
                'success' => false,
                'message' => 'WhiteBooks filing summary is unavailable. Please run Proceed to File again before submitting the EVC OTP.',
                'errors'  => ['WHITEBOOKS_SUMMARY_MISSING']
            ];
        }

        if (!$summaryFilingMatches) {
            return [
                'success' => false,
                'message' => 'WhiteBooks filing summary belongs to a different filing session. Please run Proceed to File again before submitting the EVC OTP.',
                'errors'  => ['WHITEBOOKS_SUMMARY_FILING_MISMATCH']
            ];
        }

        $summaryGstin = strtoupper(trim((string) (
            $storedSummary['gstin'] ?? ''
        )));
        $summaryPeriod = trim((string) (
            $storedSummary['ret_period'] ?? ''
        ));
        $retainedSummary = $storedSummary['summary'] ?? [];
        $jsonBody = is_array($retainedSummary)
            && is_array($retainedSummary['data'] ?? null)
            ? $retainedSummary['data']
            : $retainedSummary;

        if ($summaryGstin !== strtoupper(trim((string) ($ctx['gstin'] ?? '')))
            || $summaryPeriod !== trim((string) ($ctx['ret_period'] ?? '')))
        {
            return [
                'success' => false,
                'message' => 'WhiteBooks filing summary does not match the active GSTIN or return period.',
                'errors'  => ['WHITEBOOKS_SUMMARY_MISMATCH']
            ];
        }

        if (!is_array($jsonBody) || $jsonBody === []) {
            return [
                'success' => false,
                'message' => 'WhiteBooks filing summary is invalid or empty.',
                'errors'  => ['WHITEBOOKS_SUMMARY_INVALID']
            ];
        }

        $providerResponseRaw = (string) ($filing['provider_response'] ?? '');
        $providerResponseHash = $providerResponseRaw !== ''
            ? hash('sha256', $providerResponseRaw)
            : '';
        $generatedPayloadHash = $jsonBody !== []
            ? hash('sha256', json_encode($jsonBody, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE))
            : '';

        log_message(
            'info',
            '[GSTR1 RETEVCFILE DEBUG] filing_id=' . $filingId
            . ' proceed_status=' . (string) ($filing['proceed_status'] ?? '')
            . ' summary_status=' . (string) ($filing['summary_status'] ?? '')
            . ' provider_response_keys=' . json_encode(array_keys(is_array(json_decode($providerResponseRaw, true)) ? json_decode($providerResponseRaw, true) : []))
            . ' whitebooks_summary_present=' . (($jsonBody !== []) ? '1' : '0')
            . ' whitebooks_summary_top_level_keys=' . json_encode(array_keys($jsonBody))
            . ' provider_response_hash=' . $providerResponseHash
            . ' whitebooks_summary_hash=' . $generatedPayloadHash
            . ' request_sequence=SAVE->PROCEED->FETCH_SUMMARY->REQUEST_EVC_OTP->RETEVCFILE'
        );

        log_message('debug', '[GST EVC DEBUG] ===== FINAL FILING STATE ===== ' . json_encode([
            'filing_id' => $filingId,
            'gstin' => $this->maskGstin((string) ($ctx['gstin'] ?? '')),
            'return_period' => (string) ($ctx['ret_period'] ?? ''),
            'summary_present' => ($jsonBody !== []) ? 'YES' : 'NO',
            'summary_checksum' => $generatedPayloadHash !== '' ? $generatedPayloadHash : '[MISSING]',
            'summary_filing_id_matches' => $summaryFilingMatches ? 'YES' : 'NO',
            'summary_gstin_matches' => $summaryGstinMatches ? 'YES' : 'NO',
            'summary_return_period_matches' => $summaryPeriodMatches ? 'YES' : 'NO',
            'otp_present' => trim((string) $evcOtp) !== '' ? 'YES' : 'NO',
            'transaction_present' => (($ctx['txn'] ?? '') !== '') ? 'YES' : 'NO',
            'gst_username_present' => (($ctx['gst_username'] ?? $ctx['username'] ?? '') !== '') ? 'YES' : 'NO',
            'state_cd_present' => (($ctx['state_cd'] ?? '') !== '') ? 'YES' : 'NO',
            'ip_address_present' => (($ctx['ip_address'] ?? '') !== '') ? 'YES' : 'NO',
            'client_id_present' => (($ctx['client_id'] ?? '') !== '') ? 'YES' : 'NO',
            'client_secret_present' => (($ctx['client_secret'] ?? '') !== '') ? 'YES' : 'NO',
        ], JSON_UNESCAPED_SLASHES));

        $fileResult = $this->fileService->fileReturn(
            $ctx,
            '',
            $evcOtp,
            $filingId,
            $jsonBody
        );

        /*
        * Save provider response.
        */
        $dbData = [
            'provider_synced_at' => date('Y-m-d H:i:s'),
            'provider_response'  => json_encode(
                $fileResult['data'] ?? [],
                JSON_UNESCAPED_UNICODE
            ),
        ];

        /*
        * SUCCESS
        */
        if (!empty($fileResult['success'])) {

            $arn = trim((string) (
                $fileResult['data']['arn']
                ?? $fileResult['data']['ack_num']
                ?? $fileResult['data']['ack_no']
                ?? $fileResult['data']['acknumber']
                ?? ''
            ));

            /*
            * Do not silently mark filed if WhiteBooks
            * returned success without an ARN.
            */
            if ($arn === '') {

                log_message(
                    'info',
                    '[GSTR1 EVC] WhiteBooks accepted the filing without ARN. ' .
                    json_encode($fileResult['data'] ?? [])
                );

                $dbData['status'] = 'submitted';
                $dbData['filed_status'] = 'accepted';
                $dbData['provider_status'] = 'submitted';
                $dbData['provider_error_code'] = '';
                $dbData['provider_error_message'] = '';

                $this->filingModel->updateProviderState(
                    $filingId,
                    $dbData
                );

                return [
                    'success'  => true,
                    'status'   => 200,
                    'message'  => 'GSTR-1 filing was accepted by WhiteBooks. ARN is not available yet.',
                    'data'     => $fileResult['data'] ?? [],
                    'accepted' => true,
                    'arn'      => null,
                    'is_filed' => false,
                ];
            }

            /*
            * Genuine filed state.
            */
            $dbData['filed_status']    = 'success';
            $dbData['provider_status']  = 'filed';
            $dbData['status']           = 'filed';
            $dbData['filed_arn']        = $arn;
            $dbData['filed_at']         = date('Y-m-d H:i:s');
            $dbData['provider_error_code'] = '';
            $dbData['provider_error_message'] = '';

            $this->filingModel->updateProviderState(
                $filingId,
                $dbData
            );

            return array_merge(
                $fileResult,
                [
                    'success'  => true,
                    'is_filed' => true,
                    'arn'      => $arn,
                ]
            );
        }

        /*
        * FAILURE
        *
        * IMPORTANT:
        * Do NOT convert AUTH117 into "already filed".
        */
        $errorCode = (string) (
            $fileResult['data']['error']['error_cd']
            ?? $fileResult['data']['error']['errorCode']
            ?? $fileResult['data']['error_cd']
            ?? $fileResult['data']['error_code']
            ?? $fileResult['error_code']
            ?? ''
        );

        $errorMessage = trim((string) (
            $fileResult['message'] ?? ''
        ));

        $shouldRetryForLatestSummary =
            $errorCode === 'RT_FIL_09'
            || stripos($errorMessage, 'signed summary is not the latest one') !== false
            || stripos($errorMessage, 'latest one') !== false;

        if ($shouldRetryForLatestSummary) {
            log_message(
                'warning',
                '[GSTR1 EVC] WhiteBooks reported RT_FIL_09 / stale signed summary. The final EVC filing endpoint will not re-trigger /all/newproceedfile; refresh the latest summary before retrying final filing.'
            );

            // Do not call generateAndFetchSummary() here.
            // The Proceed To File / summary refresh must happen in the normal
            // pre-file workflow, not inside the final RETEVCFILE request.
        }

        $this->incrementRetryCount(
            $filingId,
            $filing
        );

        $dbData['filed_status']   = 'failed';
        $dbData['provider_status'] = 'file_failed';
        $dbData['provider_error_code'] = $errorCode;
        $dbData['provider_error_message'] =
            $fileResult['message'] ?? '';

        $this->filingModel->updateProviderState(
            $filingId,
            $dbData
        );

        return $fileResult;
        } catch (Throwable $e) {
            log_message('error', '[GST EVC DEBUG] ===== EXCEPTION ===== ' . json_encode([
                'filing_id' => $filingId,
                'function' => 'submitOtpAndFile',
                'exception_class' => get_class($e),
                'exception_message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString(),
            ], JSON_UNESCAPED_SLASHES));
            throw $e;
        }
    }

    /**
     * Get the return status of GSTR-1 save upload
     */
    public function getReturnStatus(int $filingId, int $userId): array
    {
        try {
            $filing = $this->filingModel->getFilingForUser($filingId, $userId);
            if (!$filing) {
                return ['success' => false, 'status' => 404, 'message' => 'Filing session not found.', 'errors' => ['FILING_NOT_FOUND']];
            }

            if (($filing['provider_status'] ?? '') === 'filed' || ($filing['status'] ?? '') === 'filed') {
                return [
                    'success'  => true,
                    'status'   => 200,
                    'message'  => 'GSTR-1 is already filed on the GST portal for this period.',
                    'data'     => [],
                    'is_filed' => true,
                    'arn'      => $filing['filed_arn'] ?? '',
                ];
            }

            $party = $this->partyModel->getPartyForUser((int) $filing['party_id'], $userId);
            if (!$party) {
                return ['success' => false, 'status' => 404, 'message' => 'Party not found or inactive.', 'errors' => ['PARTY_NOT_FOUND']];
            }

            $transId = $filing['provider_reference'];
            if (empty($transId)) {
                // Try extracting from response body if not directly stored in reference
                $raw = json_decode((string) ($filing['provider_response'] ?? ''), true);
                $transId = $raw['reference'] ?? $raw['reference_id'] ?? $raw['referenceId'] ?? $raw['referenceid'] ?? $raw['sign_id'] ?? $raw['signId'] ?? $raw['signid'] ?? $raw['ref_id'] ?? $raw['refid'] ?? $raw['txn'] ?? '';
            }

            if (empty($transId)) {
                return ['success' => false, 'status' => 400, 'message' => 'No upload transaction ID found. Upload invoices first.', 'errors' => ['MISSING_TRANS_ID']];
            }

            $ctx = $this->prepareContext($filing, $party);
            $result = $this->summaryService->fetchReturnStatus($ctx, $transId, $filingId);

            if ($result['success']) {
                $status = (string) ($result['data']['status'] ?? $result['data']['status_cd'] ?? '');
                $dbData = [
                    'provider_synced_at' => date('Y-m-d H:i:s'),
                    'provider_response'  => json_encode($result['data'] ?? [], JSON_UNESCAPED_UNICODE),
                ];

                if ($status === 'COMPLETED' || $status === 'PROCESSED' || $status === '1') {
                    $dbData['provider_status'] = 'processed';
                } elseif ($status === 'FAILED' || $status === '0') {
                    $dbData['provider_status'] = 'process_failed';
                }
                $this->filingModel->updateProviderState($filingId, $dbData);
            }

            return $result;
        } catch (Throwable $e) {
            log_message('error', '[GST EVC DEBUG] ===== EXCEPTION ===== ' . json_encode([
                'filing_id' => $filingId,
                'function' => 'getReturnStatus',
                'exception_class' => get_class($e),
                'exception_message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString(),
            ], JSON_UNESCAPED_SLASHES));
            throw $e;
        }
    }

    public function checkFinalFilingStatus(int $filingId, int $userId): array
    {
        $filing = $this->filingModel->getFilingForUser($filingId, $userId);
        if (!$filing) {
            return ['success' => false, 'status' => 404, 'message' => 'Filing session not found.'];
        }

        $party = $this->partyModel->getPartyForUser((int) $filing['party_id'], $userId);
        if (!$party) {
            return ['success' => false, 'status' => 404, 'message' => 'Party not found or inactive.'];
        }

        $referenceId = trim((string) ($filing['provider_reference'] ?? ''));
        $providerResponse = json_decode((string) ($filing['provider_response'] ?? ''), true);
        $ackNumber = is_array($providerResponse)
            ? trim((string) ($providerResponse['data']['ack_num'] ?? $providerResponse['ack_num'] ?? ''))
            : '';

        if ($referenceId === '') {
            return [
                'success' => false,
                'status' => 422,
                'message' => 'WhiteBooks Proceed reference is unavailable for final filing status.',
                'error_code' => 'MISSING_PROCEED_REFERENCE',
            ];
        }

        $ctx = $this->prepareContext($filing, $party);
        $ctx['ack_num'] = $ackNumber;
        $result = $this->summaryService->checkFinalFilingStatus($ctx, $referenceId, $filingId);

        if (empty($result['success'])) {
            return $result;
        }

        $data = is_array($result['data'] ?? null) ? $result['data'] : [];
        $arn = trim((string) (
            $data['arn']
            ?? $data['data']['arn']
            ?? ''
        ));

        if ($arn !== '') {
            $this->filingModel->updateProviderState($filingId, [
                'status' => 'filed',
                'filed_status' => 'success',
                'provider_status' => 'filed',
                'filed_arn' => $arn,
                'filed_at' => date('Y-m-d H:i:s'),
            ]);

            return array_merge($result, [
                'is_filed' => true,
                'arn' => $arn,
            ]);
        }

        return array_merge($result, [
            'accepted' => true,
            'is_filed' => false,
            'arn' => null,
            'message' => 'Filing is still processing. ARN is not available yet.',
        ]);
    }

    private function maskGstin(string $gstin): string
    {
        $gstin = strtoupper(trim($gstin));

        if ($gstin === '') {
            return '[MISSING]';
        }

        if (strlen($gstin) <= 6) {
            return substr($gstin, 0, 2) . '******';
        }

        return substr($gstin, 0, 2) . '******' . substr($gstin, -2);
    }

    private function maskEmail(string $email): string
    {
        $email = trim($email);

        if ($email === '') {
            return '[MISSING]';
        }

        $parts = explode('@', $email, 2);
        if (count($parts) !== 2) {
            return '[MASKED]';
        }

        $local = $parts[0];
        $prefix = strlen($local) > 2 ? substr($local, 0, 2) : $local;

        return $prefix . '***@' . $parts[1];
    }

    private function maskPan(string $pan): string
    {
        $pan = strtoupper(trim($pan));

        if ($pan === '') {
            return '[MISSING]';
        }

        if (strlen($pan) <= 4) {
            return substr($pan, 0, 2) . '***';
        }

        return substr($pan, 0, 2) . '******' . substr($pan, -2);
    }

    private function sanitizeDebugPayload(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        $sanitized = [];
        foreach ($value as $key => $item) {
            $lowerKey = strtolower((string) $key);

            if (is_array($item)) {
                $sanitized[$key] = $this->sanitizeDebugPayload($item);
            } elseif (in_array($lowerKey, [
                'gstin', 'gst_username', 'username', 'email', 'pan', 'ip_address',
                'client_id', 'client_secret', 'txn', 'auth_token', 'sek', 'otp', 'evcotp',
            ], true)) {
                $sanitized[$key] = '[REDACTED]';
            } elseif (in_array($lowerKey, ['chksum', 'checksum', 'signid', 'reference_id', 'ref_id'], true)) {
                $sanitized[$key] = $item !== null && $item !== '' ? '[PRESENT]' : '[MISSING]';
            } else {
                $sanitized[$key] = $item;
            }
        }

        return $sanitized;
    }
}
