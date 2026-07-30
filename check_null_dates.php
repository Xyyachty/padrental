<?php
// Check for NULL dates in access_logs
$pdo = new PDO('mysql:host=localhost;dbname=rental_db', 'root', '');
$stmt = $pdo->query('SELECT id, tenant_name, access_date, access_time FROM access_logs WHERE access_date IS NULL OR access_time IS NULL OR access_date = "" OR access_time = "" LIMIT 20');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "========================================\n";
echo count($rows) . " rows with NULL/empty dates or times\n";
echo "========================================\n\n";

foreach($rows as $r) {
    echo "ID: " . $r['id'] . "\n";
    echo "Tenant: " . ($r['tenant_name'] ?: 'NULL') . "\n";
    echo "Date: " . ($r['access_date'] ?: 'NULL') . "\n";
    echo "Time: " . ($r['access_time'] ?: 'NULL') . "\n";
    echo "----------------------------------------\n";
}

if (count($rows) === 0) {
    echo "✅ All access logs have valid dates and times!\n";
}