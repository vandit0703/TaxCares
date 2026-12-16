<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVerifiedReturnStatusFieldsToGstFilings extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('gst_filings')) {
            return;
        }

        $fields = [];
        if (! $this->db->fieldExists('return_status', 'gst_filings')) {
            $fields['return_status'] = [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => '',
            ];
        }
        if (! $this->db->fieldExists('return_status_arn', 'gst_filings')) {
            $fields['return_status_arn'] = [
                'type' => 'VARCHAR',
                'constraint' => 64,
                'default' => '',
            ];
        }
        if (! $this->db->fieldExists('return_status_filed_at', 'gst_filings')) {
            $fields['return_status_filed_at'] = [
                'type' => 'DATETIME',
                'null' => true,
            ];
        }
        if (! $this->db->fieldExists('return_status_verified_at', 'gst_filings')) {
            $fields['return_status_verified_at'] = [
                'type' => 'DATETIME',
                'null' => true,
            ];
        }

        if ($fields !== []) {
            $this->forge->addColumn('gst_filings', $fields);
        }
    }

    public function down()
    {
        if (! $this->db->tableExists('gst_filings')) {
            return;
        }

        foreach (['return_status', 'return_status_arn', 'return_status_filed_at', 'return_status_verified_at'] as $field) {
            if ($this->db->fieldExists($field, 'gst_filings')) {
                $this->forge->dropColumn('gst_filings', $field);
            }
        }
    }
}