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

        $headers = $this->buildHeaders($ctx);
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
            'request_url'      => $url,
            'request_headers'  => json_encode($headers, JSON_UNESCAPED_SLASHES),
            'request_payload'  => $jsonBody !== null ? json_encode($jsonBody, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '',
            'response_headers' => isset($response) ? json_encode($response->headers(), JSON_UNESCAPED_SLASHES) : '',
            'response_body'    => $rawResponse,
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
            $method, $url, $statusCode, $responseTime,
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

    private function extractErrorMessage(array $data, string $default): string
    {
        $candidates = [
            $data['error']['message'] ?? null,
            $data['error']['error_message'] ?? null,
            $data['message'] ?? null,
            $data['msg'] ?? null,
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
        // Resolve client IP for ip-usr header (mandated by GSTN)
        $ip = '';
        if (!empty($ctx['ip_usr'])) {
            $ip = $ctx['ip_usr'];
        } elseif (!empty($ctx['ip-usr'])) {
            $ip = $ctx['ip-usr'];
        } else {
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
        }

        $headers = [
            'Content-Type'  => 'application/json',
            'APIId'         => (string) ($ctx['api_id'] ?? $this->config->apiId),
            'APISecret'     => (string) ($ctx['api_secret'] ?? $this->config->apiSecret),
            'CustomerId'    => (string) ($ctx['customer_id'] ?? $this->config->customerId),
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

        // Merge extra_headers if present
        if (!empty($ctx['extra_headers']) && is_array($ctx['extra_headers'])) {
            foreach ($ctx['extra_headers'] as $k => $v) {
                $headers[trim((string) $k)] = trim((string) $v);
            }
        }

        return $headers;
    }
}
