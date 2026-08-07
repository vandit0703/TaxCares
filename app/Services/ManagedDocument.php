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
    protected GSTAuthenticationService $authService;
    protected GSTFileService $fileService;

    public function __construct()
    {
        $this->filingModel = new GstFilingModel();
        $this->partyModel = new GstPartyModel();
        $this->authModel = new GstPartyAuthModel();

        $this->returnService = new GSTReturnService();
        $this->uploadService = new GSTUploadService();
        $this->summaryService = new GSTSummaryService();
        $this->authService = new GSTAuthenticationService();
        $this->fileService = new GSTFileService();
    }

    /**
     * Helper to load/prepare context for API calls
     */
    protected function prepareContext(array $filing, array $party): array
    {
        $config = config('GstApi');
        $auth = $this->authModel->buildAuthStatus($party);

        return [
            'api_id'          => $config->apiId,
            'api_secret'      => $config->apiSecret,
            'customer_id'     => $config->customerId,
            'client_id'       => $config->clientId,
            'client_secret'   => $config->clientSecret,
            'app_key'         => $config->appKey,
            'username'        => (string) ($party['username'] ?? ''),
            'gstin'           => strtoupper(trim((string) ($filing['gstin'] ?? ''))),
            'ret_period'      => trim((string) ($filing['filing_period'] ?? '')),
            'state_cd'        => (string) ($party['state_code'] ?? ''),
            'auth_token'      => (string) ($auth['auth_token'] ?? ''),
            'sek'             => (string) ($auth['sek'] ?? ''),
            'ip_usr'          => (string) ($auth['ip_usr'] ?? ''),
        ];
    }

    /**
     * Increment the retry count on a filing
     */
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

        // 2. Prepare Context & Authenticate
        $ctx = $this->prepareContext($filing, $party);
        if (empty($ctx['auth_token']) || empty($ctx['sek'])) {
            return ['success' => false, 'message' => 'GST Portal authentication is required. Please login again.', 'errors' => ['AUTH_REQUIRED']];
        }

        // 3. Upload (Save) Return
        $uploadResult = $this->uploadService->uploadReturn($ctx, $payload, $filingId);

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

        $party = $this->partyModel->getPartyForUser((int) $filing['party_id'], $userId);
        if (!$party) {
            return ['success' => false, 'message' => 'Party not found or inactive.', 'errors' => ['PARTY_NOT_FOUND']];
        }

        $ctx = $this->prepareContext($filing, $party);
        if (empty($ctx['auth_token']) || empty($ctx['sek'])) {
            return ['success' => false, 'message' => 'GST Portal authentication is required.', 'errors' => ['AUTH_REQUIRED']];
        }

        // 1. Generate Summary (Proceed to File)
        $proceedResult = $this->summaryService->generateSummary($ctx, $filingId);
        
        $dbData = [
            'provider_synced_at' => date('Y-m-d H:i:s'),
            'provider_response'  => json_encode($proceedResult['data'] ?? [], JSON_UNESCAPED_UNICODE),
        ];

        if (!$proceedResult['success']) {
            $errorCode = (string) ($proceedResult['data']['error']['error_cd'] ?? '');
            if ($errorCode === 'AUTH117') {
                $dbData['status']          = 'filed';
                $dbData['upload_status']   = 'success';
                $dbData['summary_status']  = 'success';
                $dbData['proceed_status']  = 'success';
                $dbData['otp_status']      = 'success';
                $dbData['filed_status']    = 'success';
                $dbData['provider_status'] = 'filed';
                $dbData['provider_error_code'] = 'AUTH117';
                $dbData['provider_error_message'] = $proceedResult['message'] ?? '';
                if (empty($filing['filed_at'])) {
                    $dbData['filed_at'] = date('Y-m-d H:i:s');
                }
                $this->filingModel->updateProviderState($filingId, $dbData);

                return [
                    'success'  => true,
                    'status'   => 200,
                    'message'  => 'GSTR-1 is already filed on the GST portal for this period.',
                    'data'     => $proceedResult['data'] ?? [],
                    'is_filed' => true,
                    'arn'      => $filing['filed_arn'] ?? '',
                ];
            }

            if ($errorCode === 'RET00009') {
                $dbData['proceed_status'] = 'pending';
                $dbData['provider_error_code'] = 'RET00009';
                $dbData['provider_error_message'] = $proceedResult['message'] ?? '';
                $this->filingModel->updateProviderState($filingId, $dbData);
                return $proceedResult;
            }

            $this->incrementRetryCount($filingId, $filing);
            $dbData['proceed_status'] = 'failed';
            $dbData['provider_status'] = 'proceed_failed';
            $dbData['provider_error_code'] = (string) ($proceedResult['data']['error']['error_cd'] ?? '');
            $dbData['provider_error_message'] = $proceedResult['message'] ?? '';
            $this->filingModel->updateProviderState($filingId, $dbData);
            return $proceedResult;
        }

        // Proceed Succeeded
        $dbData['proceed_status'] = 'success';
        $dbData['summary_status'] = 'pending';
        $dbData['provider_status'] = 'ready_to_file';
        $dbData['provider_reference'] = $proceedResult['reference_id'] !== '' ? $proceedResult['reference_id'] : $filing['provider_reference'];
        $this->filingModel->updateProviderState($filingId, $dbData);

        // 2. Poll/Fetch Summary
        $pollResult = $this->summaryService->pollSummaryUntilComplete($ctx, $filingId);

        $dbData2 = [
            'provider_synced_at' => date('Y-m-d H:i:s'),
            'provider_response'  => json_encode($pollResult['data'] ?? [], JSON_UNESCAPED_UNICODE),
        ];

        if ($pollResult['success']) {
            $dbData2['summary_status'] = 'success';
            $this->filingModel->updateProviderState($filingId, $dbData2);
            return $pollResult;
        } else {
            $errorCode = (string) ($pollResult['data']['error']['error_cd'] ?? '');
            if ($errorCode === 'AUTH117') {
                $dbData2['status']          = 'filed';
                $dbData2['upload_status']   = 'success';
                $dbData2['summary_status']  = 'success';
                $dbData2['proceed_status']  = 'success';
                $dbData2['otp_status']      = 'success';
                $dbData2['filed_status']    = 'success';
                $dbData2['provider_status'] = 'filed';
                $dbData2['provider_error_code'] = 'AUTH117';
                $dbData2['provider_error_message'] = $pollResult['message'] ?? '';
                if (empty($filing['filed_at'])) {
                    $dbData2['filed_at'] = date('Y-m-d H:i:s');
                }
                $this->filingModel->updateProviderState($filingId, $dbData2);

                return [
                    'success'  => true,
                    'status'   => 200,
                    'message'  => 'GSTR-1 is already filed on the GST portal for this period.',
                    'data'     => $pollResult['data'] ?? [],
                    'is_filed' => true,
                    'arn'      => $filing['filed_arn'] ?? '',
                ];
            }

            $dbData2['summary_status'] = 'failed';
            $dbData2['provider_error_code'] = (string) ($pollResult['data']['error']['error_cd'] ?? '');
            $dbData2['provider_error_message'] = $pollResult['message'] ?? '';
            $this->filingModel->updateProviderState($filingId, $dbData2);
            return $pollResult;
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
        $ctx['form_type'] = 'R1';

        $otpResult = $this->authService->requestEvcOtp($ctx, $filingId);

        $dbData = [
            'provider_synced_at' => date('Y-m-d H:i:s'),
            'provider_response'  => json_encode($otpResult['data'] ?? [], JSON_UNESCAPED_UNICODE),
        ];

        if ($otpResult['success']) {
            $dbData['otp_status'] = 'success';
            $dbData['provider_status'] = 'evc_requested';
            $this->filingModel->updateProviderState($filingId, $dbData);
            return $otpResult;
        } else {
            $errorCode = (string) ($otpResult['data']['error']['error_cd'] ?? '');
            if ($errorCode === 'AUTH117') {
                $dbData['status']          = 'filed';
                $dbData['upload_status']   = 'success';
                $dbData['summary_status']  = 'success';
                $dbData['proceed_status']  = 'success';
                $dbData['otp_status']      = 'success';
                $dbData['filed_status']    = 'success';
                $dbData['provider_status'] = 'filed';
                $dbData['provider_error_code'] = 'AUTH117';
                $dbData['provider_error_message'] = $otpResult['message'] ?? '';
                if (empty($filing['filed_at'])) {
                    $dbData['filed_at'] = date('Y-m-d H:i:s');
                }
                $this->filingModel->updateProviderState($filingId, $dbData);

                return [
                    'success'  => true,
                    'status'   => 200,
                    'message'  => 'GSTR-1 is already filed on the GST portal for this period.',
                    'data'     => $otpResult['data'] ?? [],
                    'is_filed' => true,
                    'arn'      => $filing['filed_arn'] ?? '',
                ];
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
    public function submitOtpAndFile(int $filingId, int $userId, string $evcOtp, ?string $signId = null): array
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

        $party = $this->partyModel->getPartyForUser((int) $filing['party_id'], $userId);
        if (!$party) {
            return ['success' => false, 'message' => 'Party not found or inactive.', 'errors' => ['PARTY_NOT_FOUND']];
        }

        $resolvedSignId = trim((string) ($signId ?? $filing['provider_reference']));
        if (empty($resolvedSignId)) {
            $raw = json_decode((string) ($filing['provider_response'] ?? ''), true);
            $resolvedSignId = $raw['reference'] ?? $raw['reference_id'] ?? $raw['referenceId'] ?? $raw['referenceid'] ?? $raw['sign_id'] ?? $raw['signId'] ?? $raw['signid'] ?? $raw['ref_id'] ?? $raw['refid'] ?? $raw['txn'] ?? '';
        }

        if (empty($resolvedSignId)) {
            return ['success' => false, 'message' => 'Signature Reference ID (signId) is missing. Try generating the summary again.', 'errors' => ['MISSING_SIGN_ID']];
        }

        // if (!preg_match('/^[0-9]{6}$/', $evcOtp)) {
        //     return ['success' => false, 'message' => 'Invalid EVC OTP. Must be a 6-digit numeric value.', 'errors' => ['INVALID_OTP']];
        // }

        $ctx = $this->prepareContext($filing, $party);
        $fileResult = $this->fileService->fileReturn($ctx, $resolvedSignId, $evcOtp, $filingId);

        $dbData = [
            'provider_synced_at' => date('Y-m-d H:i:s'),
            'provider_response'  => json_encode($fileResult['data'] ?? [], JSON_UNESCAPED_UNICODE),
        ];

        if ($fileResult['success']) {
            $arn = $fileResult['data']['arn'] ?? $fileResult['data']['ack_num'] ?? $fileResult['data']['ack_no'] ?? '';
            
            $dbData['filed_status'] = 'success';
            $dbData['provider_status'] = 'filed';
            $dbData['status'] = 'filed';
            $dbData['filed_arn'] = $arn;
            $dbData['filed_at'] = date('Y-m-d H:i:s');
            
            $this->filingModel->updateProviderState($filingId, $dbData);
            return $fileResult;
        } else {
            $errorCode = (string) ($fileResult['data']['error']['error_cd'] ?? '');
            if ($errorCode === 'AUTH117') {
                $dbData['status']          = 'filed';
                $dbData['upload_status']   = 'success';
                $dbData['summary_status']  = 'success';
                $dbData['proceed_status']  = 'success';
                $dbData['otp_status']      = 'success';
                $dbData['filed_status']    = 'success';
                $dbData['provider_status'] = 'filed';
                $dbData['provider_error_code'] = 'AUTH117';
                $dbData['provider_error_message'] = $fileResult['message'] ?? '';
                if (empty($filing['filed_at'])) {
                    $dbData['filed_at'] = date('Y-m-d H:i:s');
                }
                $this->filingModel->updateProviderState($filingId, $dbData);

                return [
                    'success'  => true,
                    'status'   => 200,
                    'message'  => 'GSTR-1 is already filed on the GST portal for this period.',
                    'data'     => $fileResult['data'] ?? [],
                    'is_filed' => true,
                    'arn'      => $filing['filed_arn'] ?? '',
                ];
            }

            $this->incrementRetryCount($filingId, $filing);
            $dbData['filed_status'] = 'failed';
            $dbData['provider_status'] = 'file_failed';
            $dbData['provider_error_code'] = (string) ($fileResult['data']['error']['error_cd'] ?? '');
            $dbData['provider_error_message'] = $fileResult['message'] ?? '';
            $this->filingModel->updateProviderState($filingId, $dbData);
            return $fileResult;
        }
    }

    /**
     * Get the return status of GSTR-1 save upload
     */
    public function getReturnStatus(int $filingId, int $userId): array
    {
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
    }
}
