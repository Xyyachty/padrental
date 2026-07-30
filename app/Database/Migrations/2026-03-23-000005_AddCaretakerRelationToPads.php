<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCaretakerRelationToPads extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();

        if (!$db->tableExists('caretakers')) {
            $forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'auto_increment' => true,
                ],
                'email' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'username' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                ],
                'password' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'first_name' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                ],
                'last_name' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                ],
                'contact_number' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                ],
                'status' => [
                    'type' => 'ENUM',
                    'constraint' => ['active', 'disabled'],
                    'default' => 'active',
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

            $forge->addKey('id', true);
            $forge->addUniqueKey('email');
            $forge->addUniqueKey('username');
            $forge->addKey('status');
            $forge->createTable('caretakers');
        }

        if ($db->tableExists('pads') && !$db->fieldExists('caretaker_id', 'pads')) {
            $forge->addColumn('pads', [
                'caretaker_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'status',
                ],
            ]);
        }

        // Ensure compatibility with unsigned caretakers.id for FK creation.
        try {
            $db->query('ALTER TABLE pads MODIFY COLUMN caretaker_id INT(11) UNSIGNED NULL');
        } catch (\Throwable $e) {
            log_message('info', 'Could not normalize pads.caretaker_id type: ' . $e->getMessage());
        }

        // Remove orphan references before adding FK constraint.
        try {
            $db->query('UPDATE pads p LEFT JOIN caretakers c ON c.id = p.caretaker_id SET p.caretaker_id = NULL WHERE p.caretaker_id IS NOT NULL AND c.id IS NULL');
        } catch (\Throwable $e) {
            log_message('info', 'Could not clean orphan caretaker assignments: ' . $e->getMessage());
        }

        try {
            $db->query('CREATE INDEX idx_caretaker_id ON pads(caretaker_id)');
        } catch (\Throwable $e) {
            log_message('info', 'Index idx_caretaker_id might already exist: ' . $e->getMessage());
        }

        try {
            $db->query('ALTER TABLE pads ADD CONSTRAINT fk_pads_caretaker FOREIGN KEY (caretaker_id) REFERENCES caretakers(id) ON DELETE SET NULL ON UPDATE CASCADE');
        } catch (\Throwable $e) {
            log_message('info', 'Foreign key fk_pads_caretaker might already exist: ' . $e->getMessage());
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();

        try {
            $db->query('ALTER TABLE pads DROP FOREIGN KEY fk_pads_caretaker');
        } catch (\Throwable $e) {
            // Ignore if foreign key does not exist.
        }

        try {
            $db->query('DROP INDEX idx_caretaker_id ON pads');
        } catch (\Throwable $e) {
            // Ignore if index does not exist.
        }

        if ($db->tableExists('pads') && $db->fieldExists('caretaker_id', 'pads')) {
            $forge->dropColumn('pads', 'caretaker_id');
        }
    }
}
