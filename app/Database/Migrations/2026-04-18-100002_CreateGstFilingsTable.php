<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGstFilingsTable extends Migration
{
    public function up()
    {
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
            'return_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'default'    => 'GSTR1',
            ],
            'gstin' => [
                'type'       => 'VARCHAR',
                'constraint' => 15,
                'default'    => '',
            ],
            'filing_period' => [
                'type'       => 'VARCHAR',
                'constraint' => 6,
                'default'    => '',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['draft', 'submitted', 'filed'],
                'default'    => 'draft',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['user_id', 'party_id', 'return_type', 'filing_period'], 'uq_user_party_return_period');
        $this->forge->addKey('user_id', false, false, 'idx_gst_filings_user');
        $this->forge->addKey('party_id', false, false, 'idx_gst_filings_party');
        $this->forge->addForeignKey('party_id', 'gst_parties', 'id', 'CASCADE', 'CASCADE', 'fk_gst_filings_party');
        $this->forge->createTable('gst_filings');
    }

    public function down()
    {
        $this->forge->dropTable('gst_filings');
    }
}
