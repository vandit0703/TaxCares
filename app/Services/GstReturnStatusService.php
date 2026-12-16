<?php

namespace App\Services;

use Config\GstApi;
use Config\Services;
use Throwable;

class GstReturnStatusService
{
    private GstApi $config;

    public function __construct(?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
    }

    public function classifyForCalendar(?array $providerResult): array
    {
        if (is_array($providerResult) && ($providerResult['ok'] ?? false) === true) {
            $calendarStatus = match ($providerResult['status'] ?? null) {
                'Filed' => 'Filed',
                'Not Filed', 'To Be Filed' => 'Not Filed',
                'Pending' => 'Pending',
                'Processing' => 'Processing',
                'Rejected' => 'Rejected',
                'Failed' => 'Failed',
                default => null,
            };

            if ($calendarStatus !== null) {
                return [
                    'calendar_status' => $calendarStatus,
                    'verification' => 'provider_status',
                    'provider_status' => (string) $providerResult['status'],
                    'arn' => (string) ($providerResult['arn'] ?? ''),
                    'filed_at' => (string) ($providerResult['filed_at'] ?? ''),
                    'error' => '',
                    'error_code' => '',
                ];
            }

            $providerStatus = trim((string) ($providerResult['status'] ?? ''));
            if ($providerStatus !== '') {
                return [
                    'calendar_status' => null,
                    'verification' => 'unverified',
                    'provider_status' => $providerStatus,
                    'arn' => '',
                    'filed_at' => '',
                    'error' => 'WhiteBooks returned a non-final filing status: ' . $providerStatus . '.',
                    'error_code' => 'UNRECOGNIZED_STATUS',
                ];
            }
        }

        return [
            'calendar_status' => null,
            'verification' => 'unverified',
            'provider_status' => '',
            'arn' => '',
            'filed_at' => '',
            'error' => (string) ($providerResult['error'] ?? '')
                ?: 'External filing status could not be verified.',
            'error_code' => (string) ($providerResult['error_code'] ?? ''),
        ];
    }

    public function fetch(string $gstin, string $returnPeriod, string $refId, string $returnType, string $email, array $authHeaders): array
    {
        return $this->fetchFromEndpoint(
            $gstin,
            $returnPeriod,
            $refId,
            $returnType,
            $email,
            $authHeaders,
            $this->config->returnStatusEndpoint,
            null
        );
    }

    public function fetchByReturnType(string $gstin, string $returnPeriod, string $refId, string $returnType, string $providerReturnType, string $email, array $authHeaders): array
    {
        $providerReturnType = trim($providerReturnType);
        if ($providerReturnType === '') {
            return $this->failure(422, 'The WhiteBooks return type is not configured.', 'RETURN_TYPE_MAPPING_MISSING');
        }

        return $this->fetchFromEndpoint(
            $gstin,
            $returnPeriod,
            $refId,
            $returnType,
            $email,
            $authHeaders,
            $this->config->returnStatusByTypeEndpoint,
            $providerReturnType
        );
    }

    public function fetchPublicTracking(string $gstin, string $financialYear, string $email, ?string $providerReturnType = null): array
    {
        $gstin = strtoupper(trim($gstin));
        $financialYear = trim($financialYear);
        $email = trim($email);
        $providerReturnType = $providerReturnType !== null ? trim($providerReturnType) : '';

        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/D', $gstin)) {
            return $this->failure(422, 'Invalid GSTIN.', 'INVALID_GSTIN');
        }
        if (! preg_match('/^(20[0-9]{2})-([0-9]{2})$/D', $financialYear, $matches)
            || (int) $matches[2] !== (((int) substr($matches[1], -2) + 1) % 100)
        ) {
            return $this->failure(422, 'Invalid financial year.', 'INVALID_FINANCIAL_YEAR');
        }
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return $this->failure(422, 'A valid GST API email is required.', 'INVALID_EMAIL');
        }
        if ($providerReturnType !== '' && ! preg_match('/^[A-Za-z0-9_-]{1,12}$/D', $providerReturnType)) {
            return $this->failure(422, 'Invalid provider return type.', 'INVALID_PROVIDER_RETURN_TYPE');
        }
        if (trim($this->config->publicReturnTrackEndpoint) === '') {
            return $this->failure(500, 'The WhiteBooks public return-tracking endpoint is not configured.', 'ENDPOINT_MISSING');
        }
        if ($this->config->returnStatusClientId === '' || $this->config->returnStatusClientSecret === '') {
            return $this->failure(422, 'WhiteBooks production credentials are incomplete.', 'GST_CREDENTIALS_MISSING');
        }

        $query = [
            'gstin' => $gstin,
            'fy' => $financialYear,
        ];
        if ($providerReturnType !== '') {
            $query['type'] = $providerReturnType;
        }
        $query['email'] = $email;
        $url = $this->config->publicReturnTrackEndpoint . '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $endpoint = parse_url($this->config->publicReturnTrackEndpoint);
        $diagnostics = [
            'method' => 'GET',
            'endpoint' => ($endpoint['scheme'] ?? 'https') . '://' . ($endpoint['host'] ?? '') . ($endpoint['path'] ?? ''),
            'gstin_masked' => $this->maskGstin($gstin),
            'financial_year' => $financialYear,
            'type_present' => $providerReturnType !== '',
        ];

        try {
            $response = Services::curlrequest()->request('GET', $url, [
                'headers' => [
                    'client_id' => $this->config->returnStatusClientId,
                    'client_secret' => $this->config->returnStatusClientSecret,
                    'Accept' => 'application/json',
                ],
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
            ]);
        } catch (Throwable $exception) {
            log_message('error', '[WhiteBooks Public Return Tracking] transport failure ' . json_encode($diagnostics + [
                'exception_class' => get_class($exception),
            ], JSON_UNESCAPED_SLASHES));

            return $this->failure(502, 'WhiteBooks public return tracking could not be reached.', 'NETWORK_FAILURE');
        }

        $httpStatus = $response->getStatusCode();
        $raw = (string) $response->getBody();
        $payload = json_decode($raw, true);
        if ($httpStatus < 200 || $httpStatus >= 300) {
            return $this->failure($httpStatus, 'WhiteBooks rejected the public return-tracking request.', 'PROVIDER_HTTP_ERROR');
        }
        if (trim($raw) === '' || ! is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
            return $this->failure(502, 'WhiteBooks returned an empty or malformed public tracking response.', 'MALFORMED_RESPONSE');
        }
        if ((string) ($payload['status_cd'] ?? '') === '0') {
            return $this->failure(502, 'WhiteBooks returned an error for public return tracking.', 'PROVIDER_API_ERROR');
        }

        log_message('info', '[WhiteBooks Public Return Tracking] response ' . json_encode($diagnostics + [
            'http_status' => $httpStatus,
            'response_keys' => array_keys($payload),
            'response_contract' => 'unmapped_until_provider_schema_confirmation',
        ], JSON_UNESCAPED_SLASHES));

        return [
            'ok' => true,
            'status_code' => $httpStatus,
            'payload' => $payload,
            'error' => '',
            'error_code' => '',
        ];
    }

    private function fetchFromEndpoint(string $gstin, string $returnPeriod, string $refId, string $returnType, string $email, array $authHeaders, string $statusEndpoint, ?string $providerReturnType): array
    {
        $gstin = strtoupper(trim($gstin));
        $returnPeriod = trim($returnPeriod);
        $refId = trim($refId);
        $returnType = strtoupper(trim($returnType));
        $email = trim($email);

        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/D', $gstin)) {
            return $this->failure(422, 'Invalid GSTIN.', 'INVALID_GSTIN');
        }

        if (! preg_match('/^(0[1-9]|1[0-2])[0-9]{4}$/D', $returnPeriod)) {
            return $this->failure(422, 'Invalid return period.', 'INVALID_RETURN_PERIOD');
        }

        if ($refId === '') {
            return $this->failure(422, 'No provider return reference is available for this period.', 'REFERENCE_MISSING');
        }

        if (! in_array($returnType, ['GSTR1', 'GSTR1A', 'GSTR3B'], true)) {
            return $this->failure(422, 'Unsupported GST return type.', 'INVALID_RETURN_TYPE');
        }

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return $this->failure(422, 'A valid GST API email is required.', 'INVALID_EMAIL');
        }

        $headers = [
            'gst_username' => trim((string) ($authHeaders['gst_username'] ?? '')),
            'state_cd' => trim((string) ($authHeaders['state_cd'] ?? '')),
            'ip_address' => trim((string) ($authHeaders['ip_address'] ?? '')),
            'txn' => trim((string) ($authHeaders['txn'] ?? '')),
            'client_id' => trim((string) ($authHeaders['client_id'] ?? $this->config->clientId)),
            'client_secret' => trim((string) ($authHeaders['client_secret'] ?? $this->config->clientSecret)),
        ];

        foreach (['gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $name) {
            if ($headers[$name] === '') {
                return $this->failure(422, 'GST authentication details are incomplete. Re-authenticate this customer and try again.', 'GST_CREDENTIALS_MISSING');
            }
        }

        if (! GstIpResolver::isUsable($headers['ip_address'])) {
            return $this->failure(422, 'The saved GST authentication IP address is invalid. Re-authenticate this customer and try again.', 'GST_IP_INVALID');
        }

        if (trim($statusEndpoint) === '') {
            return $this->failure(500, 'The GST return-status endpoint is not configured.', 'ENDPOINT_MISSING');
        }

        $query = [
            'gstin' => $gstin,
            'returnperiod' => $returnPeriod,
            'refid' => $refId,
            'email' => $email,
        ];
        if ($providerReturnType !== null) {
            $query['rettype'] = $providerReturnType;
        }
        $url = $statusEndpoint . '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $endpoint = parse_url($statusEndpoint);
        $diagnostics = [
            'method' => 'GET',
            'endpoint' => ($endpoint['scheme'] ?? 'https') . '://' . ($endpoint['host'] ?? '') . ($endpoint['path'] ?? ''),
            'gstin_masked' => $this->maskGstin($gstin),
            'return_period' => $returnPeriod,
            'return_type' => $returnType,
            'provider_return_type' => $providerReturnType,
            'reference_available' => true,
            'api_called' => true,
            'email_present' => true,
            'header_fields_present' => array_map(static fn(string $value): bool => $value !== '', $headers),
        ];
        log_message('info', '[WhiteBooks Return Status] request ' . json_encode($diagnostics, JSON_UNESCAPED_SLASHES));

        try {
            $response = Services::curlrequest()->request('GET', $url, [
                'headers' => $headers + ['Accept' => 'application/json'],
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
            ]);
        } catch (Throwable $exception) {
            $timedOut = preg_match('/timed?\s*out|timeout|cURL error 28/i', $exception->getMessage()) === 1;
            log_message('error', '[WhiteBooks Return Status] transport failure ' . json_encode($diagnostics + [
                'exception_class' => get_class($exception),
                'transport' => $timedOut ? 'timeout' : 'network_or_dns',
            ], JSON_UNESCAPED_SLASHES));

            return $this->failure(
                $timedOut ? 504 : 502,
                $timedOut ? 'WhiteBooks return-status request timed out.' : 'WhiteBooks return-status service could not be reached.',
                $timedOut ? 'TIMEOUT' : 'NETWORK_FAILURE'
            );
        }

        $httpStatus = $response->getStatusCode();
        $raw = (string) $response->getBody();
        $contentType = (string) $response->getHeaderLine('Content-Type');
        $payload = json_decode($raw, true);
        $jsonError = json_last_error() === JSON_ERROR_NONE ? '' : json_last_error_msg();
        $providerStatus = is_array($payload) ? $this->resolveProviderFilingStatus($payload) : null;

        log_message('info', '[WhiteBooks Return Status] response ' . json_encode($diagnostics + [
            'http_status' => $httpStatus,
            'content_type' => $contentType,
            'response_keys' => is_array($payload) ? array_keys($payload) : [],
            'provider_response' => $this->sanitizeProviderResponse($raw, $gstin, $email, $refId, $headers['client_secret']),
            'json_error' => $jsonError,
            'status_mapping' => $providerStatus ?? 'unavailable',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        if ($httpStatus < 200 || $httpStatus >= 300) {
            return $this->failure($httpStatus, 'WhiteBooks rejected the return-status request.', 'PROVIDER_HTTP_ERROR');
        }

        if (trim($raw) === '') {
            return $this->failure(502, 'WhiteBooks returned an empty return-status response.', 'EMPTY_RESPONSE');
        }

        if (! is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
            return $this->failure(502, 'WhiteBooks returned malformed return-status JSON.', 'MALFORMED_RESPONSE');
        }

        if ((string) ($payload['status_cd'] ?? '') === '0') {
            return $this->failure(502, 'WhiteBooks returned an error for the return-status request.', 'PROVIDER_API_ERROR');
        }

        if ($providerStatus === null) {
            return $this->failure(502, 'WhiteBooks returned an unrecognized or ambiguous filing status.', 'UNRECOGNIZED_STATUS');
        }

        return [
            'ok' => true,
            'status_code' => $httpStatus,
            'status' => $providerStatus,
            'arn' => $this->findFirstValueByKeys($payload, ['arn', 'filed_arn']),
            'filed_at' => $this->findFirstValueByKeys($payload, ['filed_at', 'filing_date', 'date_of_filing', 'dof']),
            'error' => '',
            'error_code' => '',
        ];
    }

    private function findStatusLabels(array $value): array
    {
        $labels = [];
        $returnStatusFields = ['filing_status', 'filingstatus', 'return_status', 'returnstatus', 'ret_status', 'retstatus'];
        foreach ($value as $key => $item) {
            if (is_array($item)) {
                $labels = array_merge($labels, $this->findStatusLabels($item));
                continue;
            }

            if (! is_string($item) || ! in_array(strtolower((string) $key), $returnStatusFields, true)) {
                continue;
            }

            $normalized = strtolower(trim($item));
            $status = match ($normalized) {
                'filed' => 'Filed',
                'not filed' => 'Not Filed',
                'to be filed' => 'To Be Filed',
                'pending' => 'Pending',
                'processing' => 'Processing',
                'rejected' => 'Rejected',
                'failed' => 'Failed',
                default => null,
            };

            if ($status !== null) {
                $labels[] = $status;
            }
        }

        return array_values(array_unique($labels));
    }

    private function resolveProviderFilingStatus(array $payload): ?string
    {
        $labels = $this->findStatusLabels($payload);
        if (count($labels) === 1) {
            return $labels[0];
        }
        if (count($labels) > 1) {
            return null;
        }

        $data = is_array($payload['data'] ?? null) ? $payload['data'] : [];
        $statusCode = strtoupper(trim((string) ($data['status_cd'] ?? '')));
        $action = strtolower(trim((string) ($data['action'] ?? '')));

        if ($statusCode === 'P' && $action === 'proceed to file') {
            return 'Not Filed';
        }

        return null;
    }

    private function findFirstValueByKeys(array $value, array $keys): string
    {
        foreach ($value as $key => $item) {
            if (in_array(strtolower((string) $key), $keys, true) && is_scalar($item)) {
                $candidate = trim((string) $item);
                if ($candidate !== '') {
                    return $candidate;
                }
            }
            if (is_array($item)) {
                $candidate = $this->findFirstValueByKeys($item, $keys);
                if ($candidate !== '') {
                    return $candidate;
                }
            }
        }

        return '';
    }

    private function failure(int $statusCode, string $message, string $errorCode): array
    {
        return [
            'ok' => false,
            'status_code' => $statusCode,
            'status' => null,
            'error' => $message,
            'error_code' => $errorCode,
        ];
    }

    private function maskGstin(string $gstin): string
    {
        return strlen($gstin) >= 5
            ? substr($gstin, 0, 2) . str_repeat('*', strlen($gstin) - 5) . substr($gstin, -3)
            : '[missing]';
    }

    private function sanitizeProviderResponse(string $raw, string $gstin, string $email, string $refId, string $clientSecret): string
    {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $raw = (string) json_encode($this->redactResponseFields($decoded), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        foreach ([$gstin, rawurlencode($gstin), $email, rawurlencode($email), $refId, rawurlencode($refId), $clientSecret] as $sensitiveValue) {
            if ($sensitiveValue !== '') {
                $raw = str_ireplace($sensitiveValue, '[REDACTED]', $raw);
            }
        }

        $raw = (string) preg_replace('/(["\']?(?:client.?secret|password|auth.?token|otp)["\']?\s*[:=]\s*["\']?)[^"\'&,\s}]*/i', '$1[REDACTED]', $raw);

        return strlen($raw) > 3000 ? substr($raw, 0, 3000) . '...[truncated]' : $raw;
    }

    private function redactResponseFields(array $value): array
    {
        $redacted = [];
        foreach ($value as $key => $item) {
            if (preg_match('/gstin|email|refid|reference|client.?secret|password|auth.?token|\bsek\b|\botp\b/i', (string) $key)) {
                $redacted[$key] = '[REDACTED]';
            } else {
                $redacted[$key] = is_array($item) ? $this->redactResponseFields($item) : $item;
            }
        }

        return $redacted;
    }
}