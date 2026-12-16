<?php

namespace App\Services;

use Config\GstApi;
use Config\Services;
use Throwable;

class GSTFileService
{
    protected GstApi $config;

    public function __construct(?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
    }

    /**
     * File GSTR-1 using EVC OTP.
     *
     * This method implements the official WhiteBooks /gstr1/retevcfile endpoint.
     *
     * Official endpoint: POST /gstr1/retevcfile
     *
     * Query parameters (required):
     * - email
     * - pan
     * - evcotp
     *
     * Request headers (required):
     * - gstin
     * - ret_period
     * - gst_username
     * - state_cd
     * - ip_address
     * - txn
     * - client_id
     * - client_secret
     */
    public function fileReturn(array $ctx, string $signId, string $evcOtp, int $filingId = 0, array $payload = []): array
    {
        if (array_key_exists('auth_valid', $ctx) && $ctx['auth_valid'] !== true) {
            return $this->failure(
                401,
                (string) ($ctx['context_error'] ?? 'GST authentication is missing or expired. Re-authenticate this party.'),
                (string) ($ctx['context_error_code'] ?? 'GST_AUTH_REQUIRED')
            );
        }

        /*
         * Extract email from context.
         */
        $email = trim((string) ($ctx['email'] ?? ''));

        if ($email === '') {
            return $this->failure(
                422,
                'Email is required for final GSTR-1 EVC filing.',
                'INVALID_REQUEST'
            );
        }

        /*
         * Extract PAN from context or derive from GSTIN.
         */
        $pan = trim((string) ($ctx['pan'] ?? ''));

        if ($pan === '') {
            $gstin = strtoupper(trim((string) ($ctx['gstin'] ?? '')));
            if (preg_match('/^[0-9]{2}([A-Z]{5}[0-9]{4}[A-Z])[1-9A-Z]Z[0-9A-Z]$/', $gstin, $matches)) {
                $pan = $matches[1];
            }
        }

        if ($pan === '') {
            return $this->failure(
                422,
                'Unable to derive PAN for final EVC filing.',
                'INVALID_GSTIN'
            );
        }

        /*
         * Extract OTP.
         */
        $evcotp = trim((string) $evcOtp);

        if ($evcotp === '') {
            return $this->failure(
                422,
                'EVC OTP is required for final GSTR-1 filing.',
                'INVALID_OTP'
            );
        }

        /*
         * Final EVC filing must continue the authenticated WhiteBooks filing
         * flow. Validate presence only; do not log values or create replacements.
         */
        $requiredContext = [
            'gstin'         => 'GSTIN',
            'ret_period'    => 'Return period',
            'gst_username'  => 'GST username',
            'state_cd'      => 'State code',
            'ip_address'    => 'IP address',
            'txn'           => 'Transaction ID',
            'client_id'     => 'Client ID',
            'client_secret' => 'Client secret',
        ];
        $missing = [];

        foreach ($requiredContext as $key => $label) {
            $value = $key === 'gst_username'
                ? ($ctx['gst_username'] ?? $ctx['username'] ?? '')
                : ($ctx[$key] ?? '');

            if (trim((string) $value) === '') {
                $missing[] = $label;
            }
        }

        if ($missing !== []) {
            return $this->failure(
                422,
                'Required WhiteBooks final-filing fields are missing: ' . implode(', ', $missing),
                'INVALID_REQUEST'
            );
        }

        /*
         * Build query string for /gstr1/retevcfile.
         *
         * Official spec requires: email, pan, evcotp
         */
        $query = http_build_query([
            'email'  => $email,
            'pan'    => $pan,
            'evcotp' => $evcotp,
        ]);

        $returnType = strtoupper(trim((string) ($ctx['return_type'] ?? 'GSTR1')));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return $this->failure(422, 'Unsupported GST return type.', 'INVALID_RETURN_TYPE');
        }
        $url = $this->config->endpointForReturnType(
            $this->config->baseUrl() . '/gstr1/retevcfile',
            $returnType
        );
        if ($url === '') {
            return $this->failure(500, 'Configured WhiteBooks final filing endpoint has no matching return path.', 'ENDPOINT_NOT_CONFIGURED');
        }
        $url .= '?' . $query;

        $jsonBody = $payload['gstr1_payload'] ?? $payload['payload'] ?? $payload;

        if (!is_array($jsonBody) || $jsonBody === []) {
            return $this->failure(
                422,
                'GSTR-1 JSON payload is required for final EVC filing.',
                'INVALID_PAYLOAD'
            );
        }

        $encodedBody = json_encode(
            $jsonBody,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );

        if ($encodedBody === false || json_last_error() !== JSON_ERROR_NONE) {
            return $this->failure(
                422,
                'GSTR-1 JSON payload could not be encoded for final EVC filing.',
                'INVALID_PAYLOAD'
            );
        }

        $decodedBody = json_decode($encodedBody, true);
        $bodyIsJsonObject = is_array($decodedBody) && $decodedBody !== [];

        if (!$bodyIsJsonObject) {
            return $this->failure(
                422,
                'GSTR-1 final EVC payload must be a non-empty JSON object.',
                'INVALID_PAYLOAD'
            );
        }

        /*
         * Build headers specific to /gstr1/retevcfile.
         *
         * DO NOT use the old managed API format.
         * Official spec requires: gstin, ret_period, gst_username, state_cd,
         * ip_address, txn, client_id, client_secret
         */
        $headers = [
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
            'gstin'         => (string) ($ctx['gstin'] ?? ''),
            'ret_period'    => (string) ($ctx['ret_period'] ?? ''),
            'gst_username'  => (string) (
                $ctx['gst_username']
                ?? $ctx['username']
                ?? ''
            ),
            'state_cd'      => (string) ($ctx['state_cd'] ?? ''),
            'ip_address'    => (string) ($ctx['ip_address'] ?? ''),
            'txn'           => (string) ($ctx['txn'] ?? ''),
            'client_id'     => (string) (
                $ctx['client_id']
                ?? $this->config->clientId
                ?? ''
            ),
            'client_secret' => (string) (
                $ctx['client_secret']
                ?? $this->config->clientSecret
                ?? ''
            ),
        ];

        log_message(
            'error',
            '[GST EVC DEBUG] FINAL EVC BODY DEBUG: ' . json_encode([
                'endpoint' => parse_url($url, PHP_URL_PATH),
                'method' => 'POST',
                'body_type' => get_debug_type($jsonBody),
                'body_is_json' => $bodyIsJsonObject ? 'YES' : 'NO',
                'body_keys' => array_keys($jsonBody),
                'body_length' => strlen($encodedBody),
            ], JSON_UNESCAPED_SLASHES)
        );

        log_message(
            'error',
            '[GST EVC DEBUG] FINAL EVC REQUEST: ' . json_encode([
                'filing_id' => $filingId,
                'endpoint' => parse_url($url, PHP_URL_PATH),
                'url' => $this->maskUrl($url),
                'http_method' => 'POST',
                'query_parameter_names' => ['email', 'pan', 'evcotp'],
                'query_values' => [
                    'email' => 'MASKED',
                    'pan' => 'MASKED',
                    'evcotp' => 'REDACTED',
                ],
                'header_names' => array_keys($headers),
                'header_presence' => [
                    'gstin' => !empty($headers['gstin']),
                    'ret_period' => !empty($headers['ret_period']),
                    'gst_username' => !empty($headers['gst_username']),
                    'state_cd' => !empty($headers['state_cd']),
                    'ip_address' => !empty($headers['ip_address']),
                    'txn' => !empty($headers['txn']),
                    'client_id' => !empty($headers['client_id']),
                    'client_secret' => !empty($headers['client_secret']),
                ],
                'body_present' => $jsonBody !== [] ? 'YES' : 'NO',
                'body_size' => strlen($encodedBody),
                'body_keys' => array_keys($jsonBody),
            ], JSON_UNESCAPED_SLASHES)
        );

        /*
         * Make HTTP request.
         */
        try {
            $client = Services::curlrequest();

            $options = [
                'headers'     => $headers,
                'body'        => $encodedBody,
                'http_errors' => false,
                'verify'      => $this->config->verifySSL,
                'timeout'     => $this->config->timeout,
            ];

            $response = $client->request('POST', $url, $options);
            log_message(
                'error',
                '[RETEVCFILE] ACTUALLY CALLING WHITEBOOKS - ' . json_encode([
                    'filing_id'       => $filingId,
                    'sign_id_present' => $signId !== '',
                    'otp_present'     => $evcotp !== '',
                    'email_present'   => $email !== '',
                    'pan_present'     => $pan !== '',
                    'gstin_present'   => !empty($ctx['gstin']),
                    'ret_period'      => !empty($ctx['ret_period']),
                    'gst_username'    => !empty($ctx['gst_username'] ?? $ctx['username'] ?? ''),
                    'state_cd'        => !empty($ctx['state_cd']),
                    'ip_address'      => !empty($ctx['ip_address']),
                    'txn_present'     => !empty($ctx['txn']),
                ])
            );
            $statusCode = $response->getStatusCode();
            $raw = (string) $response->getBody();

            $data = json_decode($raw, true);
            if (!is_array($data)) {
                $data = [];
            }

            $statusCd = (string) ($data['status_cd'] ?? '');
            $statusDesc = (string) ($data['status_desc'] ?? '');
            $hasError = isset($data['error']) || isset($data['error_cd']) || isset($data['error_code']);
            $responseErrorCode = (string) (
                $data['error']['error_cd']
                ?? $data['error_code']
                ?? $data['error_cd']
                ?? ''
            );
            $responseMessage = $this->extractErrorMessage($data, '');

            log_message(
                'debug',
                '[GST EVC DEBUG] FINAL WHITEBOOKS RESPONSE ' . json_encode([
                    'filing_id' => $filingId,
                    'http_status' => $statusCode,
                    'status_cd' => $statusCd,
                    'status_desc' => $statusDesc,
                    'error_code' => $responseErrorCode,
                    'message' => $responseMessage,
                    'response_keys' => array_keys($data),
                    'response_structure' => $this->sanitizeResponseStructure($data),
                ], JSON_UNESCAPED_SLASHES)
            );

            /*
             * Success: HTTP 2xx and no error indicators.
             */
            $ok = ($statusCode >= 200 && $statusCode < 300) && !$hasError;

            if ($ok) {
                $arn = $data['arn'] ?? $data['ack_num'] ?? $data['ack_no'] ?? '';

                return [
                    'success'      => true,
                    'status'       => $statusCode,
                    'message'      => $data['status_desc'] ?? 'GSTR-1 filed successfully.',
                    'data'         => $data,
                    'reference_id' => $arn,
                    'arn'          => $arn,
                ];
            }

            /*
             * Failure.
             */
            $errorCode = (string) (
                $data['error']['error_cd']
                ?? $data['error_code']
                ?? 'FILE_FAILED'
            );

            $errorMessage = $this->extractErrorMessage(
                $data,
                'Final GSTR-1 EVC filing failed.'
            );

            log_message(
                'error',
                sprintf(
                    "WhiteBooks RETEVCFILE FAILURE [%s] HTTP %d\n" .
                    "Error Code: %s\n" .
                    "Error Message: %s\n" .
                    "Response Body: %s",
                    $this->maskUrl($url),
                    $statusCode,
                    $errorCode,
                    $errorMessage,
                    $this->maskResponseBody($raw)
                )
            );

            return [
                'success'    => false,
                'status'     => $statusCode ?: 500,
                'message'    => $errorMessage,
                'data'       => $data,
                'error_code' => $errorCode,
            ];
        } catch (Throwable $e) {
            log_message(
                'error',
                'WhiteBooks RETEVCFILE TRANSPORT FAILURE: ' . $e->getMessage()
            );

            return $this->failure(
                502,
                'Unable to connect to WhiteBooks: ' . $e->getMessage(),
                'NETWORK'
            );
        }
    }

    /**
     * Uniform failure envelope.
     */
    private function failure(int $statusCode, string $message, string $errorCode): array
    {
        return [
            'success'    => false,
            'status'     => $statusCode,
            'message'    => $message,
            'data'       => [],
            'error_code' => $errorCode,
        ];
    }

    /**
     * Extract error message from response data.
     */
    private function extractErrorMessage(array $data, string $default): string
    {
        $candidates = [
            $data['status_desc'] ?? null,
            $data['error']['message'] ?? null,
            $data['error']['error_message'] ?? null,
            $data['message'] ?? null,
            $data['error_message'] ?? null,
        ];

        foreach ($candidates as $candidate) {
            if ($candidate !== null && is_string($candidate) && trim($candidate) !== '') {
                return trim($candidate);
            }
        }

        return $default;
    }

    /**
     * Strip query values from URL for logging.
     */
    private function maskUrl(string $url): string
    {
        return (string) preg_replace(
            '/\?.*$/i',
            '?***MASKED***',
            $url
        );
    }

    /**
     * Mask sensitive values in response body.
     */
    private function maskResponseBody(string $raw): string
    {
        if ($raw === '') {
            return $raw;
        }

        $patterns = [
            'auth_token',
            'authToken',
            'sek',
            'txn',
            'otp',
            'client_secret',
        ];

        foreach ($patterns as $key) {
            $raw = (string) preg_replace(
                '/("' . preg_quote($key, '/') . '"\s*:\s*")[^"]*(")/i',
                '$1***MASKED***$2',
                $raw
            );
        }

        return $raw;
    }

    private function sanitizeResponseStructure(array $data): array
    {
        $structure = [];

        foreach ($data as $key => $value) {
            $lowerKey = strtolower((string) $key);

            if (is_array($value)) {
                $structure[$key] = $this->sanitizeResponseStructure($value);
            } elseif (in_array($lowerKey, ['gstin', 'gst_username', 'username', 'email', 'pan', 'ip_address', 'state_cd', 'client_id', 'client_secret', 'txn', 'auth_token', 'sek', 'otp', 'evcotp'], true)) {
                $structure[$key] = '[REDACTED]';
            } elseif (in_array($lowerKey, ['chksum', 'checksum', 'signid', 'reference_id', 'ref_id', 'arn', 'ack_num', 'ack_no'], true)) {
                $structure[$key] = $value !== null && $value !== '' ? '[PRESENT]' : '[MISSING]';
            } else {
                $structure[$key] = $value;
            }
        }

        return $structure;
    }
}
