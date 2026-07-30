<?php
// Test what format the API returns
require_once 'vendor/autoload.php';

$pdo = new PDO('mysql:host=localhost;dbname=rental_db', 'root', '');
$stmt = $pdo->query('SELECT * FROM access_logs ORDER BY created_at DESC LIMIT 3');
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "========================================\n";
echo "RAW API DATA (what frontend receives)\n";
echo "========================================\n\n";

echo json_encode([
    'success' => true,
    'logs' => $logs,
    'total' => count($logs)
], JSON_PRETTY_PRINT);

echo "\n\n========================================\n";
echo "DATE FORMAT ANALYSIS:\n";
echo "========================================\n\n";

foreach ($logs as $log) {
    echo "Log ID: " . $log['id'] . "\n";
    echo "access_date type: " . gettype($log['access_date']) . "\n";
    echo "access_date value: '" . $log['access_date'] . "'\n";
    echo "access_time type: " . gettype($log['access_time']) . "\n";
    echo "access_time value: '" . $log['access_time'] . "'\n";
    
    // Test date parsing
    $testDate = $log['access_date'] . 'T' . $log['access_time'];
    echo "Combined (ISO): '$testDate'\n";
    
    $timestamp = strtotime($testDate);
    if ($timestamp) {
        echo "✅ PHP can parse it: " . date('Y-m-d H:i:s', $timestamp) . "\n";
    } else {
        echo "❌ PHP CANNOT parse it!\n";
    }
    
    echo "----------------------------------------\n";
}
