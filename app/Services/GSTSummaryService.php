<?php

namespace App\Services;

use Config\GstApi;

class GSTSummaryService
{
    protected GSTApiService $api;
    protected GstApi $config;

    public function __construct(?GSTApiService $api = null, ?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
        $this->api = $api ?? new GSTApiService($this->config);
    }

    public function generateSummary(array $ctx, int $filingId = 0): array
    {
        $returnType = strtoupper(trim((string) ($ctx['return_type'] ?? 'GSTR1')));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return $this->api->formatResponse(422, false, 'Unsupported GST return type.', [], ['INVALID_RETURN_TYPE']);
        }

        $query = [
            'gstin'     => (string) ($ctx['gstin'] ?? ''),
            'retperiod' => (string) ($ctx['ret_period'] ?? ''),
            'type'      => $returnType,
            'isNil'     => 'N',
            'email'     => (string) ($ctx['email'] ?? ''),
        ];

        $endpoint = '/all/newproceedfile?' . http_build_query($query);
        $ctx['whitebooks_new_api'] = true;

        log_message('debug', '[GST EVC DEBUG] ===== PROCEED TO FILE START ===== ' . json_encode([
            'filing_id' => $filingId,
            'gstin' => $this->maskGstin($ctx['gstin'] ?? ''),
            'return_period' => (string) ($ctx['ret_period'] ?? ''),
            'return_type' => $returnType,
            'email' => $this->maskEmail($ctx['email'] ?? ''),
            'provider' => 'WhiteBooks',
            'endpoint' => '/all/newproceedfile',
            'method' => 'GET',
            'query_params' => array_keys($query),
        ], JSON_UNESCAPED_SLASHES));

        $result = $this->api->executeRequest(
            'GET',
            $endpoint,
            $ctx,
            null,
            'PROCEED_TO_FILE',
            $filingId
        );

        $data = is_array($result['data'] ?? null) ? $result['data'] : [];
        log_message('debug', '[GST EVC DEBUG] NEW PROCEED FILE RESPONSE ' . json_encode([
            'filing_id' => $filingId,
            'http_status' => (int) ($result['status'] ?? $result['status_code'] ?? 0),
            'status_cd' => (string) ($data['status_cd'] ?? ''),
            'status_desc' => (string) ($data['status_desc'] ?? ''),
            'success' => (bool) ($result['success'] ?? false),
            'response_top_level_keys' => array_keys($data),
            'response_body' => $this->sanitizeDebugPayload($data),
        ], JSON_UNESCAPED_SLASHES));

        return $result;
    }

    public function pollProceedStatusUntilComplete(
        array $ctx,
        string $refId,
        int $filingId = 0,
        int $maxAttempts = 5,
        int $sleepSeconds = 2
    ): array {
        $gstin = trim((string) ($ctx['gstin'] ?? ''));
        $returnPeriod = trim((string) ($ctx['ret_period'] ?? ''));
        $email = trim((string) ($ctx['email'] ?? ''));
        $refId = trim($refId);

        $query = [
            'gstin' => $gstin,
            'returnperiod' => $returnPeriod,
            'refid' => $refId,
            'email' => $email,
        ];
        $endpoint = '/gstr/retstatus?' . http_build_query($query);
        $ctx['whitebooks_new_api'] = true;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            log_message('error', '[GST EVC DEBUG] POST-PROCEED STATUS REQUEST ' . json_encode([
                'filing_id' => $filingId,
                'attempt' => $attempt,
                'endpoint' => '/gstr/retstatus',
                'method' => 'GET',
                'query_keys' => array_keys($query),
                'ref_id_present' => $refId !== '' ? 'YES' : 'NO',
            ], JSON_UNESCAPED_SLASHES));

            $result = $this->api->executeRequest(
                'GET',
                $endpoint,
                $ctx,
                null,
                'POST_PROCEED_STATUS',
                $filingId
            );

            $data = is_array($result['data'] ?? null) ? $result['data'] : [];
            $statusCd = (string) ($data['status_cd'] ?? '');
            $statusSuccess = (bool) ($result['success'] ?? false) && $statusCd === '1';

            log_message('error', '[GST EVC DEBUG] POST-PROCEED STATUS RESPONSE ' . json_encode([
                'filing_id' => $filingId,
                'attempt' => $attempt,
                'http_status' => (int) ($result['status'] ?? $result['status_code'] ?? 0),
                'success' => (bool) ($result['success'] ?? false),
                'status_cd' => $statusCd,
                'status_desc' => (string) ($data['status_desc'] ?? ''),
                'response_keys' => array_keys($data),
                'response_preview' => $this->sanitizeDebugPreview($data),
            ], JSON_UNESCAPED_SLASHES));

            if ($statusSuccess) {
                log_message('error', '[GST EVC DEBUG] POST-PROCEED STATUS SUCCESS ' . json_encode([
                    'filing_id' => $filingId,
                    'ref_id_present' => 'YES',
                    'attempt' => $attempt,
                ], JSON_UNESCAPED_SLASHES));

                return $result;
            }

            if ($attempt < $maxAttempts) {
                sleep($sleepSeconds);
            }
        }

        return $this->api->formatResponse(
            202,
            false,
            'WhiteBooks Proceed To File status is not complete yet.',
            [],
            ['POST_PROCEED_STATUS_PENDING'],
            $refId
        );
    }

    public function checkFinalFilingStatus(array $ctx, string $refId, int $filingId = 0): array
    {
        $query = [
            'gstin' => trim((string) ($ctx['gstin'] ?? '')),
            'returnperiod' => trim((string) ($ctx['ret_period'] ?? '')),
            'refid' => trim($refId),
            'email' => trim((string) ($ctx['email'] ?? '')),
        ];
        $endpoint = '/gstr/retstatus?' . http_build_query($query);
        $ctx['whitebooks_new_api'] = true;

        log_message('error', '[GST EVC DEBUG] FINAL FILING STATUS REQUEST: ' . json_encode([
            'filing_id' => $filingId,
            'endpoint' => '/gstr/retstatus',
            'reference_present' => $query['refid'] !== '' ? 'YES' : 'NO',
            'ack_num_present' => !empty($ctx['ack_num']) ? 'YES' : 'NO',
        ], JSON_UNESCAPED_SLASHES));

        $result = $this->api->executeRequest(
            'GET',
            $endpoint,
            $ctx,
            null,
            'FINAL_FILING_STATUS',
            $filingId
        );

        $data = is_array($result['data'] ?? null) ? $result['data'] : [];
        $responseAck = $this->extractAckNumber($data);
        $responseArn = $this->extractArn($data);

        log_message('error', '[GST EVC DEBUG] FINAL FILING STATUS RESPONSE: ' . json_encode([
            'filing_id' => $filingId,
            'http_status' => (int) ($result['status'] ?? $result['status_code'] ?? 0),
            'success' => (bool) ($result['success'] ?? false),
            'status_cd' => (string) ($data['status_cd'] ?? ''),
            'status_desc' => (string) ($data['status_desc'] ?? ''),
            'response_keys' => array_keys($data),
            'arn_present' => $responseArn !== '' ? 'YES' : 'NO',
            'ack_num_present' => $responseAck !== '' ? 'YES' : 'NO',
        ], JSON_UNESCAPED_SLASHES));

        return $result;
    }

    public function fetchSummary(array $ctx, int $filingId = 0): array
    {
        $returnType = strtoupper(trim((string) ($ctx['return_type'] ?? 'GSTR1')));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return $this->api->formatResponse(422, false, 'Unsupported GST return type.', [], ['INVALID_RETURN_TYPE']);
        }

        $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
        $fp    = trim((string) ($ctx['ret_period'] ?? ''));
        $email = trim((string) ($ctx['email'] ?? ''));
        $summaryType = strtoupper(trim((string) ($ctx['smrytyp'] ?? '')));

        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/', $gstin)) {
            return $this->api->formatResponse(422, false, 'Invalid GSTIN.', [], ['INVALID_GSTIN']);
        }
        if (! preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/', $fp)) {
            return $this->api->formatResponse(422, false, 'Invalid return period. Use MMYYYY.', [], ['INVALID_RETURN_PERIOD']);
        }
        if ($email === '') {
            return $this->api->formatResponse(422, false, 'Registered taxpayer email is required.', [], ['INVALID_EMAIL']);
        }
        if ($summaryType !== '' && $summaryType !== 'L') {
            return $this->api->formatResponse(422, false, 'Unsupported summary type. Use L for the long summary.', [], ['INVALID_SUMMARY_TYPE']);
        }

        $endpoint = $this->config->endpointForReturnType($this->config->gstr1SummaryEndpoint, $returnType);
        if ($endpoint === '') {
            return $this->api->formatResponse(500, false, 'Configured WhiteBooks summary endpoint has no matching return path.', [], ['ENDPOINT_NOT_CONFIGURED']);
        }

        // Build query with required parameters only
        // DO NOT add smrytyp unless explicitly requested
        $query = [
            'gstin'     => $gstin,
            'retperiod' => $fp,
            'email'     => $email,
        ];
        if ($summaryType === 'L') {
            $query['smrytyp'] = 'L';
        }

        $endpoint .= (str_contains($endpoint, '?') ? '&' : '?')
            . http_build_query($query);

        // Use NEW WhiteBooks API authentication headers
        // gst_username, state_cd, ip_address, txn, client_id, client_secret
        $ctx['whitebooks_new_api'] = true;

        log_message('debug', '[GST EVC DEBUG] ===== SUMMARY REQUEST ===== ' . json_encode([
            'filing_id' => $filingId,
            'gstin' => $this->maskGstin($gstin),
            'return_period' => $fp,
            'email' => $this->maskEmail($email),
            'summary_type' => $returnType,
            'provider' => 'WhiteBooks',
            'endpoint' => parse_url($endpoint, PHP_URL_PATH),
            'method' => 'GET',
            'query_params' => array_keys($query),
        ], JSON_UNESCAPED_SLASHES));

        $summaryStart = microtime(true);
        log_message('error', '[GST EVC DEBUG] SUMMARY HTTP START: ' . json_encode([
            'step' => 'FETCH_SUMMARY',
            'method' => 'GET',
            'endpoint' => parse_url($endpoint, PHP_URL_PATH),
            'filing_id' => $filingId,
            'gstin_masked' => $this->maskGstin($gstin),
            'retperiod' => $fp,
            'whitebooks' => true,
            'timeout_seconds' => $this->config->timeout,
        ], JSON_UNESCAPED_SLASHES));

        try {
            $result = $this->api->executeRequest(
                'GET',
                $endpoint,
                $ctx,
                null,
                'FETCH_SUMMARY',
                $filingId
            );
        } catch (\Throwable $e) {
            log_message('error', '[GST EVC DEBUG] SUMMARY HTTP EXCEPTION: ' . json_encode([
                'step' => 'FETCH_SUMMARY',
                'exception_class' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'elapsed_ms' => (int) round((microtime(true) - $summaryStart) * 1000),
            ], JSON_UNESCAPED_SLASHES));
            throw $e;
        }

        $data = is_array($result['data'] ?? null) ? $result['data'] : [];
        $summarySuccess = (bool) ($result['success'] ?? false);
        $summaryHttpStatus = (int) ($result['status'] ?? $result['status_code'] ?? 0);
        $summaryPreview = $this->sanitizeDebugPreview($data);

        log_message('error', '[GST EVC DEBUG] SUMMARY HTTP RESULT: ' . json_encode([
            'step' => 'FETCH_SUMMARY',
            'http_status' => $summaryHttpStatus,
            'success' => $summarySuccess,
            'response_type' => get_debug_type($result['data'] ?? null),
            'response_length' => strlen(json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)),
            'response_keys' => array_keys($data),
            'response_preview' => $summaryPreview,
            'elapsed_ms' => (int) round((microtime(true) - $summaryStart) * 1000),
            'timeout_seconds' => $this->config->timeout,
        ], JSON_UNESCAPED_SLASHES));

        if (!$summarySuccess) {
            log_message('error', '[GST EVC DEBUG] SUMMARY HTTP ERROR: ' . json_encode([
                'step' => 'FETCH_SUMMARY',
                'http_status' => $summaryHttpStatus,
                'success' => false,
                'error_code' => (string) ($result['error_code'] ?? ''),
                'error_message' => (string) ($result['message'] ?? ''),
                'response_preview' => $summaryPreview,
            ], JSON_UNESCAPED_SLASHES));
        }

        log_message('debug', '[GST EVC DEBUG] ===== SUMMARY RESPONSE ===== ' . json_encode([
            'filing_id' => $filingId,
            'http_status' => $summaryHttpStatus,
            'status_cd' => (string) ($data['status_cd'] ?? ''),
            'status_desc' => (string) ($data['status_desc'] ?? ''),
            'success' => $summarySuccess,
            'response_top_level_keys' => array_keys($data),
            'response_body' => $this->sanitizeDebugPayload($data),
        ], JSON_UNESCAPED_SLASHES));

        return $result;
    }

    public function fetchHsnSummary(array $ctx, int $filingId = 0): array
    {
        $gstin = $ctx['gstin'] ?? '';
        $fp = $ctx['ret_period'] ?? '';
        $returnType = strtoupper(trim((string) ($ctx['return_type'] ?? 'GSTR1')));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return $this->api->formatResponse(422, false, 'Unsupported GST return type.', [], ['INVALID_RETURN_TYPE']);
        }

        $configuredEndpoint = $this->config->endpointForReturnType($this->config->gstr1HsnSummaryEndpoint, $returnType);
        if ($configuredEndpoint === '') {
            return $this->api->formatResponse(500, false, 'Configured HSN summary endpoint has no matching return path.', [], ['ENDPOINT_NOT_CONFIGURED']);
        }

        $endpoint = str_replace(
            ['{GSTIN}', '{RET_PERIOD}'],
            [rawurlencode($gstin), rawurlencode($fp)],
            $configuredEndpoint
        );

        $ctx['extra_headers'] = [
            'api_version' => '4.1',
            'userrole'    => $returnType,
            'rtn_typ'     => $returnType,
            'rtn_type'    => $returnType,
        ];

        return $this->api->executeRequest('GET', $endpoint, $ctx, null, 'FETCH_HSN_SUMMARY', $filingId);
    }

    /**
     * Poll the GST portal to check if the summary is generated.
     */
    public function pollSummaryUntilComplete(array $ctx, int $filingId = 0, int $maxAttempts = 5, int $sleepSeconds = 2): array
    {
        for ($i = 1; $i <= $maxAttempts; $i++) {
            $result = $this->fetchSummary($ctx, $filingId);
            
            if ($result['success']) {
                $data = $result['data'] ?? [];
                $newSumFlag = filter_var($data['newSumFlag'] ?? false, FILTER_VALIDATE_BOOL);
                $statusCd = (string) ($data['status_cd'] ?? '');
                
                // If summary is generated successfully
                if ($newSumFlag || $statusCd === '1' || !empty($data['sec_sum'])) {
                    return $result;
                }
            }

            if ($i < $maxAttempts) {
                sleep($sleepSeconds);
            }
        }

        return $this->api->formatResponse(202, false, 'Summary generation is in progress. Please check again in a few moments.', [], ['TIMEOUT'], null);
    }

    public function fetchReturnStatus(array $ctx, string $transId, int $filingId = 0): array
    {
        $gstin = $ctx['gstin'] ?? '';
        $fp = $ctx['ret_period'] ?? '';
        $returnType = strtoupper(trim((string) ($ctx['return_type'] ?? 'GSTR1')));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return $this->api->formatResponse(422, false, 'Unsupported GST return type.', [], ['INVALID_RETURN_TYPE']);
        }

        $endpoint = str_replace(
            ['{GSTIN}', '{RET_PERIOD}', '{TRANS_ID}'],
            [rawurlencode($gstin), rawurlencode($fp), rawurlencode($transId)],
            $this->config->gstr1ReturnStatusEndpoint
        );

        $ctx['extra_headers'] = [
            'api_version' => '1.1',
            'userrole'    => $returnType,
            'rtn_typ'     => $returnType,
            'rtn_type'    => $returnType,
        ];

        return $this->api->executeRequest('GET', $endpoint, $ctx, null, 'FETCH_RETURN_STATUS', $filingId);
    }

    private function sanitizeDebugPayload(mixed $value): mixed
    {
        if (is_array($value)) {
            $sanitized = [];
            foreach ($value as $key => $item) {
                $lowerKey = strtolower((string) $key);

                if (is_array($item)) {
                    $sanitized[$key] = $this->sanitizeDebugPayload($item);
                    continue;
                }

                if (in_array($lowerKey, ['gstin', 'gst_username', 'username', 'email', 'pan', 'ip_address', 'state_cd', 'client_id', 'client_secret', 'txn', 'otp', 'evcotp', 'auth_token', 'sek'], true)) {
                    $sanitized[$key] = $this->maskDebugValue($lowerKey, $item);
                    continue;
                }

                if (in_array($lowerKey, ['chksum', 'checksum', 'signid', 'reference_id', 'ref_id'], true)) {
                    $sanitized[$key] = $item !== null && $item !== '' ? '[PRESENT]' : '[MISSING]';
                    continue;
                }

                $sanitized[$key] = $item;
            }

            return $sanitized;
        }

        return $value;
    }

    private function sanitizeDebugPreview(mixed $value): string
    {
        $sanitized = $this->sanitizeDebugPayload($value);
        $encoded = json_encode($sanitized, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($encoded === false) {
            return '[UNSERIALIZABLE]';
        }

        return strlen($encoded) > 1200
            ? substr($encoded, 0, 1200) . '...[TRUNCATED]'
            : $encoded;
    }

    private function extractAckNumber(array $data): string
    {
        return trim((string) (
            $data['ack_num']
            ?? $data['data']['ack_num']
            ?? $data['ack_no']
            ?? $data['data']['ack_no']
            ?? ''
        ));
    }

    private function extractArn(array $data): string
    {
        return trim((string) (
            $data['arn']
            ?? $data['data']['arn']
            ?? ''
        ));
    }

    private function maskDebugValue(string $key, mixed $value): string
    {
        $text = trim((string) $value);

        if ($text === '') {
            return '[MISSING]';
        }

        if (in_array($key, ['email'], true)) {
            return $this->maskEmail($text);
        }

        if ($key === 'gstin') {
            return $this->maskGstin($text);
        }

        if ($key === 'pan') {
            return $this->maskPan($text);
        }

        return '[PRESENT]';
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
        $domain = $parts[1];
        $prefix = strlen($local) > 2 ? substr($local, 0, 2) : $local;

        return $prefix . '***@' . $domain;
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
}
