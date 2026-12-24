<?php

use CodeIgniter\Test\CIUnitTestCase;

final class GstReportsViewTest extends CIUnitTestCase
{
    public function testReportsViewDisplaysOnlyTheSixSupportedSectionNames(): void
    {
        $view = file_get_contents(APPPATH . 'Views/taxation/gst/gst_reports.php');

        $this->assertIsString($view);
        $this->assertStringContainsString("label: 'B2B Invoices'", $view);
        $this->assertStringContainsString("label: 'HSN Summary'", $view);
        $this->assertStringContainsString("label: 'Documents Issued'", $view);
        $this->assertStringContainsString("label: 'B2CS Invoices'", $view);
        $this->assertStringContainsString("label: 'Nil / Exempt'", $view);
        $this->assertStringContainsString("label: 'Credit / Debit Notes'", $view);

        preg_match('/const supportedSections = \[(.*?)\n    \];/s', $view, $sectionBlock);
        $this->assertNotEmpty($sectionBlock);
        preg_match_all("/label: '([^']+)'/", $sectionBlock[1], $matches);
        $this->assertSame([
            'B2B Invoices',
            'HSN Summary',
            'Documents Issued',
            'B2CS Invoices',
            'Nil / Exempt',
            'Credit / Debit Notes',
        ], $matches[1]);
    }

    public function testReportsViewNormalizesOnlySecSumAndHidesTechnicalColumns(): void
    {
        $view = file_get_contents(APPPATH . 'Views/taxation/gst/gst_reports.php');

        $this->assertIsString($view);
        $this->assertStringContainsString('Array.isArray(root.sec_sum)', $view);
        $this->assertStringContainsString("'sec_nm'", $view);
        $this->assertStringContainsString("'chksum'", $view);
        $this->assertStringContainsString("'newsumflag'", $view);
        $this->assertStringContainsString('displayColumnName(column)', $view);
        $this->assertStringNotContainsString('collectTables(', $view);
    }
}
