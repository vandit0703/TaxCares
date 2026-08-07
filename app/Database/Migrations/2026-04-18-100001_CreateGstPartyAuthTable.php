<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGstPartyAuthTable extends Migration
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
            'party_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'auth_token' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'sek' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'return_period' => [
                'type'       => 'VARCHAR',
                'constraint' => 6,
                'default'    => '',
            ],
            'expires_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'raw_response' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('party_id', 'gst_parties', 'id', 'CASCADE', 'CASCADE', 'fk_party_auth_party');
        $this->forge->addKey('party_id', false, false, 'idx_party_auth_party');
        $this->forge->createTable('gst_party_auth');
    }

    public function down()
    {
        $this->forge->dropTable('gst_party_auth');
    }
}
