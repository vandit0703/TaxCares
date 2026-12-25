<?php

namespace App\Services;

use Config\GstApi;
use Config\Services;
use App\Models\GstFilingLogModel;
use Throwable;

class GSTApiService
{
    protected GstApi $config;
    protected GstFilingLogModel $logModel;

    public function __construct(?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
        $this->logModel = new GstFilingLogModel();
    }

    /**
     * Central response formatter (Standard Response format - Phase 9)
     */
    public function formatResponse(int $statusCode, bool $success, string $message, array $data = [], array $errors = [], ?string $refId = null): array
    {
        return [
            'status'       => $statusCode,
            'success'      => $success,
            'message'      => $message,
            'data'         => $data,
            'errors'       => $errors,
            'timestamp'    => date('c'),
            'reference_id' => $refId ?? '',
        ];
    }

    /**
     * Send API request
     */
    public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
    {
        $startTime = microtime(true);
        $url = preg_match('#^https?://#i', $endpoint)
            ? $endpoint
            : $this->config->baseUrl() . '/' . ltrim($endpoint, '/');

        if (array_key_exists('auth_valid', $ctx) && $ctx['auth_valid'] !== true) {
            $errorCode = (string) ($ctx['context_error_code'] ?? 'GST_AUTH_REQUIRED');
            $message = (string) ($ctx['context_error'] ?? 'GST authentication is missing or expired. Re-authenticate this party.');
            log_message('warning', 'GST API request blocked by context validation: {diagnostic}', [
                'diagnostic' => json_encode([
                    'step' => $step,
                    'method' => strtoupper($method),
                    'endpoint' => $this->maskUrl($url),
                    'party_id' => (int) ($ctx['party_id'] ?? 0),
                    'gstin_masked' => $this->maskGstin((string) ($ctx['gstin'] ?? '')),
                    'auth_valid' => false,
                    'error_code' => $errorCode,
                ], JSON_UNESCAPED_SLASHES),
            ]);
            $blocked = $this->formatResponse(401, false, $message, [], [$message]);
            $blocked['error_code'] = $errorCode;

            return $blocked;
        }

        $headers = $this->buildHeaders($ctx);

        $clientId = (string) ($ctx['client_id'] ?? $this->config->clientId);
        $maskedClientId = $clientId === ''
            ? '[empty]'
            : (strlen($clientId) <= 6
                ? str_repeat('*', strlen($clientId))
                : substr($clientId, 0, 3) . str_repeat('*', strlen($clientId) - 6) . substr($clientId, -3));
        log_message('info', 'GST API request context: {diagnostic}', [
            'diagnostic' => json_encode([
                'step' => $step,
                'method' => strtoupper($method),
                'endpoint' => $this->maskUrl($url),
                'party_id' => (int) ($ctx['party_id'] ?? 0),
                'gstin_masked' => $this->maskGstin((string) ($ctx['gstin'] ?? '')),
                'context_source' => (string) ($ctx['context_source'] ?? 'caller_context'),
                'auth_valid' => $ctx['auth_valid'] ?? null,
                'credential_source' => $this->config->clientCredentialSource,
                'client_id_masked' => $maskedClientId,
                'client_secret_present' => trim((string) ($ctx['client_secret'] ?? $this->config->clientSecret)) !== '',
                'developer_email_present' => trim((string) ($ctx['email'] ?? '')) !== '',
                'header_keys' => array_keys($headers),
            ], JSON_UNESCAPED_SLASHES),
        ]);

        $options = [
            'headers'     => $headers,
            'http_errors' => false,
            'verify'      => $this->config->verifySSL,
            'timeout'     => $this->config->timeout,
        ];

        if ($jsonBody !== null) {
            $options['json'] = $jsonBody;
        }

        $statusCode = 0;
        $rawResponse = '';
        $errorCode = '';
        $errorMessage = '';
        $refId = '';
        $arn = '';

        try {
            $client = Services::curlrequest();
            $response = $client->request($method, $url, $options);
            $statusCode = $response->getStatusCode();
            $rawResponse = $response->getBody();

            if ($step === 'FETCH_SUMMARY') {
                log_message('error', '[GST EVC DEBUG] SUMMARY HTTP RESULT RAW: ' . json_encode([
                    'step' => $step,
                    'http_status' => $statusCode,
                    'response_type' => get_debug_type($rawResponse),
                    'response_length' => strlen((string) $rawResponse),
                    'response_preview' => $this->sanitizeDiagnosticPreview($rawResponse),
                    'elapsed_ms' => (int) round((microtime(true) - $startTime) * 1000),
                    'timeout_seconds' => $this->config->timeout,
                ], JSON_UNESCAPED_SLASHES));
            }

            $data = json_decode($rawResponse, true);
            if (!is_array($data)) {
                $data = [];
            }

            $statusCd = (string) ($data['status_cd'] ?? '');
            $refId = $this->extractReference($data);
            $arn = $data['arn'] ?? $data['ack_num'] ?? $data['ack_no'] ?? '';

            // Standard GST success checks (GST Cafe managed APIs usually return status_cd = 1 or HTTP 2xx)
            $ok = ($statusCode >= 200 && $statusCode < 300) && ($statusCd === '' || $statusCd === '1') && !isset($data['error']);

            if ($ok) {
                $formatted = $this->formatResponse($statusCode, true, 'Request completed successfully.', $data, [], $refId);
            } else {
                $errorCode = (string) ($data['error']['error_cd'] ?? $data['error_code'] ?? 'API_ERROR');
                $errorMessage = $this->extractErrorMessage($data, "API request failed with status $statusCode");
                $formatted = $this->formatResponse($statusCode, false, $errorMessage, $data, [$errorMessage], $refId);
                $formatted['error_code'] = $errorCode;
            }
        } catch (Throwable $e) {
            if ($step === 'FETCH_SUMMARY') {
                log_message('error', '[GST EVC DEBUG] SUMMARY HTTP EXCEPTION: ' . json_encode([
                    'step' => $step,
                    'exception_class' => get_class($e),
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'elapsed_ms' => (int) round((microtime(true) - $startTime) * 1000),
                    'timeout_seconds' => $this->config->timeout,
                ], JSON_UNESCAPED_SLASHES));
            }
            $statusCode = 502; // Bad Gateway / connection issue
            $errorCode = 'CONNECTION_FAILURE';
            $errorMessage = 'Transport failure: ' . $e->getMessage();
            $rawResponse = json_encode(['error' => $errorMessage]);
            $formatted = $this->formatResponse($statusCode, false, $errorMessage, [], [$errorMessage]);
            $formatted['error_code'] = $errorCode;
        }

        $responseTime = round((microtime(true) - $startTime) * 1000); // in ms

        // Central Logging - Phase 6 & Phase 10
        // Store in database and log files
        $logData = [
            'filing_id'        => $filingId,
            'step'             => $step,
            'status'           => $formatted['success'] ? 'SUCCESS' : 'FAILED',
            'request_url'      => $this->maskUrl($url),
            'request_headers'  => json_encode($this->maskSensitiveHeaders($headers), JSON_UNESCAPED_SLASHES),
            'request_payload'  => $jsonBody !== null ? $this->maskSecrets(json_encode($jsonBody, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) : '',
            'response_headers' => isset($response) ? json_encode($response->headers(), JSON_UNESCAPED_SLASHES) : '',
            'response_body'    => $this->maskSecrets((string) $rawResponse),
            'response_time'    => $responseTime,
            'error_code'       => $errorCode,
            'error_message'    => $errorMessage,
            'reference_id'     => $refId,
            'arn'              => $arn,
        ];

        // 1. Database log
        if ($filingId > 0) {
            try {
                $this->logModel->insert($logData);
            } catch (Throwable $dbEx) {
                log_message('error', 'Failed to log API call to database: ' . $dbEx->getMessage());
            }
        }

        // 2. File log
        $detailedLogMessage = sprintf(
            "GST API %s [%s] %s => HTTP %d (Time: %dms)\n" .
            "Error Code: %s\n" .
            "Error Message: %s\n" .
            "RefID: %s\n" .
            "ARN: %s\n" .
            "Request Headers: %s\n" .
            "Request Payload: %s\n" .
            "Response Headers: %s\n" .
            "Response Body: %s",
            $formatted['success'] ? 'SUCCESS' : 'FAILURE',
            $method, $this->maskUrl($url), $statusCode, $responseTime,
            $errorCode,
            $errorMessage,
            $refId,
            $arn,
            $logData['request_headers'],
            $logData['request_payload'],
            $logData['response_headers'],
            $logData['response_body']
        );

        if ($formatted['success']) {
            log_message('info', $detailedLogMessage);
        } else {
            log_message('error', $detailedLogMessage);
        }

        return $formatted;
    }

    /**
     * Secrets must never reach the log file or the gst_filing_logs table.
     */
    private function maskGstin(string $gstin): string
    {
        $gstin = trim($gstin);
        if ($gstin === '') {
            return '[empty]';
        }

        if (strlen($gstin) <= 6) {
            return str_repeat('*', strlen($gstin));
        }

        return substr($gstin, 0, 2) . str_repeat('*', strlen($gstin) - 6) . substr($gstin, -4);
    }

    private function maskSensitiveHeaders(array $headers): array
    {
        foreach ([
            'clientid',
            'client-secret',
            'client_id',
            'client_secret',
            'auth-token',
            'auth_token',
            'sek',
            'app_key',
            'APIId',
            'APISecret',
            'Cookie',
        ] as $key) {
            if (isset($headers[$key]) && (string) $headers[$key] !== '') {
                $headers[$key] = '***MASKED***';
            }
        }

        return $headers;
    }

    /**
     * Mask secret-bearing JSON values in request payloads and response bodies.
     * The provider echoes request headers back inside the response body.
     */
    private function maskSecrets(string $json): string
    {
        if ($json === '') {
            return $json;
        }

        foreach ([
            'client_secret',
            'client-secret',
            'clientid',
            'client_id',
            'auth_token',
            'authToken',
            'auth-token',
            'sek',
            'app_key',
            'appKey',
            'otp',
            'evcOtp',
        ] as $key) {
            $json = (string) preg_replace(
                '/("' . preg_quote($key, '/') . '"\s*:\s*")[^"]*(")/i',
                '$1***MASKED***$2',
                $json
            );
        }

        return $json;
    }

    /**
     * Strip OTP / signature values out of a logged URL.
     */
    private function maskUrl(string $url): string
    {
        return (string) preg_replace_callback(
            '/([?&](otp|evcOtp|signId|app_key|email|gstin|retperiod|ret_period)=)([^&]*)/i',
            static fn (array $match): string => $match[1] . '***MASKED***',
            $url
        );
    }

    private function sanitizeDiagnosticPreview(string $raw): string
    {
        $data = json_decode($raw, true);

        if (is_array($data)) {
            $data = $this->sanitizeDiagnosticValue($data);
            $preview = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } else {
            $preview = preg_replace('/[^\x20-\x7E\r\n\t]/', '', $raw) ?: '';
        }

        if ($preview === false || $preview === '') {
            return '[EMPTY]';
        }

        return strlen($preview) > 1200
            ? substr($preview, 0, 1200) . '...[TRUNCATED]'
            : $preview;
    }

    private function sanitizeDiagnosticValue(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        $sanitized = [];
        foreach ($value as $key => $item) {
            $lowerKey = strtolower((string) $key);

            if (is_array($item)) {
                $sanitized[$key] = $this->sanitizeDiagnosticValue($item);
            } elseif (in_array($lowerKey, [
                'email', 'gstin', 'gst_username', 'username', 'pan', 'ip_address',
                'client_id', 'client_secret', 'txn', 'auth_token', 'sek', 'otp', 'evcotp',
            ], true)) {
                $sanitized[$key] = '[REDACTED]';
            } else {
                $sanitized[$key] = $item;
            }
        }

        return $sanitized;
    }

    private function extractErrorMessage(array $data, string $default): string
    {
        $candidates = [
            $data['error']['message'] ?? null,
            $data['error']['error_message'] ?? null,
            $data['message'] ?? null,
            $data['msg'] ?? null,
            $data['status_desc'] ?? null,
            $data['error_description'] ?? null,
        ];

        foreach ($candidates as $candidate) {
            $message = trim((string) $candidate);
            if ($message !== '') {
                return $message;
            }
        }

        return $default;
    }

    private function extractReference(array $data): string
    {
        $keys = [
            'reference',
            'reference_id',
            'referenceId',
            'referenceid',
            'sign_id',
            'signId',
            'signid',
            'ref_id',
            'refid',
            'txn',
            'ack_num',
            'acknowledgement_no',
            'arn',
        ];
        foreach ($keys as $key) {
            if (!empty($data[$key]) && is_scalar($data[$key])) {
                return trim((string) $data[$key]);
            }
        }
        // Deep search if nested
        foreach ($data as $value) {
            if (is_array($value)) {
                $ref = $this->extractReference($value);
                if ($ref !== '') {
                    return $ref;
                }
            }
        }
        return '';
    }

    private function buildHeaders(array $ctx): array
    {
        $ip = trim((string) ($ctx['ip_usr'] ?? $ctx['ip-usr'] ?? $ctx['ip_address'] ?? ''));

        if ($ip === '' || ! GstIpResolver::isUsable($ip)) {
            $ip = GstIpResolver::resolve();
        }

        /*
        * ==========================================
        * WHITEBOOKS NEW API HEADERS
        * ==========================================
        *
        * Used when the caller explicitly requests
        * the new WhiteBooks header format.
        */
        if (!empty($ctx['whitebooks_new_api'])) {

            $headers = [
                'Content-Type'  => 'application/json',
                'gst_username'  => (string) ($ctx['username'] ?? $ctx['gst_username'] ?? ''),
                'state_cd'      => (string) ($ctx['state_cd'] ?? ''),
                'ip_address'    => $ip,
                'txn'           => (string) ($ctx['txn'] ?? ''),
                'client_id'     => (string) ($ctx['client_id'] ?? $this->config->clientId),
                'client_secret' => (string) ($ctx['client_secret'] ?? $this->config->clientSecret),
            ];

            if (!empty($ctx['extra_headers']) && is_array($ctx['extra_headers'])) {
                foreach ($ctx['extra_headers'] as $k => $v) {
                    $headers[trim((string) $k)] = trim((string) $v);
                }
            }

            return $headers;
        }

        /*
        * ==========================================
        * EXISTING / MANAGED API HEADERS
        * ==========================================
        */

        $headers = [
            'Content-Type'  => 'application/json',
            'clientid'      => (string) ($ctx['client_id'] ?? $this->config->clientId),
            'client-secret' => (string) ($ctx['client_secret'] ?? $this->config->clientSecret),
            'username'      => (string) ($ctx['username'] ?? ''),
            'gstin'         => (string) ($ctx['gstin'] ?? ''),
            'ret_period'    => (string) ($ctx['ret_period'] ?? ''),
            'state-cd'      => (string) ($ctx['state_cd'] ?? ''),
            'ip-usr'        => $ip,
        ];

        if (!empty($ctx['auth_token'])) {
            $headers['auth-token'] = (string) $ctx['auth_token'];
        }

        if (!empty($ctx['sek'])) {
            $headers['sek'] = (string) $ctx['sek'];
        }

        if (!empty($ctx['cookie_headers'])) {
            $headers['Cookie'] = implode('; ', (array) $ctx['cookie_headers']);
        }

        if (!empty($ctx['extra_headers']) && is_array($ctx['extra_headers'])) {
            foreach ($ctx['extra_headers'] as $k => $v) {
                $headers[trim((string) $k)] = trim((string) $v);
            }
        }

        return $headers;
    }
}
