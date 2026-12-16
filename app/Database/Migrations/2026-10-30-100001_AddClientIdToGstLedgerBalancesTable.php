<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddClientIdToGstLedgerBalancesTable extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('client_id', 'gst_ledger_balances')) {
            $this->forge->addColumn('gst_ledger_balances', [
                'client_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => '',
                    'after'      => 'gstin',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('client_id', 'gst_ledger_balances')) {
            $this->forge->dropColumn('gst_ledger_balances', 'client_id');
        }
    }
}