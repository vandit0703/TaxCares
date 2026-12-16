<?php

use App\Models\CaAssistanceRequestModel;
use App\Services\CaAssistanceRequestService;
use CodeIgniter\Test\CIUnitTestCase;

final class CaAssistanceRequestServiceTest extends CIUnitTestCase
{
    public function testValidRequestPersistsTheSelectedPracticeAndCustomerAvailability(): void
    {
        $saved = [];
        $service = new CaAssistanceRequestService(static function (array $data) use (&$saved): int {
            $saved = $data;
            return 47;
        });

        $result = $service->submit([
            'customer_name' => 'Asha Patel',
            'mobile' => '+91 98765 43210',
            'service_key' => 'gst',
            'description' => 'Need help reviewing quarterly GST filings.',
            'preferred_time' => 'afternoon',
            'availability' => 'Tuesday and Thursday, 3 PM to 5 PM',
        ], [
            'user_id' => 28,
            'ip_address' => '203.0.113.12',
            'user_agent' => 'Unit test browser',
        ]);

        $this->assertTrue($result['ok']);
        $this->assertSame(47, $result['request_id']);
        $this->assertSame('Asha Patel', $saved['customer_name']);
        $this->assertSame('gst', $saved['service_key']);
        $this->assertSame('afternoon', $saved['preferred_time']);
        $this->assertSame('Tuesday and Thursday, 3 PM to 5 PM', $saved['availability']);
        $this->assertSame(28, $saved['user_id']);
        $this->assertSame('new', $saved['status']);
    }

    public function testInvalidFieldsAreReportedAndNotPersisted(): void
    {
        $persistCalls = 0;
        $service = new CaAssistanceRequestService(static function (array $data) use (&$persistCalls): int {
            $persistCalls++;
            return 1;
        });

        $result = $service->submit([
            'customer_name' => 'A',
            'mobile' => 'not-a-number',
            'service_key' => 'unknown-practice',
            'description' => 'Short',
            'preferred_time' => 'overnight',
            'availability' => '',
        ]);

        $this->assertFalse($result['ok']);
        $this->assertArrayHasKey('customer_name', $result['errors']);
        $this->assertArrayHasKey('mobile', $result['errors']);
        $this->assertArrayHasKey('service_key', $result['errors']);
        $this->assertArrayHasKey('description', $result['errors']);
        $this->assertArrayHasKey('preferred_time', $result['errors']);
        $this->assertArrayHasKey('availability', $result['errors']);
        $this->assertSame(0, $persistCalls);
    }

    public function testServiceCatalogContainsAllNineRequestedPracticeAreas(): void
    {
        $this->assertSame([
            'income-tax' => 'Income Tax',
            'capital-gains-tax' => 'Capital Gains Tax',
            'gst' => 'GST',
            'service-tax' => 'Service Tax',
            'vat' => 'VAT',
            'corporate-tax' => 'Corporate Tax',
            'property-tax' => 'Property Tax',
            'audit' => 'Audit',
            'professional-tax' => 'Professional Tax',
        ], CaAssistanceRequestModel::SERVICES);
    }
}