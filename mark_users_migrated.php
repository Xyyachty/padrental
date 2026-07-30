<?php
// Direct database connection
$mysqli = new mysqli('localhost', 'root', '', 'rental_db');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Insert migration record for users table
$sql = "INSERT INTO migrations (version, class, `group`, namespace, time, batch) 
        VALUES ('2026-02-10-000001', 'App\\\\Database\\\\Migrations\\\\CreateUsersTable', 'default', 'App', " . time() . ", 1)";

if ($mysqli->query($sql)) {
    echo "✓ Successfully marked users table migration as complete\n";
    echo "Now you can run: php spark migrate\n";
} else {
    echo "Error: " . $mysqli->error . "\n";
}
    
$mysqli->close();
