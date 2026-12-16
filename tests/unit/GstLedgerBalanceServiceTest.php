<?php

use App\Services\GstLedgerBalanceService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\GstApi;
use Config\Services;

final class GstLedgerBalanceServiceTest extends CIUnitTestCase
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

    public function testFetchUsesOfficialEndpointsDatesHeadersAndClosingBalancePaths(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => json_encode($this->cashResponse([
                'igstbal' => ['tot' => 125.50],
                'cgstbal' => ['tot' => 0],
                'sgstbal' => ['tot' => 30],
                'cessbal' => ['tot' => 4.25],
            ]))],
            ['status' => 200, 'body' => json_encode($this->itcResponse([
                'igstTaxBal' => 900,
                'cgstTaxBal' => 20.5,
                'sgstTaxBal' => 0,
                'cessTaxBal' => 8,
            ]))],
        ]);

        $result = $this->service()->fetch(
            '27ABCDE1234F1Z5',
            '022024',
            'user@example.com',
            $this->authHeaders()
        );

        $this->assertTrue($result['ok']);
        $this->assertCount(2, $mock->calls);
        $this->assertSame('GET', $mock->calls[0]['method']);
        $this->assertSame('/ledgers/cashdtl', parse_url($mock->calls[0]['url'], PHP_URL_PATH));
        $this->assertSame('/ledgers/itc', parse_url($mock->calls[1]['url'], PHP_URL_PATH));

        foreach ($mock->calls as $index => $call) {
            parse_str((string) parse_url($call['url'], PHP_URL_QUERY), $query);
            $this->assertSame([
                'gstin' => '27ABCDE1234F1Z5',
                'todt' => '29-02-2024',
                'email' => 'user@example.com',
            ], array_diff_key($query, ['frdt' => true]));
            $this->assertSame($index === 0 ? '01-04-2023' : '01-02-2024', $query['frdt']);

            $headers = $call['options']['headers'];
            foreach ([
                'gst_username' => 'gst-user',
                'state_cd' => '27',
                'ip_address' => '203.0.113.9',
                'txn' => 'TXN-1',
                'client_id' => 'client-id',
                'client_secret' => 'client-secret',
            ] as $name => $value) {
                $this->assertSame($value, $headers[$name]);
            }
        }

        $this->assertSame(125.5, $result['balances']['cash']['igst']);
        $this->assertSame(30.0, $result['balances']['cash']['sgst']);
        $this->assertSame(900.0, $result['balances']['itc']['igst']);
        $this->assertSame(20.5, $result['balances']['itc']['cgst']);
    }

    public function testCashStartUsesRegistrationDateWhenItIsAfterFinancialYearStart(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => json_encode($this->cashResponse(['igstbal' => ['tot' => 1]]))],
            ['status' => 200, 'body' => json_encode($this->itcResponse(['igstTaxBal' => 2]))],
        ]);

        $result = $this->service()->fetch(
            '27ABCDE1234F1Z5',
            '092024',
            'user@example.com',
            $this->authHeaders(),
            '15-08-2024'
        );

        $this->assertTrue($result['ok']);
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame('15-08-2024', $query['frdt']);
        $this->assertSame('15-08-2024', $result['date_range']['registration_date']);
    }

    public function testRegistrationDateAfterSelectedPeriodPreventsCashRequest(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => json_encode($this->itcResponse(['igstTaxBal' => 2]))],
        ]);

        $result = $this->service()->fetch(
            '27ABCDE1234F1Z5',
            '092026',
            'user@example.com',
            $this->authHeaders(),
            '01-10-2026'
        );

        $this->assertFalse($result['ok']);
        $this->assertSame('LEDGER_DATE_RANGE_INVALID', $result['cash']['provider_error_code']);
        $this->assertStringContainsString('valid range starts on 01-10-2026', $result['cash']['error']);
        $this->assertSame('/ledgers/itc', parse_url($mock->calls[0]['url'], PHP_URL_PATH));
    }

    public function testFetchMapsBalancesFromWhiteBooksDataEnvelope(): void
    {
        $this->injectResponses([
            ['status' => 200, 'body' => json_encode([
                'status_cd' => '1',
                'data' => $this->cashResponse([
                    'igstbal' => ['tot' => 12],
                    'cgstbal' => ['tot' => 3],
                    'sgstbal' => ['tot' => 4],
                    'cessbal' => ['tot' => 5],
                ]),
            ])],
            ['status' => 200, 'body' => json_encode([
                'status_cd' => '1',
                'data' => $this->itcResponse([
                    'igstTaxBal' => 6,
                    'cgstTaxBal' => 7,
                    'sgstTaxBal' => 8,
                    'cessTaxBal' => 9,
                ]),
            ])],
        ]);

        $result = $this->service()->fetch(
            '27ABCDE1234F1Z5',
            '092026',
            'user@example.com',
            $this->authHeaders()
        );

        $this->assertTrue($result['ok']);
        $this->assertSame(12.0, $result['balances']['cash']['igst']);
        $this->assertSame(7.0, $result['balances']['itc']['cgst']);
    }

    public function testValidLedgerEnvelopesWithoutStatusCodeAreAccepted(): void
    {
        $this->injectResponses([
            ['status' => 200, 'body' => json_encode([
                'cl_bal' => [
                    'igstbal' => ['tot' => 11],
                    'cgstbal' => ['tot' => 12],
                    'sgstbal' => ['tot' => 13],
                    'cessbal' => ['tot' => 14],
                ],
            ])],
            ['status' => 200, 'body' => json_encode([
                'itcLdgDtls' => [
                    'cl_bal' => [
                        'igstTaxBal' => 21,
                        'cgstTaxBal' => 22,
                        'sgstTaxBal' => 23,
                        'cessTaxBal' => 24,
                    ],
                ],
            ])],
        ]);

        $result = $this->service()->fetch(
            '27ABCDE1234F1Z5',
            '092026',
            'user@example.com',
            $this->authHeaders()
        );

        $this->assertTrue($result['ok']);
        $this->assertSame(11.0, $result['balances']['cash']['igst']);
        $this->assertSame(22.0, $result['balances']['itc']['cgst']);
        $this->assertSame(23.0, $result['balances']['itc']['sgst']);
        $this->assertSame(24.0, $result['balances']['itc']['cess']);
    }

    public function testValidZeroBalancesRemainZero(): void
    {
        $this->injectResponses([
            ['status' => 200, 'body' => json_encode($this->cashResponse([
                'igstbal' => ['tot' => 0],
                'cgstbal' => ['tot' => '0.00'],
                'sgstbal' => ['tot' => 0],
                'cessbal' => ['tot' => 0],
            ]))],
            ['status' => 200, 'body' => json_encode($this->itcResponse([
                'igstTaxBal' => 0,
                'cgstTaxBal' => '0.00',
                'sgstTaxBal' => 0,
                'cessTaxBal' => 0,
            ]))],
        ]);

        $result = $this->service()->fetch(
            '27ABCDE1234F1Z5',
            '092026',
            'user@example.com',
            $this->authHeaders()
        );

        $this->assertTrue($result['ok']);
        $this->assertSame([
            'igst' => 0.0,
            'cgst' => 0.0,
            'sgst' => 0.0,
            'cess' => 0.0,
        ], $result['balances']['cash']);
        $this->assertSame($result['balances']['cash'], $result['balances']['itc']);
    }

    public function testNestedProviderZeroBalancesRemainZero(): void
    {
        $this->injectResponses([
            ['status' => 200, 'body' => json_encode([
                'status_cd' => '1',
                'data' => $this->cashResponse([
                    'igstbal' => ['tot' => 0],
                    'cgstbal' => ['tot' => '0.00'],
                    'sgstbal' => ['tot' => 0],
                    'cessbal' => ['tot' => 0],
                ]),
            ])],
            ['status' => 200, 'body' => json_encode([
                'status_cd' => '1',
                'data' => $this->itcResponse([
                    'igstTaxBal' => 0,
                    'cgstTaxBal' => '0.00',
                    'sgstTaxBal' => 0,
                    'cessTaxBal' => 0,
                ]),
            ])],
        ]);

        $result = $this->service()->fetch(
            '27ABCDE1234F1Z5',
            '092026',
            'user@example.com',
            $this->authHeaders()
        );

        $this->assertTrue($result['ok']);
        $this->assertSame(0.0, $result['balances']['cash']['igst']);
        $this->assertSame(0.0, $result['balances']['cash']['cgst']);
        $this->assertSame(0.0, $result['balances']['cash']['sgst']);
        $this->assertSame(0.0, $result['balances']['cash']['cess']);
        $this->assertSame(0.0, $result['balances']['itc']['igst']);
        $this->assertSame(0.0, $result['balances']['itc']['cess']);
    }

    public function testMissingBalanceFieldsRemainNull(): void
    {
        $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","cl_bal":{"igstbal":{"tot":0}}}'],
            ['status' => 200, 'body' => '{"status_cd":"1","itcLdgDtls":{"cl_bal":{"cgstTaxBal":15}}}'],
        ]);

        $result = $this->service()->fetch(
            '27ABCDE1234F1Z5',
            '092026',
            'user@example.com',
            $this->authHeaders()
        );

        $this->assertTrue($result['ok']);
        $this->assertSame(0.0, $result['balances']['cash']['igst']);
        $this->assertNull($result['balances']['cash']['cgst']);
        $this->assertNull($result['balances']['itc']['igst']);
        $this->assertSame(15.0, $result['balances']['itc']['cgst']);
    }

    public function testConfirmedEmptyProviderResponseBecomesZeroLedger(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"0","error":{"errorCode":"LG9097","errorMessage":"No data available for selected period and prior to the selected period"}}'],
            ['status' => 200, 'body' => json_encode($this->itcResponse([
                'igstTaxBal' => 0,
                'cgstTaxBal' => 0,
                'sgstTaxBal' => 0,
                'cessTaxBal' => 0,
            ]))],
        ]);

        $result = $this->service()->fetch(
            '27ABCDE1234F1Z5',
            '092026',
            'user@example.com',
            $this->authHeaders()
        );

        $this->assertTrue($result['ok']);
        $this->assertTrue($result['cash']['success']);
        $this->assertTrue($result['itc']['success']);
        $this->assertSame(200, $result['cash']['http_status']);
        $this->assertSame('LG9097', $result['cash']['provider_error_code']);
        $this->assertTrue($result['cash']['empty_confirmed']);
        $this->assertSame('', $result['cash']['error']);
        $this->assertSame('', $result['error']);
        $this->assertNotNull($result['cash']['data']);
        $this->assertNotNull($result['itc']['data']);
        $this->assertSame([
            'igst' => 0.0,
            'cgst' => 0.0,
            'sgst' => 0.0,
            'cess' => 0.0,
        ], $result['balances']['cash']);
        $this->assertSame([
            'igst' => 0.0,
            'cgst' => 0.0,
            'sgst' => 0.0,
            'cess' => 0.0,
        ], $result['balances']['itc']);
        $this->assertStringNotContainsString('private-provider-response', json_encode($result));
        $this->assertSame('/ledgers/cashdtl', parse_url($mock->calls[0]['url'], PHP_URL_PATH));
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame('01-04-2026', $query['frdt']);
        $this->assertSame('30-09-2026', $query['todt']);
        parse_str((string) parse_url($mock->calls[1]['url'], PHP_URL_QUERY), $query);
        $this->assertSame('01-09-2026', $query['frdt']);
        $this->assertSame('30-09-2026', $query['todt']);
    }

    public function testHttp200ProviderRegistrationDateErrorIsNotSuccess(): void
    {
        $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"0","error":{"errorCode":"LG9024","errorMessage":"From date cannot be before date of registration"}}'],
            ['status' => 200, 'body' => json_encode($this->itcResponse(['igstTaxBal' => 4]))],
        ]);

        $result = $this->service()->fetch(
            '27ABCDE1234F1Z5',
            '092026',
            'user@example.com',
            $this->authHeaders(),
            '01-04-2026'
        );

        $this->assertFalse($result['ok']);
        $this->assertFalse($result['cash']['success']);
        $this->assertSame('LG9024', $result['cash']['provider_error_code']);
        $this->assertStringContainsString('From date cannot be before date of registration', $result['cash']['error']);
        $this->assertNull($result['balances']['cash']['igst']);
    }

    private function service(): GstLedgerBalanceService
    {
        $config = new GstApi();
        $config->productionBaseUrl = 'https://api.whitebooks.in';
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';
        $config->verifySSL = false;
        $config->timeout = 10;

        return new GstLedgerBalanceService($config);
    }

    private function authHeaders(): array
    {
        return [
            'gst_username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '203.0.113.9',
            'txn' => 'TXN-1',
        ];
    }

    private function cashResponse(array $closingBalances): array
    {
        return [
            'status_cd' => '1',
            'cl_bal' => $closingBalances,
        ];
    }

    private function itcResponse(array $closingBalances): array
    {
        return [
            'status_cd' => '1',
            'itcLdgDtls' => [
                'cl_bal' => $closingBalances,
            ],
        ];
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
                $this->calls[] = ['method' => $method, 'url' => $url, 'options' => $options];
                $response = array_shift($this->responses);
                if ($response === null) {
                    throw new RuntimeException('No mock response available');
                }

                return new class($response['status'], $response['body']) {
                    private int $statusCode;
                    private string $body;

                    public function __construct(int $statusCode, string $body)
                    {
                        $this->statusCode = $statusCode;
                        $this->body = $body;
                    }

                    public function getStatusCode(): int
                    {
                        return $this->statusCode;
                    }

                    public function getBody(): string
                    {
                        return $this->body;
                    }
                };
            }
        };

        Services::injectMock('curlrequest', $mock);

        return $mock;
    }
}
