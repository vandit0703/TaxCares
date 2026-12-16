<?php

use App\Models\GstPartyAuthModel;
use App\Services\GstRequestContextResolver;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\GstApi;

final class GstPartyAuthModelContextTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    private $database;
    private string $table;

    protected function setUp(): void
    {
        parent::setUp();
        $this->database = db_connect('tests');
        $this->table = $this->database->prefixTable('gst_party_auth');
        $this->database->query('DROP TABLE IF EXISTS `' . $this->table . '`');
        $this->database->query('CREATE TABLE `' . $this->table . '` (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            party_id INTEGER NOT NULL,
            auth_token TEXT NULL,
            sek TEXT NULL,
            return_period VARCHAR(6) NOT NULL DEFAULT "",
            expires_at DATETIME NULL,
            raw_response TEXT NULL,
            created_at DATETIME NULL
        )');
    }

    protected function tearDown(): void
    {
        $this->database->query('DROP TABLE IF EXISTS `' . $this->table . '`');
        parent::tearDown();
    }

    public function testSuccessfulAuthPersistsPartyContextAndBuildsStatusFromItsRecord(): void
    {
        $model = new GstPartyAuthModel();
        $model->saveAuth(31, [
            'status_cd' => '1',
            'status_desc' => 'Authenticated',
            'auth_token' => 'PROVIDER-TOKEN-31',
            'sek' => 'PROVIDER-SEK-31',
            'txn' => 'OTP-TXN-PARTY-31',
            'gstin' => '27ABCDE1234F1Z5',
            'username' => 'gst-user-31',
            'state_cd' => '27',
            'ip_usr' => '203.0.113.31',
            'return_period' => '122026',
            'expiry' => 60,
        ]);

        $status = $model->buildAuthStatus([
            'id' => 31,
            'party_gstin' => '27ABCDE1234F1Z5',
            'username' => 'gst-user-31',
            'state_code' => '27',
        ]);

        $this->assertTrue($status['is_authenticated']);
        $this->assertSame('OTP-TXN-PARTY-31', $status['txn']);
        $this->assertSame('203.0.113.31', $status['ip_usr']);
        $this->assertSame('27ABCDE1234F1Z5', $status['gstin']);
        $this->assertSame('gst-user-31', $status['username']);
        $this->assertSame('27', $status['state_cd']);
        $this->assertSame('', $status['auth_token']);
        $this->assertSame('', $status['sek']);
        $this->assertNotSame('', $status['authenticated_at']);
        $stored = $model->getLatestAuth(31);
        $this->assertSame('PROVIDER-TOKEN-31', $stored['auth_token']);
        $this->assertSame('PROVIDER-SEK-31', $stored['sek']);
    }

    public function testExpiredAuthRecordIsNotAuthenticated(): void
    {
        $model = new GstPartyAuthModel();
        $model->saveAuth(32, [
            'status_cd' => '1',
            'txn' => 'OTP-TXN-PARTY-32',
            'gstin' => '29ABCDE1234F1Z5',
            'username' => 'gst-user-32',
            'state_cd' => '29',
            'ip_usr' => '203.0.113.32',
            'return_period' => '122026',
            'expiry' => 60,
        ]);
        $this->database->table($this->table)
            ->where('party_id', 32)
            ->update(['expires_at' => date('Y-m-d H:i:s', time() - 60)]);

        $status = $model->buildAuthStatus([
            'id' => 32,
            'party_gstin' => '29ABCDE1234F1Z5',
            'username' => 'gst-user-32',
            'state_code' => '29',
        ]);

        $this->assertFalse($status['is_authenticated']);
        $this->assertTrue($status['is_expired']);
    }

    public function testResolverUsesOnlyTheSelectedPartyAuthRecord(): void
    {
        $authModel = new GstPartyAuthModel();
        $authModel->saveAuth(41, [
            'status_cd' => '1',
            'txn' => 'OTP-TXN-PARTY-41',
            'gstin' => '27ABCDE1234F1Z5',
            'username' => 'gst-user-41',
            'state_cd' => '27',
            'ip_usr' => '203.0.113.41',
            'return_period' => '122026',
            'expiry' => 60,
        ]);
        $authModel->saveAuth(42, [
            'status_cd' => '1',
            'txn' => 'OTP-TXN-PARTY-42',
            'gstin' => '29ABCDE1234F1Z5',
            'username' => 'gst-user-42',
            'state_cd' => '29',
            'ip_usr' => '203.0.113.42',
            'return_period' => '122026',
            'expiry' => 60,
        ]);
        $config = $this->apiConfig();
        $resolver = new GstRequestContextResolver($config, $authModel);

        $resolved = $resolver->resolve([
            'id' => 42,
            'user_id' => 7,
            'party_gstin' => '29ABCDE1234F1Z5',
            'username' => 'gst-user-42',
            'state_code' => '29',
        ], ['party_id' => 42, 'gstin' => '29ABCDE1234F1Z5', 'filing_period' => '122026'], 7);

        $this->assertTrue($resolved['ok']);
        $this->assertSame(42, $resolved['context']['party_id']);
        $this->assertSame('29ABCDE1234F1Z5', $resolved['context']['gstin']);
        $this->assertSame('OTP-TXN-PARTY-42', $resolved['context']['txn']);
        $this->assertSame('203.0.113.42', $resolved['context']['ip_address']);
        $this->assertSame('shared-client-id', $resolved['context']['client_id']);
        $this->assertSame('shared-whitebooks@example.com', $resolved['context']['email']);

        $mismatch = $resolver->resolve([
            'id' => 42,
            'user_id' => 7,
            'party_gstin' => '29ABCDE1234F1Z5',
            'username' => 'gst-user-42',
            'state_code' => '29',
        ], ['party_id' => 41, 'gstin' => '27ABCDE1234F1Z5', 'filing_period' => '122026'], 7);

        $this->assertFalse($mismatch['ok']);
        $this->assertSame('PARTY_CONTEXT_MISMATCH', $mismatch['error_code']);
    }

    public function testResolverRejectsAuthenticationWithoutProviderTransaction(): void
    {
        $authModel = new GstPartyAuthModel();
        $authModel->saveAuth(43, [
            'status_cd' => '1',
            'txn' => '',
            'gstin' => '30ABCDE1234F1Z5',
            'username' => 'gst-user-43',
            'state_cd' => '30',
            'ip_usr' => '203.0.113.43',
            'return_period' => '122026',
            'expiry' => 60,
        ]);
        $resolver = new GstRequestContextResolver($this->apiConfig(), $authModel);

        $result = $resolver->resolve([
            'id' => 43,
            'user_id' => 7,
            'party_gstin' => '30ABCDE1234F1Z5',
            'username' => 'gst-user-43',
            'state_code' => '30',
        ], [], 7);

        $this->assertFalse($result['ok']);
        $this->assertSame('GST_AUTH_CONTEXT_INCOMPLETE', $result['error_code']);
        $this->assertContains('txn', $result['missing']);
    }

    public function testResolverRejectsExpiredPartyAuthentication(): void
    {
        $authModel = new GstPartyAuthModel();
        $authModel->saveAuth(44, [
            'status_cd' => '1',
            'txn' => 'OTP-TXN-PARTY-44',
            'gstin' => '31ABCDE1234F1Z5',
            'username' => 'gst-user-44',
            'state_cd' => '31',
            'ip_usr' => '203.0.113.44',
            'return_period' => '122026',
            'expiry' => 60,
        ]);
        $this->database->table($this->table)
            ->where('party_id', 44)
            ->update(['expires_at' => date('Y-m-d H:i:s', time() - 60)]);
        $resolver = new GstRequestContextResolver($this->apiConfig(), $authModel);

        $result = $resolver->resolve([
            'id' => 44,
            'user_id' => 7,
            'party_gstin' => '31ABCDE1234F1Z5',
            'username' => 'gst-user-44',
            'state_code' => '31',
        ], [], 7);

        $this->assertFalse($result['ok']);
        $this->assertSame('GST_AUTH_EXPIRED', $result['error_code']);
    }

    private function apiConfig(): GstApi
    {
        $config = new GstApi();
        $config->clientId = 'shared-client-id';
        $config->clientSecret = 'shared-client-secret';
        $config->clientCredentialSource = 'GST_PRODUCTION_CLIENT_ID + GST_PRODUCTION_CLIENT_SECRET';
        $config->clientCredentialsComplete = true;
        $config->email = 'shared-whitebooks@example.com';
        $config->emailCredentialSource = 'GST_PRODUCTION_EMAIL';

        return $config;
    }
}