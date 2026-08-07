<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateItrFilingDataTable extends Migration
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
            'filing_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'step_key' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'data' => [
                'type' => 'JSON',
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
        $this->forge->addUniqueKey(['filing_id', 'step_key'], 'uq_filing_step');
        $this->forge->addForeignKey('filing_id', 'itr_filings', 'id', 'CASCADE', 'CASCADE', 'fk_filing_data_filing');
        $this->forge->createTable('itr_filing_data');
    }

    public function down()
    {
        $this->forge->dropTable('itr_filing_data');
    }
}
