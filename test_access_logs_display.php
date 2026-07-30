<?php
/**
 * TEST ACCESS LOGS DISPLAY
 * Run this to check if access logs exist in database
 */

require 'vendor/autoload.php';

$db = \Config\Database::connect();

echo "=== CHECKING ACCESS LOGS IN DATABASE ===\n\n";

// Check if table exists
$query = $db->query("SHOW TABLES LIKE 'access_logs'");
if ($query->getNumRows() == 0) {
    echo "❌ ERROR: access_logs table does NOT exist!\n";
    echo "You need to create it first.\n";
    exit;
}

echo "✅ access_logs table exists\n\n";

// Get total count
$result = $db->query("SELECT COUNT(*) as total FROM access_logs");
$row = $result->getRow();
$total = $row->total;

echo "Total logs in database: $total\n\n";

if ($total == 0) {
    echo "❌ No access logs found in database!\n";
    echo "This means:\n";
    echo "  1. Arduino is not sending LOG messages to ESP32, OR\n";
    echo "  2. ESP32 is not connected to Arduino Serial2, OR\n";
    echo "  3. ESP32 is not sending logs to website API, OR\n";
    echo "  4. Website API is not saving logs to database\n\n";
    echo "Debug steps:\n";
    echo "  1. Open Arduino Serial Monitor and check if you see 'LOG:...' messages\n";
    echo "  2. Open ESP32 Serial Monitor and check if it receives LOG messages\n";
    echo "  3. Check ESP32 logs to see if it sends HTTP POST to website\n";
    echo "  4. Check CodeIgniter logs at: writable/logs/\n";
} else {
    echo "✅ Access logs exist! Showing last 10:\n\n";
    
    $logs = $db->query("SELECT * FROM access_logs ORDER BY id DESC LIMIT 10")->getResultArray();
    
    foreach ($logs as $log) {
        $icon = $log['access_type'] === 'fingerprint' ? '🔐' : '⌨️';
        $status = $log['status'] === 'granted' ? '✅' : '❌';
        
        echo "$icon {$log['access_date']} {$log['access_time']} | ";
        echo "Tenant: {$log['tenant_name']} ({$log['tenant_id']}) | ";
        echo "Pad: {$log['pad_id']} | ";
        echo "Type: {$log['access_type']} | ";
        echo "Status: $status {$log['status']}\n";
    }
}

echo "\n=== END OF TEST ===\n";
