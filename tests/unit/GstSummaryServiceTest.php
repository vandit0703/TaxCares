<?php

use App\Services\GSTSummaryService;
use App\Services\GSTApiService;
use Config\GstApi;
use CodeIgniter\Test\CIUnitTestCase;

final class GstSummaryServiceTest extends CIUnitTestCase
{
    public function testShortSummaryUsesRequiredQueryWithoutSmrytyp(): void
    {
        $config = $this->config();
        $api = new class($config) extends GSTApiService {
            public array $calls = [];

            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                $this->calls[] = compact('method', 'endpoint', 'ctx', 'jsonBody', 'step', 'filingId');
                return $this->formatResponse(200, true, 'ok', ['status_cd' => '1']);
            }
        };

        $result = (new GSTSummaryService($api, $config))->fetchSummary($this->context(), 0);

        self::assertTrue($result['success']);
        self::assertCount(1, $api->calls);
        parse_str((string) parse_url($api->calls[0]['endpoint'], PHP_URL_QUERY), $query);
        self::assertSame([
            'gstin' => '24BUUPM8510Q1ZR',
            'retperiod' => '112026',
            'email' => 'developer@example.test',
        ], $query);
        self::assertSame('GET', $api->calls[0]['method']);
        self::assertSame('https://api.whitebooks.in/gstr1/retsum', (string) parse_url($api->calls[0]['endpoint'], PHP_URL_SCHEME) . '://' . parse_url($api->calls[0]['endpoint'], PHP_URL_HOST) . parse_url($api->calls[0]['endpoint'], PHP_URL_PATH));
    }

    public function testLongSummaryAddsSmrytypL(): void
    {
        $config = $this->config();
        $api = new class($config) extends GSTApiService {
            public array $calls = [];

            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                $this->calls[] = compact('method', 'endpoint', 'ctx', 'jsonBody', 'step', 'filingId');
                return $this->formatResponse(200, true, 'ok', ['status_cd' => '1']);
            }
        };
        $context = $this->context();
        $context['smrytyp'] = 'L';

        (new GSTSummaryService($api, $config))->fetchSummary($context, 0);

        parse_str((string) parse_url($api->calls[0]['endpoint'], PHP_URL_QUERY), $query);
        self::assertSame('L', $query['smrytyp']);
    }

    public function testAlternateReturnPeriodIsSentWithoutChangingSelectedPeriod(): void
    {
        $config = $this->config();
        $api = new class($config) extends GSTApiService {
            public array $calls = [];
            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                $this->calls[] = compact('method', 'endpoint', 'ctx', 'jsonBody', 'step', 'filingId');
                return $this->formatResponse(200, true, 'ok', ['status_cd' => '1']);
            }
        };
        $context = $this->context();
        $context['ret_period'] = '042026';

        (new GSTSummaryService($api, $config))->fetchSummary($context, 0);

        parse_str((string) parse_url($api->calls[0]['endpoint'], PHP_URL_QUERY), $query);
        self::assertSame('042026', $query['retperiod']);
        self::assertSame('042026', $api->calls[0]['ctx']['ret_period']);
    }

    public function testInvalidPeriodIsRejectedBeforeApiCall(): void
    {
        $config = $this->config();
        $api = new class($config) extends GSTApiService {
            public int $calls = 0;

            public function executeRequest(string $method, string $endpoint, array $ctx, ?array $jsonBody = null, string $step = 'API_CALL', int $filingId = 0): array
            {
                $this->calls++;
                return $this->formatResponse(200, true, 'ok');
            }
        };
        $context = $this->context();
        $context['ret_period'] = '132026';

        $result = (new GSTSummaryService($api, $config))->fetchSummary($context, 0);

        self::assertSame(422, $result['status']);
        self::assertSame(0, $api->calls);
    }

    private function config(): GstApi
    {
        $config = new GstApi();
        $config->gstr1SummaryEndpoint = 'https://api.whitebooks.in/gstr1/retsum';
        $config->email = 'developer@example.test';
        return $config;
    }

    private function context(): array
    {
        return [
            'gstin' => '24BUUPM8510Q1ZR',
            'ret_period' => '112026',
            'email' => 'developer@example.test',
            'return_type' => 'GSTR1',
            'whitebooks_new_api' => true,
        ];
    }
}
