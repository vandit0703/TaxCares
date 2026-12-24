<?php

use App\Controllers\taxation\gst\GSTReportsController;
use App\Models\GstPartyModel;
use App\Services\GstRequestContextResolver;
use App\Services\GSTSummaryService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Services;

final class GstReportsControllerTest extends CIUnitTestCase
{
    protected function tearDown(): void
    {
        Services::session()->remove(['user_id', 'gst_gstr1_report_cache']);
        Services::reset();
        parent::tearDown();
    }

    public function testValidResolvedAuthenticationContextIsForwardedToSummaryService(): void
    {
        Services::session()->set('user_id', 42);
        Services::request()->setGlobal('get', [
            'party_id' => '10',
            'retperiod' => '112026',
            'smrytyp' => '',
            'refresh' => '0',
        ]);

        $partyModel = new class extends GstPartyModel {
            public function __construct() {}
            public function getPartyForUser(int $partyId, int $userId): ?array
            {
                return $partyId === 10 && $userId === 42
                    ? ['id' => 10, 'user_id' => 42, 'party_gstin' => '24BUUPM8510Q1ZR']
                    : null;
            }
        };

        $resolver = new class extends GstRequestContextResolver {
            public function __construct() {}
            public function resolve(array $party, array $filing = [], int $expectedUserId = 0): array
            {
                return [
                    'ok' => true,
                    'context' => [
                        'gstin' => '24BUUPM8510Q1ZR',
                        'ret_period' => '112026',
                        'email' => 'developer@example.test',
                        'gst_username' => 'gst-user',
                        'state_cd' => '24',
                        'ip_address' => '203.0.113.9',
                        'txn' => 'SAVED-TXN-123',
                        'client_id' => 'client-id',
                        'client_secret' => 'client-secret',
                        'auth_valid' => true,
                        'whitebooks_new_api' => true,
                    ],
                    'error' => '',
                    'error_code' => '',
                ];
            }
        };

        $summary = new class extends GSTSummaryService {
            public array $context = [];
            public function __construct() {}
            public function fetchSummary(array $ctx, int $filingId = 0): array
            {
                $this->context = $ctx;
                return ['status' => 200, 'success' => true, 'data' => ['status_cd' => '1']];
            }
        };

        $controller = new class($partyModel, $resolver, $summary) extends GSTReportsController {
            public function __construct(
                private GstPartyModel $partyModel,
                private GstRequestContextResolver $resolver,
                private GSTSummaryService $summary
            ) {}
            protected function partyModel(): GstPartyModel { return $this->partyModel; }
            protected function contextResolver(): GstRequestContextResolver { return $this->resolver; }
            protected function summaryService(): GSTSummaryService { return $this->summary; }
        };
        $controller->initController(Services::request(), Services::response(), Services::logger());

        $response = $controller->summary();
        $body = json_decode($response->getBody(), true);

        self::assertSame(200, $response->getStatusCode());
        self::assertTrue($body['ok']);
        self::assertSame('SAVED-TXN-123', $summary->context['txn']);
        self::assertSame('24BUUPM8510Q1ZR', $summary->context['gstin']);
        self::assertSame('112026', $summary->context['ret_period']);
        self::assertSame('gst-user', $summary->context['gst_username']);
        self::assertSame('24', $summary->context['state_cd']);
        self::assertSame('203.0.113.9', $summary->context['ip_address']);
    }

    public function testExpiredAuthenticationDoesNotCallSummaryService(): void
    {
        Services::session()->set('user_id', 42);
        Services::request()->setGlobal('get', [
            'party_id' => '10',
            'retperiod' => '112026',
            'smrytyp' => '',
            'refresh' => '0',
        ]);

        $partyModel = new class extends GstPartyModel {
            public function __construct() {}
            public function getPartyForUser(int $partyId, int $userId): ?array
            {
                return ['id' => 10, 'user_id' => 42, 'party_gstin' => '24BUUPM8510Q1ZR'];
            }
        };
        $resolver = new class extends GstRequestContextResolver {
            public function __construct() {}
            public function resolve(array $party, array $filing = [], int $expectedUserId = 0): array
            {
                return [
                    'ok' => false,
                    'context' => [],
                    'error' => 'GST authentication has expired. Re-authenticate this party.',
                    'error_code' => 'GST_AUTH_EXPIRED',
                ];
            }
        };
        $summary = new class extends GSTSummaryService {
            public int $calls = 0;
            public function __construct() {}
            public function fetchSummary(array $ctx, int $filingId = 0): array
            {
                $this->calls++;
                return ['status' => 200, 'success' => true, 'data' => []];
            }
        };

        $controller = new class($partyModel, $resolver, $summary) extends GSTReportsController {
            public function __construct(
                private GstPartyModel $partyModel,
                private GstRequestContextResolver $resolver,
                private GSTSummaryService $summary
            ) {}
            protected function partyModel(): GstPartyModel { return $this->partyModel; }
            protected function contextResolver(): GstRequestContextResolver { return $this->resolver; }
            protected function summaryService(): GSTSummaryService { return $this->summary; }
        };
        $controller->initController(Services::request(), Services::response(), Services::logger());

        $response = $controller->summary();
        $body = json_decode($response->getBody(), true);

        self::assertSame(401, $response->getStatusCode());
        self::assertSame('GST_AUTH_EXPIRED', $body['error_code']);
        self::assertSame('GST authentication has expired. Re-authenticate this party.', $body['message']);
        self::assertSame(0, $summary->calls);
    }
}
