<?php

namespace App\Services;

use Config\GstApi;
use Config\Services;
use Throwable;

/**
 * The ONLY authentication surface for the WhiteBooks provider.
 *
 *   GET /authentication/otprequest?email=...
 *   GET /authentication/authtoken?email=...&otp=...
 *
 * Required headers on both (per WhiteBooks API documentation):
 *   gst_username, state_cd, ip_address, txn, client_id, client_secret
 *
 * `txn` is documented as REQUIRED on authtoken and must be the transaction id
 * returned by the *same* otprequest. `ip_address` is documented as REQUIRED and
 * must be byte-identical to the one used by that same otprequest.
 *
 * Do NOT add taxpayer-API headers here (clientid / client-secret / username /
 * gstin / ret_period / state-cd / ip-usr / auth-token / sek). Those belong to
 * GSTApiService and mixing the two sets is what produced AUTH4033.
 */
class GstApiAuthService
{
    private GstApi $config;

    /**
     * Cookies returned by the OTP request, replayed on the auth-token request.
     *
     * @var list<string>
     */
    private array $cookieHeaders = [];

    public function __construct(?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
    }

    /**
     * Store cookies received from OTP request.
     */
    public function setCookieHeaders(array $cookieHeaders): self
    {
        $this->cookieHeaders = array_values(
            array_filter(
                array_map(
                    fn ($header): string => $this->normalizeCookieHeader((string) $header),
                    $cookieHeaders
                ),
                fn (string $header): bool => $header !== ''
            )
        );

        return $this;
    }

    /**
     * Request OTP.
     *
     * Resolves the provider IP once and echoes it back in the result as
     * `ip_address` so the caller can persist it and replay the exact same
     * value on requestAuthToken(). The caller must not re-resolve it.
     */
    public function requestOtp(array $ctx): array
    {
        $email = trim((string) ($ctx['email'] ?? $this->config->email));
        $username = trim((string) ($ctx['username'] ?? $ctx['gst_username'] ?? ''));
        $stateCode = trim((string) ($ctx['state_cd'] ?? ''));
        $ipAddress = trim((string) ($ctx['ip_address'] ?? GstIpResolver::resolve()));

        if ($email === '' || $username === '' || $stateCode === '' || $ipAddress === '') {
            return $this->failure(
                422,
                'Required WhiteBooks authentication fields are missing.',
                'INVALID_REQUEST'
            );
        }

        $ctx = array_merge($ctx, [
            'email' => $email,
            'username' => $username,
            'gst_username' => $username,
            'state_cd' => $stateCode,
            'ip_address' => $ipAddress,
            'client_id' => (string) ($ctx['client_id'] ?? $this->config->clientId),
            'client_secret' => (string) ($ctx['client_secret'] ?? $this->config->clientSecret),
        ]);

        $endpoint = 'authentication/otprequest?' . http_build_query([
            'email' => $email,
        ]);

        $result = $this->request('GET', $endpoint, $ctx, null);

        if (! $result['ok']) {
            return $result;
        }

        $txn = $this->extractTxn($result['data'] ?? []);
        if ($txn === '') {
            $txn = $this->extractTxnFromHeaders($result['headers'] ?? []);
        }

        if ($txn === '') {
            return [
                'ok' => false,
                'status_code' => (int) ($result['status_code'] ?? 0),
                'data' => $result['data'] ?? [],
                'cookies' => $result['cookies'] ?? [],
                'headers' => $result['headers'] ?? [],
                'raw' => $result['raw'] ?? '',
                'error' => 'WhiteBooks OTP response did not contain a transaction.',
                'error_code' => 'TXN_MISSING',
            ];
        }

        $this->cookieHeaders = is_array($result['cookies'] ?? null)
            ? array_values(array_unique(array_filter(array_map('strval', $result['cookies']))) )
            : $this->cookieHeaders;

        return [
            'ok' => true,
            'status_code' => (int) ($result['status_code'] ?? 200),
            'data' => $result['data'] ?? [],
            'cookies' => $this->cookieHeaders,
            'headers' => $result['headers'] ?? [],
            'raw' => $result['raw'] ?? '',
            'error' => '',
            'error_code' => '',
            'txn' => $txn,
            'ip_address' => $ipAddress,
        ];
    }

    /**
     * Request EVC OTP.
     */
    public function requestEvcOtp(array $ctx, int $filingId = 0): array
    {
        if (array_key_exists('auth_valid', $ctx) && $ctx['auth_valid'] !== true) {
            return $this->failure(
                401,
                (string) ($ctx['context_error'] ?? 'GST authentication is missing or expired. Re-authenticate this party.'),
                (string) ($ctx['context_error_code'] ?? 'GST_AUTH_REQUIRED')
            );
        }

        $email = trim((string) (
            $ctx['email']
            ?? $this->config->email
            ?? ''
        ));

        $gstin = strtoupper(trim((string) (
            $ctx['gstin']
            ?? ''
        )));

        $pan = strtoupper(trim((string) (
            $ctx['pan']
            ?? ''
        )));

        $formType = trim((string) (
            $ctx['form_type']
            ?? 'R1'
        ));

        $username = trim((string) (
            $ctx['username']
            ?? $ctx['gst_username']
            ?? ''
        ));

        $stateCode = trim((string) (
            $ctx['state_cd']
            ?? ''
        ));

        $ipAddress = trim((string) (
            $ctx['ip_address']
            ?? ''
        ));

        $txn = trim((string) (
            $ctx['txn']
            ?? ''
        ));

        /*
        * Validate required fields.
        */
        $missingFields = [];

        if ($email === '') {
            $missingFields[] = 'email';
        }

        if ($gstin === '') {
            $missingFields[] = 'gstin';
        }

        if ($pan === '') {
            $missingFields[] = 'pan';
        }

        if ($formType === '') {
            $missingFields[] = 'form_type';
        }

        if ($username === '') {
            $missingFields[] = 'gst_username';
        }

        if ($stateCode === '') {
            $missingFields[] = 'state_cd';
        }

        if ($ipAddress === '') {
            $missingFields[] = 'ip_address';
        }

        if ($txn === '') {
            $missingFields[] = 'txn';
        }

        if (!empty($missingFields)) {
            return [
                'ok'          => false,
                'success'     => false,
                'status'      => 422,
                'status_code' => 422,
                'data'        => [
                    'missing_fields' => $missingFields,
                ],
                'raw'         => '',
                'headers'     => [],
                'cookies'     => [],
                'message'     => 'Missing EVC fields: ' . implode(', ', $missingFields),
                'error'       => 'INVALID_EVC_REQUEST',
                'error_code'  => 'INVALID_EVC_REQUEST',
            ];
        }

        /*
        * Build request context.
        *
        * IMPORTANT:
        * No auth_token.
        * No sek.
        */
        $ctx = array_merge($ctx, [
            'email'         => $email,
            'gstin'         => $gstin,
            'pan'           => $pan,
            'form_type'     => $formType,
            'username'      => $username,
            'gst_username'  => $username,
            'state_cd'      => $stateCode,
            'ip_address'    => $ipAddress,
            'txn'           => $txn,

            'client_id'     => (string) (
                $ctx['client_id']
                ?? $this->config->clientId
            ),

            'client_secret' => (string) (
                $ctx['client_secret']
                ?? $this->config->clientSecret
            ),
        ]);

        /*
        * WhiteBooks EVC endpoint.
        */
        $query = http_build_query([
            'email'     => $email,
            'gstin'     => $gstin,
            'pan'       => $pan,
            'form_type' => $formType,
        ]);

        $endpoint = 'authentication/otpforevc?' . $query;

        /*
        * Make request.
        */
        $result = $this->request(
            'GET',
            $endpoint,
            $ctx,
            null
        );

        /*
        * Normalize provider response.
        */
        $statusCode = (int) (
            $result['status_code']
            ?? $result['status']
            ?? 0
        );

        $data = is_array($result['data'] ?? null)
            ? $result['data']
            : [];

        $statusCd = (string) (
            $data['status_cd']
            ?? ''
        );

        /*
        * HTTP 200 + status_cd 1 = success.
        *
        * WhiteBooks can return HTTP 200 for EVC.
        */
        if (
            $statusCode >= 200 &&
            $statusCode < 300 &&
            (
                $statusCd === '1' ||
                $statusCd === ''
            )
        ) {
            return [
                'ok'          => true,
                'success'     => true,
                'status'      => $statusCode,
                'status_code' => $statusCode,
                'data'        => $data,
                'raw'         => $result['raw'] ?? '',
                'headers'     => $result['headers'] ?? [],
                'cookies'     => $result['cookies'] ?? [],
                'message'     => $data['status_desc']
                    ?? 'EVC OTP requested successfully.',
                'error'       => '',
                'error_code'  => '',
            ];
        }

        /*
        * Normalize failure response so ManagedDocument
        * always receives a success key.
        */
        return [
            'ok'          => false,
            'success'     => false,
            'status'      => $statusCode ?: 500,
            'status_code' => $statusCode ?: 500,
            'data'        => $data,
            'raw'         => $result['raw'] ?? '',
            'headers'     => $result['headers'] ?? [],
            'cookies'     => $result['cookies'] ?? [],
            'message'     => $result['message']
                ?? $data['status_desc']
                ?? 'EVC OTP request failed.',
            'error'       => $result['error'] ?? '',
            'error_code'  => $result['error_code']
                ?? $data['error']['error_cd']
                ?? '',
        ];
    }

    /**
     * Verify OTP and request auth token.
     *
     * @param array  $ctx MUST carry `ip_address` — the exact IP stored at OTP time.
     * @param string $txn MUST be the txn returned by that same OTP request.
     */
    public function requestAuthToken(
        array $ctx,
        string $otp,
        string $txn = ''
    ): array {
        $email = trim((string) ($ctx['email'] ?? $this->config->email));
        $username = trim((string) ($ctx['username'] ?? $ctx['gst_username'] ?? ''));
        $stateCode = trim((string) ($ctx['state_cd'] ?? ''));
        $resolvedTxn = trim((string) ($txn !== '' ? $txn : ($ctx['txn'] ?? '')));
        $ipAddress = trim((string) ($ctx['ip_address'] ?? ''));
        $otpValue = trim((string) $otp);

        if ($email === '' || $username === '' || $stateCode === '' || $ipAddress === '' || $resolvedTxn === '' || $otpValue === '') {
            return $this->failure(
                422,
                'WhiteBooks auth-token request is missing required fields.',
                'INVALID_REQUEST'
            );
        }

        $ctx = array_merge($ctx, [
            'email' => $email,
            'username' => $username,
            'gst_username' => $username,
            'state_cd' => $stateCode,
            'ip_address' => $ipAddress,
            'txn' => $resolvedTxn,
            'client_id' => (string) ($ctx['client_id'] ?? $this->config->clientId),
            'client_secret' => (string) ($ctx['client_secret'] ?? $this->config->clientSecret),
        ]);

        $endpoint = 'authentication/authtoken?' . http_build_query([
            'email' => $email,
            'otp' => $otpValue,
        ]);

        $result = $this->request('GET', $endpoint, $ctx, null);

        if (! $result['ok']) {
            $data = is_array($result['data'] ?? null) ? $result['data'] : [];
            $statusCd = (string) ($data['status_cd'] ?? '');
            $errorCode = trim((string) ($result['error_code'] ?? ''));
            $errorText = trim((string) ($result['error'] ?? ''));

            if ($statusCd === '0' || strtoupper($errorCode) === 'AUTH4033' || str_contains(strtolower($errorText), 'invalid')) {
                $errorCode = 'OTP_VERIFICATION_FAILED';
                $errorText = 'OTP verification failed. Please enter the correct OTP.';
            } elseif ($errorCode === '') {
                $errorCode = 'AUTH_RESPONSE_UNMAPPED';
                $errorText = 'Unable to verify OTP. Please try again.';
            }

            return [
                'ok' => false,
                'status_code' => (int) ($result['status_code'] ?? 0),
                'data' => $data,
                'cookies' => $result['cookies'] ?? [],
                'headers' => $result['headers'] ?? [],
                'raw' => $result['raw'] ?? '',
                'error' => $errorText,
                'error_code' => $errorCode,
            ];
        }

        $data = is_array($result['data'] ?? null) ? $result['data'] : [];

        $statusCd = (string) ($data['status_cd'] ?? '');

        $expiry = $data['expiry']
            ?? $data['expiration']
            ?? $data['expires_in']
            ?? $data['z']
            ?? ($data['data']['z'] ?? 0)
            ?? 0;

        if ($statusCd !== '1') {
            return [
                'ok' => false,
                'status_cd' => $statusCd,
                'message' => (string) ($data['status_desc'] ?? 'WhiteBooks did not confirm GST authentication.'),
                'error' => (string) ($data['status_desc'] ?? 'WhiteBooks did not confirm GST authentication.'),
                'error_code' => $statusCd === '0' ? 'OTP_VERIFICATION_FAILED' : 'AUTH_RESPONSE_UNMAPPED',
                'data' => $data,
            ];
        }

        return [
            'ok' => true,
            'status_cd' => $statusCd,
            'status_desc' => $data['status_desc'] ?? '',
            'auth_token' => (string) ($data['auth_token'] ?? $data['authToken'] ?? ''),
            'sek' => (string) ($data['sek'] ?? ''),
            'expiry' => $expiry,
            'data' => $data,
        ];
    }

    /**
     * Execute API request.
     */
    private function request(
        string $method,
        string $endpoint,
        array $ctx,
        ?array $jsonBody
    ): array {
        $url = $this->config->baseUrl() . '/' . ltrim($endpoint, '/');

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

        try {
            $client = Services::curlrequest();

            log_message('debug', 'GST AUTH REQUEST: ' . json_encode([
                'method' => strtoupper($method),
                'url' => $this->maskUrl($url),
                'gst_username' => $headers['gst_username'] ?? '',
                'state_cd' => $headers['state_cd'] ?? '',
                'ip_address' => $headers['ip_address'] ?? '',
                'has_txn' => !empty($headers['txn']),
                'txn_len' => strlen((string) ($headers['txn'] ?? '')),
                'has_client_id' => !empty($headers['client_id']),
                'has_client_secret' => !empty($headers['client_secret']),
                'has_cookie' => !empty($headers['Cookie']),
            ], JSON_UNESCAPED_SLASHES));

            $response = $client->request(
                strtoupper($method),
                $url,
                $options
            );

            $statusCode = $response->getStatusCode();
            $raw = (string) $response->getBody();

            $responseHeaders = $this->flattenResponseHeaders(
                $response->getHeaders()
            );

            log_message(
                'error',
                'WHITEBOOKS AUTHTOKEN HTTP RESPONSE: ' . json_encode([
                    'http_status' => $statusCode,
                    'raw_body' => $this->maskResponseBody($raw),
                    'headers' => $this->maskSensitiveHeaders($responseHeaders),
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            );

            $data = json_decode($raw, true);

            if (!is_array($data)) {
                $data = [];
            }

            log_message(
                'error',
                'WHITEBOOKS AUTHTOKEN PARSED JSON: ' . json_encode(
                    json_decode($this->maskResponseBody($raw), true),
                    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
                )
            );

            $responseCookies = $this->extractCookieHeaders(
                $response->getHeaders()
            );

            $statusCd = (string) ($data['status_cd'] ?? '');

            $hasError =
                isset($data['error']) ||
                isset($data['error_cd']) ||
                isset($data['error_code']);

            $ok =
                $statusCode >= 200 &&
                $statusCode < 300 &&
                $statusCd !== '0' &&
                !$hasError;

            if ($ok) {
                return [
                    'ok'          => true,
                    'status_code' => $statusCode,
                    'data'        => $data,
                    'cookies'     => $responseCookies,
                    'headers'     => $responseHeaders,
                    'raw'         => $raw,
                    'error'       => '',
                    'error_code'  => '',
                ];
            }

            $errorMessage = $this->extractErrorMessage(
                $data,
                'GST authentication request failed.'
            );

            $errorCode = (string) (
                $data['error']['error_cd']
                ?? $data['error_code']
                ?? ''
            );

            log_message(
                'error',
                sprintf(
                    "GST AUTH API FAILURE [%s] %s => HTTP %d\n" .
                    "status_cd=%s\n" .
                    "error_cd=%s\n" .
                    "error=%s\n" .
                    "Request Headers=%s\n" .
                    "Response Body=%s",
                    $method,
                    $this->maskUrl($url),
                    $statusCode,
                    $statusCd,
                    $errorCode,
                    $errorMessage,
                    json_encode(
                        $this->maskSensitiveHeaders($headers),
                        JSON_UNESCAPED_SLASHES
                    ),
                    $this->maskResponseBody($raw)
                )
            );

            return [
                'ok'          => false,
                'status_code' => $statusCode,
                'data'        => $data,
                'cookies'     => $responseCookies,
                'headers'     => $responseHeaders,
                'raw'         => $raw,
                'error'       => $errorMessage,
                'error_code'  => $errorCode,
            ];
        } catch (Throwable $e) {
            log_message(
                'error',
                'GST AUTH API TRANSPORT FAILURE: ' . $this->maskUrl($e->getMessage())
            );

            return [
                'ok'          => false,
                'status_code' => 0,
                'data'        => [],
                'cookies'     => [],
                'headers'     => [],
                'raw'         => '',
                'error'       => 'Unable to connect to the GST API: ' . $e->getMessage(),
                'error_code'  => 'NETWORK',
            ];
        }
    }

    /**
     * Build the WhiteBooks authentication headers.
     *
     * These are the authentication-family headers only. The IP is taken
     * verbatim from $ctx (set by requestOtp / requestAuthToken) and is never
     * re-resolved here, so the OTP request and the auth-token request always
     * present the identical value.
     */
    private function buildHeaders(array $ctx): array
    {
        $headers = [
            'gst_username'  => (string) ($ctx['username'] ?? $ctx['gst_username'] ?? ''),
            'state_cd'      => (string) ($ctx['state_cd'] ?? ''),
            'ip_address'    => (string) ($ctx['ip_address'] ?? ''),
            'client_id'     => (string) (
                $ctx['client_id'] ?? $this->config->clientId
            ),
            'client_secret' => (string) (
                $ctx['client_secret'] ?? $this->config->clientSecret
            ),
        ];

        if ($this->cookieHeaders !== []) {
            $headers['Cookie'] = implode('; ', $this->cookieHeaders);
        }

        $txn = trim((string) ($ctx['txn'] ?? ''));

        if ($txn !== '') {
            $headers['txn'] = $txn;
        }

        return $headers;
    }

    /**
     * Uniform failure envelope, matching the shape returned by request().
     */
    private function failure(int $statusCode, string $message, string $errorCode): array
    {
        return [
            'ok'          => false,
            'status_code' => $statusCode,
            'data'        => [],
            'cookies'     => [],
            'headers'     => [],
            'raw'         => '',
            'error'       => $message,
            'error_code'  => $errorCode,
        ];
    }

    /**
     * Pull the OTP transaction id out of a WhiteBooks otprequest response.
     *
     * The provider has been observed to return it at the top level, nested
     * under `data`, and echoed inside `header`, so all shapes are searched
     * case-insensitively rather than assuming one.
     */
    private function extractTxn(array $data): string
    {
        foreach ($data as $key => $value) {
            if (is_string($key) && strtolower($key) === 'txn' && is_scalar($value)) {
                $txn = trim((string) $value);

                if ($txn !== '') {
                    return $txn;
                }
            }

            if (is_array($value)) {
                $txn = $this->extractTxn($value);

                if ($txn !== '') {
                    return $txn;
                }
            }
        }

        return '';
    }

    /**
     * Pull the OTP transaction id out of the response headers.
     *
     * Fallback only — extractTxn() on the response body is the primary source.
     * The value itself is never logged.
     *
     * @param array<string,string> $headers Flattened, lower-cased header map.
     */
    private function extractTxnFromHeaders(array $headers): string
    {
        foreach ($headers as $name => $value) {
            if (strtolower((string) $name) !== 'txn') {
                continue;
            }

            $txn = trim((string) $value);

            if ($txn !== '') {
                return $txn;
            }
        }

        return '';
    }

    /**
     * Flatten the response headers into a lower-cased name => value map.
     *
     * Multi-value headers are joined with ', '. Set-Cookie is handled
     * separately by extractCookieHeaders() and is excluded here so cookie
     * material never leaks into the generic header map.
     *
     * @param array<string,mixed> $headers
     * @return array<string,string>
     */
    private function flattenResponseHeaders(array $headers): array
    {
        $flattened = [];

        foreach ($headers as $name => $header) {
            $key = strtolower(trim((string) $name));

            if ($key === '' || $key === 'set-cookie') {
                continue;
            }

            if (is_object($header) && method_exists($header, 'getValueLine')) {
                $flattened[$key] = trim((string) $header->getValueLine());

                continue;
            }

            $values = is_array($header) ? $header : [$header];

            $parts = [];

            foreach ($values as $value) {
                if (is_object($value) && method_exists($value, 'getValueLine')) {
                    $value = $value->getValueLine();
                }

                if (! is_scalar($value)) {
                    continue;
                }

                $value = trim((string) $value);

                if ($value !== '') {
                    $parts[] = $value;
                }
            }

            $flattened[$key] = implode(', ', $parts);
        }

        return $flattened;
    }

    /**
     * Extract Set-Cookie headers.
     *
     * @param array<string,mixed> $headers
     * @return list<string>
     */
    private function extractCookieHeaders(array $headers): array
    {
        $cookieHeaders = [];

        foreach ($headers as $name => $header) {
            if (strtolower((string) $name) !== 'set-cookie') {
                continue;
            }

            $values = is_array($header)
                ? $header
                : [$header];

            foreach ($values as $value) {
                $value = trim((string) $value);

                if ($value !== '') {
                    $cookieHeaders[] =
                        $this->normalizeCookieHeader($value);
                }
            }
        }

        return array_values(
            array_unique(
                array_filter($cookieHeaders)
            )
        );
    }

    /**
     * Convert:
     *
     * SESSION=abc; Path=/; Secure
     *
     * into:
     *
     * SESSION=abc
     */
    private function normalizeCookieHeader(string $header): string
    {
        $parts = explode(';', $header, 2);

        return trim($parts[0]);
    }

    /**
     * Never log secrets.
     */
    private function maskSensitiveHeaders(array $headers): array
    {
        foreach ([
            'client_id',
            'client_secret',
            'txn',
            'Cookie',
            'cookie',
            'authorization',
            'auth_token',
            'authtoken',
            'sek',
            'set-cookie',
        ] as $key) {
            if (isset($headers[$key]) && (string) $headers[$key] !== '') {
                $headers[$key] = '***MASKED***';
            }
        }

        return $headers;
    }

    /**
     * Strip the OTP out of a logged URL. Everything else in the query string
     * (email) is retained because it is needed to correlate failures.
     */
    private function maskUrl(string $url): string
    {
        return (string) preg_replace(
            '/([?&]otp=)[^&]*/i',
            '$1***MASKED***',
            $url
        );
    }

    /**
     * WhiteBooks echoes the request headers back inside the response body, and
     * a successful auth-token response carries auth_token / sek. None of that
     * may reach the log file.
     */
    private function maskResponseBody(string $raw): string
    {
        if ($raw === '') {
            return $raw;
        }

        $patterns = [
            'client_secret',
            'client_id',
            'auth_token',
            'authToken',
            'sek',
            'txn',
            'otp',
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

    /**
     * Extract readable API error.
     */
    private function extractErrorMessage(
        array $data,
        string $default
    ): string {
        $candidates = [
            $data['error']['message'] ?? null,
            $data['error']['error_message'] ?? null,
            $data['status_desc'] ?? null,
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
}