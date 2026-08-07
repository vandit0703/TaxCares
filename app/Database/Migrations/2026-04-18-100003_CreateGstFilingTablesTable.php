<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGstFilingTablesTable extends Migration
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
            'table_key' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'data' => [
                'type' => 'JSON',
            ],
            'row_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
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
        $this->forge->addUniqueKey(['filing_id', 'table_key'], 'uq_filing_table');
        $this->forge->addForeignKey('filing_id', 'gst_filings', 'id', 'CASCADE', 'CASCADE', 'fk_filing_tables_filing');
        $this->forge->createTable('gst_filing_tables');
    }

    public function down()
    {
        $this->forge->dropTable('gst_filing_tables');
    }
}
