<?php

use App\Models\GstFilingModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

final class GstFilingModelPeriodTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    private $database;
    private string $table;

    protected function setUp(): void
    {
        parent::setUp();
        $this->database = db_connect('tests');
        $this->table = $this->database->prefixTable('gst_filings');
        $this->database->query('DROP TABLE IF EXISTS `' . $this->table . '`');
        $this->database->query('CREATE TABLE `' . $this->table . '` (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            party_id INTEGER NOT NULL,
            return_type VARCHAR(10) NOT NULL,
            gstin VARCHAR(15) NOT NULL DEFAULT "",
            filing_period VARCHAR(6) NOT NULL DEFAULT "",
            status VARCHAR(16) NOT NULL DEFAULT "draft",
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            UNIQUE(user_id, party_id, return_type, filing_period)
        )');
    }

    protected function tearDown(): void
    {
        $this->database->query('DROP TABLE IF EXISTS `' . $this->table . '`');
        parent::tearDown();
    }

    public function testPeriodSpecificDraftDoesNotReuseAnotherPeriod(): void
    {
        $model = new GstFilingModel();
        $oldId = $model->insert([
            'user_id' => 7,
            'party_id' => 24,
            'return_type' => 'GSTR3B',
            'gstin' => '27ABCDE1234F1Z5',
            'filing_period' => '102026',
            'status' => 'draft',
        ]);

        $filing = $model->getOrCreateDraft(7, 24, 'GSTR3B', '27ABCDE1234F1Z5', '112026', false);

        $this->assertNotSame((int) $oldId, (int) $filing['id']);
        $this->assertSame('112026', $filing['filing_period']);
        $this->assertSame('102026', $model->find($oldId)['filing_period']);
    }
}