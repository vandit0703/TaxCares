<?php

use App\Services\Gstr3bManagedService;
use App\Services\GstLedgerBalanceService;
use App\Controllers\taxation\gst\GstReturnController;
use CodeIgniter\Test\CIUnitTestCase;
use Config\GstApi;
use Config\Services;

final class Gstr3bManagedServiceTest extends CIUnitTestCase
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

    public function testGstApiLoadsSelectedProductionCredentialPairAndEmail(): void
    {
        $config = new GstApi();

        $this->assertFalse($config->useSandbox);
        $this->assertSame('GST_PRODUCTION_CLIENT_ID + GST_PRODUCTION_CLIENT_SECRET', $config->clientCredentialSource);
        $this->assertTrue($config->clientCredentialsComplete);
        $this->assertTrue(hash_equals((string) env('GST_PRODUCTION_CLIENT_ID', ''), $config->clientId));
        $this->assertTrue(hash_equals((string) env('GST_PRODUCTION_CLIENT_SECRET', ''), $config->clientSecret));
        $this->assertSame('GST_PRODUCTION_EMAIL', $config->emailCredentialSource);
        $this->assertTrue(hash_equals((string) env('GST_PRODUCTION_EMAIL', ''), $config->email));
    }

    public function testGstApiDoesNotMixPartialProductionPairWithLegacyCredentials(): void
    {
        $keys = ['GST_MODE', 'GST_PRODUCTION_CLIENT_ID', 'GST_PRODUCTION_CLIENT_SECRET', 'gstApi.clientId', 'gstApi.clientSecret'];
        $original = [];
        foreach ($keys as $key) {
            $original[$key] = array_key_exists($key, $_ENV) ? ['present' => true, 'value' => $_ENV[$key]] : ['present' => false];
        }

        try {
            $_ENV['GST_MODE'] = 'production';
            $_ENV['GST_PRODUCTION_CLIENT_ID'] = 'production-client-id';
            $_ENV['GST_PRODUCTION_CLIENT_SECRET'] = '';
            $_ENV['gstApi.clientId'] = 'legacy-client-id';
            $_ENV['gstApi.clientSecret'] = 'legacy-client-secret';

            $config = new GstApi();

            $this->assertSame('production-client-id', $config->clientId);
            $this->assertSame('', $config->clientSecret);
            $this->assertSame('GST_PRODUCTION_CLIENT_ID + GST_PRODUCTION_CLIENT_SECRET', $config->clientCredentialSource);
            $this->assertFalse($config->clientCredentialsComplete);
        } finally {
            foreach ($original as $key => $state) {
                if ($state['present']) {
                    $_ENV[$key] = $state['value'];
                } else {
                    unset($_ENV[$key]);
                }
            }
        }
    }

    public function testBuildSavePayloadMapsEcoDetailsFromProviderSnapshot(): void
    {
        $service = new Gstr3bManagedService($this->config());
        $payload = $service->buildSavePayloadFromDataset($this->datasetWithTables(), '27ABCDE1234F1Z5', '092026', [
            'sup_details' => [],
            'eco_dtls' => [
                'eco_sup' => ['txval' => 120.5, 'iamt' => 6.03, 'camt' => 0, 'samt' => 0, 'csamt' => 1],
                'eco_reg_sup' => ['txval' => 80, 'iamt' => 4, 'camt' => 0, 'samt' => 0, 'csamt' => 0],
            ],
        ]);

        $this->assertSame([
            'eco_sup' => ['txval' => 120.5, 'iamt' => 6.03, 'camt' => 0.0, 'samt' => 0.0, 'csamt' => 1.0],
            'eco_reg_sup' => ['txval' => 80.0, 'iamt' => 4.0, 'camt' => 0.0, 'samt' => 0.0, 'csamt' => 0.0],
        ], $payload['eco_dtls']);
    }

    public function testBuildSavePayloadUsesOnlyDocumentedInterestAndLateFeeTaxHeads(): void
    {
        $dataset = $this->datasetWithTables();
        foreach ($dataset['sections'][0]['tables'] as &$table) {
            if ($table['id'] === 'g3b-table-interest') {
                $table['rows'] = [
                    ['tax_head' => 'Integrated Tax', 'interest_amount' => 10, 'late_fee_amount' => 1],
                    ['tax_head' => 'Central Tax', 'interest_amount' => 20, 'late_fee_amount' => 2],
                    ['tax_head' => 'State/UT Tax', 'interest_amount' => 30, 'late_fee_amount' => 3],
                    ['tax_head' => 'Cess', 'interest_amount' => 40, 'late_fee_amount' => 4],
                ];
            }
        }
        unset($table);
        $payload = (new Gstr3bManagedService($this->config()))
            ->buildSavePayloadFromDataset($dataset, '27ABCDE1234F1Z5', '092026');

        $this->assertSame(['iamt', 'camt', 'samt', 'csamt'], array_keys($payload['intr_ltfee']['intr_details']));
        $this->assertSame(['iamt', 'camt', 'samt', 'csamt'], array_keys($payload['intr_ltfee']['ltfee_details']));
        $this->assertSame(['iamt' => 10.0, 'camt' => 20.0, 'samt' => 30.0, 'csamt' => 40.0], $payload['intr_ltfee']['intr_details']);
        $this->assertSame(['iamt' => 1.0, 'camt' => 2.0, 'samt' => 3.0, 'csamt' => 4.0], $payload['intr_ltfee']['ltfee_details']);
    }

    public function testBuildSavePayloadUsesDocumentedSupplyTaxHeadsWithoutChangingAmounts(): void
    {
        $dataset = $this->datasetWithTables();
        foreach ($dataset['sections'][0]['tables'] as &$table) {
            if ($table['id'] === 'g3b-table-31') {
                $table['rows'] = [
                    ['nature' => 'Outward taxable supplies', 'taxable_value' => 100, 'igst' => 10, 'cgst' => 20, 'sgst' => 30, 'cess' => 40],
                    ['nature' => 'Zero rated supplies', 'taxable_value' => 200, 'igst' => 50, 'cgst' => 60, 'sgst' => 70, 'cess' => 80],
                    ['nature' => 'Nil/exempt supplies', 'taxable_value' => 300, 'igst' => 90, 'cgst' => 100, 'sgst' => 110, 'cess' => 120],
                    ['nature' => 'Reverse charge supplies', 'taxable_value' => 400, 'igst' => 130, 'cgst' => 140, 'sgst' => 150, 'cess' => 160],
                    ['nature' => 'Non-GST outward supplies', 'taxable_value' => 500, 'igst' => 170, 'cgst' => 180, 'sgst' => 190, 'cess' => 200],
                ];
            }
        }
        unset($table);
        $payload = (new Gstr3bManagedService($this->config()))
            ->buildSavePayloadFromDataset($dataset, '27ABCDE1234F1Z5', '092026');

        $this->assertSame(['txval', 'iamt', 'camt', 'samt', 'csamt'], array_keys($payload['sup_details']['osup_det']));
        $this->assertSame(['txval', 'iamt', 'csamt'], array_keys($payload['sup_details']['osup_zero']));
        $this->assertSame(['txval'], array_keys($payload['sup_details']['osup_nil_exmp']));
        $this->assertSame(['txval', 'iamt', 'camt', 'samt', 'csamt'], array_keys($payload['sup_details']['isup_rev']));
        $this->assertSame(['txval'], array_keys($payload['sup_details']['osup_nongst']));
        $this->assertSame(['txval' => 100.0, 'iamt' => 10.0, 'camt' => 20.0, 'samt' => 30.0, 'csamt' => 40.0], $payload['sup_details']['osup_det']);
        $this->assertSame(['txval' => 200.0, 'iamt' => 50.0, 'csamt' => 80.0], $payload['sup_details']['osup_zero']);
        $this->assertSame(['txval' => 300.0], $payload['sup_details']['osup_nil_exmp']);
        $this->assertSame(['txval' => 400.0, 'iamt' => 130.0, 'camt' => 140.0, 'samt' => 150.0, 'csamt' => 160.0], $payload['sup_details']['isup_rev']);
        $this->assertSame(['txval' => 500.0], $payload['sup_details']['osup_nongst']);
    }

    public function testPrepareFilingPreservesRetsaveErrorAndStopsAfterFailure(): void
    {
        $providerBody = '{"status_cd":"0","error":{"error_cd":"RET123","message":"Missing mandatory field"}}';
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","r3bautopop":{"liabitc":{"available":true}}}'],
            ['status' => 200, 'body' => $providerBody],
        ]);
        $config = $this->config();
        $config->gstr3bAutoLiabilityEndpoint = 'https://api.whitebooks.in/gstr3b/autoliab';
        $config->saveGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retsave';
        $service = new Gstr3bManagedService($config);
        $dataset = $this->datasetWithTables();
        $dataset['sections'][0]['tables'][0]['rows'] = [[
            'nature' => 'Outward taxable supplies',
            'taxable_value' => 125,
            'igst' => 7,
            'cgst' => 3,
            'sgst' => 3,
            'cess' => 1,
        ]];
        $payload = $service->buildSavePayloadFromDataset($dataset, '27ABCDE1234F1Z5', '092026', [
            'sup_details' => [],
            'eco_dtls' => [
                'eco_sup' => ['txval' => 10, 'iamt' => 1, 'camt' => 0, 'samt' => 0, 'csamt' => 0],
                'eco_reg_sup' => ['txval' => 5, 'iamt' => 0, 'camt' => 0, 'samt' => 0, 'csamt' => 0],
            ],
        ]);

        $result = $service->prepareFiling($this->context(), $payload);

        $this->assertFalse($result['ok']);
        $this->assertSame('RETSAVE', $result['step']);
        $this->assertSame('RET123', $result['error_code']);
        $this->assertSame('Missing mandatory field', $result['error']);
        $this->assertSame($providerBody, $result['raw']);
        $this->assertCount(2, $mock->calls);
        $this->assertSame('PUT', $mock->calls[1]['method']);
        $this->assertSame('https://api.whitebooks.in/gstr3b/retsave?email=user%40example.com', $mock->calls[1]['url']);

        $headers = $mock->calls[1]['options']['headers'];
        foreach (['gstin', 'ret_period', 'gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $header) {
            $this->assertArrayHasKey($header, $headers);
        }
        foreach (['APIId', 'APISecret', 'CustomerId', 'clientid', 'client-secret', 'username', 'state-cd'] as $header) {
            $this->assertArrayNotHasKey($header, $headers);
        }

        $body = $mock->calls[1]['options']['json'];
        $this->assertSame(['gstin', 'ret_period', 'sup_details', 'inter_sup', 'itc_elg', 'inward_sup', 'intr_ltfee', 'eco_dtls'], array_keys($body));
        $this->assertSame(125.0, $body['sup_details']['osup_det']['txval']);
        $this->assertSame(7.0, $body['sup_details']['osup_det']['iamt']);
        $this->assertSame(['txval', 'iamt', 'camt', 'samt', 'csamt'], array_keys($body['sup_details']['osup_det']));
        $this->assertSame(['txval', 'iamt', 'csamt'], array_keys($body['sup_details']['osup_zero']));
        $this->assertSame(['txval'], array_keys($body['sup_details']['osup_nil_exmp']));
        $this->assertSame(['txval', 'iamt', 'camt', 'samt', 'csamt'], array_keys($body['sup_details']['isup_rev']));
        $this->assertSame(['txval'], array_keys($body['sup_details']['osup_nongst']));
        $this->assertSame(['iamt', 'camt', 'samt', 'csamt'], array_keys($body['intr_ltfee']['intr_details']));
        $this->assertSame(['iamt', 'camt', 'samt', 'csamt'], array_keys($body['intr_ltfee']['ltfee_details']));
        $this->assertSame(10.0, $body['eco_dtls']['eco_sup']['txval']);
        $this->assertSame(5.0, $body['eco_dtls']['eco_reg_sup']['txval']);
        $this->assertArrayNotHasKey('tx_pmt', $body);
    }

    public function testSavePreparedPayloadPreservesTheObservedRetsaveFailure(): void
    {
        $providerBody = '{"status_cd":"0","error":{"error_cd":"RT-3BAS1059","message":"Please save your form again and then try to Proceed with offset."}}';
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => $providerBody],
        ]);
        $config = $this->config();
        $config->saveGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retsave';
        $service = new Gstr3bManagedService($config);

        $result = $service->savePreparedPayload($this->context(), $this->validSavePayload());

        $this->assertFalse($result['ok']);
        $this->assertSame(200, $result['status_code']);
        $this->assertSame('RT-3BAS1059', $result['error_code']);
        $this->assertSame('Please save your form again and then try to Proceed with offset.', $result['error']);
        $this->assertSame($providerBody, $result['raw']);
        $this->assertSame(
            'https://api.whitebooks.in/gstr3b/retsave?email=user%40example.com',
            $mock->calls[0]['url']
        );
        $this->assertSame($this->validSavePayload(), $mock->calls[0]['options']['json']);
        $headers = $mock->calls[0]['options']['headers'];
        foreach (['gstin', 'ret_period', 'gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $name) {
            $this->assertSame($this->context()[$name], $headers[$name]);
        }
    }

    public function testSavePreparedPayloadAcceptsSuccessfulRetsaveResponse(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","reference_id":"SAVE-3B-1"}'],
        ]);
        $config = $this->config();
        $config->saveGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retsave';
        $service = new Gstr3bManagedService($config);

        $result = $service->savePreparedPayload($this->context(), $this->validSavePayload());

        $this->assertTrue($result['ok']);
        $this->assertSame('SAVE-3B-1', $result['data']['reference_id']);
        $this->assertSame('PUT', $mock->calls[0]['method']);
        $this->assertSame($this->validSavePayload(), $mock->calls[0]['options']['json']);
    }

    public function testSavePreparedPayloadRequiresExplicitProviderSuccessStatus(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"reference_id":"SAVE-3B-UNCONFIRMED"}'],
        ]);
        $config = $this->config();
        $config->saveGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retsave';
        $service = new Gstr3bManagedService($config);

        $result = $service->savePreparedPayload($this->context(), $this->validSavePayload());

        $this->assertFalse($result['ok']);
        $this->assertSame(200, $result['status_code']);
        $this->assertSame('', $result['error_code']);
        $this->assertCount(1, $mock->calls);
    }

    public function testSavePreparedPayloadRejectsInvalidPeriodAndMismatchedContextBeforeRequest(): void
    {
        $mock = $this->injectResponses([]);
        $config = $this->config();
        $config->saveGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retsave';
        $service = new Gstr3bManagedService($config);
        $context = $this->context();
        $context['ret_period'] = '2026-09';
        $payload = $this->validSavePayload();
        $payload['ret_period'] = '2026-09';

        $result = $service->savePreparedPayload($context, $payload);

        $this->assertFalse($result['ok']);
        $this->assertSame('INVALID_RETURN_PERIOD', $result['error_code']);
        $this->assertCount(0, $mock->calls);

        $context = $this->context();
        $context['state_cd'] = '24';
        $result = $service->savePreparedPayload($context, $this->validSavePayload());

        $this->assertFalse($result['ok']);
        $this->assertSame('GSTIN_STATE_MISMATCH', $result['error_code']);
        $this->assertCount(0, $mock->calls);

        $payload = $this->validSavePayload();
        $payload['ret_period'] = '102026';
        $result = $service->savePreparedPayload($this->context(), $payload);

        $this->assertFalse($result['ok']);
        $this->assertSame('REQUEST_CONTEXT_MISMATCH', $result['error_code']);
        $this->assertCount(0, $mock->calls);
    }

    public function testRetSaveDiagnosticRedactsSensitiveFieldsAndValues(): void
    {
        $service = new Gstr3bManagedService($this->config());
        $redactor = new ReflectionMethod($service, 'redactRetSaveDiagnosticValue');

        $result = $redactor->invoke($service, [
            'gstin' => '27ABCDE1234F1Z5',
            'message' => 'Provider echoed client-secret-value',
        ], '', ['client-secret-value']);

        $this->assertSame('[REDACTED]', $result['gstin']);
        $this->assertSame('Provider echoed [REDACTED]', $result['message']);
        $this->assertStringNotContainsString('client-secret-value', json_encode($result));
    }

    public function testRetsaveFailureDoesNotShowSavedStatusFromStaleSummary(): void
    {
        $controller = new GstReturnController();
        $workflowBuilder = new ReflectionMethod($controller, 'buildGstr3bWorkflowState');
        $steps = $workflowBuilder->invoke($controller, [], [
            'provider_status' => 'retsave_failed',
            'provider_error_message' => 'Please save your form again and then try to Proceed with offset.',
            'provider_reference' => '',
            'gstin' => '27ABCDE1234F1Z5',
            'filing_period' => '092026',
        ], [
            'initial_retsum' => ['status_cd' => '1'],
        ]);
        $returnStatus = array_values(array_filter($steps, static fn (array $step): bool => $step['label'] === 'Return Status'))[0];

        $this->assertSame('pending', $returnStatus['state']);
        $this->assertSame('Waiting for successful save', $returnStatus['text']);
    }

    public function testRetsaveFailureBlocksOffsetEvenWhenOldSnapshotExists(): void
    {
        $controller = new GstReturnController();
        $offsetAllowed = new ReflectionMethod($controller, 'gstr3bOffsetAllowed');
        $paymentReady = new ReflectionMethod($controller, 'gstr3bPaymentSummaryIsReady');

        $this->assertFalse($offsetAllowed->invoke($controller, ['provider_status' => 'retsave_failed']));
        $this->assertFalse($offsetAllowed->invoke($controller, ['provider_status' => 'retstatus_failed']));
        $this->assertTrue($offsetAllowed->invoke($controller, ['provider_status' => 'ready_for_payment']));
        $this->assertTrue($offsetAllowed->invoke($controller, ['provider_status' => 'offset_failed']));
        $this->assertFalse($paymentReady->invoke($controller, ['provider_status' => 'retsave_failed'], [
            'final_retsum' => ['status_cd' => '1'],
        ]));
    }

    public function testSaveReturnOmitsEcoDetailsWhenProviderSnapshotHasNoSource(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","r3bautopop":{"liabitc":{"available":true}}}'],
            ['status' => 200, 'body' => '{"status_cd":"1","reference":"SAVE-2"}'],
            ['status' => 200, 'body' => '{"status_cd":"1"}'],
            ['status' => 200, 'body' => '{"status_cd":"1","data":{"tx_pmt":{"net_tax_pay":[]}}}'],
        ]);
        $config = $this->config();
        $config->saveGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retsave';
        $service = new Gstr3bManagedService($config);

        $result = $service->saveReturn($this->context(), [
            'sup_details' => [],
            'inter_sup' => [],
            'itc_elg' => [],
            'inward_sup' => [],
            'intr_ltfee' => [],
        ]);

        $this->assertTrue($result['ok'], $result['error'] ?? '');
        $this->assertCount(4, $mock->calls);
        $body = $mock->calls[1]['options']['json'];
        $this->assertArrayNotHasKey('eco_dtls', $body);
        $this->assertArrayNotHasKey('tx_pmt', $body);
    }

    public function testMissingProviderEcoDetailsAreOmittedAndRetsaveContinuesToRetstatus(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","r3bautopop":{"liabitc":{"available":true}}}'],
            ['status' => 200, 'body' => '{"status_cd":"1","reference":"SAVE-1"}'],
            ['status' => 200, 'body' => '{"status_cd":"1"}'],
            ['status' => 200, 'body' => '{"status_cd":"1","data":{"tx_pmt":{"net_tax_pay":[]}}}'],
        ]);
        $config = $this->config();
        $config->gstr3bAutoLiabilityEndpoint = 'https://api.whitebooks.in/gstr3b/autoliab';
        $config->saveGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retsave';
        $config->gstr3bRetstatusEndpoint = 'https://api.whitebooks.in/gstr/retstatus';
        $service = new Gstr3bManagedService($config);
        $payload = $service->buildSavePayloadFromDataset($this->datasetWithTables(), '27ABCDE1234F1Z5', '092026');
        $partialPayload = $service->buildSavePayloadFromDataset($this->datasetWithTables(), '27ABCDE1234F1Z5', '092026', [
            'sup_details' => [],
            'eco_dtls' => [
                'eco_sup' => ['txval' => 120.5],
                'eco_reg_sup' => ['txval' => 80, 'iamt' => 4, 'camt' => 0, 'samt' => 0, 'csamt' => 0],
            ],
        ]);
        $this->assertArrayNotHasKey('eco_dtls', $payload);
        $this->assertArrayNotHasKey('eco_dtls', $partialPayload);

        $result = $service->prepareFiling($this->context(), $payload);

        $this->assertTrue($result['ok'], $result['error'] ?? '');
        $this->assertCount(4, $mock->calls);
        $this->assertStringContainsString('/autoliab?', $mock->calls[0]['url']);
        $this->assertStringContainsString('/retsave?', $mock->calls[1]['url']);
        $this->assertStringContainsString('/retstatus?', $mock->calls[2]['url']);
        $this->assertStringContainsString('/retsum?', $mock->calls[3]['url']);
        $this->assertSame('PUT', $mock->calls[1]['method']);
        $this->assertArrayNotHasKey('eco_dtls', $mock->calls[1]['options']['json']);
        $this->assertSame(
            ['gstin', 'ret_period', 'sup_details', 'inter_sup', 'itc_elg', 'inward_sup', 'intr_ltfee'],
            array_keys($mock->calls[1]['options']['json'])
        );
        $this->assertSame('{"status_cd":"1","data":{"tx_pmt":{"net_tax_pay":[]}}}', $result['data']['first_retsum_raw']);
        $this->assertSame([], $result['data']['offset_payload']);
    }

    public function testMissingRequiredRetsaveSectionStillBlocksSave(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","r3bautopop":{"liabitc":{"available":true}}}'],
        ]);
        $service = new Gstr3bManagedService($this->config());
        $payload = $service->buildSavePayloadFromDataset($this->datasetWithTables(), '27ABCDE1234F1Z5', '092026');
        unset($payload['intr_ltfee']);

        $result = $service->prepareFiling($this->context(), $payload);

        $this->assertFalse($result['ok']);
        $this->assertSame('RETSAVE_DATA_MISSING', $result['error_code']);
        $this->assertSame(['intr_ltfee'], $result['data']['missing_fields']);
        $this->assertCount(1, $mock->calls);
    }

    public function testRetsumWithoutOffsetFieldsUsesAutoliabilityAndFreshLedgers(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => json_encode($this->retsumWithoutOffsetFields())],
            ...$this->ledgerResponses(),
            ['status' => 200, 'body' => '{"status_cd":"1","reference":"OFFSET-1"}'],
            ['status' => 200, 'body' => '{"status_cd":"1","data":{"tx_pmt":{"net_tax_pay":[]}}}'],
        ]);
        $service = new Gstr3bManagedService($this->config());
        $context = $this->context();
        $retsum = $service->fetchReturnSummary($context);

        $this->assertTrue($retsum['ok']);
        $this->assertArrayNotHasKey('pdcash', $retsum['data']['data']);
        $this->assertArrayNotHasKey('pditc', $retsum['data']['data']);
        $this->assertSame('GET', $mock->calls[0]['method']);
        $this->assertSame(
            'https://api.whitebooks.in/gstr3b/retsum?gstin=27ABCDE1234F1Z5&retperiod=092026&email=user%40example.com',
            $mock->calls[0]['url']
        );
        $retsumHeaders = $mock->calls[0]['options']['headers'];
        $this->assertSame('application/json', $retsumHeaders['Accept']);
        $this->assertSame('gst-user', $retsumHeaders['gst_username']);
        $this->assertSame('27', $retsumHeaders['state_cd']);
        $this->assertSame('203.0.113.9', $retsumHeaders['ip_address']);
        $this->assertSame('TXN-1', $retsumHeaders['txn']);
        $this->assertSame('client-id', $retsumHeaders['client_id']);
        $this->assertSame('client-secret', $retsumHeaders['client_secret']);
        $this->assertArrayNotHasKey('email', $retsumHeaders);

        $result = $service->completeOffset($context, $retsum['data'], $this->autoliabilitySource());

        $this->assertTrue($result['ok']);
        $this->assertSame('GET', $mock->calls[1]['method']);
        $this->assertStringContainsString('/ledgers/cashdtl?', $mock->calls[1]['url']);
        $this->assertSame('GET', $mock->calls[2]['method']);
        $this->assertStringContainsString('/ledgers/itc?', $mock->calls[2]['url']);
        $this->assertSame('PUT', $mock->calls[3]['method']);
        $this->assertSame(
            'https://api.whitebooks.in/gstr3b/retoffset?email=user%40example.com',
            $mock->calls[3]['url']
        );
        $this->assertSame('PUT', $mock->calls[3]['method']);
        $offsetBody = $mock->calls[3]['options']['json'];
        $this->assertSame(['pdcash', 'pditc'], array_keys($offsetBody));
        $this->assertSame([['cpd' => 10.0]], $offsetBody['pdcash']);
        $this->assertSame(['i_pdi' => 40.0, 'i_pdc' => 10.0], $offsetBody['pditc']);
        $allowedTopLevelFields = ['pdcash', 'pditc'];
        $allowedCashFields = [
            'liab_ldg_id', 'trans_typ', 'ipd', 'cpd', 'spd', 'cspd',
            'c_intrpd', 'c_lfeepd', 'cs_intrpd', 'i_intrpd', 's_intrpd', 's_lfeepd',
        ];
        $allowedItcFields = [
            'liab_ldg_id', 'trans_typ', 'i_pdi', 'i_pdc', 'i_pds',
            'c_pdc', 'c_pdi', 's_pdi', 's_pds', 'cs_pdcs',
        ];
        $this->assertSame([], array_diff(array_keys($offsetBody), $allowedTopLevelFields));
        $this->assertSame([], array_diff(array_keys($offsetBody['pdcash'][0]), $allowedCashFields));
        $this->assertSame([], array_diff(array_keys($offsetBody['pditc']), $allowedItcFields));
        $this->assertArrayNotHasKey('liab_ldg_id', $offsetBody['pdcash'][0]);
        $this->assertArrayNotHasKey('trans_typ', $offsetBody['pdcash'][0]);
        $this->assertArrayNotHasKey('liab_ldg_id', $offsetBody['pditc']);
        $this->assertArrayNotHasKey('trans_typ', $offsetBody['pditc']);
        $this->assertArrayNotHasKey('net_tax_pay', $offsetBody);
        $this->assertNotSame($retsum['data']['data']['tx_pmt']['net_tax_pay'][0]['igst'], $offsetBody['pditc']['i_pdi']);
        $this->assertNotSame($retsum['data']['data']['tx_pmt']['net_tax_pay'][0]['cgst'], $offsetBody['pdcash'][0]['cpd']);
        $this->assertSame('GET', $mock->calls[4]['method']);
        $this->assertArrayHasKey('final_retsum', $result['data']);

        $headers = $mock->calls[3]['options']['headers'];
        $this->assertSame('application/json', $headers['Content-Type']);
        foreach ($this->context() as $name => $value) {
            if (! in_array($name, ['email', 'registration_date'], true)) {
                $this->assertSame($value, $headers[$name]);
            }
        }
    }

    public function testCompleteOffsetCompletesWithoutSubmissionWhenZeroLiabilityNeedsNoAllocation(): void
    {
        $mock = $this->injectResponses([
            ...$this->ledgerResponses(0, 0),
            ['status' => 200, 'body' => '{"status_cd":"1","data":{"tx_pmt":{"net_tax_pay":[]}}}'],
        ]);
        $service = new Gstr3bManagedService($this->config());

        $result = $service->completeOffset(
            $this->context(),
            $this->retsumWithoutOffsetFields(),
            $this->autoliabilitySource(0, 0)
        );

        $this->assertTrue($result['ok'], $result['error'] ?? '');
        $this->assertTrue($result['no_offset_required']);
        $this->assertFalse($result['submitted']);
        $this->assertSame([], $result['data']['offset_payload']);
        $this->assertTrue($result['data']['offset_calculation']['no_offset_required']);
        $this->assertArrayHasKey('final_retsum', $result['data']);
        $this->assertSame('GET', $mock->calls[2]['method']);
        $this->assertStringContainsString('/retsum?', $mock->calls[2]['url']);
        $this->assertSame(3, count($mock->calls));
        $this->assertSame([], array_filter($mock->calls, static fn (array $call): bool => strtoupper($call['method']) === 'PUT'));
    }

    public function testCompleteOffsetUsesCurrentPeriodNetItcAlongsideFreshOpeningLedger(): void
    {
        $responses = $this->ledgerResponses(189689.15, 0, 189689.15);
        $responses[] = ['status' => 200, 'body' => '{"status_cd":"1","reference":"OFFSET-ITC"}'];
        $responses[] = ['status' => 200, 'body' => '{"status_cd":"1"}'];
        $mock = $this->injectResponses($responses);
        $service = new Gstr3bManagedService($this->config());
        $autoliability = $this->autoliabilitySource(0, 346516.34);
        $autoliability['r3bautopop']['liabitc']['sup_details']['osup_3_1a']['subtotal']['samt'] = 346516.34;
        $retsum = $this->retsumWithoutOffsetFields();
        $retsum['data']['itc_elg']['itc_net'] = [
            'iamt' => 0,
            'camt' => 156827.19,
            'samt' => 156827.19,
            'csamt' => 0,
        ];
        $retsavePayload = [
            'itc_elg' => [
                'itc_net' => [
                    'iamt' => 0,
                    'camt' => 156827.19,
                    'samt' => 156827.19,
                    'csamt' => 0,
                ],
            ],
        ];

        $result = $service->completeOffset($this->context(), $retsum, $autoliability, $retsavePayload);

        $this->assertTrue($result['ok'], ($result['error'] ?? '') . ' ' . json_encode($result['data'] ?? []));
        $this->assertCount(4, $mock->calls);
        $this->assertSame('PUT', $mock->calls[2]['method']);
        $offsetBody = $mock->calls[2]['options']['json'];
        $this->assertSame([
            'c_pdc' => 156827.19,
            's_pds' => 156827.19,
        ], $offsetBody['pditc']);
        $this->assertSame([
            ['cpd' => 189689.15, 'spd' => 189689.15],
        ], $offsetBody['pdcash']);
        $this->assertSame([
            'igst' => 0.0,
            'cgst' => 156827.19,
            'sgst' => 156827.19,
            'cess' => 0.0,
        ], $result['data']['offset_calculation']['current_period_itc']);
        $this->assertSame([
            'igst' => 'RETSUM',
            'cgst' => 'RETSUM',
            'sgst' => 'RETSUM',
            'cess' => 'RETSUM',
        ], $result['data']['offset_calculation']['current_period_itc_sources']);
    }

    public function testPaymentUsesClosingCashAndAddsCurrentPeriodItcToOpeningCreditOnlyOnce(): void
    {
        $responses = $this->ledgerResponses(0, 0, 0);
        $cash = json_decode($responses[0]['body'], true);
        $cash['op_bal']['cgstbal']['tx'] = 1;
        $cash['cl_bal']['cgstbal']['tx'] = 100;
        $responses[0]['body'] = json_encode($cash);

        $itc = json_decode($responses[1]['body'], true);
        $itc['itcLdgDtls']['op_bal']['cgstTaxBal'] = 10;
        $itc['itcLdgDtls']['cl_bal']['cgstTaxBal'] = 999;
        $responses[1]['body'] = json_encode($itc);

        $mock = $this->injectResponses($responses);
        $service = new Gstr3bManagedService($this->config());
        $retsum = $this->retsumWithoutOffsetFields();
        $retsum['data']['itc_elg']['itc_net'] = ['iamt' => 0, 'camt' => 20, 'samt' => 0, 'csamt' => 0];

        $result = $service->previewOffsetAllocation(
            $this->context(),
            $retsum,
            $this->autoliabilitySource(0, 40)
        );

        $this->assertTrue($result['ok'], $result['error'] ?? '');
        $calculation = $result['data']['offset_calculation'];
        $this->assertSame(30.0, array_sum($calculation['itc_utilization']));
        $this->assertSame(20.0, $calculation['current_period_itc']['cgst']);
        $this->assertSame(100.0, $calculation['cash_ledger_available_total']);
        $this->assertSame('https://api.whitebooks.in/ledgers/cashdtl?gstin=27ABCDE1234F1Z5&frdt=01-04-2026&todt=30-09-2026&email=user%40example.com', $mock->calls[0]['url']);
        $this->assertSame('https://api.whitebooks.in/ledgers/itc?gstin=27ABCDE1234F1Z5&frdt=01-09-2026&todt=30-09-2026&email=user%40example.com', $mock->calls[1]['url']);
    }

    public function testPaymentCashLedgerStartsAtActualRegistrationDateWithinSelectedPeriod(): void
    {
        $mock = $this->injectResponses($this->ledgerResponses());
        $service = new Gstr3bManagedService($this->config());
        $context = $this->context();
        $context['registration_date'] = '15-08-2026';

        $result = $service->fetchLedgerBalances($context);

        $this->assertTrue($result['ok'], $result['error'] ?? '');
        $this->assertSame(
            'https://api.whitebooks.in/ledgers/cashdtl?gstin=27ABCDE1234F1Z5&frdt=15-08-2026&todt=30-09-2026&email=user%40example.com',
            $mock->calls[0]['url']
        );
        $this->assertSame(
            'https://api.whitebooks.in/ledgers/itc?gstin=27ABCDE1234F1Z5&frdt=01-09-2026&todt=30-09-2026&email=user%40example.com',
            $mock->calls[1]['url']
        );
    }

    public function testNestedRetsumChargesPreserveConfirmedZeroInterestAndLateFee(): void
    {
        $mock = $this->injectResponses([
            ...$this->ledgerResponses(0, 0, 0),
            ['status' => 200, 'body' => '{"status_cd":"0","error":{"errorCode":"LG9087","errorMessage":"No Liabilities found for the given Return Period"}}'],
        ]);
        $service = new Gstr3bManagedService($this->config());
        $retsum = [
            'status_cd' => '1',
            'data' => [
                'data' => [
                    'intr_ltfee' => [
                        'ltfee_details' => ['iamt' => 0, 'camt' => '0.00', 'samt' => 0, 'csamt' => 0],
                    ],
                ],
            ],
        ];

        $result = $service->previewOffsetAllocation(
            $this->context(),
            $retsum,
            $this->autoliabilitySource(0, 0)
        );

        $this->assertTrue($result['ok'], $result['error'] ?? '');
        $calculation = $result['data']['offset_calculation'];
        $this->assertSame([], $calculation['missing_charge_sources']);
        $this->assertSame(0.0, $calculation['challan_required_components']['cgst']['interest']);
        $this->assertSame(0.0, $calculation['challan_required_components']['cgst']['fee']);
        $this->assertSame(
            'https://api.whitebooks.in/ledgers/tax?gstin=27ABCDE1234F1Z5&frdt=092026&todt=092026&email=user%40example.com',
            $mock->calls[2]['url']
        );
        $this->assertCount(3, $mock->calls);
    }

    public function testOfficialRetsumSummaryNormalizationPreservesZeroAndMissingFields(): void
    {
        $service = new Gstr3bManagedService($this->config());
        $providerResponse = [
            'status_cd' => '1',
            'data' => [
                'data' => [
                    'sup_details' => [
                        'osup_det' => ['txval' => '0.00', 'iamt' => 0, 'camt' => 12.5],
                    ],
                    'itc_elg' => [
                        'itc_net' => ['iamt' => 0, 'camt' => 5.25],
                    ],
                    'intr_ltfee' => [
                        'intr_details' => ['iamt' => '0.00'],
                    ],
                ],
            ],
        ];

        $normalized = $service->normalizeOfficialSummary($providerResponse);
        $sections = $service->buildOfficialSummarySections($providerResponse);
        $supplies = array_values(array_filter($sections, static fn (array $section): bool => $section['key'] === '3.1'))[0];
        $itcNet = array_values(array_filter($sections, static fn (array $section): bool => $section['key'] === '4(C)'))[0];
        $interest = array_values(array_filter($sections, static fn (array $section): bool => $section['key'] === '5.1'))[0];

        $this->assertSame('0.00', $normalized['sup_details']['osup_det']['txval']);
        $this->assertSame(0, $normalized['sup_details']['osup_det']['iamt']);
        $this->assertSame(12.5, $normalized['sup_details']['osup_det']['camt']);
        $this->assertSame('Total Taxable Value', $supplies['columns']['txval']);
        $this->assertSame(0.0, $supplies['rows'][0]['iamt']);
        $this->assertNull($supplies['rows'][0]['csamt']);
        $this->assertSame('4(C) Net ITC Available', $itcNet['title']);
        $this->assertSame(0.0, $itcNet['rows'][0]['iamt']);
        $this->assertSame(5.25, $itcNet['rows'][0]['camt']);
        $this->assertSame(0.0, $interest['rows'][0]['iamt']);
    }

    public function testPositiveReturnTaxLedgerChargesFlowIntoChallanCalculation(): void
    {
        $mock = $this->injectResponses([
            ...$this->ledgerResponses(0, 0, 0),
            ['status' => 200, 'body' => json_encode([
                'status_cd' => '1',
                'cl_bal' => [
                    'igstbal' => ['intr' => 0, 'fee' => 0],
                    'cgstbal' => ['intr' => 10, 'fee' => 3],
                    'sgstbal' => ['intr' => 20, 'fee' => 4],
                    'cessbal' => ['intr' => 0, 'fee' => 0],
                ],
            ])],
        ]);
        $service = new Gstr3bManagedService($this->config());
        $retsum = [
            'status_cd' => '1',
            'data' => ['data' => ['intr_ltfee' => []]],
        ];

        $result = $service->previewOffsetAllocation(
            $this->context(),
            $retsum,
            $this->autoliabilitySource(0, 0)
        );

        $this->assertTrue($result['ok'], $result['error'] ?? '');
        $calculation = $result['data']['offset_calculation'];
        $this->assertSame(10.0, $calculation['challan_required_components']['cgst']['interest']);
        $this->assertSame(3.0, $calculation['challan_required_components']['cgst']['fee']);
        $this->assertSame(20.0, $calculation['challan_required_components']['sgst']['interest']);
        $this->assertSame(4.0, $calculation['challan_required_components']['sgst']['fee']);
        $this->assertSame(37.0, $calculation['challan_required_total']);
        $this->assertSame('WHITEBOOKS_TAX_LEDGER', $calculation['charge_sources']['interest.cgst']);
        $this->assertCount(3, $mock->calls);
    }

    public function testReturnTaxLedgerProviderFailureDoesNotBecomeZeroCharges(): void
    {
        $this->injectResponses([
            ...$this->ledgerResponses(0, 0, 0),
            ['status' => 503, 'body' => '{"status_cd":"0","error":{"errorCode":"LT503","errorMessage":"Liability ledger temporarily unavailable"}}'],
        ]);
        $service = new Gstr3bManagedService($this->config());
        $retsum = [
            'status_cd' => '1',
            'data' => ['data' => ['intr_ltfee' => []]],
        ];

        $result = $service->previewOffsetAllocation(
            $this->context(),
            $retsum,
            $this->autoliabilitySource(0, 0)
        );

        $this->assertFalse($result['ok']);
        $this->assertSame('OFFSET_CHARGE_SOURCE_INCOMPLETE', $result['error_code']);
        $this->assertStringContainsString('intr_ltfee.intr_details.igst', $result['error']);
        $this->assertStringContainsString('Liability ledger temporarily unavailable', $result['error']);
    }

    public function testFreshPersistedLedgersAreReusedWithoutCallingCashOrCreditEndpoints(): void
    {
        $responses = $this->ledgerResponses(50, 25, 30);
        $savedLedger = [
            'found' => true,
            'fresh' => true,
            'ok' => true,
            'cash_ok' => true,
            'itc_ok' => true,
            'data' => [
                'cash' => ['success' => true, 'data' => json_decode($responses[0]['body'], true), 'from_saved' => true],
                'itc' => ['success' => true, 'data' => json_decode($responses[1]['body'], true), 'from_saved' => true],
            ],
            'date_range' => [],
        ];
        $ledgerService = new class($this->config(), $savedLedger) extends GstLedgerBalanceService {
            public array $savedQuery = [];
            public int $providerFetchCalls = 0;
            private array $savedLedger;

            public function __construct(GstApi $config, array $savedLedger)
            {
                parent::__construct($config);
                $this->savedLedger = $savedLedger;
            }

            public function loadSavedBalances(
                int $userId,
                int $partyId,
                string $gstin,
                string $periodCode,
                int $freshnessSeconds = 86400,
                string $clientId = ''
            ): array {
                $this->savedQuery = compact('userId', 'partyId', 'gstin', 'periodCode', 'freshnessSeconds', 'clientId');
                return $this->savedLedger;
            }

            public function fetch(
                string $gstin,
                string $periodCode,
                string $email,
                array $authHeaders,
                ?string $registrationDate = null
            ): array {
                $this->providerFetchCalls++;
                return [];
            }
        };
        $service = new Gstr3bManagedService($this->config(), $ledgerService);
        $context = $this->context() + ['user_id' => 42, 'party_id' => 24];

        $result = $service->fetchLedgerBalances($context);

        $this->assertTrue($result['cash_ok']);
        $this->assertTrue($result['itc_ok']);
        $this->assertSame(80.0, $result['balances']['opening_cash_ledger']);
        $this->assertSame(25.0, $result['balances']['opening_credit_ledger']);
        $this->assertSame('client-id', $ledgerService->savedQuery['clientId']);
        $this->assertSame(0, $ledgerService->providerFetchCalls);
    }

    public function testLedgerFetchUsesTheExistingProductionLedgerEndpointWhenSandboxModeIsEnabled(): void
    {
        $config = $this->config();
        $config->useSandbox = true;
        $config->sandboxBaseUrl = 'https://apisandbox.whitebooks.in';
        $config->clientId = 'configured-client-id';
        $config->clientSecret = 'configured-client-secret';
        $mock = $this->injectResponses($this->ledgerResponses(0, 0, 0));
        $service = new Gstr3bManagedService($config);

        $result = $service->fetchLedgerBalances($this->context());

        $this->assertTrue($result['ok']);
        $this->assertSame(
            'https://api.whitebooks.in/ledgers/cashdtl?gstin=27ABCDE1234F1Z5&frdt=01-04-2026&todt=30-09-2026&email=user%40example.com',
            $mock->calls[0]['url']
        );
        $this->assertSame(
            'https://api.whitebooks.in/ledgers/itc?gstin=27ABCDE1234F1Z5&frdt=01-09-2026&todt=30-09-2026&email=user%40example.com',
            $mock->calls[1]['url']
        );
        $this->assertSame('gst-user', $mock->calls[0]['options']['headers']['gst_username']);
        $this->assertSame('TXN-1', $mock->calls[1]['options']['headers']['txn']);
        $this->assertSame('client-id', $mock->calls[0]['options']['headers']['client_id']);
        $this->assertSame('client-secret', $mock->calls[1]['options']['headers']['client_secret']);
    }

    public function testZeroLedgerAmountsAreAvailableButMissingAmountsBlockPaymentCalculation(): void
    {
        $mock = $this->injectResponses($this->ledgerResponses(0, 0, 0));
        $service = new Gstr3bManagedService($this->config());
        $valid = $service->fetchLedgerBalances($this->context());

        $this->assertTrue($valid['ok']);
        $this->assertTrue($valid['cash_ok']);
        $this->assertTrue($valid['itc_ok']);
        $this->assertSame(0, $valid['data']['cash']['cl_bal']['cgstbal']['tx']);
        $this->assertSame(0, $valid['data']['itc']['itcLdgDtls']['op_bal']['cgstTaxBal']);
        $this->assertCount(2, $mock->calls);

        foreach (['missing', 'invalid'] as $amountState) {
            $responses = $this->ledgerResponses(0, 0, 0);
            $cash = json_decode($responses[0]['body'], true);
            if ($amountState === 'missing') {
                unset($cash['cl_bal']['cgstbal']['tx']);
            } else {
                $cash['cl_bal']['cgstbal']['tx'] = 'not-a-number';
            }
            $responses[0]['body'] = json_encode($cash);
            $mock = $this->injectResponses($responses);
            $missing = $service->previewOffsetAllocation(
                $this->context(),
                $this->retsumWithoutOffsetFields(),
                $this->autoliabilitySource(0, 0)
            );

            $this->assertFalse($missing['ok']);
            $this->assertSame('OFFSET_LEDGER_BALANCE_UNAVAILABLE', $missing['error_code']);
            $this->assertStringContainsString('cash.cl_bal.cgstbal.tx', $missing['error']);
            $this->assertCount(2, $mock->calls);
        }
    }

    public function testMissingItcOpeningBalanceFailsEvenWhenClosingBalanceExists(): void
    {
        $responses = $this->ledgerResponses(0, 0, 0);
        $itc = json_decode($responses[1]['body'], true);
        unset($itc['itcLdgDtls']['op_bal']['cgstTaxBal']);
        $itc['itcLdgDtls']['cl_bal']['cgstTaxBal'] = 999;
        $responses[1]['body'] = json_encode($itc);
        $mock = $this->injectResponses($responses);
        $service = new Gstr3bManagedService($this->config());

        $result = $service->previewOffsetAllocation(
            $this->context(),
            $this->retsumWithoutOffsetFields(),
            $this->autoliabilitySource(0, 0)
        );

        $this->assertFalse($result['ok']);
        $this->assertSame('OFFSET_LEDGER_BALANCE_UNAVAILABLE', $result['error_code']);
        $this->assertStringContainsString('itc.itcLdgDtls.op_bal.cgstTaxBal', $result['error']);
        $this->assertCount(2, $mock->calls);
    }

    public function testProviderLedgerFailureBlocksPaymentBalanceVerification(): void
    {
        $validItc = $this->ledgerResponses(0, 0, 0)[1];
        $mock = $this->injectResponses([
            ['status' => 503, 'body' => '{"status_cd":"0"}'],
            $validItc,
        ]);
        $service = new Gstr3bManagedService($this->config());

        $result = $service->fetchLedgerBalances($this->context());

        $this->assertFalse($result['ok']);
        $this->assertFalse($result['cash_ok']);
        $this->assertTrue($result['itc_ok']);
        $this->assertSame('LEDGER_FETCH_FAILED', $result['error_code']);
        $this->assertCount(2, $mock->calls);
    }

    public function testPaymentPreviewShowsChallanAmountAfterCurrentPeriodItcAndOpeningCash(): void
    {
        $mock = $this->injectResponses($this->ledgerResponses(1000, 0, 500));
        $service = new Gstr3bManagedService($this->config());
        $autoliability = $this->autoliabilitySource(0, 346516.34);
        $autoliability['r3bautopop']['liabitc']['sup_details']['osup_3_1a']['subtotal']['samt'] = 346516.34;
        $retsum = $this->retsumWithoutOffsetFields();
        $retsum['data']['itc_elg']['itc_net'] = [
            'iamt' => 0,
            'camt' => 156827.19,
            'samt' => 156827.19,
            'csamt' => 0,
        ];

        $result = $service->previewOffsetAllocation($this->context(), $retsum, $autoliability);

        $this->assertTrue($result['ok'], $result['error'] ?? '');
        $calculation = $result['data']['offset_calculation'];
        $this->assertSame(313654.38, array_sum($calculation['itc_utilization']));
        $this->assertSame(377878.3, $calculation['challan_required_total']);
        $this->assertSame(1500.0, $calculation['cash_ledger_available_total']);
        $this->assertSame(188689.15, $calculation['challan_required_components']['cgst']['tax']);
        $this->assertSame(189189.15, $calculation['challan_required_components']['sgst']['tax']);
        $this->assertCount(2, $mock->calls);
    }

    public function testCompleteOffsetWaitsUntilFreshCashLedgerCoversTheCashRequirement(): void
    {
        $mock = $this->injectResponses($this->ledgerResponses(0, 0));
        $service = new Gstr3bManagedService($this->config());

        $result = $service->completeOffset(
            $this->context(),
            $this->retsumWithoutOffsetFields(),
            $this->autoliabilitySource()
        );

        $this->assertFalse($result['ok']);
        $this->assertSame('OFFSET_CASH_BALANCE_INSUFFICIENT', $result['error_code']);
        $this->assertCount(2, $mock->calls);
    }

    public function testGenerateChallanUsesOnlyCalculatedCashAndDocumentedRequestFields(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","status_desc":"Challan generated"}'],
        ]);
        $config = $this->config();
        $config->generateChallanEndpoint = 'https://api.whitebooks.in/payment/generateChallan';
        $config->email = 'whitebooks-account@example.com';
        $service = new Gstr3bManagedService($config);
        $details = [
            'email_id' => 'taxpayer@example.com',
            'mobile_num' => '9999999999',
            'tp_name' => 'Taxpayer',
            'address' => 'Taxpayer address',
            'payment_mod' => 'OTC',
            'bank_cd' => 'B001',
            'sub_pay_mod' => 'CQ',
            'chln_rsn' => 'AOP',
        ];
        $calculation = [
            'challan_required_components' => [
                'cgst' => ['tax' => 188689.15, 'interest' => 0, 'fee' => 0],
                'igst' => ['tax' => 0, 'interest' => 0, 'fee' => 0],
                'sgst' => ['tax' => 188689.15, 'interest' => 0, 'fee' => 0],
                'cess' => ['tax' => 0, 'interest' => 0, 'fee' => 0],
            ],
        ];

        $built = $service->buildGenerateChallanPayload($this->context(), $calculation, $details);
        $this->assertTrue($built['ok']);
        $payload = $built['payload'];
        $this->assertSame(188689.15, $payload['cgst_tax_amt']);
        $this->assertSame(0.0, $payload['cgst_int_amt']);
        $this->assertSame(188689.15, $payload['cgst_tot_amt']);
        $this->assertSame(0.0, $payload['igst_tax_amt']);
        $this->assertSame(188689.15, $payload['sgst_tax_amt']);
        $this->assertSame(188689.15, $payload['sgst_tot_amt']);
        $this->assertSame(377378.3, $payload['total_amt']);
        $this->assertSame('OTC', $payload['payment_mod']);
        $this->assertSame('B001', $payload['bank_cd']);
        $this->assertSame('CQ', $payload['sub_pay_mod']);
        $this->assertSame('AOP', $payload['chln_rsn']);
        $this->assertSame($this->context()['ip_address'], $payload['ipAddr']);
        $this->assertArrayNotHasKey('pditc', $payload);
        $this->assertSame('092026', $payload['chln_prd']);

        $result = $service->generateChallan($this->context(), $payload);
        $this->assertTrue($result['ok']);
        $this->assertSame('POST', $mock->calls[0]['method']);
        $this->assertSame(
            'https://api.whitebooks.in/payment/generateChallan?email=whitebooks-account%40example.com',
            $mock->calls[0]['url']
        );
        $this->assertSame($payload, $mock->calls[0]['options']['json']);
        $this->assertArrayNotHasKey('form_params', $mock->calls[0]['options']);
        $this->assertArrayNotHasKey('body', $mock->calls[0]['options']);
        $headers = $mock->calls[0]['options']['headers'];
        $this->assertSame('application/json', $headers['Content-Type']);
        foreach (['gstin', 'ret_period', 'gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $header) {
            $this->assertSame($this->context()[$header], $headers[$header]);
        }
        $this->assertArrayNotHasKey('email', $headers);
        $expectedFields = [
            'gstin', 'email_id', 'mobile_num', 'tp_name', 'address', 'payment_mod', 'bank_cd', 'sub_pay_mod', 'ipAddr',
            'cgst_tax_amt', 'cgst_int_amt', 'cgst_fee_amt', 'cgst_oth_amt', 'cgst_pen_amt',
            'igst_tax_amt', 'igst_int_amt', 'igst_fee_amt', 'igst_oth_amt', 'igst_pen_amt',
            'sgst_tax_amt', 'sgst_int_amt', 'sgst_fee_amt', 'sgst_oth_amt', 'sgst_pen_amt',
            'cess_tax_amt', 'cess_int_amt', 'cess_fee_amt', 'cess_oth_amt', 'cess_pen_amt',
            'cgst_tot_amt', 'igst_tot_amt', 'sgst_tot_amt', 'cess_tot_amt',
            'total_amt', 'chln_rsn', 'chln_prd',
        ];
        $this->assertSame($expectedFields, array_keys($payload));
    }

    public function testGenerateChallanLoadsConfiguredCredentialsWhenContextValuesAreBlank(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","data":{"cpin":"CPIN-1"}}'],
        ]);
        $config = $this->config();
        $config->email = 'whitebooks-account@example.com';
        $config->clientId = 'configured-client-id';
        $config->clientSecret = 'configured-client-secret';
        $context = $this->context();
        $context['client_id'] = '';
        $context['client_secret'] = '';

        $result = (new Gstr3bManagedService($config))->generateChallan($context, $this->challanPayload());

        $this->assertTrue($result['ok']);
        $this->assertSame('configured-client-id', $mock->calls[0]['options']['headers']['client_id']);
        $this->assertSame('configured-client-secret', $mock->calls[0]['options']['headers']['client_secret']);
        $this->assertStringContainsString('email=whitebooks-account%40example.com', $mock->calls[0]['url']);
    }

    public function testAutoLiabilityAndGenerateChallanUseTheSameConfiguredAuthPairAndDeveloperEmail(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","r3bautopop":{}}'],
            ['status' => 200, 'body' => '{"status_cd":"1","data":{"cpin":"CPIN-1"}}'],
        ]);
        $config = $this->config();
        $config->email = 'whitebooks-account@example.com';
        $config->clientId = 'common-production-client';
        $config->clientSecret = 'common-production-secret';
        $service = new Gstr3bManagedService($config);
        $context = $this->context();
        $context['email'] = 'party-contact@example.com';
        $context['client_id'] = 'party-context-client';
        $context['client_secret'] = 'party-context-secret';

        $autoLiability = $service->fetchAutoLiability($context);
        $challan = $service->generateChallan($context, $this->challanPayload());

        $this->assertTrue($autoLiability['ok']);
        $this->assertTrue($challan['ok']);
        $this->assertSame(
            'https://api.whitebooks.in/gstr3b/autoliab?gstin=27ABCDE1234F1Z5&retperiod=092026&email=whitebooks-account%40example.com',
            $mock->calls[0]['url']
        );
        $this->assertSame(
            'https://api.whitebooks.in/payment/generateChallan?email=whitebooks-account%40example.com',
            $mock->calls[1]['url']
        );
        foreach ($mock->calls as $call) {
            $headers = $call['options']['headers'];
            $this->assertSame('common-production-client', $headers['client_id']);
            $this->assertSame('common-production-secret', $headers['client_secret']);
        }
    }

    public function testGenerateChallanPreservesInvalidClientIdProviderResponse(): void
    {
        $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"0","error":{"error_cd":"AUTH001","message":"Invalid Client ID"}}'],
        ]);
        $config = $this->config();
        $config->email = 'whitebooks-account@example.com';
        $result = (new Gstr3bManagedService($config))
            ->generateChallan($this->context(), $this->challanPayload());

        $this->assertFalse($result['ok']);
        $this->assertSame('AUTH001', $result['error_code']);
        $this->assertSame('Invalid Client ID', $result['error']);
    }

    public function testGenerateChallanDoesNotSendRequestWhenCredentialsAreMissing(): void
    {
        $mock = $this->injectResponses([]);
        $config = $this->config();
        $config->clientId = '';
        $config->clientSecret = '';
        $config->email = 'whitebooks-account@example.com';
        $context = $this->context();
        $context['client_id'] = '';
        $context['client_secret'] = '';

        $result = (new Gstr3bManagedService($config))->generateChallan($context, $this->challanPayload());

        $this->assertFalse($result['ok']);
        $this->assertSame('INVALID_CONTEXT', $result['error_code']);
        $this->assertContains('client_id', $result['data']['missing_headers']);
        $this->assertContains('client_secret', $result['data']['missing_headers']);
        $this->assertCount(0, $mock->calls);
    }

    public function testGenerateChallanRejectsHttp200WithoutExplicitProviderSuccessStatus(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"message":"No status returned"}'],
        ]);
        $config = $this->config();
        $config->email = 'whitebooks-account@example.com';

        $result = (new Gstr3bManagedService($config))
            ->generateChallan($this->context(), $this->challanPayload());

        $this->assertFalse($result['ok']);
        $this->assertSame(200, $result['status_code']);
        $this->assertSame('CHALLAN_STATUS_UNCONFIRMED', $result['error_code']);
        $this->assertSame('No status returned', $result['error']);
        $this->assertCount(1, $mock->calls);
    }

    public function testAutoLiabilityBlocksExpiredResolvedContextBeforeHttp(): void
    {
        $mock = $this->injectResponses([]);
        $context = $this->context() + [
            'auth_valid' => false,
            'context_error' => 'GST authentication has expired.',
            'context_error_code' => 'GST_AUTH_EXPIRED',
        ];

        $result = (new Gstr3bManagedService($this->config()))->fetchAutoLiability($context);

        $this->assertFalse($result['ok']);
        $this->assertSame(401, $result['status_code']);
        $this->assertSame('GST_AUTH_EXPIRED', $result['error_code']);
        $this->assertSame('GST authentication has expired.', $result['error']);
        $this->assertCount(0, $mock->calls);
    }

    public function testChallanHistoryUsesDocumentedEndpointQueryDatesAndHeaders(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","data":{"chllnlst":[{"cpin":"CPIN-42","cr_dt":"16-12-2026","expiry_dt":"20-12-2026","tot_amt":125.5}]}}'],
        ]);
        $config = $this->config();
        $config->email = 'whitebooks-account@example.com';
        $config->challanHistoryEndpoint = 'https://api.whitebooks.in/payment/chllnlst';
        $result = (new Gstr3bManagedService($config))->fetchChallanHistory(
            $this->context(),
            '01-12-2026',
            '16-12-2026'
        );

        $this->assertTrue($result['ok']);
        $this->assertSame('GET', $mock->calls[0]['method']);
        $this->assertSame(
            'https://api.whitebooks.in/payment/chllnlst?gstin=27ABCDE1234F1Z5&fromdate=01-12-2026&todate=16-12-2026&email=whitebooks-account%40example.com',
            $mock->calls[0]['url']
        );
        $headers = $mock->calls[0]['options']['headers'];
        foreach (['gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $header) {
            $this->assertSame($this->context()[$header], $headers[$header]);
        }
        $this->assertArrayNotHasKey('gstin', $headers);
        $this->assertArrayNotHasKey('ret_period', $headers);
        $this->assertSame('CPIN-42', $result['data']['data']['chllnlst'][0]['cpin']);
    }

    public function testChallanHistoryRejectsInvalidDateFormatWithoutRequest(): void
    {
        $mock = $this->injectResponses([]);
        $result = (new Gstr3bManagedService($this->config()))
            ->fetchChallanHistory($this->context(), '2026-12-01', '2026-12-16');

        $this->assertFalse($result['ok']);
        $this->assertSame('INVALID_DATES', $result['error_code']);
        $this->assertCount(0, $mock->calls);
    }

    public function testChallanHistoryTreatsAnEmptyProviderListAsSuccess(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","data":{"chllnlst":[]}}'],
        ]);
        $config = $this->config();
        $config->email = 'whitebooks-account@example.com';
        $result = (new Gstr3bManagedService($config))
            ->fetchChallanHistory($this->context(), '01-12-2026', '16-12-2026');

        $this->assertTrue($result['ok']);
        $this->assertSame([], $result['data']['data']['chllnlst']);
        $this->assertCount(1, $mock->calls);
    }

    public function testChallanHistoryRequiresConfiguredAccountEmail(): void
    {
        $mock = $this->injectResponses([]);
        $config = $this->config();
        $config->email = '';
        $context = $this->context();
        $context['email'] = 'taxpayer@example.com';

        $result = (new Gstr3bManagedService($config))
            ->fetchChallanHistory($context, '01-12-2026', '16-12-2026');

        $this->assertFalse($result['ok']);
        $this->assertSame('INVALID_CONTEXT', $result['error_code']);
        $this->assertSame('Challan History email is missing.', $result['error']);
        $this->assertCount(0, $mock->calls);
    }

    public function testFileReturnRejectsMissingRetsumBeforeProviderRequest(): void
    {
        $mock = $this->injectResponses([]);
        $service = new Gstr3bManagedService($this->config());
        $context = $this->context() + ['pan' => 'ABCDE1234F'];

        $result = $service->fileReturn($context, [], '123456');

        $this->assertFalse($result['ok']);
        $this->assertSame('INVALID_RETSUM_PAYLOAD', $result['error_code']);
        $this->assertCount(0, $mock->calls);
    }

    public function testFileReturnTransportFailureDoesNotLeakEvcOtp(): void
    {
        $otp = '731904';
        $mock = new class {
            public array $calls = [];

            public function request(string $method, string $url, array $options = [])
            {
                $this->calls[] = compact('method', 'url', 'options');
                throw new RuntimeException('Transport failed for ' . $url);
            }
        };
        Services::injectMock('curlrequest', $mock);
        $service = new Gstr3bManagedService($this->config());
        $context = $this->context() + ['pan' => 'ABCDE1234F'];

        $result = $service->fileReturn($context, $this->retsumWithoutOffsetFields(), $otp);

        $this->assertFalse($result['ok']);
        $this->assertSame('NETWORK', $result['error_code']);
        $this->assertStringNotContainsString($otp, $result['error']);
        parse_str((string) parse_url($mock->calls[0]['url'], PHP_URL_QUERY), $query);
        $this->assertSame($otp, $query['evcotp']);
    }

    public function testFileReturnUsesDocumentedHeadersAndParsesSuccessfulArn(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"1","data":{"arn":"ARN-3B-123"}}'],
        ]);
        $config = $this->config();
        $config->fileGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retevcfile';
        $service = new Gstr3bManagedService($config);
        $context = $this->context() + ['pan' => 'ABCDE1234F'];

        $result = $service->fileReturn($context, $this->retsumWithoutOffsetFields(), '482916');

        $this->assertTrue($result['ok']);
        $this->assertSame('ARN-3B-123', $result['data']['data']['arn']);
        $this->assertSame('POST', $mock->calls[0]['method']);
        $this->assertSame(
            'https://api.whitebooks.in/gstr3b/retevcfile?email=user%40example.com&pan=ABCDE1234F&evcotp=482916',
            $mock->calls[0]['url']
        );
        $headers = $mock->calls[0]['options']['headers'];
        foreach (['gstin', 'ret_period', 'gst_username', 'state_cd', 'ip_address', 'txn', 'client_id', 'client_secret'] as $name) {
            $this->assertSame($context[$name], $headers[$name]);
        }
        $this->assertSame('application/json', $headers['Content-Type']);
        $this->assertIsArray($mock->calls[0]['options']['json']);
    }

    public function testFileReturnPropagatesProviderOtpRejection(): void
    {
        $mock = $this->injectResponses([
            ['status' => 200, 'body' => '{"status_cd":"0","error":{"error_cd":"OTP_INVALID","message":"Invalid EVC OTP"}}'],
        ]);
        $config = $this->config();
        $config->fileGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retevcfile';
        $service = new Gstr3bManagedService($config);
        $context = $this->context() + ['pan' => 'ABCDE1234F'];

        $result = $service->fileReturn($context, $this->retsumWithoutOffsetFields(), '482916');

        $this->assertFalse($result['ok']);
        $this->assertSame('OTP_INVALID', $result['error_code']);
        $this->assertSame('Invalid EVC OTP', $result['error']);
        $this->assertCount(1, $mock->calls);
    }

    public function testFileReturnRejectsBlankOtpWithoutProviderRequest(): void
    {
        $mock = $this->injectResponses([]);
        $service = new Gstr3bManagedService($this->config());
        $context = $this->context() + ['pan' => 'ABCDE1234F'];

        $result = $service->fileReturn($context, $this->retsumWithoutOffsetFields(), '');

        $this->assertFalse($result['ok']);
        $this->assertSame('INVALID_CONTEXT', $result['error_code']);
        $this->assertCount(0, $mock->calls);
    }

    public function testGenerateChallanTotalsMatchActualPositiveComponentsOnly(): void
    {
        $service = new Gstr3bManagedService($this->config());
        $calculation = [
            'challan_required_components' => [
                'cgst' => ['tax' => 100.10, 'interest' => 2.25, 'fee' => 1.05, 'other' => 0, 'penalty' => 0],
                'igst' => ['tax' => 0, 'interest' => 0, 'fee' => 0, 'other' => 0, 'penalty' => 0],
                'sgst' => ['tax' => 50.50, 'interest' => 0, 'fee' => 0, 'other' => 0, 'penalty' => 0],
                'cess' => ['tax' => 0, 'interest' => 0, 'fee' => 0, 'other' => 0, 'penalty' => 0],
            ],
        ];
        $details = [
            'email_id' => 'taxpayer@example.com',
            'mobile_num' => '9999999999',
            'tp_name' => 'Taxpayer',
            'address' => 'Taxpayer address',
            'payment_mod' => 'IMP',
            'bank_cd' => '',
            'sub_pay_mod' => '',
            'chln_rsn' => 'AOP',
        ];

        $result = $service->buildGenerateChallanPayload($this->context(), $calculation, $details);

        $this->assertTrue($result['ok']);
        $payload = $result['payload'];
        $this->assertSame(103.4, $payload['cgst_tot_amt']);
        $this->assertSame(50.5, $payload['sgst_tot_amt']);
        $this->assertSame(153.9, $payload['total_amt']);
        $this->assertSame(0.0, $payload['cgst_oth_amt']);
        $this->assertSame(0.0, $payload['cgst_pen_amt']);
        $this->assertSame(0.0, $payload['igst_tax_amt']);
        $this->assertSame(0.0, $payload['cess_tot_amt']);
    }

    public function testCompleteOffsetDoesNotRequireOptionalLedgerIdentifiers(): void
    {
        $mock = $this->injectResponses([
            ...$this->ledgerResponses(),
            ['status' => 200, 'body' => '{"status_cd":"1","reference":"OFFSET-2"}'],
            ['status' => 200, 'body' => '{"status_cd":"1"}'],
        ]);
        $service = new Gstr3bManagedService($this->config());

        $result = $service->completeOffset(
            $this->context(),
            $this->retsumWithoutOffsetFields(),
            $this->autoliabilitySource()
        );

        $this->assertTrue($result['ok']);
        $this->assertCount(4, $mock->calls);
    }

    public function testCompleteOffsetPreservesWhiteBooksResponseErrors(): void
    {
        $mock = $this->injectResponses([
            ...$this->ledgerResponses(),
            [
                'status' => 200,
                'body' => '{"status_cd":"0","error":{"error_cd":"RET123","message":"Offset rejected"}}',
            ],
        ]);
        $service = new Gstr3bManagedService($this->config());

        $result = $service->completeOffset(
            $this->context(),
            $this->retsumWithoutOffsetFields(),
            $this->autoliabilitySource()
        );

        $this->assertFalse($result['ok']);
        $this->assertSame('RETOFFSET', $result['step']);
        $this->assertSame('RET123', $result['error_code']);
        $this->assertSame('Offset rejected', $result['error']);
        $this->assertCount(3, $mock->calls);
    }

    private function config(): GstApi
    {
        $config = new GstApi();
        $config->offsetGstr3bEndpoint = 'https://api.whitebooks.in/gstr3b/retoffset';
        $config->gstr3bRetsumEndpoint = 'https://api.whitebooks.in/gstr3b/retsum';
        $config->generateChallanEndpoint = 'https://api.whitebooks.in/payment/generateChallan';
        $config->productionBaseUrl = 'https://api.whitebooks.in';
        $config->clientId = 'client-id';
        $config->clientSecret = 'client-secret';
        $config->verifySSL = false;
        $config->timeout = 10;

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
            'registration_date' => '01-04-2020',
        ];
    }

    private function challanPayload(): array
    {
        return [
            'gstin' => '27ABCDE1234F1Z5',
            'email_id' => 'taxpayer@example.com',
            'mobile_num' => '9999999999',
            'tp_name' => 'Taxpayer',
            'address' => 'Taxpayer address',
            'payment_mod' => 'IMP',
            'bank_cd' => '',
            'sub_pay_mod' => '',
            'ipAddr' => '203.0.113.9',
            'cgst_tax_amt' => 1.0,
            'cgst_int_amt' => 0.0,
            'cgst_fee_amt' => 0.0,
            'cgst_oth_amt' => 0.0,
            'cgst_pen_amt' => 0.0,
            'igst_tax_amt' => 0.0,
            'igst_int_amt' => 0.0,
            'igst_fee_amt' => 0.0,
            'igst_oth_amt' => 0.0,
            'igst_pen_amt' => 0.0,
            'sgst_tax_amt' => 0.0,
            'sgst_int_amt' => 0.0,
            'sgst_fee_amt' => 0.0,
            'sgst_oth_amt' => 0.0,
            'sgst_pen_amt' => 0.0,
            'cess_tax_amt' => 0.0,
            'cess_int_amt' => 0.0,
            'cess_fee_amt' => 0.0,
            'cess_oth_amt' => 0.0,
            'cess_pen_amt' => 0.0,
            'cgst_tot_amt' => 1.0,
            'igst_tot_amt' => 0.0,
            'sgst_tot_amt' => 0.0,
            'cess_tot_amt' => 0.0,
            'total_amt' => 1.0,
            'chln_rsn' => 'AOP',
            'chln_prd' => '092026',
        ];
    }

    private function validSavePayload(): array
    {
        return [
            'gstin' => '27ABCDE1234F1Z5',
            'ret_period' => '092026',
            'sup_details' => [],
            'inter_sup' => [],
            'itc_elg' => [],
            'inward_sup' => [],
            'intr_ltfee' => [],
        ];
    }

    private function retsumWithoutOffsetFields(): array
    {
        return [
            'status_cd' => '1',
            'data' => [
                'tx_pmt' => [
                    'net_tax_pay' => [[
                        'igst' => 999,
                        'cgst' => 888,
                        'sgst' => 777,
                        'cess' => 666,
                    ]],
                ],
                'intr_ltfee' => [
                    'intr_details' => ['iamt' => 0, 'camt' => 0, 'samt' => 0, 'csamt' => 0],
                    'ltfee_details' => ['iamt' => 0, 'camt' => 0, 'samt' => 0, 'csamt' => 0],
                ],
            ],
        ];
    }

    private function autoliabilitySource(float $igst = 40, float $cgst = 20): array
    {
        $zeroTotals = ['iamt' => 0, 'camt' => 0, 'samt' => 0, 'csamt' => 0];
        $supDetails = [
            'osup_3_1a' => ['subtotal' => ['iamt' => $igst, 'camt' => $cgst, 'samt' => 0, 'csamt' => 0]],
        ];
        foreach (['osup_3_1b', 'osup_3_1c', 'osup_3_1d', 'osup_3_1e'] as $section) {
            $supDetails[$section] = ['subtotal' => $zeroTotals];
        }

        return [
            'r3bautopop' => [
                'liabitc' => [
                    'sup_details' => $supDetails,
                ],
            ],
        ];
    }

    private function ledgerResponses(float $cashCgst = 50, float $igstCredit = 50, float $cashSgst = 0): array
    {
        return [
            [
                'status' => 200,
                'body' => json_encode([
                    'status_cd' => '1',
                    'op_bal' => [
                        'igstbal' => ['tx' => 0, 'intr' => 0, 'fee' => 0],
                        'cgstbal' => ['tx' => $cashCgst, 'intr' => 0, 'fee' => 0],
                        'sgstbal' => ['tx' => $cashSgst, 'intr' => 0, 'fee' => 0],
                        'cessbal' => ['tx' => 0, 'intr' => 0, 'fee' => 0],
                    ],
                    'cl_bal' => [
                        'igstbal' => ['tx' => 0, 'intr' => 0, 'fee' => 0],
                        'cgstbal' => ['tx' => $cashCgst, 'intr' => 0, 'fee' => 0],
                        'sgstbal' => ['tx' => $cashSgst, 'intr' => 0, 'fee' => 0],
                        'cessbal' => ['tx' => 0, 'intr' => 0, 'fee' => 0],
                    ],
                ]),
            ],
            [
                'status' => 200,
                'body' => json_encode([
                    'status_cd' => '1',
                    'itcLdgDtls' => [
                        'op_bal' => [
                            'igstTaxBal' => $igstCredit,
                            'cgstTaxBal' => 0,
                            'sgstTaxBal' => 0,
                            'cessTaxBal' => 0,
                        ],
                        'cl_bal' => [
                            'igstTaxBal' => $igstCredit,
                            'cgstTaxBal' => 0,
                            'sgstTaxBal' => 0,
                            'cessTaxBal' => 0,
                        ],
                    ],
                ]),
            ],
        ];
    }

    private function datasetWithTables(): array
    {
        return [
            'sections' => [[
                'tables' => [
                    ['id' => 'g3b-table-31', 'rows' => []],
                    ['id' => 'g3b-table-32', 'rows' => []],
                    ['id' => 'g3b-table-4a', 'rows' => []],
                    ['id' => 'g3b-table-4b', 'rows' => []],
                    ['id' => 'g3b-table-4d', 'rows' => []],
                    ['id' => 'g3b-table-5', 'rows' => [
                        ['supply_type' => 'From a supplier under composition scheme, exempt and nil rated supply'],
                        ['supply_type' => 'Non-GST supply'],
                    ]],
                    ['id' => 'g3b-table-interest', 'rows' => [
                        ['tax_head' => 'IGST', 'interest_amount' => 1, 'late_fee_amount' => 1],
                    ]],
                ],
            ]],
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