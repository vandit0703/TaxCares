<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCaAssistanceRequestsTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('ca_assistance_requests')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true,
            ],
            'customer_name' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'mobile' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
            ],
            'service_key' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'description' => [
                'type' => 'TEXT',
            ],
            'preferred_time' => [
                'type' => 'VARCHAR',
                'constraint' => 40,
            ],
            'availability' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['new', 'contacted', 'scheduled', 'closed'],
                'default' => 'new',
            ],
            'admin_notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'ip_address' => [
                'type' => 'VARCHAR',
                'constraint' => 45,
                'null' => true,
            ],
            'user_agent' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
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
        $this->forge->addKey('user_id', false, false, 'idx_ca_assistance_user');
        $this->forge->addKey('status', false, false, 'idx_ca_assistance_status');
        $this->forge->addKey('service_key', false, false, 'idx_ca_assistance_service');
        $this->forge->addKey('created_at', false, false, 'idx_ca_assistance_created');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE', 'fk_ca_assistance_user');
        $this->forge->createTable('ca_assistance_requests');
    }

    public function down()
    {
        $this->forge->dropTable('ca_assistance_requests', true);
    }
}