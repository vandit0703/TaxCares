<?php

namespace App\Services;

use Config\GstApi;

class GSTAuthenticationService
{
    protected GSTApiService $api;
    protected GstApi $config;

    public function __construct(?GSTApiService $api = null, ?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
        $this->api = $api ?? new GSTApiService($this->config);
    }

    public function requestOtp(array $ctx, int $filingId = 0): array
    {
        $payload = [
            'action'   => 'OTPREQUEST',
            'app_key'  => (string) ($ctx['app_key'] ?? $this->config->appKey),
            'username' => (string) ($ctx['username'] ?? ''),
        ];

        return $this->api->executeRequest('POST', $this->config->otpEndpoint, $ctx, $payload, 'REQUEST_OTP', $filingId);
    }

    public function requestAuthToken(array $ctx, string $otp, string $txn = '', int $filingId = 0): array
    {
        $payload = [
            'action'   => 'AUTHTOKEN',
            'app_key'  => (string) ($ctx['app_key'] ?? $this->config->appKey),
            'username' => (string) ($ctx['username'] ?? ''),
            'otp'      => trim($otp),
        ];

        if ($txn !== '') {
            $payload['txn'] = $txn;
        }

        return $this->api->executeRequest('POST', $this->config->authTokenEndpoint, $ctx, $payload, 'REQUEST_AUTH_TOKEN', $filingId);
    }

    public function requestEvcOtp(array $ctx, int $filingId = 0): array
    {
        $query = http_build_query([
            'gstin'     => (string) ($ctx['gstin'] ?? ''),
            'pan'       => (string) ($ctx['pan'] ?? ''),
            'form_type' => (string) ($ctx['form_type'] ?? 'R1'),
        ]);

        $endpoint = $this->config->evcOtpEndpoint . '?' . $query;

        return $this->api->executeRequest('GET', $endpoint, $ctx, null, 'REQUEST_EVC_OTP', $filingId);
    }
}
