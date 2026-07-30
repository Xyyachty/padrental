<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDepositReturnFieldsToBookings extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('bookings')) {
            return;
        }

        $fields = [];

        if (!$this->db->fieldExists('deposit_returned', 'bookings')) {
            $fields['deposit_returned'] = [
                'type' => 'TINYINT',
                'constraint' => 1,
                'null' => false,
                'default' => 0,
                'after' => 'deposit_amount',
            ];
        }

        if (!$this->db->fieldExists('deposit_returned_at', 'bookings')) {
            $fields['deposit_returned_at'] = [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'deposit_returned',
            ];
        }

        if (!$this->db->fieldExists('deposit_returned_by', 'bookings')) {
            $fields['deposit_returned_by'] = [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'deposit_returned_at',
            ];
        }

        if (!$this->db->fieldExists('deposit_return_notes', 'bookings')) {
            $fields['deposit_return_notes'] = [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'deposit_returned_by',
            ];
        }

        if (!empty($fields)) {
            $this->forge->addColumn('bookings', $fields);
        }
    }

    public function down()
    {
        if (!$this->db->tableExists('bookings')) {
            return;
        }

        $dropColumns = [];
        foreach (['deposit_return_notes', 'deposit_returned_by', 'deposit_returned_at', 'deposit_returned'] as $column) {
            if ($this->db->fieldExists($column, 'bookings')) {
                $dropColumns[] = $column;
            }
        }

        if (!empty($dropColumns)) {
            $this->forge->dropColumn('bookings', $dropColumns);
        }
    }
}
