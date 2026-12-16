<?php

use App\Services\Gstr1ManagedFilingService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\GstApi;
use Config\Services;

final class Gstr1ManagedFilingServiceTest extends CIUnitTestCase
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

    public function testSaveReturnUsesReturnSpecificPathAndPreservesPayload(): void
    {
        $config = $this->sandboxConfig();
        $payload = [
            'gstin' => '27ABCDE1234F1Z5',
            'ret_period' => '092026',
            'b2b' => [['ctin' => '27PQRSX1234A1Z5']],
        ];
        $context = $this->context();

        foreach ([
            'GSTR1' => 'https://apisandbox.whitebooks.in/gstr1/retsave',
            'GSTR1A' => 'https://apisandbox.whitebooks.in/gstr1a/retsave',
        ] as $returnType => $expectedPath) {
            $mock = $this->injectResponse('{"status_cd":"1","reference":"SAVE-1"}');
            $service = new Gstr1ManagedFilingService($config);
            $result = $service->saveReturn($context, $payload, $returnType);

            $this->assertTrue($result['ok'], $result['error'] ?? '');
            $this->assertCount(1, $mock->calls);
            $this->assertSame('PUT', $mock->calls[0]['method']);
            $this->assertStringStartsWith($expectedPath . '?', $mock->calls[0]['url']);
            $this->assertSame($payload, $mock->calls[0]['options']['json']);
        }
    }

    public function testUnsupportedReturnTypeIsRejected(): void
    {
        $service = new Gstr1ManagedFilingService(new GstApi());

        $result = $service->saveReturn([], [], 'GSTR-1A');

        $this->assertFalse($result['ok']);
        $this->assertSame(422, $result['status_code']);
        $this->assertSame('INVALID_RETURN_TYPE', $result['error_code']);
    }

    public function testDefaultGstr1PathStillValidatesItsRequiredContext(): void
    {
        $service = new Gstr1ManagedFilingService(new GstApi());

        $result = $service->saveReturn([], []);

        $this->assertFalse($result['ok']);
        $this->assertSame(422, $result['status_code']);
        $this->assertSame('VALIDATION', $result['error_code']);
    }

    public function testSummaryAndFinalFileUseGstr1aPathsWithSharedParameters(): void
    {
        $config = $this->sandboxConfig();
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","sec_sum":[]}'],
            ['status' => 200, 'body' => '{"status_cd":"1","arn":"ARN-1"}'],
        ]);
        $service = new Gstr1ManagedFilingService($config);
        $context = $this->context() + ['return_type' => 'GSTR1A', 'pan' => 'ABCDE1234F'];

        $summary = $service->fetchSummary($context);
        $file = $service->fileReturn($context, [
            'evc_otp' => '123456',
            'gstr1_payload' => ['gstin' => '27ABCDE1234F1Z5', 'fp' => '092026'],
        ]);

        $this->assertTrue($summary['ok']);
        $this->assertTrue($file['ok']);
        $this->assertStringStartsWith('https://apisandbox.whitebooks.in/gstr1a/retsum?', $mock->calls[0]['url']);
        $this->assertStringStartsWith('https://apisandbox.whitebooks.in/gstr1a/retevcfile?', $mock->calls[1]['url']);
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $summaryQuery);
        parse_str((string) parse_url($mock->calls[1]['url'], PHP_URL_QUERY), $fileQuery);
        $this->assertSame('092026', $summaryQuery['retperiod']);
        $this->assertSame('123456', $fileQuery['evcotp']);
        $this->assertSame(['gstin' => '27ABCDE1234F1Z5', 'fp' => '092026'], $mock->calls[1]['options']['json']);
    }

    public function testProceedToFileUsesGstr1aReturnTypeOnSharedEndpoint(): void
    {
        $mock = $this->injectResponse('{"status_cd":"1","reference":"PROCEED-1"}');
        $service = new Gstr1ManagedFilingService($this->sandboxConfig());

        $result = $service->proceedToFile($this->context() + ['return_type' => 'GSTR1A']);

        $this->assertTrue($result['ok']);
        $this->assertSame('https://apisandbox.whitebooks.in/all/newproceedfile?gstin=27ABCDE1234F1Z5&retperiod=092026&type=GSTR1A&isNil=N&email=user%40example.com', $mock->calls[0]['url']);
    }

    public function testReturnTypeEndpointMappingPreservesEnvironmentHost(): void
    {
        $config = new GstApi();
        $config->useSandbox = true;
        $config->sandboxBaseUrl = 'https://apisandbox.whitebooks.in';
        $gstr1Endpoint = $config->baseUrl() . '/gstr1/retsum';

        $this->assertSame($gstr1Endpoint, $config->endpointForReturnType($gstr1Endpoint, 'GSTR1'));
        $this->assertSame(
            'https://apisandbox.whitebooks.in/gstr1a/retsum',
            $config->endpointForReturnType($gstr1Endpoint, 'GSTR1A')
        );
        $this->assertSame('', $config->endpointForReturnType('/all/newproceedfile', 'GSTR1A'));

        $config->useSandbox = false;
        $config->productionBaseUrl = 'https://api.whitebooks.in';
        $productionEndpoint = $config->baseUrl() . '/gstr1/retsum';
        $this->assertSame(
            'https://api.whitebooks.in/gstr1a/retsum',
            $config->endpointForReturnType($productionEndpoint, 'GSTR1A')
        );
    }

    private function sandboxConfig(): GstApi
    {
        $config = new GstApi();
        $config->useSandbox = true;
        $config->sandboxBaseUrl = 'https://apisandbox.whitebooks.in';
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';

        return $config;
    }

    private function context(): array
    {
        return [
            'gstin' => '27ABCDE1234F1Z5',
            'ret_period' => '092026',
            'email' => 'user@example.com',
            'gst_username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '203.0.113.9',
            'txn' => 'TXN-1',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
        ];
    }

    private function injectResponse(string $body): object
    {
        return $this->injectResponses([['status' => 200, 'body' => $body]]);
    }

    private function injectResponses(array $responses): object
    {
        $mock = new class($responses) {
            public array $responses;
            public array $calls = [];

            public function __construct(array $responses)
            {
                $this->responses = $responses;
            }

            public function request(string $method, string $url, array $options = [])
            {
                $this->calls[] = compact('method', 'url', 'options');
                $response = array_shift($this->responses);
                return new class($response['status'], $response['body']) {
                    public function __construct(private int $status, private string $body) {}
                    public function getStatusCode(): int { return $this->status; }
                    public function getBody(): string { return $this->body; }
                };
            }
        };
        Services::injectMock('curlrequest', $mock);

        return $mock;
    }
}