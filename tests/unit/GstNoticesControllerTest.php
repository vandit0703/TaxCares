<?php

use App\Controllers\taxation\gst\GSTNoticesController;
use App\Models\GstPartyModel;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Services;

final class GstNoticesControllerTest extends CIUnitTestCase
{
    protected function tearDown(): void
    {
        Services::session()->remove('user_id');
        Services::reset();
        parent::tearDown();
    }

    public function testSelectedPartyMustBelongToSignedInUser(): void
    {
        Services::session()->set('user_id', 42);
        Services::request()->setHeader('X-Requested-With', 'XMLHttpRequest');
        $partyModel = new class extends GstPartyModel {
            public array $lookups = [];

            public function __construct()
            {
            }

            public function getPartiesForUser(int $userId): array
            {
                return [['id' => 10, 'party_name' => 'Owned GST customer', 'party_gstin' => '27ABCDE1234F1Z5']];
            }

            public function getPartyForUser(int $partyId, int $userId): ?array
            {
                $this->lookups[] = ['party_id' => $partyId, 'user_id' => $userId];

                return $partyId === 10 && $userId === 42
                    ? ['id' => 10, 'party_name' => 'Owned GST customer', 'party_gstin' => '27ABCDE1234F1Z5']
                    : null;
            }
        };

        $controller = new class($partyModel) extends GSTNoticesController {
            public function __construct(private GstPartyModel $model)
            {
            }

            protected function partyModel(): GstPartyModel
            {
                return $this->model;
            }
        };
        $controller->initController(Services::request(), Services::response(), Services::logger());

        $response = $controller->index(99);

        $this->assertSame(404, $response->getStatusCode());

        $fetchResponse = $controller->fetch(99);

        $this->assertSame(404, $fetchResponse->getStatusCode());
        $this->assertSame([
            ['party_id' => 99, 'user_id' => 42],
            ['party_id' => 99, 'user_id' => 42],
        ], $partyModel->lookups);
    }

    public function testNoticesDashboardContainsTheRequestedEmptyState(): void
    {
        $view = file_get_contents(APPPATH . 'Views/taxation/gst/gst_notices_dashboard.php');

        $this->assertIsString($view);
        $this->assertStringContainsString("title.textContent = 'No Notices Found';", $view);
        $this->assertStringContainsString('There are currently no GST notices for this customer in the last 60 days.', $view);
        $this->assertStringContainsString('Your notices will appear here when issued by the GST department.', $view);
        $this->assertStringContainsString("icon.className = 'bi bi-file-earmark-text';", $view);
        $this->assertStringContainsString('Object.entries(values).forEach', $view);
        $this->assertStringContainsString('content.textContent = displayValue(value);', $view);
    }
}