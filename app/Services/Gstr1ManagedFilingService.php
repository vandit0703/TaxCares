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

    public function saveReturn(array $ctx, array $payload): array
    {
        return $this->requestConfiguredEndpoint('PUT', $this->config->saveGstr1Endpoint, $ctx, $payload, 'Save GSTR-1 endpoint is not configured.');
    }

    public function proceedToFile(array $ctx, array $payload = []): array
    {
        return $this->requestConfiguredEndpoint('POST', $this->config->proceedToFileEndpoint, $ctx, $payload, 'Proceed To File endpoint is not configured.');
    }

    public function fileReturn(array $ctx, array $payload = []): array
    {
        $signId = trim((string) ($payload['sign_id'] ?? ''));
        $evcOtp = trim((string) ($payload['evc_otp'] ?? ''));

        if ($signId === '' || $evcOtp === '') {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'signId and evcOtp are required for final GSTR-1 filing.',
                'error_code' => 'VALIDATION',
            ];
        }

        $endpoint = str_replace(
            ['{SIGNID}', '{EVCOTP}'],
            [rawurlencode($signId), rawurlencode($evcOtp)],
            $this->config->fileGstr1Endpoint
        );

        return $this->requestConfiguredEndpoint('POST', $endpoint, $ctx, [], 'File GSTR-1 endpoint is not configured.');
    }

    private function requestConfiguredEndpoint(string $method, string $endpoint, array $ctx, array $payload, string $missingMessage): array
    {
        $endpoint = trim($endpoint);
        if ($endpoint === '') {
            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => $missingMessage,
                'error_code' => 'CONFIG',
            ];
        }

        return $this->request($method, $endpoint, $ctx, $payload);
    }

    private function request(string $method, string $endpoint, array $ctx, array $jsonBody): array
    {
        $url = preg_match('#^https?://#i', $endpoint)
            ? $endpoint
            : $this->config->baseUrl() . '/' . ltrim($endpoint, '/');

        $options = [
            'headers' => $this->buildHeaders($ctx),
            'http_errors' => false,
            'verify' => $this->config->verifySSL,
            'timeout' => $this->config->timeout,
        ];

        if ($jsonBody !== []) {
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
            $ok = ($statusCode >= 200 && $statusCode < 300) && ($statusCd === '' || $statusCd === '1');

            if ($ok) {
                return [
                    'ok' => true,
                    'status_code' => $statusCode,
                    'data' => $data,
                    'raw' => $raw,
                ];
            }

            $errorMessage = $this->extractErrorMessage($data, 'GSTCafe managed GSTR-1 request failed.');
            $errorCode = (string) ($data['error']['error_cd'] ?? '');

            log_message(
                'error',
                'GST managed GSTR-1 API [{method}] {url} => HTTP {status}, status_cd={statusCd}, error_cd={errorCd}, error={error}',
                [
                    'method'   => $method,
                    'url'      => $url,
                    'status'   => $statusCode,
                    'statusCd' => $statusCd,
                    'errorCd'  => $errorCode,
                    'error'    => $errorMessage,
                ]
            );

            return [
                'ok' => false,
                'status_code' => $statusCode,
                'data' => $data,
                'raw' => $raw,
                'error' => $errorMessage,
                'error_code' => $errorCode,
            ];
        } catch (Throwable $e) {
            log_message(
                'error',
                'GST managed GSTR-1 API [{method}] {url} transport failure: {message}',
                [
                    'method' => $method,
                    'url' => $url,
                    'message' => $e->getMessage(),
                ]
            );

            return [
                'ok' => false,
                'status_code' => 0,
                'data' => [],
                'raw' => '',
                'error' => 'Unable to connect to GSTCafe managed GSTR-1 API: ' . $e->getMessage(),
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
        ];

        if (! empty($ctx['auth_token'])) {
            $headers['auth-token'] = (string) $ctx['auth_token'];
        }

        if (! empty($ctx['sek'])) {
            $headers['sek'] = (string) $ctx['sek'];
        }

        if (isset($ctx['extra_headers']) && is_array($ctx['extra_headers'])) {
            foreach ($ctx['extra_headers'] as $key => $value) {
                $name = trim((string) $key);
                if ($name === '') {
                    continue;
                }

                $headers[$name] = (string) $value;
            }
        }

        return $headers;
    }
}