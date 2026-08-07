<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProviderFieldsToGstFilingsTable extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('provider_status', 'gst_filings')) {
            return;
        }

        $this->forge->addColumn('gst_filings', [
            'provider_status' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'default' => '',
                'after' => 'status',
            ],
            'provider_reference' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
                'default' => '',
                'after' => 'provider_status',
            ],
            'provider_response' => [
                'type' => 'LONGTEXT',
                'null' => true,
                'after' => 'provider_reference',
            ],
            'provider_error_code' => [
                'type' => 'VARCHAR',
                'constraint' => 60,
                'default' => '',
                'after' => 'provider_response',
            ],
            'provider_error_message' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'provider_error_code',
            ],
            'provider_synced_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'provider_error_message',
            ],
            'filed_arn' => [
                'type' => 'VARCHAR',
                'constraint' => 64,
                'default' => '',
                'after' => 'provider_synced_at',
            ],
            'filed_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'filed_arn',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('gst_filings', [
            'provider_status',
            'provider_reference',
            'provider_response',
            'provider_error_code',
            'provider_error_message',
            'provider_synced_at',
            'filed_arn',
            'filed_at',
        ]);
    }
}