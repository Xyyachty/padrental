<?php
// Run the rental_schedules table creation SQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rental_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read SQL file
$sql = file_get_contents(__DIR__ . '/create_rental_schedules_table.sql');

// Execute SQL
if ($conn->multi_query($sql)) {
    echo "✅ rental_schedules table created successfully!\n";
    
    // Clear any remaining results
    while ($conn->next_result()) {;}
    
    // Verify table was created
    $result = $conn->query("SHOW TABLES LIKE 'rental_schedules'");
    if ($result->num_rows > 0) {
        echo "✅ Table 'rental_schedules' confirmed in database\n";
        
        // Show table structure
        $result = $conn->query("DESCRIBE rental_schedules");
        echo "\n📋 Table Structure:\n";
        echo "+-----------------+----------------+\n";
        echo "| Field           | Type           |\n";
        echo "+-----------------+----------------+\n";
        while ($row = $result->fetch_assoc()) {
            printf("| %-15s | %-14s |\n", $row['Field'], $row['Type']);
        }
        echo "+-----------------+----------------+\n";
    }
} else {
    echo "❌ Error creating table: " . $conn->error . "\n";
}

$conn->close();
?>
