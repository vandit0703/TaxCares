<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BackfillGstLedgerClientId extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('gst_ledger_balances') || ! $this->db->fieldExists('client_id', 'gst_ledger_balances')) {
            return;
        }

        $clientId = trim((string) config('GstApi')->clientId);
        if ($clientId !== '') {
            $this->db->table('gst_ledger_balances')
                ->where('client_id', '')
                ->update(['client_id' => $clientId]);
        }
    }

    public function down()
    {
    }
}