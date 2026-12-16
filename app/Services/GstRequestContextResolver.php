<?php

namespace App\Services;

use App\Models\GstPartyAuthModel;
use Config\GstApi;

class GstRequestContextResolver
{
    private GstApi $config;
    private GstPartyAuthModel $authModel;

    public function __construct(?GstApi $config = null, ?GstPartyAuthModel $authModel = null)
    {
        $this->config = $config ?? config('GstApi');
        $this->authModel = $authModel ?? new GstPartyAuthModel();
    }

    public function resolve(array $party, array $filing = [], int $expectedUserId = 0): array
    {
        $partyId = (int) ($party['id'] ?? 0);
        $userId = (int) ($party['user_id'] ?? 0);
        $gstin = strtoupper(trim((string) ($party['party_gstin'] ?? '')));
        $filingPartyId = (int) ($filing['party_id'] ?? 0);
        $filingGstin = strtoupper(trim((string) ($filing['gstin'] ?? '')));

        if ($partyId <= 0 || $userId <= 0 || $gstin === '') {
            return $this->failure('PARTY_CONTEXT_MISSING', 'Selected GST party context is incomplete.', $partyId, $gstin);
        }
        if (($expectedUserId > 0 && $userId !== $expectedUserId)
            || ($filingPartyId > 0 && $filingPartyId !== $partyId)
            || ($filingGstin !== '' && ! hash_equals($gstin, $filingGstin))) {
            return $this->failure('PARTY_CONTEXT_MISMATCH', 'Selected GST party does not match the requested filing context.', $partyId, $gstin);
        }

        $auth = $this->authModel->getLatestAuth($partyId);
        $raw = json_decode((string) ($auth['raw_response'] ?? ''), true);
        $raw = is_array($raw) ? $raw : [];
        $statusCd = (string) ($raw['status_cd'] ?? '');
        $expiresAt = strtotime((string) ($auth['expires_at'] ?? ''));
        if (! is_array($auth) || $statusCd !== '1' || $expiresAt === false || $expiresAt <= time()) {
            return $this->failure(
                $expiresAt !== false && $expiresAt <= time() ? 'GST_AUTH_EXPIRED' : 'GST_AUTH_REQUIRED',
                $expiresAt !== false && $expiresAt <= time()
                    ? 'GST authentication has expired. Re-authenticate this party.'
                    : 'A successful GST authentication is required for this party.',
                $partyId,
                $gstin
            );
        }

        $capturedGstin = strtoupper(trim((string) ($raw['gstin'] ?? '')));
        $username = trim((string) ($party['username'] ?? ''));
        $capturedUsername = trim((string) ($raw['username'] ?? ''));
        $stateCode = trim((string) ($party['state_code'] ?? ''));
        $capturedStateCode = trim((string) ($raw['state_cd'] ?? ''));
        $txn = trim((string) ($raw['txn'] ?? $auth['txn'] ?? ''));
        $ipAddress = trim((string) ($raw['ip_usr'] ?? $raw['ip_address'] ?? $auth['ip_usr'] ?? ''));

        if (($capturedGstin !== '' && ! hash_equals($gstin, $capturedGstin))
            || ($capturedUsername !== '' && $username !== '' && ! hash_equals($username, $capturedUsername))
            || ($capturedStateCode !== '' && $stateCode !== '' && ! hash_equals($stateCode, $capturedStateCode))) {
            return $this->failure('GST_AUTH_PARTY_MISMATCH', 'Saved GST authentication belongs to a different party context.', $partyId, $gstin);
        }

        $missing = [];
        foreach ([
            'gst_username' => $username,
            'state_cd' => $stateCode,
            'txn' => $txn,
            'ip_address' => $ipAddress,
        ] as $name => $value) {
            if ($value === '') {
                $missing[] = $name;
            }
        }
        if ($missing !== []) {
            return $this->failure('GST_AUTH_CONTEXT_INCOMPLETE', 'GST authentication context is incomplete. Re-authenticate this party.', $partyId, $gstin, $missing);
        }

        if (! $this->config->clientCredentialsComplete || trim($this->config->email) === '') {
            return $this->failure('WHITEBOOKS_CREDENTIALS_MISSING', 'WhiteBooks developer credentials are not configured.', $partyId, $gstin);
        }

        $context = [
            'api_id' => $this->config->apiId,
            'api_secret' => $this->config->apiSecret,
            'customer_id' => $this->config->customerId,
            'client_id' => $this->config->clientId,
            'client_secret' => $this->config->clientSecret,
            'app_key' => $this->config->appKey,
            'email' => $this->config->email,
            'username' => $username,
            'gst_username' => $username,
            'gstin' => $gstin,
            'user_id' => $userId,
            'party_id' => $partyId,
            'organization_id' => (int) ($party['organization_id'] ?? $party['org_id'] ?? 0),
            'ret_period' => trim((string) ($filing['filing_period'] ?? $auth['return_period'] ?? '')),
            'state_cd' => $stateCode,
            'ip_address' => $ipAddress,
            'ip_usr' => $ipAddress,
            'txn' => $txn,
            'auth_token' => (string) ($auth['auth_token'] ?? ''),
            'sek' => (string) ($auth['sek'] ?? ''),
            'auth_status_cd' => $statusCd,
            'auth_valid' => true,
            'authenticated_at' => (string) ($raw['authenticated_at'] ?? $auth['created_at'] ?? ''),
            'auth_expires_at' => (string) ($auth['expires_at'] ?? ''),
            'whitebooks_new_api' => true,
            'context_source' => 'gst_party_auth:' . $partyId,
        ];

        $this->logResolution($partyId, $gstin, true, array_keys($context));

        return ['ok' => true, 'context' => $context, 'error' => '', 'error_code' => ''];
    }

    private function failure(string $errorCode, string $message, int $partyId, string $gstin, array $missing = []): array
    {
        $this->logResolution($partyId, $gstin, false, $missing, $errorCode);

        return [
            'ok' => false,
            'context' => [],
            'error' => $message,
            'error_code' => $errorCode,
            'missing' => $missing,
        ];
    }

    private function logResolution(int $partyId, string $gstin, bool $valid, array $present, string $errorCode = ''): void
    {
        $maskedGstin = $gstin === '' ? '[empty]' : substr($gstin, 0, 2) . '**********' . substr($gstin, -3);
        log_message($valid ? 'info' : 'warning', 'GST request context resolved: {diagnostic}', [
            'diagnostic' => json_encode([
                'party_id' => $partyId,
                'gstin' => $maskedGstin,
                'context_source' => 'gst_party_auth_record',
                'context_valid' => $valid,
                'present_fields' => $present,
                'auth_validity_checked' => true,
                'credential_source' => $this->config->clientCredentialSource,
                'client_id_present' => trim($this->config->clientId) !== '',
                'client_secret_present' => trim($this->config->clientSecret) !== '',
                'developer_email_present' => trim($this->config->email) !== '',
                'error_code' => $errorCode,
            ], JSON_UNESCAPED_SLASHES),
        ]);
    }
}