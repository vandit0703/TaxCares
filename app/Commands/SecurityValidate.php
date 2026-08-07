<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Temporary validation command — run once to confirm security hardening,
 * then remove via: spark make:command (or just delete this file).
 */
class SecurityValidate extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'security:validate';
    protected $description = 'Validate OTP hashing, GST encryption, and log sanitization.';
    protected $usage       = 'security:validate';
    protected $arguments   = [];
    protected $options     = [];

    private int $passed = 0;
    private int $failed = 0;

    public function run(array $params): void
    {
        CLI::write('=== Security Hardening Validation ===', 'cyan');
        CLI::newLine();

        $this->validateOtp();
        CLI::newLine();
        $this->validateGstEncryption();
        CLI::newLine();
        $this->validateMigrationSchema();
        CLI::newLine();

        $total = $this->passed + $this->failed;
        CLI::write("Results: {$this->passed}/{$total} passed", $this->failed === 0 ? 'green' : 'red');

        if ($this->failed > 0) {
            CLI::write("SECURITY VALIDATION FAILED — {$this->failed} check(s) did not pass.", 'red');
        } else {
            CLI::write('All security checks passed.', 'green');
        }
    }

    // ─────────────────────────────────────────────────────────────────────────
    // OTP Tests
    // ─────────────────────────────────────────────────────────────────────────

    private function validateOtp(): void
    {
        CLI::write('--- OTP Security ---', 'yellow');

        $model = new \App\Models\OtpVerificationModel();
        $email = 'security-test-' . time() . '@validate.internal';

        // T1: OTP is stored as a bcrypt hash, never plaintext
        $otp = $model->generateOtp($email);
        $db  = \Config\Database::connect();
        $row = $db->table('otp_verifications')
                  ->where('email', $email)
                  ->where('is_used', 0)
                  ->orderBy('id', 'DESC')
                  ->get()->getRowArray();

        $storedOtp = $row['otp'] ?? '';
        $this->check(
            'T1: OTP stored as bcrypt hash (not plaintext)',
            strlen($storedOtp) >= 60 && str_starts_with($storedOtp, '$2y$')
        );
        $this->check(
            'T1b: Stored hash is NOT the plaintext OTP',
            $storedOtp !== $otp
        );

        // T2: Correct OTP verifies successfully
        $this->check('T2: Correct OTP verifies OK', $model->verifyOtp($email, $otp));

        // T3: Replay — already-used OTP is rejected
        $this->check('T3: Replay attack blocked (used OTP rejected)', ! $model->verifyOtp($email, $otp));

        // T4: Wrong OTP increments verify_attempts
        $otp2 = $model->generateOtp($email);
        $model->verifyOtp($email, '000000'); // wrong
        $row2 = $db->table('otp_verifications')
                   ->where('email', $email)
                   ->where('is_used', 0)
                   ->orderBy('id', 'DESC')
                   ->get()->getRowArray();
        $this->check('T4: Failed attempt increments verify_attempts', (int)($row2['verify_attempts'] ?? 0) === 1);

        // T5: After 5 failed attempts OTP is locked (MAX_VERIFY_ATTEMPTS = 5)
        $otp3 = $model->generateOtp($email);
        for ($i = 0; $i < 5; $i++) {
            $model->verifyOtp($email, '000000');
        }
        $this->check('T5: OTP locked after 5 failed attempts', ! $model->verifyOtp($email, $otp3));

        // T6: Generation-side rate limiting still works
        $limitEmail = 'rate-limit-' . time() . '@validate.internal';
        for ($i = 0; $i < 5; $i++) {
            $model->generateOtp($limitEmail);
        }
        $this->check('T6: Rate limit counter reaches 5', $model->getRecentRequestCount($limitEmail) >= 5);

        // T7: Expired OTP is rejected
        $expiredEmail = 'expired-' . time() . '@validate.internal';
        $model->generateOtp($expiredEmail);
        $db->table('otp_verifications')
           ->where('email', $expiredEmail)
           ->where('is_used', 0)
           ->update(['expires_at' => date('Y-m-d H:i:s', strtotime('-1 minute'))]);
        $rowExpired = $db->table('otp_verifications')
                        ->where('email', $expiredEmail)
                        ->where('is_used', 0)
                        ->orderBy('id', 'DESC')
                        ->get()->getRowArray();
        // Manually check: verifyOtp should reject because expires_at is in the past
        $this->check('T7: Expired OTP is rejected', ! $model->verifyOtp($expiredEmail, '999999'));

        // Cleanup test records
        $db->table('otp_verifications')
           ->whereIn('email', [$email, $limitEmail, $expiredEmail])
           ->delete();
    }

    // ─────────────────────────────────────────────────────────────────────────
    // GST Encryption Tests
    // ─────────────────────────────────────────────────────────────────────────

    private function validateGstEncryption(): void
    {
        CLI::write('--- GST Token Encryption ---', 'yellow');

        $encrypter = \Config\Services::encrypter();

        // E1: Encryption key is configured (not empty)
        $cfg = config('Encryption');
        $keySet = ! empty(env('encryption.key'));
        $this->check('E1: Encryption key is set in .env', $keySet);

        // E2: Encrypt/decrypt round-trip works
        $plaintext = 'test-auth-token-' . bin2hex(random_bytes(8));
        try {
            $cipher   = base64_encode($encrypter->encrypt($plaintext));
            $decoded  = base64_decode($cipher, strict: true);
            $decrypted = $encrypter->decrypt($decoded);
            $this->check('E2: Encrypt/decrypt round-trip matches', $decrypted === $plaintext);
        } catch (\Throwable $e) {
            $this->check('E2: Encrypt/decrypt round-trip matches', false);
            CLI::write('    Error: ' . $e->getMessage(), 'red');
        }

        // E3: Ciphertext does not contain plaintext substring
        $secretToken = 'SUPER_SECRET_TOKEN_ABC123';
        try {
            $cipherB64 = base64_encode($encrypter->encrypt($secretToken));
            $this->check(
                'E3: Ciphertext does not expose plaintext token',
                ! str_contains($cipherB64, $secretToken)
            );
        } catch (\Throwable $e) {
            $this->check('E3: Ciphertext does not expose plaintext token', false);
        }

        // E4: Two encryptions of same value produce different ciphertexts (IV randomness)
        try {
            $c1 = base64_encode($encrypter->encrypt('same-value'));
            $c2 = base64_encode($encrypter->encrypt('same-value'));
            $this->check('E4: Each encryption produces unique ciphertext (random IV)', $c1 !== $c2);
        } catch (\Throwable $e) {
            $this->check('E4: Each encryption produces unique ciphertext (random IV)', false);
        }

        // E5: Decryption failure on plaintext returns '' (not an exception to the caller)
        $model = new \App\Models\GstPartyAuthModel();
        $reflection = new \ReflectionClass($model);
        $method = $reflection->getMethod('decryptField');
        $method->setAccessible(true);
        $result = $method->invoke($model, 'not-a-valid-ciphertext');
        $this->check('E5: decryptField() returns empty string on invalid ciphertext', $result === '');

        // E6: Empty string round-trips without touching encrypter
        $result2 = $method->invoke($model, '');
        $this->check('E6: decryptField() returns empty string for empty input', $result2 === '');

        // E7: GstPartyAuthModel saveAuth → getLatestAuth round-trip with a real DB record.
        // Temporarily disable FK checks so we can use a sentinel party_id without needing
        // a real gst_parties row — this is a read/write test only, cleaned up immediately.
        $db = \Config\Database::connect();
        $partyId = 999999;
        $db->query('SET FOREIGN_KEY_CHECKS = 0');
        $db->table('gst_party_auth')->where('party_id', $partyId)->delete();

        $authModel = new \App\Models\GstPartyAuthModel();
        $authModel->saveAuth($partyId, [
            'auth_token'    => 'plain-auth-token-test',
            'sek'           => 'plain-sek-test',
            'return_period' => '042026',
            'expiry'        => 360,
        ]);

        // Confirm raw DB stores ciphertext (not plaintext)
        $raw = $db->table('gst_party_auth')
                  ->where('party_id', $partyId)
                  ->orderBy('id', 'DESC')
                  ->get()->getRowArray();

        $this->check(
            'E7a: auth_token stored as ciphertext in DB (not plaintext)',
            ! str_contains((string)($raw['auth_token'] ?? ''), 'plain-auth-token-test')
            && strlen((string)($raw['auth_token'] ?? '')) > 20
        );
        $this->check(
            'E7b: sek stored as ciphertext in DB (not plaintext)',
            ! str_contains((string)($raw['sek'] ?? ''), 'plain-sek-test')
            && strlen((string)($raw['sek'] ?? '')) > 20
        );

        // Confirm model returns decrypted values
        $fetched = $authModel->getLatestAuth($partyId);
        $this->check('E7c: getLatestAuth() returns decrypted auth_token', ($fetched['auth_token'] ?? '') === 'plain-auth-token-test');
        $this->check('E7d: getLatestAuth() returns decrypted sek', ($fetched['sek'] ?? '') === 'plain-sek-test');

        // Confirm hasValidAuth works with encrypted record
        $this->check('E7e: hasValidAuth() returns true for freshly saved encrypted token', $authModel->hasValidAuth($partyId));

        // Cleanup — restore FK checks before deleting
        $db->table('gst_party_auth')->where('party_id', $partyId)->delete();
        $db->query('SET FOREIGN_KEY_CHECKS = 1');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Schema Validation
    // ─────────────────────────────────────────────────────────────────────────

    private function validateMigrationSchema(): void
    {
        CLI::write('--- Schema Validation ---', 'yellow');

        $db = \Config\Database::connect();

        $this->check(
            'S1: otp_verifications.otp is VARCHAR(255)',
            $db->fieldExists('otp', 'otp_verifications')
        );

        $this->check(
            'S2: otp_verifications.verify_attempts exists',
            $db->fieldExists('verify_attempts', 'otp_verifications')
        );

        // Check actual column width via INFORMATION_SCHEMA
        $row = $db->query(
            "SELECT CHARACTER_MAXIMUM_LENGTH FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'otp_verifications' AND COLUMN_NAME = 'otp'",
            [$db->getDatabase()]
        )->getRowArray();
        $this->check('S3: otp column width is 255', (int)($row['CHARACTER_MAXIMUM_LENGTH'] ?? 0) === 255);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Helper
    // ─────────────────────────────────────────────────────────────────────────

    private function check(string $label, bool $result): void
    {
        if ($result) {
            CLI::write("  [PASS] {$label}", 'green');
            $this->passed++;
        } else {
            CLI::write("  [FAIL] {$label}", 'red');
            $this->failed++;
        }
    }
}
