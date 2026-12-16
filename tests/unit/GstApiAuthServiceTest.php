<?php

use App\Services\GstApiAuthService;
use Config\GstApi;
use Config\Services;
use CodeIgniter\Test\CIUnitTestCase;

final class GstApiAuthServiceTest extends CIUnitTestCase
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

    public function testRequestOtpSuccessUsesExactWhiteBooksHeadersAndStoresTxn(): void
    {
        $mock = new class([
            [
                'status' => 200,
                'body' => '{"status_cd":"1","txn":"TXN-OTP-456","message":"OTP sent"}',
                'headers' => [
                    'Set-Cookie' => ['SESSION=abc; Path=/', 'XSRF=xyz; Path=/'],
                ],
            ],
        ]) {
            public array $responses;
            public array $calls = [];

            public function __construct(array $responses)
            {
                $this->responses = $responses;
            }

            public function request(string $method, string $url, array $options = [])
            {
                $this->calls[] = [
                    'method' => $method,
                    'url' => $url,
                    'options' => $options,
                ];

                $response = array_shift($this->responses);
                if ($response === null) {
                    throw new RuntimeException('No mock response available');
                }

                return new class($response['status'], $response['body'], $response['headers'] ?? []) {
                    private int $statusCode;
                    private string $body;
                    private array $headers;

                    public function __construct(int $statusCode, string $body, array $headers)
                    {
                        $this->statusCode = $statusCode;
                        $this->body = $body;
                        $this->headers = $headers;
                    }

                    public function getStatusCode(): int
                    {
                        return $this->statusCode;
                    }

                    public function getBody(): string
                    {
                        return $this->body;
                    }

                    public function getHeaders(): array
                    {
                        return $this->headers;
                    }
                };
            }
        };

        Services::injectMock('curlrequest', $mock);

        $config = new GstApi();
        $config->sandboxBaseUrl = 'https://apisandbox.whitebooks.in';
        $config->useSandbox = true;
        $config->verifySSL = false;
        $config->timeout = 15;
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';

        $service = new GstApiAuthService($config);
        $result = $service->requestOtp([
            'email' => 'user@example.com',
            'username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '203.0.113.9',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
        ]);

        $this->assertTrue($result['ok']);
        $this->assertSame('TXN-OTP-456', $result['txn']);
        $this->assertSame(['SESSION=abc', 'XSRF=xyz'], $result['cookies']);
        $this->assertSame('203.0.113.9', $result['ip_address']);
        $this->assertSame('https://apisandbox.whitebooks.in/authentication/otprequest?email=user%40example.com', $mock->calls[0]['url']);
        $this->assertSame('gst-user', $mock->calls[0]['options']['headers']['gst_username']);
        $this->assertSame('27', $mock->calls[0]['options']['headers']['state_cd']);
        $this->assertSame('203.0.113.9', $mock->calls[0]['options']['headers']['ip_address']);
        $this->assertSame('client-id', $mock->calls[0]['options']['headers']['client_id']);
        $this->assertSame('client-secret', $mock->calls[0]['options']['headers']['client_secret']);
    }

    public function testRequestAuthTokenSuccessUsesStoredTxnIpAndCookieReplay(): void
    {
        $mock = new class([
            [
                'status' => 200,
                'body' => '{"status_cd":"1","txn":"TXN-OTP-456","message":"OTP sent"}',
                'headers' => [
                    'Set-Cookie' => ['SESSION=abc; Path=/', 'XSRF=xyz; Path=/'],
                ],
            ],
            [
                'status' => 200,
                'body' => '{"status_cd":"1","auth_token":"AUTH-TOKEN-1","sek":"SEK-1","expiry":120,"message":"Authentication successful."}',
                'headers' => [],
            ],
        ]) {
            public array $responses;
            public array $calls = [];

            public function __construct(array $responses)
            {
                $this->responses = $responses;
            }

            public function request(string $method, string $url, array $options = [])
            {
                $this->calls[] = [
                    'method' => $method,
                    'url' => $url,
                    'options' => $options,
                ];

                $response = array_shift($this->responses);
                if ($response === null) {
                    throw new RuntimeException('No mock response available');
                }

                return new class($response['status'], $response['body'], $response['headers'] ?? []) {
                    private int $statusCode;
                    private string $body;
                    private array $headers;

                    public function __construct(int $statusCode, string $body, array $headers)
                    {
                        $this->statusCode = $statusCode;
                        $this->body = $body;
                        $this->headers = $headers;
                    }

                    public function getStatusCode(): int
                    {
                        return $this->statusCode;
                    }

                    public function getBody(): string
                    {
                        return $this->body;
                    }

                    public function getHeaders(): array
                    {
                        return $this->headers;
                    }
                };
            }
        };

        Services::injectMock('curlrequest', $mock);

        $config = new GstApi();
        $config->sandboxBaseUrl = 'https://apisandbox.whitebooks.in';
        $config->useSandbox = true;
        $config->verifySSL = false;
        $config->timeout = 15;
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';

        $service = new GstApiAuthService($config);
        $service->setCookieHeaders(['SESSION=abc', 'XSRF=xyz']);

        $otpResult = $service->requestOtp([
            'email' => 'user@example.com',
            'username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '203.0.113.9',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
        ]);

        $this->assertTrue($otpResult['ok']);

        $result = $service->requestAuthToken([
            'email' => 'user@example.com',
            'username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '203.0.113.9',
            'txn' => $otpResult['txn'],
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
        ], '123456');

        $this->assertTrue($result['ok']);
        $this->assertSame('AUTH-TOKEN-1', $result['auth_token']);
        $this->assertSame('SEK-1', $result['sek']);
        $this->assertSame(120, $result['expiry']);
        $this->assertSame('1', (string) $result['status_cd']);
        $this->assertSame('SESSION=abc; XSRF=xyz', $mock->calls[1]['options']['headers']['Cookie']);
        $this->assertSame('TXN-OTP-456', $mock->calls[1]['options']['headers']['txn']);
        $this->assertSame('203.0.113.9', $mock->calls[1]['options']['headers']['ip_address']);
    }

    public function testRequestAuthTokenWrongOtpFailsCleanly(): void
    {
        $mock = new class([
            [
                'status' => 200,
                'body' => '{"status_cd":"0","error":{"error_cd":"AUTH4033","message":"Invalid Session"}}',
                'headers' => [],
            ],
        ]) {
            public array $responses;
            public array $calls = [];

            public function __construct(array $responses)
            {
                $this->responses = $responses;
            }

            public function request(string $method, string $url, array $options = [])
            {
                $this->calls[] = [
                    'method' => $method,
                    'url' => $url,
                    'options' => $options,
                ];

                $response = array_shift($this->responses);
                if ($response === null) {
                    throw new RuntimeException('No mock response available');
                }

                return new class($response['status'], $response['body'], $response['headers'] ?? []) {
                    private int $statusCode;
                    private string $body;
                    private array $headers;

                    public function __construct(int $statusCode, string $body, array $headers)
                    {
                        $this->statusCode = $statusCode;
                        $this->body = $body;
                        $this->headers = $headers;
                    }

                    public function getStatusCode(): int
                    {
                        return $this->statusCode;
                    }

                    public function getBody(): string
                    {
                        return $this->body;
                    }

                    public function getHeaders(): array
                    {
                        return $this->headers;
                    }
                };
            }
        };

        Services::injectMock('curlrequest', $mock);

        $config = new GstApi();
        $config->sandboxBaseUrl = 'https://apisandbox.whitebooks.in';
        $config->useSandbox = true;
        $config->verifySSL = false;
        $config->timeout = 15;
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';

        $service = new GstApiAuthService($config);
        $service->setCookieHeaders(['SESSION=abc']);

        $result = $service->requestAuthToken([
            'email' => 'user@example.com',
            'username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '203.0.113.9',
            'txn' => 'TXN-OTP-456',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
        ], '000000');

        $this->assertFalse($result['ok']);
        $this->assertSame('OTP_VERIFICATION_FAILED', $result['error_code']);
        $this->assertSame('OTP verification failed. Please enter the correct OTP.', $result['error']);
    }

    public function testRequestEvcOtpSupportsGstr3bFormType(): void
    {
        $mock = new class {
            public array $calls = [];

            public function request(string $method, string $url, array $options = [])
            {
                $this->calls[] = compact('method', 'url', 'options');

                return new class {
                    public function getStatusCode(): int
                    {
                        return 200;
                    }

                    public function getBody(): string
                    {
                        return '{"status_cd":"1","status_desc":"EVC OTP sent"}';
                    }

                    public function getHeaders(): array
                    {
                        return [];
                    }
                };
            }
        };
        Services::injectMock('curlrequest', $mock);

        $config = new GstApi();
        $config->sandboxBaseUrl = 'https://apisandbox.whitebooks.in';
        $config->useSandbox = true;
        $config->verifySSL = false;
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';
        $service = new GstApiAuthService($config);

        $result = $service->requestEvcOtp([
            'email' => 'user@example.com',
            'gstin' => '27ABCDE1234F1Z5',
            'pan' => 'ABCDE1234F',
            'form_type' => 'R3B',
            'gst_username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '203.0.113.9',
            'txn' => 'TXN-1',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
        ]);

        $this->assertTrue($result['ok']);
        $this->assertCount(1, $mock->calls);
        $this->assertSame('GET', $mock->calls[0]['method']);
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame([
            'email' => 'user@example.com',
            'gstin' => '27ABCDE1234F1Z5',
            'pan' => 'ABCDE1234F',
            'form_type' => 'R3B',
        ], $query);
        foreach (['gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $header) {
            $this->assertArrayHasKey($header, $mock->calls[0]['options']['headers']);
        }
    }

    public function testRequestEvcOtpUsesGstr1aFormType(): void
    {
        $mock = new class {
            public array $calls = [];

            public function request(string $method, string $url, array $options = [])
            {
                $this->calls[] = compact('method', 'url', 'options');

                return new class {
                    public function getStatusCode(): int { return 200; }
                    public function getBody(): string { return '{"status_cd":"1","status_desc":"EVC OTP sent"}'; }
                    public function getHeaders(): array { return []; }
                };
            }
        };
        Services::injectMock('curlrequest', $mock);

        $config = new GstApi();
        $config->sandboxBaseUrl = 'https://apisandbox.whitebooks.in';
        $config->useSandbox = true;
        $config->verifySSL = false;
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';
        $service = new GstApiAuthService($config);

        $result = $service->requestEvcOtp([
            'email' => 'user@example.com',
            'gstin' => '27ABCDE1234F1Z5',
            'pan' => 'ABCDE1234F',
            'form_type' => 'R1A',
            'gst_username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '203.0.113.9',
            'txn' => 'TXN-1',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
        ]);

        $this->assertTrue($result['ok']);
        $this->assertSame('GET', $mock->calls[0]['method']);
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame('R1A', $query['form_type']);
        $this->assertStringStartsWith('https://apisandbox.whitebooks.in/authentication/otpforevc?', $mock->calls[0]['url']);
        foreach (['gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $header) {
            $this->assertArrayHasKey($header, $mock->calls[0]['options']['headers']);
        }
    }
}
