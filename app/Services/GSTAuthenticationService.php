<?php

namespace App\Services;

use Config\GstApi;

/**
 * EVC (Electronic Verification Code) OTP for return filing ONLY.
 *
 * This class is NOT a WhiteBooks login flow. The OTP / auth-token login lives
 * in GstApiAuthService and must remain the single implementation. The
 * duplicate requestOtp() / requestAuthToken() that used to live here sent
 * taxpayer-API header names (clientid / client-secret / username / ip-usr)
 * against the authentication endpoints; mixing the two header sets within one
 * login is what produced AUTH4033 "Invalid Session". They have been removed.
 *
 * requestEvcOtp() is retained because ManagedDocument::requestEvcOtp() calls it
 * during GSTR filing, where the call legitimately rides on the taxpayer-API
 * transport (GSTApiService) and needs auth-token / sek headers.
 */
class GSTAuthenticationService
{
    protected GSTApiService $api;
    protected GstApi $config;

    public function __construct(?GSTApiService $api = null, ?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
        $this->api = $api ?? new GSTApiService($this->config);
    }

    public function requestEvcOtp(array $ctx, int $filingId = 0): array
    {
        $returnType = strtoupper(trim((string) ($ctx['return_type'] ?? 'GSTR1')));
        $formType = trim((string) ($ctx['form_type'] ?? ($returnType === 'GSTR1A' ? 'R1A' : 'R1')));
        $query = http_build_query([
            'email'     => (string) ($ctx['email'] ?? ''),
            'gstin'     => (string) ($ctx['gstin'] ?? ''),
            'pan'       => (string) ($ctx['pan'] ?? ''),
            'form_type' => $formType,
        ]);

        $endpoint = $this->config->evcOtpEndpoint . '?' . $query;

        return $this->api->executeRequest(
            'GET',
            $endpoint,
            $ctx,
            null,
            'REQUEST_EVC_OTP',
            $filingId
        );
    }
}