<?php

namespace App\Controllers\taxation\gst;

use App\Controllers\BaseController;
use App\Models\GstFilingModel;
use App\Models\GstPartyAuthModel;
use App\Models\GstPartyModel;
use App\Services\GstReturnStatusService;

class GSTReturnStatusController extends BaseController
{
    public function fetch(int $partyId)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'error' => 'Invalid return-status request.']);
        }

        $userId = (int) session()->get('user_id');
        if ($userId <= 0) {
            return $this->statusError(401, 'Please sign in to view return statuses.');
        }

        $party = (new GstPartyModel())->getPartyForUser($partyId, $userId);
        if ($party === null) {
            return $this->statusError(404, 'GST customer not found.');
        }

        $periodsByType = json_decode((string) $this->request->getPost('periods'), true);
        $periodsByType = $this->validatePeriodsByType($periodsByType);
        if ($periodsByType === null) {
            return $this->statusError(422, 'Invalid return-period selection.');
        }
        $allPeriods = array_values(array_unique(array_merge(
            $periodsByType['GSTR1'],
            $periodsByType['GSTR1A'],
            $periodsByType['GSTR3B']
        )));

        $gstin = strtoupper(trim((string) ($party['party_gstin'] ?? '')));
        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/D', $gstin)) {
            return $this->statusError(422, 'The selected GST customer does not have a valid GSTIN.');
        }

        $auth = (new GstPartyAuthModel())->getLatestAuth($partyId);
        $authPayload = json_decode((string) ($auth['raw_response'] ?? ''), true);
        $authPayload = is_array($authPayload) ? $authPayload : [];
        $expiresAt = strtotime((string) ($auth['expires_at'] ?? ''));
        if (
            ! is_array($auth)
            || (string) ($authPayload['status_cd'] ?? '') !== '1'
            || $expiresAt === false
            || $expiresAt <= time()
        ) {
            return $this->statusError(401, 'GST authentication is missing or expired. Re-authenticate this customer and try again.');
        }

        $authSession = session()->get('gst_party_auth_' . $userId . '_' . $gstin);
        $authSession = is_array($authSession) ? $authSession : [];
        $email = trim((string) ($authPayload['email'] ?? $authSession['email'] ?? config('GstApi')->returnStatusEmail));
        $authHeaders = [
            'gst_username' => (string) ($party['username'] ?? ''),
            'state_cd' => (string) ($party['state_code'] ?? ''),
            'ip_address' => (string) ($authPayload['ip_usr'] ?? $authSession['ip_address'] ?? ''),
            'txn' => (string) ($authPayload['txn'] ?? $authSession['txn'] ?? ''),
            'client_id' => config('GstApi')->returnStatusClientId,
            'client_secret' => config('GstApi')->returnStatusClientSecret,
        ];

        $filingModel = new GstFilingModel();
        $filings = $filingModel->getFilingsForPartyPeriods($userId, $partyId, $allPeriods);
        $filingMap = [];
        $filingCounts = [];
        foreach ($filings as $filing) {
            $period = (string) ($filing['filing_period'] ?? '');
            $returnType = strtoupper(trim((string) ($filing['return_type'] ?? '')));
            $filingCounts[$period][$returnType] = ($filingCounts[$period][$returnType] ?? 0) + 1;
            if (! isset($filingMap[$period][$returnType])) {
                $filingMap[$period][$returnType] = $filing;
            }
        }

        $apiConfig = config('GstApi');
        $statusService = new GstReturnStatusService($apiConfig);
        $forceRefresh = filter_var($this->request->getPost('refresh'), FILTER_VALIDATE_BOOL);
        $statuses = [];
        foreach (['GSTR1', 'GSTR1A', 'GSTR3B'] as $returnType) {
            foreach ($periodsByType[$returnType] as $period) {
                $filing = $filingMap[$period][$returnType] ?? null;
                $refId = trim((string) ($filing['provider_reference'] ?? ''));
                $filingGstin = strtoupper(trim((string) ($filing['gstin'] ?? '')));
                $filingIssue = $this->filingAssociationIssue($filing, $userId, $partyId, $gstin);
                $cachedStatus = $filingIssue === '' ? $this->cachedStatus($filing, $statusService) : null;
                $verifiedAt = strtotime((string) ($cachedStatus['verified_at'] ?? ''));
                if (! $forceRefresh && $cachedStatus !== null && $verifiedAt !== false && $verifiedAt >= time() - 300) {
                    $statuses[$period][$returnType] = $cachedStatus;
                    continue;
                }

                $providerResult = null;
                $apiCalled = false;
                if ($filingIssue !== '') {
                    log_message('warning', '[WhiteBooks Return Status] skipped ' . json_encode([
                        'gstin_masked' => $this->maskGstin($gstin),
                        'return_period' => $period,
                        'return_type' => $returnType,
                        'reference_available' => $refId !== '',
                        'api_called' => false,
                        'reason' => $filingIssue,
                    ], JSON_UNESCAPED_SLASHES));
                } elseif ($refId === '') {
                    log_message('warning', '[WhiteBooks Return Status] skipped ' . json_encode([
                        'gstin_masked' => $this->maskGstin($gstin),
                        'return_period' => $period,
                        'return_type' => $returnType,
                        'reference_available' => false,
                        'api_called' => false,
                        'reason' => 'REFERENCE_MISSING',
                    ], JSON_UNESCAPED_SLASHES));
                } else {
                    $providerResult = $statusService->fetch($gstin, $period, $refId, $returnType, $email, $authHeaders);
                    $apiCalled = true;
                }

                $classification = $this->resolveStatus($providerResult, $cachedStatus, $filingIssue, $statusService);
                if (is_array($providerResult) && ($providerResult['ok'] ?? false) === true && $classification['verification'] === 'provider_status' && is_array($filing)) {
                    $now = date('Y-m-d H:i:s');
                    $updates = [
                        'return_status' => (string) $classification['provider_status'],
                        'return_status_arn' => (string) $classification['arn'],
                        'return_status_filed_at' => null,
                        'return_status_verified_at' => $now,
                    ];
                    $filedAt = $this->normalizeProviderDate($classification['filed_at']);
                    if ($filedAt !== '') {
                        $updates['return_status_filed_at'] = $filedAt;
                    }
                    $filingModel->updateProviderState((int) $filing['id'], $updates);
                    $classification['verified_at'] = $now;
                    $classification['filed_at'] = $filedAt;
                }
                log_message('info', '[WhiteBooks Return Status] calendar mapping ' . json_encode([
                    'gstin_masked' => $this->maskGstin($gstin),
                    'return_period' => $period,
                    'return_type' => $returnType,
                    'filing_record_count' => $filingCounts[$period][$returnType] ?? 0,
                    'filing_record_id' => $filing['id'] ?? null,
                    'filing_gstin_matches' => $filingGstin !== '' && $filingGstin === $gstin,
                    'filing_period_matches' => (string) ($filing['filing_period'] ?? '') === $period,
                    'filing_return_type_matches' => strtoupper(trim((string) ($filing['return_type'] ?? ''))) === $returnType,
                    'local_filing_status' => $filing['status'] ?? null,
                    'local_provider_status' => $filing['provider_status'] ?? null,
                    'database_reference_field' => 'gst_filings.provider_reference',
                    'reference_available' => $refId !== '',
                    'valid_reference_found' => $filingIssue === '' && $refId !== '',
                    'api_called' => $apiCalled,
                    'api_skip_reason' => $apiCalled ? '' : ($filingIssue !== '' ? $filingIssue : ($refId === '' ? 'REFERENCE_MISSING' : 'NOT_REQUIRED')),
                    'http_status' => $providerResult['status_code'] ?? null,
                    'provider_status' => $providerResult['status'] ?? null,
                    'calendar_status' => $classification['calendar_status'],
                    'verification' => $classification['verification'],
                ], JSON_UNESCAPED_SLASHES));

                $statuses[$period][$returnType] = $classification;
            }
        }

        return $this->response->setJSON([
            'ok' => true,
            'statuses' => $statuses,
            'csrfHash' => csrf_hash(),
        ]);
    }

    private function statusError(int $statusCode, string $message)
    {
        return $this->response->setStatusCode($statusCode)->setJSON([
            'ok' => false,
            'error' => $message,
            'csrfHash' => csrf_hash(),
        ]);
    }

    private function maskGstin(string $gstin): string
    {
        return strlen($gstin) >= 5
            ? substr($gstin, 0, 2) . str_repeat('*', strlen($gstin) - 5) . substr($gstin, -3)
            : '[missing]';
    }

    private function cachedStatus(?array $filing, GstReturnStatusService $statusService): ?array
    {
        if (! is_array($filing) || trim((string) ($filing['return_status'] ?? '')) === '') {
            return null;
        }

        $classification = $statusService->classifyForCalendar([
            'ok' => true,
            'status' => (string) $filing['return_status'],
            'arn' => (string) ($filing['return_status_arn'] ?? ''),
            'filed_at' => (string) ($filing['return_status_filed_at'] ?? ''),
        ]);
        if ($classification['verification'] !== 'provider_status') {
            return null;
        }

        $classification['verified_at'] = (string) ($filing['return_status_verified_at'] ?? '');

        return $classification;
    }

    private function resolveStatus(?array $providerResult, ?array $cachedStatus, string $filingIssue, GstReturnStatusService $statusService): array
    {
        $classification = $statusService->classifyForCalendar($providerResult);
        if (is_array($providerResult) && ($providerResult['ok'] ?? false) === true && $classification['verification'] === 'provider_status') {
            return $classification;
        }

        if ($cachedStatus !== null) {
            $cachedStatus['refresh_error'] = $providerResult['error'] ?? 'A provider reference is unavailable for refresh.';
            $cachedStatus['error_code'] = $providerResult['error_code'] ?? ($filingIssue !== '' ? $filingIssue : 'REFERENCE_MISSING');

            return $cachedStatus;
        }

        $classification['verification'] = $providerResult === null ? 'no_reference' : 'api_error';
        $classification['error_code'] = $providerResult['error_code'] ?? ($filingIssue !== '' ? $filingIssue : 'REFERENCE_MISSING');
        if (($providerResult['error_code'] ?? '') === 'RETURN_TYPE_MAPPING_MISSING') {
            $classification['verification'] = 'unverified';
        }
        if ($providerResult === null) {
            $classification['error'] = $filingIssue !== ''
                ? 'No matching filing reference is available for this GSTIN, return type, and period.'
                : 'No WhiteBooks reference ID is available for this return type and period.';
        }

        return $classification;
    }

    private function validatePeriodsByType($periodsByType): ?array
    {
        if (! is_array($periodsByType)) {
            return null;
        }

        $validated = [];
        foreach (['GSTR1', 'GSTR1A', 'GSTR3B'] as $returnType) {
            $periods = $periodsByType[$returnType] ?? null;
            if ($returnType === 'GSTR1A' && ! is_array($periods)) {
                $periods = $periodsByType['GSTR1'] ?? null;
            }
            if (! is_array($periods) || count($periods) !== 5) {
                return null;
            }

            foreach ($periods as $period) {
                if (! is_string($period) || ! preg_match('/^(0[1-9]|1[0-2])\d{4}$/D', $period)) {
                    return null;
                }
            }

            $validated[$returnType] = array_values(array_unique($periods));
            if (count($validated[$returnType]) !== 5) {
                return null;
            }
        }

        return $validated;
    }

    private function filingAssociationIssue(?array $filing, int $userId, int $partyId, string $gstin): string
    {
        return match (true) {
            $filing === null => 'FILING_RECORD_MISSING',
            (int) ($filing['user_id'] ?? 0) !== $userId => 'FILING_USER_MISMATCH',
            (int) ($filing['party_id'] ?? 0) !== $partyId => 'FILING_PARTY_MISMATCH',
            trim((string) ($filing['gstin'] ?? '')) === '' => 'FILING_GSTIN_MISSING',
            strtoupper(trim((string) $filing['gstin'])) !== $gstin => 'FILING_GSTIN_MISMATCH',
            default => '',
        };
    }

    private function normalizeProviderDate(string $value): string
    {
        $timestamp = $value !== '' ? strtotime($value) : false;

        return $timestamp === false ? '' : date('Y-m-d H:i:s', $timestamp);
    }
}