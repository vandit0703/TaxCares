<?php

use CodeIgniter\Test\CIUnitTestCase;

final class Gstr3bWorkflowStateTest extends CIUnitTestCase
{
    public function testInitialGstr3bButtonsRestrictLaterActions(): void
    {
        $view = file_get_contents(APPPATH . 'Views/taxation/gst/gstr3b_index.php');

        $this->assertIsString($view);
        $this->assertStringContainsString('Payment Restricted Until Save', $view);
        $this->assertStringContainsString('$gstr3bSaved', $view);
        $this->assertStringContainsString('$gstr3bCanEvc', $view);
        $this->assertStringContainsString('Data Saved', $view);
    }

    public function testGstr3bWorkflowIsDerivedServerSide(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/taxation/gst/GstReturnController.php');

        $this->assertIsString($controller);
        $this->assertStringContainsString('private function buildGstr3bActionState', $controller);
        $this->assertStringContainsString("'saved' => \$saved", $controller);
        $this->assertStringContainsString("'challan_required' => \$challanRequired", $controller);
        $this->assertStringContainsString("'payment_complete' => \$paymentComplete", $controller);
        $this->assertStringContainsString("'can_evc' => \$canEvc", $controller);
        $this->assertStringContainsString("'can_file' => \$canFile", $controller);
    }

    public function testDirectSaveRouteIsPostOnlyAndFinalOtpIsValidated(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $controller = file_get_contents(APPPATH . 'Controllers/taxation/gst/GstReturnController.php');

        $this->assertIsString($routes);
        $this->assertStringNotContainsString("\$routes->get('tax/gst-return/(:segment)/gstr3b/save-data'", $routes);
        $this->assertStringContainsString("\$routes->post('tax/gst-return/(:segment)/gstr3b/save-data'", $routes);

        $this->assertIsString($controller);
        $this->assertStringContainsString("preg_match('/^[0-9]{6}$/', \$otp)", $controller);
        $this->assertStringContainsString('Enter a valid 6-digit EVC OTP for final GSTR-3B filing.', $controller);
    }

    public function testPaymentPartialDoesNotShowPrematureChallanOrEvcActions(): void
    {
        $partial = file_get_contents(APPPATH . 'Views/taxation/gst/partials/gstr3b_payment_overview.php');

        $this->assertIsString($partial);
        $this->assertStringContainsString('$canGenerateChallan', $partial);
        $this->assertStringContainsString('$canProceedToEvc', $partial);
        $this->assertStringContainsString('EVC Restricted Until Payment is Complete', $partial);
        $this->assertStringContainsString('Challan Not Available', $partial);
    }
}
