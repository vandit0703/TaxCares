<?php

namespace App\Services;

use Config\GstApi;
use Config\Services;
use Throwable;

class GstNoticesService
{
    private GstApi $config;

    public function __construct(?GstApi $config = null)
    {
        $this->config = $config ?? config('GstApi');
    }

    public function fetch(string $gstin, string $email, array $authHeaders): array
    {
        $gstin = strtoupper(trim($gstin));
        $email = trim($email);

        if (array_key_exists('auth_valid', $authHeaders) && $authHeaders['auth_valid'] !== true) {
            return $this->failure(
                401,
                (string) ($authHeaders['context_error'] ?? 'GST authentication is missing or expired. Re-authenticate this party.'),
                (string) ($authHeaders['context_error_code'] ?? 'GST_AUTH_REQUIRED')
            );
        }

        if (! preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/D', $gstin)) {
            $this->logPreflightFailure('INVALID_GSTIN', $gstin !== '', $email !== '', []);
            return $this->failure(422, 'A valid GSTIN is required.', 'INVALID_GSTIN');
        }

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->logPreflightFailure('INVALID_EMAIL', true, $email !== '', []);
            return $this->failure(422, 'A valid registered email is required.', 'INVALID_EMAIL');
        }

        $headers = [
            'gst_username' => trim((string) ($authHeaders['gst_username'] ?? '')),
            'state_cd' => trim((string) ($authHeaders['state_cd'] ?? '')),
            'ip_address' => trim((string) ($authHeaders['ip_address'] ?? '')),
            'txn' => trim((string) ($authHeaders['txn'] ?? '')),
            'client_id' => trim((string) ($authHeaders['client_id'] ?? $this->config->clientId)),
            'client_secret' => trim((string) ($authHeaders['client_secret'] ?? $this->config->clientSecret)),
        ];

        foreach (['gst_username', 'state_cd', 'ip_address', 'client_id', 'client_secret'] as $requiredHeader) {
            if ($headers[$requiredHeader] === '') {
                $this->logPreflightFailure('GST_CREDENTIALS_MISSING', true, true, $headers);
                return $this->failure(422, 'GST API credentials are incomplete. Re-authenticate this GST customer and try again.', 'GST_CREDENTIALS_MISSING');
            }
        }

        if ($headers['txn'] === '') {
            $this->logPreflightFailure('GST_TXN_MISSING', true, true, $headers);
            return $this->failure(422, 'The saved GST authentication transaction is missing. Re-authenticate this GST customer and try again.', 'GST_TXN_MISSING');
        }

        if (! GstIpResolver::isUsable($headers['ip_address'])) {
            $this->logPreflightFailure('GST_IP_MISSING', true, true, $headers);
            return $this->failure(422, 'The saved GST authentication IP address is unavailable. Re-authenticate this GST customer and try again.', 'GST_IP_MISSING');
        }

        if ($this->config->noticesEndpoint === '') {
            $this->logPreflightFailure('NOTICES_ENDPOINT_MISSING', true, true, $headers);
            return $this->failure(500, 'The GST notices endpoint is not configured.', 'NOTICES_ENDPOINT_MISSING');
        }

        $date = date('d/m/Y');
        $query = [
            'gstin' => $gstin,
            'date' => $date,
            'email' => $email,
        ];
        $url = $this->config->noticesEndpoint . '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $requestId = bin2hex(random_bytes(8));
        $requestUrl = parse_url($this->config->noticesEndpoint);
        $requestDiagnostics = [
            'request_id' => $requestId,
            'method' => 'GET',
            'endpoint' => ($requestUrl['scheme'] ?? 'https') . '://' . ($requestUrl['host'] ?? '') . ($requestUrl['path'] ?? ''),
            'gstin_masked' => $this->maskGstin($gstin),
            'date' => $date,
            'email_masked' => $this->maskEmail($email),
            'txn_length' => strlen($headers['txn']),
            'ip_address_is_public' => GstIpResolver::isUsable($headers['ip_address']),
            'query_fields_present' => [
                'gstin' => $query['gstin'] !== '',
                'date' => preg_match('/^\d{2}\/\d{2}\/\d{4}$/D', $query['date']) === 1,
                'email' => $query['email'] !== '',
            ],
            'header_fields_present' => array_map(static fn(string $value): bool => $value !== '', $headers),
        ];

        log_message('info', '[WhiteBooks Notices] request ' . json_encode($requestDiagnostics, JSON_UNESCAPED_SLASHES));

        try {
            $response = Services::curlrequest()->request('GET', $url, [
                'headers' => $headers + ['Accept' => 'application/json'],
                'http_errors' => false,
                'verify' => $this->config->verifySSL,
                'timeout' => $this->config->timeout,
            ]);
        } catch (Throwable $exception) {
            $exceptionMessage = $this->sanitizeDiagnosticText($exception->getMessage(), $gstin, $email, $headers['client_secret']);
            $isTimeout = preg_match('/timed?\s*out|timeout|cURL error 28/i', $exception->getMessage()) === 1;
            log_message('error', '[WhiteBooks Notices] transport failure ' . json_encode($requestDiagnostics + [
                'exception_class' => get_class($exception),
                'exception' => $exceptionMessage,
                'transport' => $isTimeout ? 'timeout' : 'network_or_dns',
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

            return $this->failure(
                $isTimeout ? 504 : 502,
                $isTimeout
                    ? 'The WhiteBooks notices request timed out. Please retry.'
                    : 'The WhiteBooks notices service could not be reached. Please retry.',
                $isTimeout ? 'TIMEOUT' : 'NETWORK_FAILURE',
                $requestId
            );
        }

        $statusCode = $response->getStatusCode();
        $raw = (string) $response->getBody();
        $contentType = (string) $response->getHeaderLine('Content-Type');
        $payload = json_decode($raw, true);
        $jsonError = json_last_error() === JSON_ERROR_NONE ? '' : json_last_error_msg();

        log_message('error', '[WhiteBooks Notices] response ' . json_encode($requestDiagnostics + [
            'http_status' => $statusCode,
            'content_type' => $contentType,
            'response_body' => $this->sanitizeProviderBody($raw, $gstin, $email, $headers['client_secret']),
            'json_error' => $jsonError,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        if ($statusCode === 400) {
            return $this->failure(400, 'WhiteBooks rejected the notices request. Verify the customer details and GST authentication, then retry.', 'PROVIDER_BAD_REQUEST', $requestId);
        }

        if (in_array($statusCode, [401, 403], true)) {
            return $this->failure($statusCode, 'WhiteBooks rejected the GST API credentials or taxpayer authorization. Re-authenticate the customer or verify the configured API access.', 'PROVIDER_AUTH_REJECTED', $requestId);
        }

        if ($statusCode === 404) {
            return $this->failure(404, 'WhiteBooks did not find the notices endpoint or requested resource. Contact support with the reference ID.', 'PROVIDER_NOT_FOUND', $requestId);
        }

        if ($statusCode >= 500) {
            return $this->failure($statusCode, 'WhiteBooks reported a server error. Please retry later.', 'PROVIDER_SERVER_ERROR', $requestId);
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            return $this->failure($statusCode, 'WhiteBooks rejected the notices request. Contact support with the reference ID.', 'PROVIDER_ERROR', $requestId);
        }

        if (trim($raw) === '') {
            return $this->failure(502, 'WhiteBooks returned an empty notices response. Please retry.', 'EMPTY_RESPONSE', $requestId);
        }

        if (! is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
            return $this->failure(502, 'WhiteBooks returned an unreadable notices response. Contact support with the reference ID.', 'MALFORMED_RESPONSE', $requestId);
        }

        $providerError = is_array($payload['error'] ?? null) ? $payload['error'] : [];
        if (
            $statusCode === 200
            && (string) ($payload['status_cd'] ?? '') === '0'
            && (string) ($providerError['errorCode'] ?? '') === 'NOTC_010'
            && (string) ($providerError['errorMessage'] ?? '') === 'No Records Found.'
        ) {
            return [
                'ok' => true,
                'status_code' => $statusCode,
                'notices' => [],
                'message' => 'No notices found for this GSTIN in the last 60 days.',
                'error' => '',
                'error_code' => '',
                'request_id' => $requestId,
            ];
        }

        if ($this->hasProviderError($payload)) {
            return $this->failure(502, 'WhiteBooks returned an API error for this notices request. Contact support with the reference ID.', 'PROVIDER_API_ERROR', $requestId);
        }

        [$found, $notices] = $this->extractNotices($payload);
        if (! $found) {
            return $this->failure(502, 'WhiteBooks returned an unexpected notices response format. Contact support with the reference ID.', 'UNEXPECTED_RESPONSE', $requestId);
        }

        return [
            'ok' => true,
            'status_code' => $statusCode,
            'notices' => $this->removeSecretFields($notices),
            'error' => '',
            'error_code' => '',
            'request_id' => $requestId,
        ];
    }

    private function extractNotices(array $payload): array
    {
        if (array_is_list($payload)) {
            return [true, $payload];
        }

        foreach ($payload as $key => $value) {
            $normalizedKey = strtolower(str_replace(['_', '-'], '', (string) $key));
            if (in_array($normalizedKey, ['notices', 'noticelist'], true) && is_array($value)) {
                return [true, array_is_list($value) ? $value : [$value]];
            }
        }

        foreach ($payload as $key => $value) {
            if (in_array(strtolower((string) $key), ['data', 'result', 'response'], true) && is_array($value)) {
                [$found, $notices] = $this->extractNotices($value);
                if ($found) {
                    return [$found, $notices];
                }

                if (array_is_list($value)) {
                    return [true, $value];
                }
            }
        }

        return [false, []];
    }

    private function hasProviderError(array $payload): bool
    {
        if ((string) ($payload['status_cd'] ?? '') === '0') {
            return true;
        }

        foreach (['error', 'error_cd', 'error_code'] as $key) {
            if (isset($payload[$key]) && $payload[$key] !== '' && $payload[$key] !== []) {
                return true;
            }
        }

        return false;
    }

    private function removeSecretFields(array $value): array
    {
        $sanitized = [];
        foreach ($value as $key => $item) {
            if (preg_match('/client.?secret|password|auth.?token|\bsek\b|\botp\b/i', (string) $key)) {
                continue;
            }

            $sanitized[$key] = is_array($item) ? $this->removeSecretFields($item) : $item;
        }

        return $sanitized;
    }

    private function sanitizeProviderBody(string $body, string $gstin, string $email, string $clientSecret): string
    {
        $decoded = json_decode($body, true);
        if (is_array($decoded)) {
            $body = (string) json_encode($this->redactDiagnosticValues($decoded), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        $body = $this->sanitizeDiagnosticText($body, $gstin, $email, $clientSecret);

        return strlen($body) > 4000 ? substr($body, 0, 4000) . '...[truncated]' : $body;
    }

    private function redactDiagnosticValues(array $value): array
    {
        $redacted = [];
        foreach ($value as $key => $item) {
            if (preg_match('/client.?secret|password|gstin|e.?mail|auth.?token|\bsek\b|\botp\b/i', (string) $key)) {
                $redacted[$key] = '[REDACTED]';
            } else {
                $redacted[$key] = is_array($item) ? $this->redactDiagnosticValues($item) : $item;
            }
        }

        return $redacted;
    }

    private function sanitizeDiagnosticText(string $text, string $gstin, string $email, string $clientSecret): string
    {
        foreach ([$gstin, rawurlencode($gstin), $email, rawurlencode($email), $clientSecret] as $sensitiveValue) {
            if ($sensitiveValue !== '') {
                $text = str_ireplace($sensitiveValue, '[REDACTED]', $text);
            }
        }

        $text = (string) preg_replace('/([?&](?:gstin|email)=)[^&\s]*/i', '$1[REDACTED]', $text);
        $text = (string) preg_replace('/(["\']?(?:client.?secret|password|auth.?token|otp)["\']?\s*[:=]\s*["\']?)[^"\'&,\s}]*/i', '$1[REDACTED]', $text);

        return $text;
    }

    private function maskGstin(string $gstin): string
    {
        return substr($gstin, 0, 2) . str_repeat('*', max(0, strlen($gstin) - 5)) . substr($gstin, -3);
    }

    private function maskEmail(string $email): string
    {
        [$localPart, $domain] = array_pad(explode('@', $email, 2), 2, '');

        return ($localPart !== '' ? substr($localPart, 0, 1) . '***' : '[missing]')
            . ($domain !== '' ? '@' . $domain : '');
    }

    private function logPreflightFailure(string $errorCode, bool $gstinPresent, bool $emailPresent, array $headers): void
    {
        log_message('warning', '[WhiteBooks Notices] request preflight failed ' . json_encode([
            'error_code' => $errorCode,
            'gstin_present' => $gstinPresent,
            'email_present' => $emailPresent,
            'header_fields_present' => array_map(
                static fn(string $value): bool => $value !== '',
                $headers
            ),
        ], JSON_UNESCAPED_SLASHES));
    }

    private function failure(int $statusCode, string $message, string $errorCode, string $requestId = ''): array
    {
        return [
            'ok' => false,
            'status_code' => $statusCode,
            'notices' => [],
            'error' => $message,
            'error_code' => $errorCode,
            'request_id' => $requestId,
        ];
    }
}