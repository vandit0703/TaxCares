<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGstLedgerBalancesTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('gst_ledger_balances')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'party_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'gstin' => [
                'type'       => 'VARCHAR',
                'constraint' => 15,
            ],
            'ledger_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'period_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 6,
            ],
            'from_date' => [
                'type'       => 'DATE',
            ],
            'to_date' => [
                'type' => 'DATE',
            ],
            'registration_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'igst_balance' => [
                'type'       => 'DECIMAL',
                'constraint' => '20,2',
            ],
            'cgst_balance' => [
                'type'       => 'DECIMAL',
                'constraint' => '20,2',
            ],
            'sgst_balance' => [
                'type'       => 'DECIMAL',
                'constraint' => '20,2',
            ],
            'cess_balance' => [
                'type'       => 'DECIMAL',
                'constraint' => '20,2',
            ],
            'provider_http_status' => [
                'type'       => 'SMALLINT',
                'constraint' => 5,
                'default'    => 200,
            ],
            'provider_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'success',
            ],
            'response_payload' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            'fetched_at' => [
                'type' => 'DATETIME',
            ],
            'created_at' => [
                'type' => 'DATETIME',
            ],
            'updated_at' => [
                'type' => 'DATETIME',
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(
            ['party_id', 'gstin', 'ledger_type', 'period_code', 'from_date', 'to_date'],
            'uq_gst_ledger_snapshot'
        );
        $this->forge->addKey(['user_id', 'party_id', 'gstin'], false, false, 'idx_gst_ledger_owner');
        $this->forge->addKey(['party_id', 'ledger_type', 'fetched_at'], false, false, 'idx_gst_ledger_latest');
        $this->forge->addForeignKey('party_id', 'gst_parties', 'id', 'CASCADE', 'CASCADE', 'fk_gst_ledger_party');
        $this->forge->createTable('gst_ledger_balances');
    }

    public function down()
    {
        $this->forge->dropTable('gst_ledger_balances', true);
    }
}