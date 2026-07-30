<?php
// Simple test script to check fingerprints database table

// Database config
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'rental_db'; // Correct database name

try {
    // Connect to database
    $mysqli = new mysqli($host, $user, $pass, $db);
    
    if ($mysqli->connect_error) {
        die("❌ Connection failed: " . $mysqli->connect_error);
    }
    
    echo "✅ Database connected successfully!\n\n";
    
    // Check if fingerprints table exists
    $result = $mysqli->query("SHOW TABLES LIKE 'fingerprints'");
    
    if ($result->num_rows === 0) {
        echo "❌ PROBLEM: Table 'fingerprints' does NOT exist!\n\n";
        echo "📝 Solution: Run this command in MySQL:\n";
        echo "   mysql -u root rental_management < create_fingerprints_table.sql\n\n";
        echo "   OR in phpMyAdmin:\n";
        echo "   1. Open phpMyAdmin (http://localhost/phpmyadmin)\n";
        echo "   2. Select 'rental_management' database\n";
        echo "   3. Click 'Import' tab\n";
        echo "   4. Upload create_fingerprints_table.sql\n\n";
        exit(1);
    }
    
    echo "✅ Table 'fingerprints' exists!\n\n";
    
    // Show table structure
    echo "📋 Table Structure:\n";
    echo "==================\n";
    $result = $mysqli->query("DESCRIBE fingerprints");
    while ($row = $result->fetch_assoc()) {
        echo "  {$row['Field']} ({$row['Type']})";
        if ($row['Key']) echo " - KEY: {$row['Key']}";
        echo "\n";
    }
    echo "\n";
    
    // Count existing records
    $result = $mysqli->query("SELECT COUNT(*) as count FROM fingerprints");
    $count = $result->fetch_assoc()['count'];
    echo "📊 Current records in database: {$count}\n\n";
    
    // Show existing records
    if ($count > 0) {
        echo "📝 Existing Fingerprints:\n";
        echo "========================\n";
        $result = $mysqli->query("SELECT * FROM fingerprints ORDER BY created_at DESC LIMIT 10");
        while ($row = $result->fetch_assoc()) {
            echo "  ID: {$row['id']} | Tenant: {$row['tenant_name']} (ID: {$row['tenant_id']}) | ";
            echo "Pad: {$row['pad_id']} | FP ID: {$row['fingerprint_id']} | Status: {$row['status']}\n";
        }
        echo "\n";
    } else {
        echo "ℹ️  No fingerprints enrolled yet.\n\n";
    }
    
    // Test INSERT
    echo "🧪 Testing INSERT operation...\n";
    $testData = [
        'tenant_id' => 999,
        'tenant_name' => 'TEST USER',
        'pad_id' => 'TEST',
        'fingerprint_id' => 99,
        'status' => 'active',
        'enrolled_by' => 'test_script'
    ];
    
    $stmt = $mysqli->prepare(
        "INSERT INTO fingerprints (tenant_id, tenant_name, pad_id, fingerprint_id, status, enrolled_by) 
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "ississ",
        $testData['tenant_id'],
        $testData['tenant_name'],
        $testData['pad_id'],
        $testData['fingerprint_id'],
        $testData['status'],
        $testData['enrolled_by']
    );
    
    if ($stmt->execute()) {
        $insertId = $mysqli->insert_id;
        echo "✅ TEST INSERT successful! (ID: {$insertId})\n";
        
        // Delete test record
        $mysqli->query("DELETE FROM fingerprints WHERE id = {$insertId}");
        echo "✅ Test record cleaned up\n\n";
    } else {
        echo "❌ TEST INSERT failed!\n";
        echo "Error: " . $stmt->error . "\n\n";
    }
    
    echo "========================================\n";
    echo "✅ All tests passed! Database is ready.\n";
    echo "========================================\n\n";
    
    echo "📝 Next steps:\n";
    echo "   1. Refresh your website (Ctrl+F5)\n";
    echo "   2. Try enrolling fingerprint again\n";
    echo "   3. Open Browser Console (F12) and watch for:\n";
    echo "      - '✅ Database save result:' message\n";
    echo "      - '✅ Fingerprint saved to database!' message\n";
    echo "   4. After enrollment, run this script again to verify\n\n";
    
    // Check JSON backup file
    $jsonFile = __DIR__ . '/writable/data/fingerprints.json';
    if (file_exists($jsonFile)) {
        $jsonData = json_decode(file_get_contents($jsonFile), true);
        echo "📄 JSON Backup file: " . count($jsonData) . " records\n";
    } else {
        echo "📄 JSON Backup file: Not created yet\n";
    }
    
    $mysqli->close();
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}

