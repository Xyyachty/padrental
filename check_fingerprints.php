<?php
/**
 * CHECK ACTIVE FINGERPRINTS
 * Shows which fingerprint IDs are currently in use
 */

// Simple direct MySQL connection
$host = 'localhost';
$database = 'rental_db'; // Database name from Config\Database.php
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage() . "\n");
}

echo "========================================\n";
echo "ACTIVE FINGERPRINTS IN DATABASE\n";
echo "========================================\n\n";

// Get all active fingerprints
$stmt = $pdo->query("SELECT * FROM fingerprints WHERE status='active' ORDER BY fingerprint_id");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($results)) {
    echo "✅ NO ACTIVE FINGERPRINTS FOUND!\n";
    echo "All fingerprint IDs (1-127) are AVAILABLE.\n\n";
} else {
    echo "Currently used fingerprint IDs:\n\n";
    foreach ($results as $row) {
        echo "🔐 ID: " . str_pad($row['fingerprint_id'], 3, ' ', STR_PAD_LEFT);
        echo " | Tenant: " . $row['tenant_name'] . " (" . $row['tenant_id'] . ")";
        echo " | Pad: " . $row['pad_id'];
        echo " | Enrolled: " . $row['created_at'];
        echo "\n";
    }
    
    echo "\n----------------------------------------\n";
    echo "Total active fingerprints: " . count($results) . "\n";
    
    // Find next available ID
    $usedIds = array_column($results, 'fingerprint_id');
    for ($i = 1; $i <= 127; $i++) {
        if (!in_array($i, $usedIds)) {
            echo "✅ Next available ID: " . $i . "\n";
            break;
        }
    }
}

echo "\n========================================\n";
echo "FINGERPRINT ID USAGE GUIDE:\n";
echo "========================================\n";
echo "- Total capacity: 127 fingerprints\n";
echo "- Used: " . count($results) . "\n";
echo "- Available: " . (127 - count($results)) . "\n\n";

// Show inactive/deleted fingerprints
$stmtInactive = $pdo->query("SELECT * FROM fingerprints WHERE status='inactive' ORDER BY fingerprint_id");
$inactive = $stmtInactive->fetchAll(PDO::FETCH_ASSOC);

if (!empty($inactive)) {
    echo "\n📦 INACTIVE FINGERPRINTS (can be reused):\n\n";
    foreach ($inactive as $row) {
        echo "   ID: " . str_pad($row['fingerprint_id'], 3, ' ', STR_PAD_LEFT);
        echo " | Was: " . $row['tenant_name'];
        echo " | Deleted: " . $row['updated_at'];
        echo "\n";
    }
}

echo "\n========================================\n";
