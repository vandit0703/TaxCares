<?php

namespace App\Services;

use Config\GstApi;
use Config\Services;
use Throwable;

class GstApiAuthService
{
    private GstApi $config;

    /**
     * @var list<string>
     */
    private array $cookieHeaders = [];

    public function __construct(?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
    }

    public function setCookieHeaders(array $cookieHeaders): self
    {
        $this->cookieHeaders = array_values(array_filter(array_map(
            static fn ($header): string => trim((string) $header),
            $cookieHeaders
        ), static fn (string $header): bool => $header !== ''));

        return $this;
    }

    public function requestOtp(array $ctx): array
    {
        $payload = [
            'action'  => 'OTPREQUEST',
            'app_key' => (string) ($ctx['app_key'] ?? ''),
            'username' => (string) ($ctx['username'] ?? ''),
        ];

        return $this->request('POST', $this->config->otpEndpoint, $ctx, $payload);
    }

    public function requestEvcOtp(array $ctx): array
    {
        $query = http_build_query([
            'gstin'     => (string) ($ctx['gstin'] ?? ''),
            'pan'       => (string) ($ctx['pan'] ?? ''),
            'form_type' => (string) ($ctx['form_type'] ?? 'R1'),
        ]);

        $endpoint = $this->config->evcOtpEndpoint . '?' . $query;

        return $this->request('GET', $endpoint, $ctx, null);
    }

    public function requestAuthToken(array $ctx, string $otp, string $txn = ''): array
    {
        $payload = [
            'action'   => 'AUTHTOKEN',
            'app_key'  => (string) ($ctx['app_key'] ?? ''),
            'username' => (string) ($ctx['username'] ?? ''),
            'otp'      => trim($otp),
        ];

        if ($txn !== '') {
            $payload['txn'] = $txn;
        }

        return $this->request('POST', $this->config->authTokenEndpoint, $ctx, $payload);
    }

    private function request(string $method, string $endpoint, array $ctx, ?array $jsonBody): array
    {
        $url = $this->config->baseUrl() . '/' . ltrim($endpoint, '/');

        $options = [
            'headers' => $this->buildHeaders($ctx),
            'http_errors' => false,
            'verify' => $this->config->verifySSL,
            'timeout' => $this->config->timeout,
        ];

        if ($jsonBody !== null) {
            $options['json'] = $jsonBody;
        }

        try {
            $client = Services::curlrequest();
            $response = $client->request($method, $url, $options);
            $statusCode = $response->getStatusCode();
            $raw = $response->getBody();

            $data = json_decode($raw, true);
            if (! is_array($data)) {
                $data = [];
            }

            $statusCd = (string) ($data['status_cd'] ?? '');
            $ok = ($statusCode >= 200 && $statusCode < 300) && $statusCd === '1';

            if ($ok) {
                return [
                    'ok' => true,
                    'status_code' => $statusCode,
                    'data' => $data,
                    'cookies' => $this->extractCookieHeaders($response->headers()),
                    'raw' => $raw,
                ];
            }

            $errorMessage = $this->extractErrorMessage($data, 'GSTCafe API request failed.');
            $errorCode = (string) ($data['error']['error_cd'] ?? '');

            $headers = $this->buildHeaders($ctx);
            $errorLogMessage = sprintf(
                "GST API FAILURE [%s] %s => HTTP %d (status_cd=%s, error_cd=%s, error=%s)\n" .
                "Request Headers: %s\n" .
                "Request Payload: %s\n" .
                "Response Headers: %s\n" .
                "Response Body: %s",
                $method, $url, $statusCode, $statusCd, $errorCode, $errorMessage,
                json_encode($headers, JSON_UNESCAPED_SLASHES),
                $jsonBody !== null ? json_encode($jsonBody, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '',
                json_encode($response->headers(), JSON_UNESCAPED_SLASHES),
                $raw
            );
            log_message('error', $errorLogMessage);

            return [
                'ok' => false,
                'status_code' => $statusCode,
                'data' => $data,
                'cookies' => $this->extractCookieHeaders($response->headers()),
                'raw' => $raw,
                'error' => $errorMessage,
                'error_code' => $errorCode,
            ];
        } catch (Throwable $e) {
            $headers = $this->buildHeaders($ctx);
            $errorLogMessage = sprintf(
                "GST API TRANSPORT FAILURE [%s] %s => %s\n" .
                "Request Headers: %s\n" .
                "Request Payload: %s",
                $method, $url, $e->getMessage(),
                json_encode($headers, JSON_UNESCAPED_SLASHES),
                $jsonBody !== null ? json_encode($jsonBody, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : ''
            );
            log_message('error', $errorLogMessage);

            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'Unable to connect to GSTCafe API: ' . $e->getMessage(),
                'error_code' => 'NETWORK',
            ];
        }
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

    private function buildHeaders(array $ctx): array
    {
        // Resolve client IP for ip-usr header (mandated by GSTN)
        $ip = '';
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

        $headers = [
            'Content-Type' => 'application/json',
            'APIId' => (string) ($ctx['api_id'] ?? ''),
            'APISecret' => (string) ($ctx['api_secret'] ?? ''),
            'CustomerId' => (string) ($ctx['customer_id'] ?? ''),
            'clientid' => (string) ($ctx['client_id'] ?? ''),
            'client-secret' => (string) ($ctx['client_secret'] ?? ''),
            'username' => (string) ($ctx['username'] ?? ''),
            'gstin' => (string) ($ctx['gstin'] ?? ''),
            'ret_period' => (string) ($ctx['ret_period'] ?? ''),
            'state-cd' => (string) ($ctx['state_cd'] ?? ''),
            'ip-usr' => $ip,
        ];

        if (! empty($ctx['auth_token'])) {
            $headers['auth-token'] = (string) $ctx['auth_token'];
        }

        if (! empty($ctx['sek'])) {
            $headers['sek'] = (string) $ctx['sek'];
        }

        if ($this->cookieHeaders !== []) {
            $headers['Cookie'] = implode('; ', array_map([$this, 'normalizeCookieHeader'], $this->cookieHeaders));
        }

        return $headers;
    }

    /**
     * @param array<string, object> $headers
     * @return list<string>
     */
    private function extractCookieHeaders(array $headers): array
    {
        $cookieHeaders = [];

        foreach ($headers as $name => $header) {
            if (strtolower((string) $name) !== 'set-cookie') {
                continue;
            }

            $values = $header->getValue();
            $values = is_array($values) ? $values : [$values];

            foreach ($values as $value) {
                $value = trim((string) $value);
                if ($value !== '') {
                    $cookieHeaders[] = $value;
                }
            }
        }

        return $cookieHeaders;
    }

    private function normalizeCookieHeader(string $header): string
    {
        $parts = explode(';', $header, 2);

        return trim($parts[0]);
    }
}
