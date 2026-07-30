<?php
// Check access logs data
require_once 'vendor/autoload.php';

// Direct database connection
$host = 'localhost';
$db = 'rental_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "========================================\n";
    echo "ACCESS LOGS DATA\n";
    echo "========================================\n\n";
    
    // Get all access logs
    $stmt = $pdo->query("
        SELECT id, tenant_id, tenant_name, pad_id, access_type, status, 
               access_date, access_time, created_at
        FROM access_logs 
        ORDER BY created_at DESC 
        LIMIT 10
    ");
    
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($logs)) {
        echo "❌ No access logs found!\n";
    } else {
        echo "Found " . count($logs) . " access logs:\n\n";
        
        foreach ($logs as $log) {
            echo "----------------------------------------\n";
            echo "ID:           " . ($log['id'] ?? 'NULL') . "\n";
            echo "Tenant:       " . ($log['tenant_name'] ?? 'NULL') . " (ID: " . ($log['tenant_id'] ?? 'NULL') . ")\n";
            echo "Pad:          " . ($log['pad_id'] ?? 'NULL') . "\n";
            echo "Type:         " . ($log['access_type'] ?? 'NULL') . "\n";
            echo "Status:       " . ($log['status'] ?? 'NULL') . "\n";
            echo "Access Date:  " . ($log['access_date'] ?? 'NULL') . "\n";
            echo "Access Time:  " . ($log['access_time'] ?? 'NULL') . "\n";
            echo "Created At:   " . ($log['created_at'] ?? 'NULL') . "\n";
            
            // Check if date/time are NULL
            if (empty($log['access_date']) || empty($log['access_time'])) {
                echo "⚠️  WARNING: Missing date/time!\n";
            }
            
            echo "\n";
        }
    }
    
    echo "========================================\n";
    
} catch(PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "\n";
}
