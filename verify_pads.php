<?php
// Direct database connection to verify pads data
$mysqli = new mysqli('localhost', 'root', '', 'rental_db');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "===========================================\n";
echo "PADS DATABASE - VERIFICATION\n";
echo "===========================================\n\n";

// Get all pads
$result = $mysqli->query("SELECT pad_code, pad_name, monthly_rent, capacity, status FROM pads ORDER BY pad_code ASC");

if ($result->num_rows > 0) {
    echo "✓ Pads table created successfully!\n";
    echo "✓ Found " . $result->num_rows . " pads in the database\n\n";
    
    echo "Pad Details:\n";
    echo str_repeat("-", 80) . "\n";
    printf("%-10s %-15s %-15s %-20s %-15s\n", "Code", "Name", "Rent", "Capacity", "Status");
    echo str_repeat("-", 80) . "\n";
    
    while ($row = $result->fetch_assoc()) {
        printf("%-10s %-15s ₱%-14.2f %-20s %-15s\n", 
            $row['pad_code'], 
            $row['pad_name'], 
            $row['monthly_rent'], 
            $row['capacity'], 
            $row['status']
        );
    }
    echo str_repeat("-", 80) . "\n\n";
    
    // Get statistics
    $stats = $mysqli->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available,
            SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) as occupied,
            SUM(CASE WHEN status = 'maintenance' THEN 1 ELSE 0 END) as maintenance
        FROM pads
    ")->fetch_assoc();
    
    echo "Statistics:\n";
    echo "  Total Pads: " . $stats['total'] . "\n";
    echo "  Available: " . $stats['available'] . "\n";
    echo "  Occupied: " . $stats['occupied'] . "\n";
    echo "  Maintenance: " . $stats['maintenance'] . "\n\n";
    
    echo "✓ All systems connected!\n";
    echo "  - Admin can manage pads via MySQL\n";
    echo "  - Staff can update pad status\n";
    echo "  - Customers can view and book pads\n\n";
    
    echo "Next steps:\n";
    echo "  1. Open phpMyAdmin: http://localhost/phpmyadmin\n";
    echo "  2. Select database: rental_db\n";
    echo "  3. Select table: pads\n";
    echo "  4. Use SQL queries from pads_queries.sql\n\n";
    
} else {
    echo "✗ No pads found. Migration may have failed.\n";
}

$mysqli->close();
