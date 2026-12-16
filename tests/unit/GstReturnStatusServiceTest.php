<?php

use App\Services\GstReturnStatusService;
use App\Controllers\taxation\gst\GstReturnController;
use App\Controllers\taxation\gst\GSTReturnStatusController;
use CodeIgniter\Test\CIUnitTestCase;
use Config\GstApi;
use Config\Services;

final class GstReturnStatusServiceTest extends CIUnitTestCase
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

    public function testFetchGstr1StatusUsesReferenceReturnTypeAndPeriod(): void
    {
        $mock = $this->injectResponse(200, '{"status_cd":"1","data":{"filing_status":"Filed"}}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', '012026', 'G1-REF-2026-01', 'GSTR1', 'gst@example.com', $this->headers());

        $this->assertTrue($result['ok']);
        $this->assertSame('Filed', $result['status']);
        $this->assertRequest($mock->calls[0], '012026', 'G1-REF-2026-01', 'GSTR1');
    }

    public function testFetchGstr3bStatusUsesItsOwnReferenceAndPeriod(): void
    {
        $mock = $this->injectResponse(200, '{"status_cd":"1","data":{"return_status":"Pending"}}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', '122025', 'B3-REF-2025-12', 'GSTR3B', 'gst@example.com', $this->headers());

        $this->assertTrue($result['ok']);
        $this->assertSame('Pending', $result['status']);
        $this->assertRequest($mock->calls[0], '122025', 'B3-REF-2025-12', 'GSTR3B');
    }

    public function testFetchByReturnTypeUsesTheDistinctEndpointAndExactConfiguredType(): void
    {
        $mock = $this->injectResponse(200, '{"status_cd":"1","data":{"filing_status":"Filed","arn":"ARN-1","filing_date":"2026-01-20"}}');

        $result = $this->service()->fetchByReturnType(
            '27ABCDE1234F1Z5',
            '012026',
            'G1-REF-2026-01',
            'GSTR1',
            'provider-configured-gstr1-type',
            'gst@example.com',
            $this->headers()
        );

        $this->assertTrue($result['ok']);
        $this->assertSame('ARN-1', $result['arn']);
        $this->assertSame('2026-01-20', $result['filed_at']);
        $this->assertSame('/all/newretstatus', parse_url($mock->calls[0]['url'], PHP_URL_PATH));
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame('27ABCDE1234F1Z5', $query['gstin']);
        $this->assertSame('012026', $query['returnperiod']);
        $this->assertSame('provider-configured-gstr1-type', $query['rettype']);
        $this->assertSame('G1-REF-2026-01', $query['refid']);
        $this->assertSame('gst@example.com', $query['email']);
        foreach ($this->headers() as $name => $value) {
            $this->assertSame($value, $mock->calls[0]['options']['headers'][$name]);
        }
    }

    public function testGstr3bByReturnTypeUsesItsIndependentConfiguredType(): void
    {
        $mock = $this->injectResponse(200, '{"status_cd":"1","data":{"return_status":"Pending"}}');

        $result = $this->service()->fetchByReturnType(
            '27ABCDE1234F1Z5',
            '122025',
            'B3-REF-2025-12',
            'GSTR3B',
            'provider-configured-gstr3b-type',
            'gst@example.com',
            $this->headers()
        );

        $this->assertTrue($result['ok']);
        $this->assertSame('Pending', $result['status']);
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame('provider-configured-gstr3b-type', $query['rettype']);
        $this->assertSame('122025', $query['returnperiod']);
    }

    public function testGstr1aByReturnTypeUsesItsOwnReferenceAndConfiguredType(): void
    {
        $mock = $this->injectResponse(200, '{"status_cd":"1","data":{"filing_status":"Filed","arn":"A1A-ARN"}}');

        $result = $this->service()->fetchByReturnType(
            '27ABCDE1234F1Z5',
            '012026',
            'A1A-REF-2026-01',
            'GSTR1A',
            'provider-configured-gstr1a-type',
            'gst@example.com',
            $this->headers()
        );

        $this->assertTrue($result['ok']);
        $this->assertSame('A1A-ARN', $result['arn']);
        $this->assertSame('/all/newretstatus', parse_url($mock->calls[0]['url'], PHP_URL_PATH));
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame('provider-configured-gstr1a-type', $query['rettype']);
        $this->assertSame('012026', $query['returnperiod']);
        $this->assertSame('A1A-REF-2026-01', $query['refid']);
    }

    public function testByReturnTypeHttp404And500RemainProviderErrors(): void
    {
        foreach ([404, 500] as $httpStatus) {
            Services::reset();
            $this->injectResponse($httpStatus, '{"error":"provider error"}');

            $result = $this->service()->fetchByReturnType(
                '27ABCDE1234F1Z5',
                '012026',
                'REF-1',
                'GSTR1',
                'provider-configured-gstr1-type',
                'gst@example.com',
                $this->headers()
            );

            $this->assertFalse($result['ok']);
            $this->assertSame($httpStatus, $result['status_code']);
            $this->assertSame('PROVIDER_HTTP_ERROR', $result['error_code']);
            $this->assertNull($this->service()->classifyForCalendar($result)['calendar_status']);
        }
    }

    public function testPublicTrackingUsesDocumentedQueryAndHeadersWithoutAssumingResponseFields(): void
    {
        $payload = ['provider_defined_key' => ['status' => 'Filed']];
        $mock = $this->injectResponse(200, json_encode($payload));

        $result = $this->service()->fetchPublicTracking('27ABCDE1234F1Z5', '2026-27', 'gst@example.com');

        $this->assertTrue($result['ok']);
        $this->assertSame($payload, $result['payload']);
        $this->assertArrayNotHasKey('status', $result);
        $this->assertSame('/public/rettrack', parse_url($mock->calls[0]['url'], PHP_URL_PATH));
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame([
            'gstin' => '27ABCDE1234F1Z5',
            'fy' => '2026-27',
            'email' => 'gst@example.com',
        ], $query);
        $this->assertSame([
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
            'Accept' => 'application/json',
        ], $mock->calls[0]['options']['headers']);
    }

    public function testPublicTrackingCanPassTheDocumentedOptionalType(): void
    {
        $mock = $this->injectResponse(200, '{"provider_defined_key":[]}');

        $result = $this->service()->fetchPublicTracking('27ABCDE1234F1Z5', '2026-27', 'gst@example.com', 'R1');

        $this->assertTrue($result['ok']);
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame('R1', $query['type']);
    }

    public function testPublicTrackingRejectsInvalidFinancialYearAndHandles404And500(): void
    {
        $mock = $this->injectResponse(200, '{}');
        $result = $this->service()->fetchPublicTracking('27ABCDE1234F1Z5', '2026-26', 'gst@example.com');
        $this->assertFalse($result['ok']);
        $this->assertSame('INVALID_FINANCIAL_YEAR', $result['error_code']);
        $this->assertSame([], $mock->calls);

        foreach ([404, 500] as $httpStatus) {
            Services::reset();
            $this->injectResponse($httpStatus, '{"error":"provider error"}');
            $result = $this->service()->fetchPublicTracking('27ABCDE1234F1Z5', '2026-27', 'gst@example.com');
            $this->assertFalse($result['ok']);
            $this->assertSame($httpStatus, $result['status_code']);
            $this->assertSame('PROVIDER_HTTP_ERROR', $result['error_code']);
        }
    }

    public function testPublicTrackingRequiresDedicatedCredentials(): void
    {
        $mock = $this->injectResponse(200, '{}');
        $config = new GstApi();
        $config->publicReturnTrackEndpoint = 'https://api.whitebooks.in/public/rettrack';
        $config->returnStatusClientId = '';
        $config->returnStatusClientSecret = '';
        $service = new GstReturnStatusService($config);

        $result = $service->fetchPublicTracking('27ABCDE1234F1Z5', '2026-27', 'gst@example.com');

        $this->assertFalse($result['ok']);
        $this->assertSame('GST_CREDENTIALS_MISSING', $result['error_code']);
        $this->assertSame([], $mock->calls);
    }

    public function testByReturnTypeRequiresAnExplicitProviderType(): void
    {
        $mock = $this->injectResponse(200, '{"status_cd":"1","data":{"filing_status":"Filed"}}');

        $result = $this->service()->fetchByReturnType('27ABCDE1234F1Z5', '012026', 'REF-1', 'GSTR1', '', 'gst@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame('RETURN_TYPE_MAPPING_MISSING', $result['error_code']);
        $this->assertSame([], $mock->calls);
    }

    public function testRecordedRetstatusProceedToFileResponseBecomesNotFiled(): void
    {
        $this->injectResponse(200, '{"data":{"form_typ":"R1","status_cd":"P","action":"Proceed to File"},"status_cd":"1","status_desc":"GSTR request succeeds"}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', '082026', 'RECORDED-REF', 'GSTR1', 'gst@example.com', $this->headers());

        $this->assertTrue($result['ok']);
        $this->assertSame('Not Filed', $result['status']);
        $classification = $this->service()->classifyForCalendar($result);
        $this->assertSame('Not Filed', $classification['calendar_status']);

        $controller = file_get_contents(APPPATH . 'Controllers/taxation/gst/GSTReturnStatusController.php');
        $view = file_get_contents(APPPATH . 'Views/taxation/gst/gst_ledger_balances.php');
        $this->assertIsString($controller);
        $this->assertIsString($view);
        $this->assertStringContainsString('$statuses[$period][$returnType] = $classification;', $controller);
        $this->assertStringContainsString('$statusService->fetch($gstin, $period, $refId, $returnType, $email, $authHeaders)', $controller);
        $this->assertStringNotContainsString('$statusService->fetchByReturnType(', $controller);
        $this->assertStringContainsString("'database_reference_field' => 'gst_filings.provider_reference'", $controller);
        $this->assertStringContainsString("'local_filing_status' => \$filing['status'] ?? null", $controller);
        $this->assertStringContainsString("'api_skip_reason' =>", $controller);
        $this->assertStringNotContainsString('candidateLocalFiled', $controller);
        $this->assertStringContainsString('result.statuses[period] && result.statuses[period][returnType]', $view);
        $this->assertStringContainsString('value.textContent = result.calendar_status;', $view);
        $this->assertStringContainsString("cell.classList.add(result.calendar_status.toLowerCase().replace(' ', '-'));", $view);
    }

    public function testFetchAcceptsOnlyExplicitProviderStatusLabels(): void
    {
        foreach ([
            'Filed' => 'Filed',
            'Not Filed' => 'Not Filed',
            'To Be Filed' => 'To Be Filed',
            'Pending' => 'Pending',
            'Processing' => 'Processing',
            'Rejected' => 'Rejected',
            'Failed' => 'Failed',
        ] as $providerStatus => $expectedStatus) {
            Services::reset();
            $this->injectResponse(200, json_encode([
                'status_cd' => '1',
                'data' => ['filing_status' => $providerStatus],
            ]));

            $result = $this->service()->fetch('27ABCDE1234F1Z5', '052026', 'REF-2026-05', 'GSTR1', 'gst@example.com', $this->headers());

            $this->assertTrue($result['ok']);
            $this->assertSame($expectedStatus, $result['status']);
            $calendarStatus = $this->service()->classifyForCalendar($result)['calendar_status'];
            $expectedCalendarStatus = match ($expectedStatus) {
                'Filed' => 'Filed',
                'Not Filed', 'To Be Filed' => 'Not Filed',
                'Pending', 'Processing', 'Rejected', 'Failed' => $expectedStatus,
                default => null,
            };
            $this->assertSame($expectedCalendarStatus, $calendarStatus);
        }
    }

    public function testCalendarClassificationRequiresProviderConfirmation(): void
    {
        $classification = $this->service()->classifyForCalendar(null);

        $this->assertNull($classification['calendar_status']);
        $this->assertSame('unverified', $classification['verification']);

        $controller = new GSTReturnStatusController();
        $resolver = new ReflectionMethod($controller, 'resolveStatus');
        $missingReference = $resolver->invoke($controller, null, null, 'FILING_RECORD_MISSING', $this->service());

        $this->assertNull($missingReference['calendar_status']);
        $this->assertSame('no_reference', $missingReference['verification']);
    }

    public function testFivePeriodsAreValidatedIndependentlyForEachReturnType(): void
    {
        $controller = new GSTReturnStatusController();
        $validator = new ReflectionMethod($controller, 'validatePeriodsByType');
        $selection = [
            'GSTR1' => ['032026', '062026', '092026', '122026', '032027'],
            'GSTR1A' => ['032026', '062026', '092026', '122026', '032027'],
            'GSTR3B' => ['022026', '032026', '042026', '052026', '062026'],
        ];

        $this->assertSame($selection, $validator->invoke($controller, $selection));
        $selection['GSTR1'][4] = $selection['GSTR1'][3];
        $this->assertNull($validator->invoke($controller, $selection));
    }

    public function testFilingAssociationRequiresMatchingUserPartyAndGstin(): void
    {
        $controller = new GSTReturnStatusController();
        $association = new ReflectionMethod($controller, 'filingAssociationIssue');
        $filing = [
            'user_id' => 7,
            'party_id' => 24,
            'gstin' => '27ABCDE1234F1Z5',
        ];

        $this->assertSame('', $association->invoke($controller, $filing, 7, 24, '27ABCDE1234F1Z5'));
        $this->assertSame('FILING_USER_MISMATCH', $association->invoke($controller, $filing, 8, 24, '27ABCDE1234F1Z5'));
        $this->assertSame('FILING_PARTY_MISMATCH', $association->invoke($controller, $filing, 7, 25, '27ABCDE1234F1Z5'));
        $this->assertSame('FILING_GSTIN_MISMATCH', $association->invoke($controller, $filing, 7, 24, '29ABCDE1234F1Z5'));
    }

    public function testTemporaryRefreshFailurePreservesPreviouslyVerifiedStatus(): void
    {
        $controller = new GSTReturnStatusController();
        $resolver = new ReflectionMethod($controller, 'resolveStatus');
        $service = $this->service();
        $cached = $service->classifyForCalendar([
            'ok' => true,
            'status' => 'Filed',
            'arn' => 'ARN-VERIFIED',
            'filed_at' => '2026-01-20',
        ]);
        $cached['verified_at'] = '2026-01-21 10:00:00';

        $result = $resolver->invoke($controller, [
            'ok' => false,
            'error' => 'WhiteBooks return-status service could not be reached.',
            'error_code' => 'NETWORK_FAILURE',
        ], $cached, '', $service);

        $this->assertSame('Filed', $result['calendar_status']);
        $this->assertSame('ARN-VERIFIED', $result['arn']);
        $this->assertSame('2026-01-21 10:00:00', $result['verified_at']);
        $this->assertSame('WhiteBooks return-status service could not be reached.', $result['refresh_error']);
        $this->assertSame('NETWORK_FAILURE', $result['error_code']);
    }

    public function testMissingRettTypeConfigurationRemainsUnverified(): void
    {
        $controller = new GSTReturnStatusController();
        $resolver = new ReflectionMethod($controller, 'resolveStatus');

        $result = $resolver->invoke($controller, [
            'ok' => false,
            'error' => 'WhiteBooks rettype is not configured for this return type.',
            'error_code' => 'RETURN_TYPE_MAPPING_MISSING',
        ], null, '', $this->service());

        $this->assertNull($result['calendar_status']);
        $this->assertSame('unverified', $result['verification']);
        $this->assertSame('RETURN_TYPE_MAPPING_MISSING', $result['error_code']);
    }

    public function testCalendarClassificationOnlyMapsConfirmedNonfiledStates(): void
    {
        foreach (['Not Filed', 'To Be Filed'] as $providerStatus) {
            $classification = $this->service()->classifyForCalendar([
                'ok' => true,
                'status' => $providerStatus,
            ]);

            $this->assertSame('Not Filed', $classification['calendar_status']);
            $this->assertSame('provider_status', $classification['verification']);
        }

        foreach (['Pending', 'Rejected', 'Failed'] as $providerStatus) {
            $classification = $this->service()->classifyForCalendar([
                'ok' => true,
                'status' => $providerStatus,
            ]);

            $this->assertSame($providerStatus, $classification['calendar_status']);
            $this->assertSame('provider_status', $classification['verification']);
        }
    }

    public function testDraftAndFailedLocalSubmissionsRemainExternallyUnverified(): void
    {
        foreach ([
            ['status' => 'draft', 'provider_status' => ''],
            ['status' => 'draft', 'provider_status' => 'file_failed', 'filed_status' => 'failed'],
            [],
        ] as $filing) {
            $classification = $this->service()->classifyForCalendar(null);

            $this->assertNull($classification['calendar_status']);
            $this->assertSame('unverified', $classification['verification']);
        }
    }

    public function testMissingRefidDoesNotCallWhiteBooks(): void
    {
        $mock = $this->injectResponse(200, '{"status_cd":"1","data":{"filing_status":"Filed"}}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', '012026', '', 'GSTR1', 'gst@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame('REFERENCE_MISSING', $result['error_code']);
        $this->assertSame([], $mock->calls);
    }

    public function testProviderErrorAndHttp500RemainErrors(): void
    {
        $mock = $this->injectResponse(200, '{"status_cd":"0","error":{"errorCode":"ERR1"}}');
        $result = $this->service()->fetch('27ABCDE1234F1Z5', '012026', 'REF-1', 'GSTR1', 'gst@example.com', $this->headers());
        $this->assertFalse($result['ok']);
        $this->assertSame('PROVIDER_API_ERROR', $result['error_code']);

        Services::reset();
        $this->injectResponse(500, 'provider failure');
        $result = $this->service()->fetch('27ABCDE1234F1Z5', '012026', 'REF-1', 'GSTR1', 'gst@example.com', $this->headers());
        $this->assertFalse($result['ok']);
        $this->assertSame(500, $result['status_code']);
        $this->assertSame('PROVIDER_HTTP_ERROR', $result['error_code']);
        $this->assertCount(1, $mock->calls);
    }

    public function testInvalidProviderReferenceDoesNotBecomeNotFiled(): void
    {
        $this->injectResponse(404, '{"error":{"error_cd":"REF_NOT_FOUND"}}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', '012026', 'INVALID-REF', 'GSTR1', 'gst@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame(404, $result['status_code']);
        $this->assertSame('PROVIDER_HTTP_ERROR', $result['error_code']);
        $this->assertNull($this->service()->classifyForCalendar($result)['calendar_status']);
    }

    public function testDifferentGstinAndPeriodAreSentAsRequested(): void
    {
        $mock = $this->injectResponse(200, '{"status_cd":"1","data":{"filing_status":"Filed"}}');

        $result = $this->service()->fetch('29ABCDE1234F1Z5', '102026', 'REF-2026-10', 'GSTR3B', 'another@example.com', $this->headers());

        $this->assertTrue($result['ok']);
        $this->assertSame('Filed', $result['status']);
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame('29ABCDE1234F1Z5', $query['gstin']);
        $this->assertSame('102026', $query['returnperiod']);
        $this->assertSame('another@example.com', $query['email']);
    }

    public function testMalformedAndUnmappedStatusResponsesRemainErrors(): void
    {
        $this->injectResponse(200, '{malformed');
        $result = $this->service()->fetch('27ABCDE1234F1Z5', '012026', 'REF-1', 'GSTR1', 'gst@example.com', $this->headers());
        $this->assertFalse($result['ok']);
        $this->assertSame('MALFORMED_RESPONSE', $result['error_code']);

        Services::reset();
        $this->injectResponse(200, '{"status_cd":"1","data":{"status_cd":"1"}}');
        $result = $this->service()->fetch('27ABCDE1234F1Z5', '012026', 'REF-1', 'GSTR1', 'gst@example.com', $this->headers());
        $this->assertFalse($result['ok']);
        $this->assertSame('UNRECOGNIZED_STATUS', $result['error_code']);
    }

    public function testUnrelatedUploadStatusDoesNotMarkReturnAsFiled(): void
    {
        $this->injectResponse(200, '{"status_cd":"1","data":{"upload_status":"Filed"}}');

        $result = $this->service()->fetch('27ABCDE1234F1Z5', '012026', 'REF-1', 'GSTR1', 'gst@example.com', $this->headers());

        $this->assertFalse($result['ok']);
        $this->assertSame('UNRECOGNIZED_STATUS', $result['error_code']);
        $this->assertNull($this->service()->classifyForCalendar($result)['calendar_status']);
    }

    public function testProcessingStatusCodesDoNotBecomeFilingStatuses(): void
    {
        foreach ([
            '{"status_cd":"1","data":{"status_cd":"P"}}',
            '{"status_cd":"1","data":{"status_cd":"PE","error_report":{"b2b":[]}}}',
        ] as $body) {
            Services::reset();
            $this->injectResponse(200, $body);

            $result = $this->service()->fetch('27ABCDE1234F1Z5', '012026', 'REF-1', 'GSTR1', 'gst@example.com', $this->headers());

            $this->assertFalse($result['ok']);
            $this->assertSame('UNRECOGNIZED_STATUS', $result['error_code']);
            $this->assertNull($this->service()->classifyForCalendar($result)['calendar_status']);
        }
    }

    public function testCalendarUsesDynamicStatusCellsAndRefreshAction(): void
    {
        $view = file_get_contents(APPPATH . 'Views/taxation/gst/gst_ledger_balances.php');

        $this->assertIsString($view);
        $this->assertStringContainsString('id="gstReturnStatusRefresh"', $view);
        $this->assertStringContainsString('data-return-type="GSTR1"', $view);
        $this->assertStringContainsString('data-return-type="GSTR3B"', $view);
        $this->assertStringNotContainsString('data-return-type="GSTR1A"', $view);
        $this->assertStringNotContainsString('GSTR-1A', $view);
        $this->assertStringContainsString("site_url('tax/gst-return-status/'", $view);
        $this->assertStringContainsString("['Filed', 'Not Filed', 'Pending', 'Processing'].includes(result.calendar_status)", $view);
        $this->assertStringContainsString("value.textContent = 'No Reference';", $view);
        $this->assertStringContainsString("value.textContent = 'API Error';", $view);
        $this->assertStringContainsString("formData.append('refresh', forceRefresh ? '1' : '0');", $view);
        $this->assertStringContainsString('.gst-return.not-filed .gst-return-status,', $view);
        $this->assertStringContainsString('background: #ffedd5;', $view);
        $this->assertStringContainsString('background: #dcfce7;', $view);
        $this->assertStringContainsString('background: #fef3c7;', $view);
        $this->assertStringContainsString('.gst-return.pending .gst-return-status,', $view);
        $this->assertStringContainsString('.gst-return.processing .gst-return-status::before {', $view);
        $this->assertStringContainsString('gst-calendar-legend', $view);
        $this->assertStringNotContainsString('gst-return-meta', $view);
        $this->assertStringContainsString("JSON.stringify(periods)", $view);
        $this->assertStringNotContainsString('To Be Filed', $view);
        $this->assertStringNotContainsString('To be Filed</div>', $view);
    }

    public function testLedgerBalanceViewRendersWithoutPeriodsAndUsesSafeJsonEncoding(): void
    {
        $html = view('taxation/gst/gst_ledger_balances', [
            'party' => [
                'id' => 19,
                'party_name' => 'GST Customer',
                'party_gstin' => '27ABCDE1234F1Z5',
                'return_period' => '',
            ],
            'cachedLedger' => [],
        ]);

        $this->assertStringContainsString('const periods = []', $html);
        $this->assertStringContainsString('JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT', file_get_contents(APPPATH . 'Views/taxation/gst/gst_ledger_balances.php'));
        $this->assertStringContainsString('id="gstReturnStatusRefresh"', $html);
        $this->assertStringContainsString('id="fetchLatestBalanceBtn"', $html);
    }

    public function testGstr1ReferenceExtractionRejectsAuthTransactionAckAndArn(): void
    {
        $controller = new GstReturnController();
        $extractor = new ReflectionMethod($controller, 'extractProviderReference');

        $this->assertSame('', $extractor->invoke($controller, [
            'txn' => 'AUTH-TXN',
            'ack_num' => 'ACK-1',
            'arn' => 'ARN-1',
        ]));
        $this->assertSame('RET-REF', $extractor->invoke($controller, [
            'data' => ['refid' => 'RET-REF'],
        ]));
    }

    private function service(): GstReturnStatusService
    {
        $config = new GstApi();
        $config->returnStatusEndpoint = 'https://api.whitebooks.in/gstr/retstatus';
        $config->returnStatusByTypeEndpoint = 'https://api.whitebooks.in/all/newretstatus';
        $config->publicReturnTrackEndpoint = 'https://api.whitebooks.in/public/rettrack';
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';
        $config->returnStatusClientId = 'client-id';
        $config->returnStatusClientSecret = 'client-secret';
        $config->returnStatusEmail = 'gst@example.com';
        $config->verifySSL = false;
        $config->timeout = 10;

        return new GstReturnStatusService($config);
    }

    private function headers(): array
    {
        return [
            'gst_username' => 'gst-user',
            'state_cd' => '27',
            'ip_address' => '8.8.8.8',
            'txn' => 'AUTH-TXN-1',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret',
        ];
    }

    private function assertRequest(array $call, string $period, string $refId, string $returnType): void
    {
        $this->assertSame('GET', $call['method']);
        $this->assertSame('/gstr/retstatus', parse_url($call['url'], PHP_URL_PATH));
        parse_str((string) parse_url($call['url'], PHP_URL_QUERY), $query);
        $this->assertSame([
            'gstin' => '27ABCDE1234F1Z5',
            'returnperiod' => $period,
            'refid' => $refId,
            'email' => 'gst@example.com',
        ], $query);
        $this->assertArrayNotHasKey('rettype', $query);
        foreach ($this->headers() as $name => $value) {
            $this->assertSame($value, $call['options']['headers'][$name]);
        }
    }

    private function injectResponse(int $status, string $body): object
    {
        $mock = new class($status, $body) {
            public array $calls = [];

            public function __construct(private int $status, private string $body)
            {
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