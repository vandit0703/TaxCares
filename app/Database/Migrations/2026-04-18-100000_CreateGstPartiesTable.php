<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGstPartiesTable extends Migration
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
            'party_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'party_gstin' => [
                'type'       => 'VARCHAR',
                'constraint' => 15,
            ],
            'state_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 2,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'default'    => '',
            ],
            'contact_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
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
        $this->forge->addUniqueKey(['user_id', 'party_gstin'], 'uq_user_gstin');
        $this->forge->addKey('user_id', false, false, 'idx_gst_parties_user');
        $this->forge->createTable('gst_parties');
    }

    public function down()
    {
        $this->forge->dropTable('gst_parties');
    }
}
