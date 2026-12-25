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
}
