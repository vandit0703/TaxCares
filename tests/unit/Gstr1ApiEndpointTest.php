<?php

use App\Services\GSTApiService;
use App\Services\GSTAuthenticationService;
use App\Services\GSTFileService;
use App\Services\GSTSummaryService;
use App\Services\GSTUploadService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\GstApi;
use Config\Services;

final class Gstr1ApiEndpointTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Services::reset();
    }

    protected function tearDown(): void
    {
        Services::reset();
        parent::tearDown();
    }

    public function testProceedToFileSendsTheCorrectReturnTypeForBothReturns(): void
    {
        foreach (['GSTR1', 'GSTR1A'] as $returnType) {
            $config = $this->sandboxConfig();
            $api = $this->captureApi($config);
            $service = new GSTSummaryService($api, $config);

            $result = $service->generateSummary($this->context($returnType), 31);

            $this->assertTrue($result['success']);
            parse_str((string) parse_url($api->calls[0]['endpoint'], PHP_URL_QUERY), $query);
            $this->assertSame($returnType, $query['type']);
            $this->assertSame('31', (string) $api->calls[0]['filingId']);
            $this->assertSame('GET', $api->calls[0]['method']);
        }
    }

    public function testFinalStatusUsesSharedReferenceEndpointForGstr1a(): void
    {
        $config = $this->sandboxConfig();
        $api = $this->captureApi($config);
        $service = new GSTSummaryService($api, $config);

        $result = $service->checkFinalFilingStatus($this->context('GSTR1A'), 'A1A-REF-2026-01', 37);

        $this->assertTrue($result['success']);
        $this->assertStringStartsWith('/gstr/retstatus?', $api->calls[0]['endpoint']);
        parse_str((string) parse_url($api->calls[0]['endpoint'], PHP_URL_QUERY), $query);
        $this->assertSame('A1A-REF-2026-01', $query['refid']);
        $this->assertSame('092026', $query['returnperiod']);
        $this->assertArrayNotHasKey('type', $query);
    }

    public function testSummaryPreservesProviderStatusDescription(): void
    {
        $config = $this->sandboxConfig();
        $this->injectHttpResponse('{"status_cd":"0","status_desc":"WB_ERR_9503 : Invalid GST Auth Token"}');
        $api = new GSTApiService($config);

        $result = $api->executeRequest(
            'GET',
            'https://api.whitebooks.in/gstr1/retsum',
            $this->context('GSTR1') + ['whitebooks_new_api' => true],
            null,
            'FETCH_SUMMARY',
            0
        );

        $this->assertFalse($result['success']);
        $this->assertSame('WB_ERR_9503 : Invalid GST Auth Token', $result['message']);
        $this->assertSame('API_ERROR', $result['error_code']);
    }

    public function testLegacyEvcAuthServiceUsesR1aFormTypeWhenGivenGstr1a(): void
    {
        $config = $this->sandboxConfig();
        $api = $this->captureApi($config);
        $service = new GSTAuthenticationService($api, $config);

        $result = $service->requestEvcOtp($this->context('GSTR1A') + ['pan' => 'ABCDE1234F'], 38);

        $this->assertTrue($result['success']);
        parse_str((string) parse_url($api->calls[0]['endpoint'], PHP_URL_QUERY), $query);
        $this->assertSame('R1A', $query['form_type']);
    }

    public function testRetsumUsesConfiguredSandboxHostAndCorrespondingReturnPath(): void
    {
        foreach ([
            'GSTR1' => 'https://apisandbox.whitebooks.in/gstr1/retsum',
            'GSTR1A' => 'https://apisandbox.whitebooks.in/gstr1a/retsum',
        ] as $returnType => $expectedUrl) {
            $config = $this->sandboxConfig();
            $config->gstr1SummaryEndpoint = 'https://apisandbox.whitebooks.in/gstr1/retsum';
            $api = $this->captureApi($config);
            $service = new GSTSummaryService($api, $config);

            $result = $service->fetchSummary($this->context($returnType), 32);

            $this->assertTrue($result['success']);
            $this->assertSame($expectedUrl . '?gstin=27ABCDE1234F1Z5&retperiod=092026&email=user%40example.com', $api->calls[0]['endpoint']);
        }
    }

    public function testManagedHsnSummaryUsesReturnSpecificPathAndHeaders(): void
    {
        $config = $this->sandboxConfig();
        $config->gstr1HsnSummaryEndpoint = 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v4.1/returns/gstr1/data?action=HSNSUM&gstin={GSTIN}&ret_period={RET_PERIOD}';
        $api = $this->captureApi($config);
        $service = new GSTSummaryService($api, $config);

        $result = $service->fetchHsnSummary($this->context('GSTR1A'), 33);

        $this->assertTrue($result['success']);
        $this->assertSame(
            'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v4.1/returns/gstr1a/data?action=HSNSUM&gstin=27ABCDE1234F1Z5&ret_period=092026',
            $api->calls[0]['endpoint']
        );
        $this->assertSame('GSTR1A', $api->calls[0]['ctx']['extra_headers']['rtn_typ']);
        $this->assertSame('GSTR1A', $api->calls[0]['ctx']['extra_headers']['rtn_type']);
    }

    public function testManagedReturnStatusKeepsSharedPathButSendsGstr1aTypeHeaders(): void
    {
        $config = $this->sandboxConfig();
        $config->gstr1ReturnStatusEndpoint = 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v1.1/returns/status?action=RETSTATUS&gstin={GSTIN}&ret_period={RET_PERIOD}&ref_id={TRANS_ID}';
        $api = $this->captureApi($config);
        $service = new GSTSummaryService($api, $config);

        $result = $service->fetchReturnStatus($this->context('GSTR1A'), 'REF-A', 34);

        $this->assertTrue($result['success']);
        $this->assertSame(
            'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v1.1/returns/status?action=RETSTATUS&gstin=27ABCDE1234F1Z5&ret_period=092026&ref_id=REF-A',
            $api->calls[0]['endpoint']
        );
        $this->assertSame('GSTR1A', $api->calls[0]['ctx']['extra_headers']['rtn_typ']);
    }

    public function testManagedUploadMapsTheConfiguredPathAndRetainsPayload(): void
    {
        $config = $this->sandboxConfig();
        $config->saveGstr1Endpoint = 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v4.1/returns/gstr1/save';
        $payload = ['gstin' => '27ABCDE1234F1Z5', 'fp' => '092026', 'b2b' => []];

        foreach ([
            'GSTR1' => 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v4.1/returns/gstr1/save',
            'GSTR1A' => 'https://gstapi.mygstcafe.com/managed/sandbox/taxpayerapi/v4.1/returns/gstr1a/save',
        ] as $returnType => $expectedUrl) {
            $api = $this->captureApi($config);
            $service = new GSTUploadService($api, $config);
            $result = $service->uploadReturn($this->context($returnType), $payload, 35, $returnType);

            $this->assertTrue($result['success']);
            $this->assertSame($expectedUrl, $api->calls[0]['endpoint']);
            $this->assertSame($payload, $api->calls[0]['jsonBody']);
            $this->assertSame($returnType, $api->calls[0]['ctx']['return_type']);
        }
    }

    public function testFinalFileUsesTheReturnSpecificPathWithSameQueryHeadersAndPayload(): void
    {
        $payload = ['gstr1_payload' => ['gstin' => '27ABCDE1234F1Z5', 'fp' => '092026', 'b2b' => []]];

        foreach (['GSTR1' => 'gstr1', 'GSTR1A' => 'gstr1a'] as $returnType => $path) {
            $config = $this->sandboxConfig();
            $mock = $this->injectHttpResponse('{"status_cd":"1","arn":"ARN-1"}');
            $service = new GSTFileService($config);
            $context = $this->context($returnType) + ['pan' => 'ABCDE1234F'];
            $result = $service->fileReturn($context, '', '123456', 36, $payload);

            $this->assertTrue($result['success']);
            $this->assertStringStartsWith('https://apisandbox.whitebooks.in/' . $path . '/retevcfile?', $mock->calls[0]['url']);
            parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
            $this->assertSame('ABCDE1234F', $query['pan']);
            $this->assertSame('123456', $query['evcotp']);
            $this->assertSame($payload['gstr1_payload'], json_decode($mock->calls[0]['options']['body'], true));
            $this->assertSame('27ABCDE1234F1Z5', $mock->calls[0]['options']['headers']['gstin']);
        }
    }

    private function sandboxConfig(): GstApi
    {
        $config = new GstApi();
        $config->useSandbox = true;
        $config->sandboxBaseUrl = 'https://apisandbox.whitebooks.in';
        $config->productionBaseUrl = 'https://api.whitebooks.in';
        $config->verifySSL = true;
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';

        return $config;
    }

    private function context(string $returnType): array
    {
        return [
            'gstin' => '27ABCDE1234F1Z5',
            'ret_period' => '092026',
            'email' => 'user@example.com',
            'username' => 'gst-user',
            'gst_username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '203.0.113.9',
            'txn' => 'TXN-1',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
            'return_type' => $returnType,
        ];
    }

    private function captureApi(GstApi $config): GSTApiService
    {
        return new class($config) extends GSTApiService {
            public array $calls = [];

            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                $this->calls[] = compact('method', 'endpoint', 'ctx', 'jsonBody', 'step', 'filingId');
                return ['status' => 200, 'status_code' => 200, 'success' => true, 'data' => ['status_cd' => '1'], 'errors' => [], 'reference_id' => 'REF'];
            }
        };
    }

    private function injectHttpResponse(string $body): object
    {
        $mock = new class($body) {
            public array $calls = [];

            public function __construct(private string $body) {}

            public function request(string $method, string $url, array $options = []): object
            {
                $this->calls[] = compact('method', 'url', 'options');
                return new class($this->body) {
                    public function __construct(private string $body) {}
                    public function getStatusCode(): int { return 200; }
                    public function getBody(): string { return $this->body; }
                    public function headers(): array { return []; }
                };
            }
        };
        Services::injectMock('curlrequest', $mock);

        return $mock;
    }
}