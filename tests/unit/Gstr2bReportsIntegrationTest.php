<?php

use App\Services\Gstr2bManagedService;
use App\Services\GSTApiService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\GstApi;

final class Gstr2bReportsIntegrationTest extends CIUnitTestCase
{
    public function testAllDetailsUsesExactEndpointQueryAndOptionalFilenum(): void
    {
        $config = new GstApi();
        $api = new class($config) extends GSTApiService {
            public array $calls = [];
            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                $this->calls[] = compact('method', 'endpoint', 'ctx', 'step');
                return $this->formatResponse(200, true, 'ok', ['status_cd' => '1', 'b2b' => []]);
            }
        };

        $service = new Gstr2bManagedService($config);
        $reflection = new ReflectionClass($service);
        $property = $reflection->getProperty('api');
        $property->setAccessible(true);
        $property->setValue($service, $api);

        $context = $this->context();
        $result = $service->fetchReturn($context, null);

        $this->assertTrue($result['ok']);
        $this->assertCount(1, $api->calls);
        $this->assertSame('GET', $api->calls[0]['method']);
        $this->assertSame('https://api.whitebooks.in/gstr2b/all', explode('?', $api->calls[0]['endpoint'], 2)[0]);
        parse_str((string) parse_url($api->calls[0]['endpoint'], PHP_URL_QUERY), $query);
        $this->assertSame('24BUUPM8510Q1ZR', $query['gstin']);
        $this->assertSame('112026', $query['rtnprd']);
        $this->assertSame('developer@example.test', $query['email']);
        $this->assertArrayNotHasKey('filenum', $query);

        $service->fetchReturn($context, 2);
        parse_str((string) parse_url($api->calls[1]['endpoint'], PHP_URL_QUERY), $query);
        $this->assertSame('2', $query['filenum']);
    }

    public function testRequiredHeadersAndTransactionArePopulated(): void
    {
        $config = new GstApi();
        $api = new class($config) extends GSTApiService {
            public array $calls = [];
            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                $this->calls[] = compact('ctx', 'step');
                return $this->formatResponse(200, true, 'ok', ['status_cd' => '1']);
            }
        };

        $service = new Gstr2bManagedService($config);
        $reflection = new ReflectionClass($service);
        $property = $reflection->getProperty('api');
        $property->setAccessible(true);
        $property->setValue($service, $api);

        $context = $this->context();
        $service->fetchReturn($context, null);

        foreach (['gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $header) {
            $this->assertNotSame('', trim((string) ($api->calls[0]['ctx'][$header] ?? '')));
        }
        $this->assertSame('TXN-2B-123', $api->calls[0]['ctx']['txn']);
    }

    public function testProviderUnexpectedErrorIsPreserved(): void
    {
        $config = new GstApi();
        $api = new class($config) extends GSTApiService {
            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                return $this->formatResponse(
                    200,
                    false,
                    'WB_ERR_9000 : Unexpected Error, please check with the support team',
                    ['status_cd' => '0', 'status_desc' => 'WB_ERR_9000 : Unexpected Error, please check with the support team']
                );
            }
        };

        $service = new Gstr2bManagedService($config);
        $reflection = new ReflectionClass($service);
        $property = $reflection->getProperty('api');
        $property->setAccessible(true);
        $property->setValue($service, $api);

        $result = $service->fetchReturn($this->context(), null);

        $this->assertFalse($result['ok']);
        $this->assertSame('0', (string) ($result['data']['status_cd'] ?? ''));
        $this->assertSame(
            'WB_ERR_9000 : Unexpected Error, please check with the support team',
            (string) ($result['error'] ?? '')
        );
    }

    public function testMissingTxnIsRejectedBeforeRequest(): void
    {
        $config = new GstApi();
        $api = new class($config) extends GSTApiService {
            public int $calls = 0;
            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                $this->calls++;
                return $this->formatResponse(200, true, 'ok', ['status_cd' => '1']);
            }
        };

        $service = new Gstr2bManagedService($config);
        $reflection = new ReflectionClass($service);
        $property = $reflection->getProperty('api');
        $property->setAccessible(true);
        $property->setValue($service, $api);

        $context = $this->context();
        $context['txn'] = '';
        $result = $service->fetchReturn($context, null);

        $this->assertFalse($result['ok']);
        $this->assertSame(0, $api->calls);
        $this->assertSame('GST_AUTH_CONTEXT_INCOMPLETE', $result['error_code']);
    }

    private function context(): array
    {
        return [
            'gstin' => '24BUUPM8510Q1ZR',
            'ret_period' => '112026',
            'email' => 'developer@example.test',
            'gst_username' => 'gst-user',
            'state_cd' => '24',
            'ip_address' => '203.0.113.9',
            'txn' => 'TXN-2B-123',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
            'whitebooks_new_api' => true,
        ];
    }
}
