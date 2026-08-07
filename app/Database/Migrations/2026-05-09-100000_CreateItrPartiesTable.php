<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateItrPartiesTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('itr_parties')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'party_name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'pan' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
            ],
            'dob' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
            'is_active' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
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
        $this->forge->addUniqueKey(['user_id', 'pan'], 'uq_itr_parties_user_pan');
        $this->forge->addKey('user_id', false, false, 'idx_itr_parties_user');
        $this->forge->createTable('itr_parties');
    }

    public function down()
    {
        if ($this->db->tableExists('itr_parties')) {
            $this->forge->dropTable('itr_parties');
        }
    }
}
