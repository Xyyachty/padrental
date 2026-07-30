<?php
// Check bookings table structure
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

// Show bookings table structure
$result = $conn->query("DESCRIBE bookings");
echo "📋 Bookings Table Structure:\n";
echo "+-----------------------+------------------+------+-----+---------+----------------+\n";
echo "| Field                 | Type             | Null | Key | Default | Extra          |\n";
echo "+-----------------------+------------------+------+-----+---------+----------------+\n";
while ($row = $result->fetch_assoc()) {
    printf("| %-21s | %-16s | %-4s | %-3s | %-7s | %-14s |\n", 
        $row['Field'], 
        $row['Type'], 
        $row['Null'], 
        $row['Key'], 
        $row['Default'] ?? 'NULL',
        $row['Extra']
    );
}
echo "+-----------------------+------------------+------+-----+---------+----------------+\n";

// Show bookings table engine
$result = $conn->query("SHOW TABLE STATUS WHERE Name = 'bookings'");
$tableInfo = $result->fetch_assoc();
echo "\n📊 Table Engine: " . $tableInfo['Engine'] . "\n";
echo "📊 Collation: " . $tableInfo['Collation'] . "\n";

$conn->close();
?>
