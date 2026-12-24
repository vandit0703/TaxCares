<?php

use CodeIgniter\Test\CIUnitTestCase;

final class Gstr1aUploadTest extends CIUnitTestCase
{
    public function testGstr1aMetaFieldsAreInitializedAndDirectTrimReadsAreRemoved(): void
    {
        $view = file_get_contents(APPPATH . 'Views/taxation/gst/gstr1_tables_index.php');

        $this->assertIsString($view);
        $this->assertStringContainsString("<input id=\"metaGstin\"", $view);
        $this->assertStringContainsString("<input id=\"metaFp\"", $view);
        $this->assertStringContainsString('function getMetaFieldValue(id, fallback)', $view);
        $this->assertStringContainsString("getMetaFieldValue('metaGstin', META_GSTIN)", $view);
        $this->assertStringContainsString("getMetaFieldValue('metaFp', META_FP)", $view);
        $this->assertStringNotContainsString("getElementById('metaGstin').value.trim()", $view);
        $this->assertStringNotContainsString("getElementById('metaFp').value.trim()", $view);
        $this->assertStringNotContainsString("getElementById('previewEvcOtp').value.trim()", $view);
        $this->assertStringNotContainsString("getElementById('previewSignId').value.trim()", $view);
    }

    public function testGstr1aUploadHasTimeoutApiErrorAndButtonResetHandling(): void
    {
        $view = file_get_contents(APPPATH . 'Views/taxation/gst/gstr1_tables_index.php');

        $this->assertIsString($view);
        $this->assertStringContainsString('new AbortController()', $view);
        $this->assertStringContainsString("RETURN_TYPE === 'GSTR1A'", $view);
        $this->assertStringContainsString('GSTR-1A upload timed out. Please retry.', $view);
        $this->assertStringContainsString('btn.disabled = false;', $view);
        $this->assertStringContainsString('btn.innerHTML = oldHtml;', $view);
    }

    public function testGstr1aSaveMetaServerValidationRequiresGSTINAndPeriod(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/taxation/gst/GstReturnController.php');

        $this->assertIsString($controller);
        $this->assertStringContainsString("if (\$returnType === 'GSTR1A')", $controller);
        $this->assertStringContainsString('GSTIN and filing period are required for GSTR-1A.', $controller);
        $this->assertStringContainsString('Filing period must be MMYYYY (6 digits).', $controller);
    }
}
