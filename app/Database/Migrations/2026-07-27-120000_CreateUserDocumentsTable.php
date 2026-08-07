<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserDocumentsTable extends Migration
{
    public function up()
    {
        // 1. Add document_limit to users table
        $this->forge->addColumn('users', [
            'document_limit' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 2,
                'after'      => 'is_verified',
            ],
        ]);

        // 2. Create user_documents table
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
            'file_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'file_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'file_size' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'file_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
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
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE', 'fk_user_documents_user');
        $this->forge->addKey('user_id', false, false, 'idx_user_documents_user');
        $this->forge->createTable('user_documents');
    }

    public function down()
    {
        // 1. Drop foreign key and table
        $this->forge->dropTable('user_documents');

        // 2. Drop column from users
        $this->forge->dropColumn('users', 'document_limit');
    }
}
