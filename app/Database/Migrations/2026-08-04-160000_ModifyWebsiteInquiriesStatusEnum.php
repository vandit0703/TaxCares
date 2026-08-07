<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ModifyWebsiteInquiriesStatusEnum extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('website_inquiries', [
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['new', 'reviewed', 'contacted', 'callback', 'closed'],
                'default'    => 'new',
            ]
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('website_inquiries', [
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['new', 'reviewed', 'contacted', 'closed'],
                'default'    => 'new',
            ]
        ]);
    }
}
