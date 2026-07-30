<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMissingIndexes extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        // Add index to bookings.pad_id (used in JOINs and WHERE clauses)
        try {
            $db->query('CREATE INDEX idx_pad_id ON bookings(pad_id)');
        } catch (\Exception $e) {
            // Index might already exist
            log_message('info', 'Index idx_pad_id might already exist: ' . $e->getMessage());
        }
        
        // Add index to bookings.created_at (used for ordering)
        try {
            $db->query('CREATE INDEX idx_created_at ON bookings(created_at)');
        } catch (\Exception $e) {
            log_message('info', 'Index idx_created_at might already exist: ' . $e->getMessage());
        }
        
        // Add composite index for common queries: status + created_at
        try {
            $db->query('CREATE INDEX idx_status_created ON bookings(status, created_at DESC)');
        } catch (\Exception $e) {
            log_message('info', 'Index idx_status_created might already exist: ' . $e->getMessage());
        }
        
        // Optimize tables
        $db->query('OPTIMIZE TABLE bookings');
        $db->query('OPTIMIZE TABLE pads');
        $db->query('OPTIMIZE TABLE caretakers');
    }

    public function down()
    {
        $db = \Config\Database::connect();
        
        try {
            $db->query('DROP INDEX idx_pad_id ON bookings');
        } catch (\Exception $e) {
            // Index might not exist
        }
        
        try {
            $db->query('DROP INDEX idx_created_at ON bookings');
        } catch (\Exception $e) {
            // Index might not exist
        }
        
        try {
            $db->query('DROP INDEX idx_status_created ON bookings');
        } catch (\Exception $e) {
            // Index might not exist
        }
    }
}
