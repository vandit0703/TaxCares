<?php

use App\Services\GstNoticesService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\GstApi;
use Config\Services;

final class GstNoticesServiceTest extends CIUnitTestCase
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

    public function testFetchReturnsProviderNoticeFieldsAndUsesRequiredRequestData(): void
    {
        $mock = $this->injectResponse(200, json_encode([
            'status_cd' => '1',
            'data' => [[
                'notice_ref_id' => 'REF-1',
                'notice_type' => 'DRC-01',
                'notice_date' => '04/11/2026',
                'client_secret' => 'must-not-be-returned',
            ]],
        ]));

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertTrue($result['ok']);
        $this->assertSame('REF-1', $result['notices'][0]['notice_ref_id']);
        $this->assertSame('DRC-01', $result['notices'][0]['notice_type']);
        $this->assertArrayNotHasKey('client_secret', $result['notices'][0]);
        $this->assertCount(1, $mock->calls);
        $this->assertSame('GET', $mock->calls[0]['method']);
        $this->assertSame('/notices/noticelist', parse_url($mock->calls[0]['url'], PHP_URL_PATH));

        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame('27ABCDE1234F1Z5', $query['gstin']);
        $this->assertSame('taxpayer@example.com', $query['email']);
        $this->assertMatchesRegularExpression('/^\d{2}\/\d{2}\/\d{4}$/', $query['date']);

        foreach ($this->headers() as $name => $value) {
            $this->assertSame($value, $mock->calls[0]['options']['headers'][$name]);
        }
    }

    public function testFetchAcceptsAnExplicitEmptyNoticesList(): void
    {
        $this->injectResponse(200, '{"status_cd":"1","data":[]}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertTrue($result['ok']);
        $this->assertSame([], $result['notices']);
    }

    public function testNotc010IsSuccessfulEmptyNoticesResponse(): void
    {
        $this->injectResponse(200, '{"error":{"errorCode":"NOTC_010","errorMessage":"No Records Found."},"status_cd":"0"}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertTrue($result['ok']);
        $this->assertSame(200, $result['status_code']);
        $this->assertSame([], $result['notices']);
        $this->assertSame('No notices found for this GSTIN in the last 60 days.', $result['message']);
        $this->assertSame('', $result['error']);
    }

    public function testOtherStatusZeroProviderErrorsRemainErrors(): void
    {
        $this->injectResponse(200, '{"error":{"errorCode":"AUTH4033","errorMessage":"Invalid authentication."},"status_cd":"0"}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame('PROVIDER_API_ERROR', $result['error_code']);
    }

    public function testNotc010WithDifferentMessageRemainsAnError(): void
    {
        $this->injectResponse(200, '{"error":{"errorCode":"NOTC_010","errorMessage":"Unexpected message."},"status_cd":"0"}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame('PROVIDER_API_ERROR', $result['error_code']);
    }

    public function testFetchRejectsMissingGstinWithoutCallingProvider(): void
    {
        $mock = $this->injectResponse(200, '[]');

        $result = $this->service()->fetch('', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame('INVALID_GSTIN', $result['error_code']);
        $this->assertSame([], $mock->calls);
    }

    public function testFetchRejectsMissingEmailWithoutCallingProvider(): void
    {
        $mock = $this->injectResponse(200, '[]');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', '', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame('INVALID_EMAIL', $result['error_code']);
        $this->assertSame([], $mock->calls);
    }

    public function testFetchRejectsMissingGstCredentialsWithoutCallingProvider(): void
    {
        $mock = $this->injectResponse(200, '[]');
        $headers = $this->headers();
        $headers['client_id'] = '';

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $headers);

        $this->assertFalse($result['ok']);
        $this->assertSame('GST_CREDENTIALS_MISSING', $result['error_code']);
        $this->assertSame([], $mock->calls);
    }

    public function testFetchRejectsMissingTransactionId(): void
    {
        $mock = $this->injectResponse(200, '[]');
        $headers = $this->headers();
        $headers['txn'] = '';

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $headers);

        $this->assertFalse($result['ok']);
        $this->assertSame('GST_TXN_MISSING', $result['error_code']);
        $this->assertSame([], $mock->calls);
    }

    public function testFetchHandlesProviderNotFound(): void
    {
        $this->injectResponse(404, '<html>not found</html>');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame(404, $result['status_code']);
        $this->assertSame('PROVIDER_NOT_FOUND', $result['error_code']);
    }

    public function testFetchHandlesInvalidCredentialsResponse(): void
    {
        $this->injectResponse(401, '{"error":{"code":"AUTH4033","message":"invalid credentials"}}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame(401, $result['status_code']);
        $this->assertSame('PROVIDER_AUTH_REJECTED', $result['error_code']);
        $this->assertStringNotContainsString('AUTH4033', $result['error']);
    }

    public function testFetchHandlesProviderBadRequest(): void
    {
        $this->injectResponse(400, '{"error":"bad request"}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame(400, $result['status_code']);
        $this->assertSame('PROVIDER_BAD_REQUEST', $result['error_code']);
    }

    public function testFetchHandlesProviderForbiddenResponse(): void
    {
        $this->injectResponse(403, 'forbidden');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame(403, $result['status_code']);
        $this->assertSame('PROVIDER_AUTH_REJECTED', $result['error_code']);
    }

    public function testFetchHandlesProviderServerError(): void
    {
        $this->injectResponse(500, 'temporarily unavailable');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame(500, $result['status_code']);
        $this->assertSame('PROVIDER_SERVER_ERROR', $result['error_code']);
    }

    public function testFetchHandlesNetworkTimeout(): void
    {
        $mock = new class {
            public function request(string $method, string $url, array $options = []): never
            {
                throw new RuntimeException('timeout with secret client-secret');
            }
        };
        Services::injectMock('curlrequest', $mock);

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame('TIMEOUT', $result['error_code']);
        $this->assertStringNotContainsString('secret', json_encode($result));
    }

    public function testFetchHandlesDnsFailure(): void
    {
        $mock = new class {
            public function request(string $method, string $url, array $options = []): never
            {
                throw new RuntimeException('Could not resolve host api.whitebooks.in');
            }
        };
        Services::injectMock('curlrequest', $mock);

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame(502, $result['status_code']);
        $this->assertSame('NETWORK_FAILURE', $result['error_code']);
    }

    public function testFetchHandlesEmptyResponse(): void
    {
        $this->injectResponse(200, '');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame('EMPTY_RESPONSE', $result['error_code']);
    }

    public function testFetchRejectsMalformedJsonResponse(): void
    {
        $this->injectResponse(200, '{not-json');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', 'taxpayer@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame('MALFORMED_RESPONSE', $result['error_code']);
    }

    private function service(): GstNoticesService
    {
        $config = new GstApi();
        $config->noticesEndpoint = 'https://api.whitebooks.in/notices/noticelist';
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';
        $config->verifySSL = false;
        $config->timeout = 10;

        return new GstNoticesService($config);
    }

    private function headers(): array
    {
        return [
            'gst_username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '8.8.8.8',
            'txn' => 'OTP-TXN-1',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
        ];
    }

    private function injectResponse(int $status, string $body): object
    {
        $mock = new class($status, $body) {
            public array $calls = [];
            private int $status;
            private string $body;

            public function __construct(int $status, string $body)
            {
                $this->status = $status;
                $this->body = $body;
            }

            public function request(string $method, string $url, array $options = []): object
            {
                $this->calls[] = ['method' => $method, 'url' => $url, 'options' => $options];

                return new class($this->status, $this->body) {
                    public function __construct(private int $status, private string $body)
                    {
                    }

                    public function getStatusCode(): int
                    {
                        return $this->status;
                    }

                    public function getBody(): string
                    {
                        return $this->body;
                    }

                    public function getHeaderLine(string $name): string
                    {
                        return strtolower($name) === 'content-type' ? 'application/json' : '';
                    }
                };
            }
        };

        Services::injectMock('curlrequest', $mock);

        return $mock;
    }
}