<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class LinkItrFilingsToParties extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('itr_filings') || ! $this->db->tableExists('itr_parties')) {
            return;
        }

        if (! $this->db->fieldExists('party_id', 'itr_filings')) {
            $this->forge->addColumn('itr_filings', [
                'party_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'user_id',
                ],
            ]);
        }

        $users = $this->db->table('users')->get()->getResultArray();
        foreach ($users as $user) {
            $userId = (int) ($user['id'] ?? 0);
            if ($userId <= 0) {
                continue;
            }

            $pan = strtoupper(trim((string) ($user['pan'] ?? '')));
            $partyTable = $this->db->table('itr_parties')->where('user_id', $userId);
            if ($pan !== '') {
                $partyTable->where('pan', $pan);
            }
            $party = $partyTable->get()->getRowArray();

            if ($party === null) {
                $this->db->table('itr_parties')->insert([
                    'user_id' => $userId,
                    'party_name' => trim((string) ($user['name'] ?? 'Primary Taxpayer')),
                    'pan' => $pan !== '' ? $pan : null,
                    'dob' => null,
                    'email' => trim((string) ($user['email'] ?? '')) ?: null,
                    'phone' => trim((string) ($user['phone'] ?? '')) ?: null,
                    'is_active' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                $partyId = (int) $this->db->insertID();
            } else {
                $partyId = (int) ($party['id'] ?? 0);
            }

            if ($partyId > 0) {
                $this->db->table('itr_filings')
                    ->where('user_id', $userId)
                    ->where('party_id', null)
                    ->update(['party_id' => $partyId]);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('itr_filings') && $this->db->fieldExists('party_id', 'itr_filings')) {
            $this->forge->dropColumn('itr_filings', 'party_id');
        }
    }
}
