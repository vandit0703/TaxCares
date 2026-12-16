<?php

namespace App\Services;

use Config\GstApi;
use Config\Services;
use Throwable;

class Gstr1ManagedFilingService
{
    private GstApi $config;

    public function __construct(?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
    }

    /**
     * =========================================================
     * STEP 3
     * PUT /gstr1/retsave
     *
     * WhiteBooks:
     * - email      => query parameter
     * - gstin      => required
     * - ret_period => required
     * - GSTR-1 JSON => request body
     * =========================================================
     */
    public function saveReturn(array $ctx, array $payload, string $returnType = 'GSTR1'): array
    {
        $returnType = strtoupper(trim($returnType));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return $this->failure(422, 'Unsupported GST return type.', 'INVALID_RETURN_TYPE');
        }

        $gstin = strtoupper(trim((string) (
            $ctx['gstin'] ?? ''
        )));

        $retPeriod = trim((string) (
            $ctx['ret_period']
            ?? $ctx['retperiod']
            ?? ''
        ));

        $email = trim((string) (
            $ctx['email'] ?? ''
        ));

        /*
        * Validate before calling WhiteBooks.
        */
        $missing = [];

        if ($gstin === '') {
            $missing[] = 'gstin';
        }

        if ($retPeriod === '') {
            $missing[] = 'ret_period';
        }

        if ($email === '') {
            $missing[] = 'email';
        }

        if (!empty($missing)) {
            return $this->failure(
                422,
                'Missing required GSTR-1 RETSAVE parameters: ' .
                implode(', ', $missing),
                'VALIDATION'
            );
        }

        /*
        * Make sure the header context is also complete.
        */
        $ctx['gstin'] = $gstin;
        $ctx['ret_period'] = $retPeriod;

        /*
        * WhiteBooks RETSAVE:
        *
        * email      -> query
        * gstin      -> header
        * ret_period -> header
        * remaining authentication values -> headers
        * GSTR-1 JSON -> body
        *
        * We also include gstin + ret_period in query because
        * WhiteBooks currently returns WB_ERR_9101 when these
        * mandatory values are not recognized by the gateway.
        */
        $query = [
            'email'      => $email,
            'gstin'      => $gstin,
            'ret_period' => $retPeriod,
        ];

        $endpoint = $this->config->endpointForReturnType(
            $this->config->baseUrl() . '/gstr1/retsave',
            $returnType
        );
        if ($endpoint === '') {
            return $this->failure(500, 'Configured WhiteBooks RETSAVE endpoint has no supported return path.', 'ENDPOINT_NOT_CONFIGURED');
        }
        $endpoint .= '?' . http_build_query($query);

        log_message(
            'debug',
            'WHITEBOOKS GSTR1 RETSAVE REQUEST: ' .
            json_encode([
                'gstin_present'      => $gstin !== '',
                'ret_period_present' => $retPeriod !== '',
                'email_present'      => $email !== '',
                'body_present'       => !empty($payload),
                'body_keys'          => array_keys($payload),
            ], JSON_UNESCAPED_SLASHES)
        );

        return $this->request(
            'PUT',
            $endpoint,
            $ctx,
            $payload
        );
    }

    /**
     * =========================================================
     * STEP 4 + STEP 6
     * GET /gstr/retstatus
     * =========================================================
     */
    public function checkStatus(
        array $ctx,
        string $refId
    ): array {

        $refId = trim($refId);

        if ($refId === '') {
            return $this->failure(
                422,
                'Reference ID is required for RETSTATUS.',
                'VALIDATION'
            );
        }

        $gstin = strtoupper(trim((string) (
            $ctx['gstin'] ?? ''
        )));

        $returnPeriod = trim((string) (
            $ctx['ret_period']
            ?? $ctx['returnperiod']
            ?? ''
        ));

        $email = trim((string) (
            $ctx['email'] ?? ''
        ));

        /*
        * Validate required query parameters
        */
        $missing = [];

        if ($gstin === '') {
            $missing[] = 'gstin';
        }

        if ($returnPeriod === '') {
            $missing[] = 'returnperiod';
        }

        if ($refId === '') {
            $missing[] = 'refid';
        }

        if ($email === '') {
            $missing[] = 'email';
        }

        if (!empty($missing)) {
            return $this->failure(
                422,
                'Missing mandatory RETSTATUS parameters: ' .
                implode(', ', $missing),
                'VALIDATION'
            );
        }

        /*
        * WhiteBooks official RETSTATUS API:
        *
        * GET /gstr/retstatus
        *
        * Query:
        *   gstin
        *   returnperiod
        *   refid
        *   email
        *
        * Headers:
        *   gst_username
        *   state_cd
        *   ip_address
        *   txn
        *   client_id
        *   client_secret
        */
        $query = [
            'gstin'       => $gstin,
            'returnperiod' => $returnPeriod,
            'refid'        => $refId,
            'email'        => $email,
        ];

        $endpoint =
            $this->config->baseUrl()
            . '/gstr/retstatus?'
            . http_build_query($query);

        log_message(
            'debug',
            'WHITEBOOKS GSTR1 RETSTATUS REQUEST: ' .
            json_encode([
                'gstin'        => $gstin,
                'returnperiod' => $returnPeriod,
                'refid'        => $refId,
                'email'        => $email,
            ], JSON_UNESCAPED_SLASHES)
        );

        /*
        * IMPORTANT:
        * Authentication fields are NOT query parameters.
        * They are supplied by $ctx -> request() -> headers.
        *
        * NO auth_token
        * NO sek
        */
        return $this->request(
            'GET',
            $endpoint,
            $ctx,
            []
        );
    }

    /**
     * =========================================================
     * STEP 5
     * GET /all/newproceedfile
     * =========================================================
     */
    public function proceedToFile(
        array $ctx,
        array $payload = []
    ): array {
        $returnType = strtoupper(trim((string) ($ctx['return_type'] ?? 'GSTR1')));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return $this->failure(422, 'Unsupported GST return type.', 'INVALID_RETURN_TYPE');
        }

        $query = [
            'gstin'     => (string) ($ctx['gstin'] ?? ''),
            'retperiod' => (string) ($ctx['ret_period'] ?? ''),
            'type'      => $returnType,
            'isNil'     => (string) ($ctx['isNil'] ?? 'N'),
            'email'     => (string) ($ctx['email'] ?? ''),
        ];

        $endpoint =
            $this->config->baseUrl()
            . '/all/newproceedfile?'
            . http_build_query($query);

        return $this->request(
            'GET',
            $endpoint,
            $ctx,
            []
        );
    }

    /**
     * =========================================================
     * STEP 7
     * GET /gstr1/retsum
     * =========================================================
     */
    public function fetchSummary(
        array $ctx,
        int $filingId = 0
    ): array {

        $query = [
            'gstin'     => (string) ($ctx['gstin'] ?? ''),
            'retperiod' => (string) ($ctx['ret_period'] ?? ''),
            'email'     => (string) ($ctx['email'] ?? ''),
        ];

        $returnType = strtoupper(trim((string) ($ctx['return_type'] ?? 'GSTR1')));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return $this->failure(422, 'Unsupported GST return type.', 'INVALID_RETURN_TYPE');
        }
        $endpoint = $this->config->endpointForReturnType(
            $this->config->baseUrl() . '/gstr1/retsum',
            $returnType
        );
        if ($endpoint === '') {
            return $this->failure(500, 'Configured WhiteBooks RETSUM endpoint has no supported return path.', 'ENDPOINT_NOT_CONFIGURED');
        }
        $endpoint .= '?' . http_build_query($query);

        return $this->request(
            'GET',
            $endpoint,
            $ctx,
            []
        );
    }

    /**
     * =========================================================
     * FINAL FILE
     *
     * This method is kept separate because RETEVCFILE
     * is the final filing operation.
     * =========================================================
     */
    public function fileReturn(
        array $ctx,
        array $payload = []
    ): array {
        $returnType = strtoupper(trim((string) ($ctx['return_type'] ?? 'GSTR1')));
        if (! in_array($returnType, ['GSTR1', 'GSTR1A'], true)) {
            return $this->failure(422, 'Unsupported GST return type.', 'INVALID_RETURN_TYPE');
        }

        $evcOtp = trim((string) (
            $payload['evc_otp'] ?? ''
        ));

        if ($evcOtp === '') {
            return $this->failure(
                422,
                'EVC OTP is required for final GSTR-1 filing.',
                'VALIDATION'
            );
        }

        $email = trim((string) (
            $ctx['email'] ?? ''
        ));

        $gstin = strtoupper(trim((string) (
            $ctx['gstin'] ?? ''
        )));

        /*
        * PAN is available from GSTIN:
        * positions 3-12 (0-based 2-11)
        */
        $pan = strtoupper(trim((string) (
            $ctx['pan'] ?? ''
        )));

        if ($pan === '' && strlen($gstin) === 15) {
            $pan = substr($gstin, 2, 10);
        }

        $missing = [];

        if ($email === '') {
            $missing[] = 'email';
        }

        if ($pan === '') {
            $missing[] = 'pan';
        }

        if ($gstin === '') {
            $missing[] = 'gstin';
        }

        if ($evcOtp === '') {
            $missing[] = 'evcotp';
        }

        if (!empty($missing)) {
            return $this->failure(
                422,
                'Missing final GSTR-1 filing parameters: ' .
                implode(', ', $missing),
                'VALIDATION'
            );
        }

        /*
        * WhiteBooks:
        *
        * POST /gstr1/retevcfile
        *
        * Query:
        *   email
        *   pan
        *   evcotp
        */
        $query = [
            'email'  => $email,
            'pan'    => $pan,
            'evcotp' => $evcOtp,
        ];

        $endpoint = $this->config->endpointForReturnType(
            $this->config->baseUrl() . '/gstr1/retevcfile',
            $returnType
        );
        if ($endpoint === '') {
            return $this->failure(500, 'Configured WhiteBooks final filing endpoint has no supported return path.', 'ENDPOINT_NOT_CONFIGURED');
        }
        $endpoint .= '?' . http_build_query($query);

        /*
        * Send the actual GSTR-1 JSON payload.
        */
        $jsonBody = $payload['gstr1_payload']
            ?? $payload['payload']
            ?? [];

        if (!is_array($jsonBody)) {
            $jsonBody = [];
        }

        log_message(
            'error',
            '[RETEVCFILE] ACTUALLY CALLING WHITEBOOKS - ' .
            json_encode([
                'email_present'       => $email !== '',
                'pan_present'         => $pan !== '',
                'evc_otp_present'     => $evcOtp !== '',
                'gstin_present'       => $gstin !== '',
                'ret_period_present'  => !empty($ctx['ret_period']),
                'gst_username_present'=> !empty($ctx['gst_username']),
                'state_cd_present'    => !empty($ctx['state_cd']),
                'ip_address_present'  => !empty($ctx['ip_address']),
                'txn_present'         => !empty($ctx['txn']),
                'body_present'        => !empty($jsonBody),
                'body_keys'           => array_keys($jsonBody),
            ], JSON_UNESCAPED_SLASHES)
        );

        return $this->request(
            'POST',
            $endpoint,
            $ctx,
            $jsonBody
        );
    }

    /**
     * =========================================================
     * COMMON WHITEBOOKS REQUEST
     * =========================================================
     */
    private function request(
        string $method,
        string $endpoint,
        array $ctx,
        array $jsonBody
    ): array {

        if (array_key_exists('auth_valid', $ctx) && $ctx['auth_valid'] !== true) {
            return $this->failure(
                401,
                (string) ($ctx['context_error'] ?? 'GST authentication is missing or expired. Re-authenticate this party.'),
                (string) ($ctx['context_error_code'] ?? 'GST_AUTH_REQUIRED')
            );
        }

        $headers = $this->buildHeaders($ctx);

        $options = [
            'headers' => $headers,
            'http_errors' => false,
            'verify' => $this->config->verifySSL,
            'timeout' => $this->config->timeout,
        ];

        if ($jsonBody !== []) {
            $options['json'] = $jsonBody;
        }

        try {

            $client = Services::curlrequest();

            $response = $client->request(
                strtoupper($method),
                $endpoint,
                $options
            );

            $statusCode = $response->getStatusCode();
            $raw = $response->getBody();

            $data = json_decode(
                $raw,
                true
            );

            if (!is_array($data)) {
                $data = [];
            }

            $statusCd = (string) (
                $data['status_cd']
                ?? ''
            );

            $ok =
                $statusCode >= 200
                && $statusCode < 300
                && (
                    $statusCd === ''
                    || $statusCd === '1'
                );

            if ($ok) {

                return [
                    'ok' => true,

                    /*
                     * Keep BOTH keys because your existing
                     * controller currently expects status.
                     */
                    'status' => $statusCode,
                    'status_code' => $statusCode,

                    'success' => true,

                    'data' => $data,

                    'raw' => $raw,

                    'error' => '',
                    'error_code' => '',
                ];
            }

            $errorMessage = $this->extractErrorMessage(
                $data,
                ''
            );

            // If WhiteBooks returned a non-JSON response,
            // show the actual raw response instead of a generic message.
            if ($errorMessage === '') {
                $errorMessage = trim($raw);
            }

            if ($errorMessage === '') {
                $errorMessage = 'WhiteBooks GSTR-1 request failed.';
            }

            $errorCode = (string) (
                $data['error']['errorCode']
                ?? $data['error']['error_cd']
                ?? $data['errorCode']
                ?? $data['error_cd']
                ?? ''
            );

            log_message(
                'error',
                'WHITEBOOKS GSTR1 API [{method}] {url} => HTTP {status}, status_cd={statusCd}, error_cd={errorCd}, error={error}',
                [
                    'method' => $method,
                    'url' => $endpoint,
                    'status' => $statusCode,
                    'statusCd' => $statusCd,
                    'errorCd' => $errorCode,
                    'error' => $errorMessage,
                ]
            );

            return [
                'ok' => false,

                'status' => $statusCode > 0
                    ? $statusCode
                    : 500,

                'status_code' => $statusCode,

                'success' => false,

                'data' => $data,

                'raw' => $raw,

                'error' => $errorMessage,

                'error_code' => $errorCode,
            ];

        } catch (Throwable $e) {

            log_message(
                'error',
                'WHITEBOOKS GSTR1 API [{method}] {url} transport failure: {message}',
                [
                    'method' => $method,
                    'url' => $endpoint,
                    'message' => $e->getMessage(),
                ]
            );

            return [
                'ok' => false,
                'status' => 500,
                'status_code' => 0,
                'success' => false,
                'data' => [],
                'raw' => '',
                'error' =>
                    'Unable to connect to WhiteBooks GSTR-1 API: '
                    . $e->getMessage(),
                'error_code' => 'NETWORK',
            ];
        }
    }

    /**
     * =========================================================
     * WHITEBOOKS HEADERS
     * =========================================================
     */
    private function buildHeaders(array $ctx): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept'       => 'application/json',

            'gst_username' => (string) (
                $ctx['gst_username']
                ?? $ctx['username']
                ?? ''
            ),

            'state_cd' => (string) (
                $ctx['state_cd'] ?? ''
            ),

            'ip_address' => (string) (
                $ctx['ip_address'] ?? ''
            ),

            'txn' => (string) (
                $ctx['txn'] ?? ''
            ),

            'client_id' => (string) (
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
    }

    /**
     * =========================================================
     * ERROR MESSAGE
     * =========================================================
     */
    private function extractErrorMessage(
        array $data,
        string $default
    ): string {
        $candidates = [
            $data['status_desc'] ?? null,

            // WhiteBooks error format
            $data['error']['errorMessage'] ?? null,
            $data['error']['error_message'] ?? null,
            $data['error']['message'] ?? null,
            $data['error']['desc'] ?? null,

            $data['message'] ?? null,
            $data['msg'] ?? null,
            $data['desc'] ?? null,
            $data['error_description'] ?? null,
        ];

        foreach ($candidates as $candidate) {
            $message = trim((string) $candidate);

            if ($message !== '') {
                return $message;
            }
        }

        return trim($default);
    }

    /**
     * =========================================================
     * STANDARD FAILURE
     * =========================================================
     */
    private function failure(
        int $status,
        string $message,
        string $errorCode
    ): array {

        return [
            'ok' => false,
            'status' => $status,
            'status_code' => $status,
            'success' => false,
            'data' => [],
            'raw' => '',
            'error' => $message,
            'error_code' => $errorCode,
        ];
    }
}