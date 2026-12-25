<?php

use App\Services\Gstr2bManagedService;
use App\Services\Gstr3bManagedService;
use App\Services\GSTApiService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\GstApi;
use Config\Services;

final class GstUnifiedReportsTest extends CIUnitTestCase
{
    public function testReportsLandingProvidesAllThreeReturnTypes(): void
    {
        $view = file_get_contents(APPPATH . 'Views/taxation/gst/gst_reports_selection.php');
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');

        $this->assertIsString($view);
        $this->assertStringContainsString('GSTR-1', $view);
        $this->assertStringContainsString('GSTR-2B', $view);
        $this->assertStringContainsString('GSTR-3B', $view);
        $this->assertStringContainsString("tax/gst-reports/gstr1", $view);
        $this->assertStringContainsString("tax/gst-reports/gstr2b", $view);
        $this->assertStringContainsString("tax/gst-reports/gstr3b", $view);

        $this->assertIsString($routes);
        $this->assertStringContainsString("tax/gst-reports/gstr1", $routes);
        $this->assertStringContainsString("tax/gst-reports/gstr2b/summary", $routes);
        $this->assertStringContainsString("tax/gst-reports/gstr3b/summary", $routes);
    }

    public function testGstr2bGenerationUsesExactPutEndpointAndHeaders(): void
    {
        $config = new GstApi();
        $config->verifySSL = true;
        $config->timeout = 60;

        $api = new class($config) extends GSTApiService {
            public array $calls = [];
            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                $this->calls[] = compact('method', 'endpoint', 'ctx', 'jsonBody', 'step', 'filingId');
                return $this->formatResponse(200, true, 'ok', ['status_cd' => '1']);
            }
        };

        $service = new Gstr2bManagedService($config);
        $reflection = new ReflectionClass($service);
        $apiProperty = $reflection->getProperty('api');
        $apiProperty->setAccessible(true);
        $apiProperty->setValue($service, $api);

        $context = [
            'gstin' => '24BUUPM8510Q1ZR',
            'ret_period' => '112026',
            'email' => 'developer@example.test',
            'gst_username' => 'gst-user',
            'state_cd' => '24',
            'ip_address' => '203.0.113.9',
            'txn' => 'TXN-2B-123',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
        ];

        $result = $service->generateReturn($context);

        $this->assertTrue($result['ok']);
        $this->assertCount(1, $api->calls);
        $this->assertSame('PUT', $api->calls[0]['method']);
        $this->assertSame('https://api.whitebooks.in/gstr2b/gen2b', explode('?', $api->calls[0]['endpoint'], 2)[0]);
        parse_str((string) parse_url($api->calls[0]['endpoint'], PHP_URL_QUERY), $query);
        $this->assertSame('developer@example.test', $query['email']);
        $this->assertSame('24BUUPM8510Q1ZR', $api->calls[0]['ctx']['extra_headers']['gstin']);
        $this->assertSame('112026', $api->calls[0]['ctx']['extra_headers']['ret_period']);
        $this->assertTrue($api->calls[0]['ctx']['whitebooks_new_api']);
    }

    public function testGstr2bAllUsesExactEndpointRtnprdAndOptionalFilenum(): void
    {
        $config = new GstApi();
        $config->verifySSL = true;
        $config->timeout = 60;

        $api = new class($config) extends GSTApiService {
            public array $calls = [];
            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                $this->calls[] = compact('method', 'endpoint', 'ctx', 'jsonBody', 'step', 'filingId');
                return $this->formatResponse(200, true, 'ok', ['status_cd' => '1', 'b2b' => []]);
            }
        };

        $service = new Gstr2bManagedService($config);
        $reflection = new ReflectionClass($service);
        $property = $reflection->getProperty('api');
        $property->setAccessible(true);
        $property->setValue($service, $api);

        $context = [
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

        $result = $service->fetchReturn($context, 1);

        $this->assertTrue($result['ok']);
        $this->assertSame('GET', $api->calls[0]['method']);
        $this->assertSame('https://api.whitebooks.in/gstr2b/all', explode('?', $api->calls[0]['endpoint'], 2)[0]);
        parse_str((string) parse_url($api->calls[0]['endpoint'], PHP_URL_QUERY), $query);
        $this->assertSame('24BUUPM8510Q1ZR', $query['gstin']);
        $this->assertSame('112026', $query['rtnprd']);
        $this->assertSame('developer@example.test', $query['email']);
        $this->assertSame('1', $query['filenum']);

        $api->calls = [];
        $service->fetchReturn($context, null);
        parse_str((string) parse_url($api->calls[0]['endpoint'], PHP_URL_QUERY), $query);
        $this->assertArrayNotHasKey('filenum', $query);
    }

    public function testGstr2bConfiguredEndpointIsExactAndMissingTxnIsRejected(): void
    {
        $config = new GstApi();
        $this->assertSame('https://api.whitebooks.in/gstr2b/all', $config->gstr2bEndpoint);

        $service = new Gstr2bManagedService($config);
        $context = [
            'gstin' => '24BUUPM8510Q1ZR', 'ret_period' => '112026', 'email' => 'developer@example.test',
            'gst_username' => 'gst-user', 'state_cd' => '24', 'ip_address' => '203.0.113.9', 'txn' => '',
            'client_id' => 'client-id', 'client_secret' => 'client-secret', 'whitebooks_new_api' => true,
        ];

        $result = $service->fetchReturn($context, null);
        $this->assertFalse($result['ok']);
        $this->assertSame('GST_AUTH_CONTEXT_INCOMPLETE', $result['error_code']);
        $this->assertStringContainsString('txn', $result['error']);
    }

    public function testGstr2bStatusCdZeroIsRejectedAsProviderError(): void
    {
        $config = new GstApi();
        $api = new class($config) extends GSTApiService {
            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                return $this->formatResponse(200, false, 'WB_ERR_9503 : Invalid GST Auth Token', ['status_cd' => '0', 'status_desc' => 'WB_ERR_9503 : Invalid GST Auth Token']);
            }
        };

        $service = new Gstr2bManagedService($config);
        $reflection = new ReflectionClass($service);
        $property = $reflection->getProperty('api');
        $property->setAccessible(true);
        $property->setValue($service, $api);

        $context = [
            'gstin' => '24BUUPM8510Q1ZR', 'ret_period' => '112026', 'email' => 'developer@example.test',
            'gst_username' => 'gst-user', 'state_cd' => '24', 'ip_address' => '203.0.113.9', 'txn' => 'TXN-2B-123',
            'client_id' => 'client-id', 'client_secret' => 'client-secret', 'whitebooks_new_api' => true,
        ];

        $result = $service->fetchReturn($context, null);
        $this->assertFalse($result['ok']);
        $this->assertSame('WB_ERR_9503 : Invalid GST Auth Token', $result['error']);
    }

    public function testGstr3bSummaryUsesExactRetsumEndpointAndParameters(): void
    {
        $config = new GstApi();
        $config->gstr3bRetsumEndpoint = 'https://api.whitebooks.in/gstr3b/retsum';
        $config->verifySSL = true;
        $config->timeout = 60;
        $config->email = 'developer@example.test';

        $context = [
            'gstin' => '24BUUPM8510Q1ZR',
            'ret_period' => '112026',
            'email' => 'developer@example.test',
            'gst_username' => 'gst-user',
            'state_cd' => '24',
            'ip_address' => '203.0.113.9',
            'txn' => 'TXN-3B-123',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
            'auth_valid' => true,
        ];

        $mock = new class {
            public array $requests = [];
            public function request(string $method, string $url, array $options = []): object
            {
                $this->requests[] = compact('method', 'url', 'options');
                return new class {
                    public function getStatusCode(): int { return 200; }
                    public function getBody(): string { return '{"status_cd":"1","data":{"gstin":"24BUUPM8510Q1ZR","ret_period":"112026"}}'; }
                };
            }
        };

        Services::injectMock('curlrequest', $mock);
        $service = new Gstr3bManagedService($config);
        $result = $service->fetchReturnSummary($context);

        $this->assertTrue($result['ok']);
        $this->assertCount(1, $mock->requests);
        $request = $mock->requests[0];
        $this->assertSame('GET', $request['method']);
        $this->assertStringStartsWith('https://api.whitebooks.in/gstr3b/retsum?', $request['url']);
        parse_str((string) parse_url($request['url'], PHP_URL_QUERY), $query);
        $this->assertSame('24BUUPM8510Q1ZR', $query['gstin']);
        $this->assertSame('112026', $query['retperiod']);
        $this->assertSame('developer@example.test', $query['email']);
        foreach (['gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $header) {
            $this->assertArrayHasKey($header, $request['options']['headers']);
        }
        Services::reset();
    }

    public function testGstr3bStatusCdZeroIsPreservedAsProviderError(): void
    {
        $config = new GstApi();
        $config->gstr3bRetsumEndpoint = 'https://api.whitebooks.in/gstr3b/retsum';
        $config->verifySSL = true;
        $config->timeout = 60;

        $mock = new class {
            public array $requests = [];
            public function request(string $method, string $url, array $options = []): object
            {
                $this->requests[] = compact('method', 'url', 'options');
                return new class {
                    public function getStatusCode(): int { return 200; }
                    public function getBody(): string { return '{"status_cd":"0","status_desc":"WB_ERR_9503 : Invalid GST Auth Token"}'; }
                };
            }
        };

        Services::injectMock('curlrequest', $mock);
        $context = [
            'gstin' => '24BUUPM8510Q1ZR', 'ret_period' => '112026', 'email' => 'developer@example.test',
            'gst_username' => 'gst-user', 'state_cd' => '24', 'ip_address' => '203.0.113.9', 'txn' => 'TXN-3B-123',
            'client_id' => 'client-id', 'client_secret' => 'client-secret', 'auth_valid' => true,
        ];

        $result = (new Gstr3bManagedService($config))->fetchReturnSummary($context);

        $this->assertFalse($result['ok']);
        $this->assertSame('WB_ERR_9503 : Invalid GST Auth Token', $result['error']);
        Services::reset();
    }

    public function testGstr3bEmptyResponseIsRejected(): void
    {
        $config = new GstApi();
        $config->gstr3bRetsumEndpoint = 'https://api.whitebooks.in/gstr3b/retsum';
        $config->verifySSL = true;
        $config->timeout = 60;

        $mock = new class {
            public array $requests = [];
            public function request(string $method, string $url, array $options = []): object
            {
                $this->requests[] = compact('method', 'url', 'options');
                return new class {
                    public function getStatusCode(): int { return 200; }
                    public function getBody(): string { return '[]'; }
                };
            }
        };

        Services::injectMock('curlrequest', $mock);
        $context = [
            'gstin' => '24BUUPM8510Q1ZR', 'ret_period' => '112026', 'email' => 'developer@example.test',
            'gst_username' => 'gst-user', 'state_cd' => '24', 'ip_address' => '203.0.113.9', 'txn' => 'TXN-3B-123',
            'client_id' => 'client-id', 'client_secret' => 'client-secret', 'auth_valid' => true,
        ];

        $result = (new Gstr3bManagedService($config))->fetchReturnSummary($context);

        $this->assertFalse($result['ok']);
        $this->assertSame('EMPTY_RESPONSE', $result['error_code']);
        Services::reset();
    }

    public function testMissingTxnIsRejectedBeforeGstr3bRequest(): void
    {
        $config = new GstApi();
        $config->verifySSL = true;
        $config->timeout = 60;

        $context = [
            'gstin' => '24BUUPM8510Q1ZR', 'ret_period' => '112026', 'email' => 'developer@example.test',
            'gst_username' => 'gst-user', 'state_cd' => '24', 'ip_address' => '203.0.113.9', 'txn' => '',
            'client_id' => 'client-id', 'client_secret' => 'client-secret', 'auth_valid' => true,
        ];

        $result = (new Gstr3bManagedService($config))->fetchReturnSummary($context);

        $this->assertFalse($result['ok']);
        $this->assertSame('GST_AUTH_CONTEXT_INCOMPLETE', $result['error_code']);
        $this->assertStringContainsString('txn', $result['error']);
    }
}
