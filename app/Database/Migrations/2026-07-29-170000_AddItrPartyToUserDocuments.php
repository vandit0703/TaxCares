<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddItrPartyToUserDocuments extends Migration
{
    public function up()
    {
        $this->forge->addColumn('user_documents', [
            'itr_party_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'user_id',
            ],
        ]);

        // Add foreign key constraint
        $this->db->query('ALTER TABLE user_documents ADD CONSTRAINT fk_user_documents_itr_party FOREIGN KEY (itr_party_id) REFERENCES itr_parties(id) ON DELETE CASCADE ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE user_documents ADD INDEX idx_user_documents_itr_party (itr_party_id)');
    }

    public function down()
    {
        // Drop foreign key and column
        $this->db->query('ALTER TABLE user_documents DROP FOREIGN KEY fk_user_documents_itr_party');
        $this->db->query('ALTER TABLE user_documents DROP INDEX idx_user_documents_itr_party');
        $this->forge->dropColumn('user_documents', 'itr_party_id');
    }
}
