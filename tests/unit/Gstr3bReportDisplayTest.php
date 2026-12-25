<?php

use App\Services\Gstr3bManagedService;
use CodeIgniter\Test\CIUnitTestCase;

final class Gstr3bReportDisplayTest extends CIUnitTestCase
{
    public function testNestedProviderResponseMapsToOfficialSections(): void
    {
        $response = [
            'status_cd' => '1',
            'status_desc' => 'success',
            'data' => [
                'gstin' => '24BUUPM8510Q1ZR',
                'ret_period' => '112026',
                'sup_details' => [
                    'osup_det' => ['txval' => 1000, 'iamt' => 180, 'camt' => 0, 'samt' => 0, 'csamt' => 0],
                    'osup_zero' => ['txval' => 500, 'iamt' => 0, 'camt' => 0, 'samt' => 0, 'csamt' => 0],
                    'isup_rev' => ['txval' => 0, 'iamt' => 0, 'camt' => 45, 'samt' => 45, 'csamt' => 0],
                ],
                'inter_sup' => [
                    'unreg_details' => [['pos' => '27', 'txval' => 250]],
                    'comp_details' => [['pos' => '24', 'txval' => 300]],
                    'uin_details' => [],
                ],
                'itc_elg' => [
                    'itc_avl' => [['ty' => 'OTH', 'iamt' => 10, 'camt' => 20, 'samt' => 20, 'csamt' => 0]],
                    'itc_rev' => [['ty' => 'OTH', 'iamt' => 2, 'camt' => 3, 'samt' => 3, 'csamt' => 0]],
                    'itc_net' => ['iamt' => 8, 'camt' => 17, 'samt' => 17, 'csamt' => 0],
                    'itc_inelg' => [],
                ],
                'intr_ltfee' => [
                    'intr_details' => ['iamt' => 1, 'camt' => 2, 'samt' => 2, 'csamt' => 0],
                    'ltfee_details' => ['iamt' => 0, 'camt' => 3, 'samt' => 3, 'csamt' => 0],
                ],
                'tx_pmt' => [
                    'tx_py' => [['trans_typ' => 'Tax', 'igst' => ['tx' => 100, 'intr' => 0, 'fee' => 0]]],
                    'pdcash' => [],
                    'pditc' => [],
                    'net_tax_pay' => ['iamt' => 100],
                    'pdnls' => [],
                ],
                'eco_dtls' => [
                    'eco_sup' => ['txval' => 50, 'iamt' => 9, 'camt' => 0, 'samt' => 0, 'csamt' => 0],
                    'eco_reg_sup' => ['txval' => 25, 'iamt' => 0, 'camt' => 2, 'samt' => 2, 'csamt' => 0],
                ],
            ],
        ];

        $sections = (new Gstr3bManagedService())->buildOfficialSummarySections($response);

        $this->assertNotEmpty($sections);
        $titles = array_column($sections, 'title');
        $this->assertContains('3.1 Details of Outward Supplies and Inward Supplies Liable to Reverse Charge', $titles);
        $this->assertContains('3.2 Inter-State Supplies', $titles);
        $this->assertContains('4(A) ITC Available', $titles);
        $this->assertContains('5.1 Interest and Late Fee', $titles);
        $this->assertContains('6.1 Payment of Tax - Tax Paid', $titles);
        $this->assertContains('3.1.1 Supplies notified under section 9(5)', $titles);
    }

    public function testMissingFieldsAndEmptyArraysDoNotCreateDummyRows(): void
    {
        $response = [
            'status_cd' => '1',
            'data' => [
                'gstin' => '24BUUPM8510Q1ZR',
                'ret_period' => '112026',
                'sup_details' => [],
                'inter_sup' => [],
                'itc_elg' => [],
                'intr_ltfee' => [],
                'tx_pmt' => [],
                'eco_dtls' => [],
            ],
        ];

        $service = new Gstr3bManagedService();
        $report = $service->normalizeOfficialSummary($response);
        $sections = $service->buildOfficialSummarySections($response);

        $this->assertSame('24BUUPM8510Q1ZR', $report['gstin'] ?? '');
        $this->assertIsArray($sections);
        $this->assertEmpty($sections);
    }

    public function testProviderStatusCdZeroIsNotNormalizedAsSuccess(): void
    {
        $response = [
            'status_cd' => '0',
            'status_desc' => 'WB_ERR_9503 : Invalid GST Auth Token',
            'data' => [],
        ];

        $service = new Gstr3bManagedService();

        $this->assertSame([], $service->normalizeOfficialSummary($response));
        $this->assertSame([], $service->buildOfficialSummarySections($response));
    }

    public function testReportsViewUsesNestedReportAndStructuredSections(): void
    {
        $view = file_get_contents(APPPATH . 'Views/taxation/gst/gst_report_type_summary.php');

        $this->assertIsString($view);
        $this->assertStringContainsString("payload.data.data", $view);
        $this->assertStringContainsString('payload.sections', $view);
        $this->assertStringContainsString('formatMoney', $view);
        $this->assertStringContainsString('gst-common-report-context', $view);
    }
}
