<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFilingFlowFieldsToGstFilingsTable extends Migration
{
    public function up()
    {
        // 1. Add progress tracking fields to gst_filings if they do not exist
        $fields = [];
        if (!$this->db->fieldExists('upload_status', 'gst_filings')) {
            $fields['upload_status'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => '',
                'after'      => 'provider_status',
            ];
        }
        if (!$this->db->fieldExists('summary_status', 'gst_filings')) {
            $fields['summary_status'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => '',
                'after'      => 'upload_status',
            ];
        }
        if (!$this->db->fieldExists('proceed_status', 'gst_filings')) {
            $fields['proceed_status'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => '',
                'after'      => 'summary_status',
            ];
        }
        if (!$this->db->fieldExists('otp_status', 'gst_filings')) {
            $fields['otp_status'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => '',
                'after'      => 'proceed_status',
            ];
        }
        if (!$this->db->fieldExists('filed_status', 'gst_filings')) {
            $fields['filed_status'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => '',
                'after'      => 'otp_status',
            ];
        }
        if (!$this->db->fieldExists('json_path', 'gst_filings')) {
            $fields['json_path'] = [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'default'    => '',
                'after'      => 'filed_at',
            ];
        }
        if (!$this->db->fieldExists('retry_count', 'gst_filings')) {
            $fields['retry_count'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'json_path',
            ];
        }

        if (!empty($fields)) {
            $this->forge->addColumn('gst_filings', $fields);
        }

        // 2. Create gst_filing_logs table
        if (!$this->db->tableExists('gst_filing_logs')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'filing_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'step' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                ],
                'request_url' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'request_headers' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'request_payload' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'response_headers' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'response_body' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'response_time' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'error_code' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 60,
                    'default'    => '',
                ],
                'error_message' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'reference_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                    'default'    => '',
                ],
                'arn' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
                    'default'    => '',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addKey('filing_id', false, false, 'idx_gst_filing_logs_filing');
            $this->forge->addForeignKey('filing_id', 'gst_filings', 'id', 'CASCADE', 'CASCADE', 'fk_gst_filing_logs_filing');
            $this->forge->createTable('gst_filing_logs');
        }
    }

    public function down()
    {
        if ($this->db->tableExists('gst_filing_logs')) {
            $this->forge->dropTable('gst_filing_logs');
        }

        $this->forge->dropColumn('gst_filings', [
            'upload_status',
            'summary_status',
            'proceed_status',
            'otp_status',
            'filed_status',
            'json_path',
            'retry_count',
        ]);
    }
}
