<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVisitsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'pad_id' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'tenant_name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'tenant_email' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'tenant_phone' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'comment' => 'Link to users table',
            ],
            'visit_date' => [
                'type' => 'DATE',
            ],
            'visit_time' => [
                'type' => 'TIME',
            ],
            'message' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'in_progress', 'approved', 'rejected', 'completed'],
                'default' => 'pending',
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'Staff notes',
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

        $this->forge->addKey('id', true);
        $this->forge->addKey('tenant_email');
        $this->forge->addKey('user_id');
        $this->forge->addKey('status');
        $this->forge->createTable('visits');
    }

    public function down()
    {
        $this->forge->dropTable('visits');
    }
}
