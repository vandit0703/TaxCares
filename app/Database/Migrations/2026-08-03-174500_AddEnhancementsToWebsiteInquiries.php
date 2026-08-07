<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEnhancementsToWebsiteInquiries extends Migration
{
    public function up()
    {
        $fieldsToAdd = [];

        if (! $this->db->fieldExists('callback_answered', 'website_inquiries')) {
            $fieldsToAdd['callback_answered'] = [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'status',
            ];
        }
        if (! $this->db->fieldExists('callback_answer', 'website_inquiries')) {
            $fieldsToAdd['callback_answer'] = [
                'type'       => 'TEXT',
                'null'       => true,
                'after'      => 'callback_answered',
            ];
        }
        if (! $this->db->fieldExists('assigned_to', 'website_inquiries')) {
            $fieldsToAdd['assigned_to'] = [
                'type'       => 'INT',
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'callback_answer',
            ];
        }
        if (! $this->db->fieldExists('last_updated_by', 'website_inquiries')) {
            $fieldsToAdd['last_updated_by'] = [
                'type'       => 'INT',
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'assigned_to',
            ];
        }
        if (! $this->db->fieldExists('itr_username', 'website_inquiries')) {
            $fieldsToAdd['itr_username'] = [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'last_updated_by',
            ];
        }
        if (! $this->db->fieldExists('itr_password', 'website_inquiries')) {
            $fieldsToAdd['itr_password'] = [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'itr_username',
            ];
        }

        if (!empty($fieldsToAdd)) {
            $this->forge->addColumn('website_inquiries', $fieldsToAdd);
        }

        // Add indexes safely
        try {
            $this->db->query('ALTER TABLE website_inquiries ADD INDEX idx_website_inquiries_assigned_to (assigned_to)');
        } catch (\Exception $e) {}

        try {
            $this->db->query('ALTER TABLE website_inquiries ADD INDEX idx_website_inquiries_last_updated_by (last_updated_by)');
        } catch (\Exception $e) {}
    }

    public function down()
    {
        try {
            $this->db->query('ALTER TABLE website_inquiries DROP INDEX idx_website_inquiries_assigned_to');
        } catch (\Exception $e) {}

        try {
            $this->db->query('ALTER TABLE website_inquiries DROP INDEX idx_website_inquiries_last_updated_by');
        } catch (\Exception $e) {}

        $fieldsToDrop = [];
        foreach (['callback_answered', 'callback_answer', 'assigned_to', 'last_updated_by', 'itr_username', 'itr_password'] as $col) {
            if ($this->db->fieldExists($col, 'website_inquiries')) {
                $fieldsToDrop[] = $col;
            }
        }

        if (!empty($fieldsToDrop)) {
            $this->forge->dropColumn('website_inquiries', $fieldsToDrop);
        }
    }
}
