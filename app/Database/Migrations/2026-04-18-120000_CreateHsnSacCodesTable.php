<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHsnSacCodesTable extends Migration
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
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 8,
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['Goods', 'Services'],
                'default'    => 'Goods',
            ],
            'description' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
            ],
            'gst_rate' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
            ],
            'uqc' => [
                'type'       => 'VARCHAR',
                'constraint' => 8,
                'null'       => true,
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
        $this->forge->addKey('code');
        $this->forge->addKey('type');

        $this->forge->createTable('hsn_sac_codes', true);
    }

    public function down()
    {
        $this->forge->dropTable('hsn_sac_codes', true);
    }
}
