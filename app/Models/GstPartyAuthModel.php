<?php

namespace App\Models;

use CodeIgniter\Model;
use Throwable;

class GstPartyAuthModel extends Model
{
    protected $table            = 'gst_party_auth';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'party_id',
        'auth_token',
        'sek',
        'return_period',
        'expires_at',
        'raw_response',
    ];
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';

    /**
     * Get the latest auth record for a party.
     * Returns auth_token and sek already decrypted (plaintext) so callers need
     * no knowledge of the encryption layer.
     *
     * If decryption fails (e.g., record was stored before encryption was enabled),
     * auth_token and sek are returned as empty strings — this causes hasValidAuth()
     * to return false, prompting the user to re-authenticate. This is the correct
     * and safe degradation for pre-encryption records.
     */
    public function getLatestAuth(int $partyId): ?array
    {
        $record = $this->where('party_id', $partyId)
            ->orderBy('id', 'DESC')
            ->first();

        if ($record === null) {
            return null;
        }

        $record['auth_token'] = $this->decryptField((string) ($record['auth_token'] ?? ''));
        $record['sek']        = $this->decryptField((string) ($record['sek'] ?? ''));

        // Extract saved ip_usr from raw_response audit trail
        $raw = json_decode((string) ($record['raw_response'] ?? ''), true);
        $record['ip_usr'] = $raw['ip_usr'] ?? '';

        log_message('debug', json_encode([
            'party_id' => $partyId,
            'token_len_after_decrypt' => strlen($record['auth_token'] ?? ''),
            'sek_len_after_decrypt' => strlen($record['sek'] ?? ''),
            'ip_usr' => $record['ip_usr'],
        ]));

        return $record;
    }

    /**
     * Save a new auth record for a party.
     * Encrypts auth_token and sek before writing to the database.
     * The raw_response JSON is stored as-is (audit trail only, not used for auth).
     */
    public function saveAuth(int $partyId, array $authData): int
    {
        $expiryMinutes = max(0, (int) ($authData['expiry'] ?? 0));

        if ($expiryMinutes > 0 && $expiryMinutes < 20) {
            $expiryMinutes = $expiryMinutes * 60;
        }

        // New API does not return expiry.
        // Keep local authentication active for minimum 20 minutes.
        $expiryMinutes = max(20, $expiryMinutes);

        $expiresAt = date(
            'Y-m-d H:i:s',
            time() + ($expiryMinutes * 60)
        );

        // New API does not use these, but keep DB columns for compatibility.
        $plainToken = '';
        $plainSek   = '';

        // Save API response for authentication status checking.
        $auditData = [
            'status_cd'     => (string) ($authData['status_cd'] ?? ''),
            'status_desc'   => (string) ($authData['status_desc'] ?? ''),

            // Transaction ID created during OTP/authentication
            'txn'           => (string) ($authData['txn'] ?? $txn),

            'return_period' => (string) ($authData['return_period'] ?? ''),
            'expiry'        => $expiryMinutes,

            // Same IP address used during OTP authentication
            'ip_usr'        => (string) ($authData['ip_usr'] ?? $ip),
        ];

        $this->insert([
            'party_id'      => $partyId,
            'auth_token'    => $this->encryptField($plainToken),
            'sek'           => $this->encryptField($plainSek),
            'return_period' => (string) ($authData['return_period'] ?? ''),
            'expires_at'    => $expiresAt,
            'raw_response'  => json_encode($auditData),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->getInsertID();
    }

    /**
     * Check if a party has a valid (non-expired) auth token.
     * Relies on getLatestAuth() decrypting transparently.
     */
    public function hasValidAuth(int $partyId): bool
    {
        $auth = $this->getLatestAuth($partyId);

        if (! $auth) {
            return false;
        }

        // New API authentication is based on successful status_cd,
        // not auth_token / sek.
        $raw = json_decode((string) ($auth['raw_response'] ?? ''), true);
        $statusCd = (string) ($raw['status_cd'] ?? '');

        if ($statusCd !== '1') {
            return false;
        }

        if (
            ! empty($auth['expires_at']) &&
            strtotime($auth['expires_at']) <= time()
        ) {
            return false;
        }

        return true;
    }

    public function clearAuth(int $partyId): bool
    {
        return (bool) $this->where('party_id', $partyId)->delete();
    }

    /**
     * Build an auth-status array compatible with the existing view expectations.
     * auth_token and sek arrive already decrypted from getLatestAuth().
     */
    public function buildAuthStatus(array $party): array
    {
        $authToken = '';
        $sek = '';

        $raw = json_decode((string) ($auth['raw_response'] ?? ''), true);
        $raw = is_array($raw) ? $raw : [];

        $statusCd = (string) ($raw['status_cd'] ?? '');
        $isAuthenticatedByApi = $statusCd === '1';

        $expiresAt   = $auth['expires_at'] ?? null;
        $expiresAtTs = $expiresAt !== null ? strtotime($expiresAt) : null;
        $isExpired   = $expiresAtTs !== null && $expiresAtTs <= time();

        $returnPeriod = (string) ($auth['return_period'] ?? '');

        // Merge auth fields back into party array for backward compatibility
        $party['auth_token']    = $authToken;
        $party['sek']           = $sek;
        $party['auth_expiry']   = $expiresAtTs;
        $party['return_period'] = $returnPeriod !== '' ? $returnPeriod : ($party['return_period'] ?? '');

        $formattedReturnPeriod = '';
        if (preg_match('/^(\d{2})(\d{4})$/', $returnPeriod, $m)) {
            $months = [
                '01' => 'January',
                '02' => 'February',
                '03' => 'March',
                '04' => 'April',
                '05' => 'May',
                '06' => 'June',
                '07' => 'July',
                '08' => 'August',
                '09' => 'September',
                '10' => 'October',
                '11' => 'November',
                '12' => 'December',
            ];
            $formattedReturnPeriod = ($months[$m[1]] ?? $m[1]) . ' ' . $m[2];
        }

        return [
            'party'               => $party,
            'auth_token'          => $authToken,
            'sek'                 => $sek,
            'expires_at'          => $expiresAtTs,
            'expires_at_label'    => $expiresAtTs !== null ? date("d M Y, h:i A", $expiresAtTs) : 'Not provided by API',
            'return_period'       => $returnPeriod,
            'return_period_label' => $formattedReturnPeriod,
            'is_authenticated'    => $isAuthenticatedByApi && ! $isExpired,
            'is_expired'          => $isExpired,
            'message'             => $this->buildAuthMessage($isExpired, $formattedReturnPeriod),
            'ip_usr'              => $auth['ip_usr'] ?? '',
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Encryption helpers
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Encrypt a sensitive field value before DB storage.
     * The CI4 Encryption service uses AES-256-CTR + SHA-512 HMAC (see Encryption.php).
     * Binary ciphertext is base64-encoded for safe storage in TEXT columns.
     * Empty strings are stored as-is (no need to encrypt a null token).
     */
    private function encryptField(string $value): string
    {
        if ($value === '') {
            return '';
        }
        return base64_encode(\Config\Services::encrypter()->encrypt($value));
    }

    /**
     * Decrypt a field value retrieved from the DB.
     * Returns the plaintext on success, or an empty string if decryption fails.
     *
     * Failure modes handled safely:
     * - Record stored before encryption was enabled (plaintext, not base64/ciphertext)
     * - Corrupted ciphertext
     * - Key mismatch (wrong environment key)
     *
     * In all failure cases, returning '' causes the caller to treat the auth as
     * invalid and prompt re-authentication — the correct safe degradation.
     */
    private function decryptField(string $value): string
    {
        if ($value === '') {
            return '';
        }
        try {
            $decoded = base64_decode($value, strict: true);
            if ($decoded === false) {
                return ''; // pre-encryption plaintext — treat as expired
            }
            return \Config\Services::encrypter()->decrypt($decoded);
        } catch (Throwable) {
            return ''; // decryption failed — safe fallback
        }
    }

    private function buildAuthMessage(bool $isExpired, string $formattedReturnPeriod): string
    {
        if ($isExpired) {
            if ($formattedReturnPeriod !== '') {
                return 'Your GST session for ' . $formattedReturnPeriod . ' has expired. Click Re-authenticate to continue.';
            }
            return 'Your GST session has expired. Click Re-authenticate to continue.';
        }
        if ($formattedReturnPeriod !== '') {
            return 'GST authentication is required for ' . $formattedReturnPeriod . '. Click Authenticate to continue.';
        }
        return 'GST authentication is required. Click Authenticate to continue.';
    }
}
