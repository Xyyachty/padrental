<?php
// Migration script to add caretaker_id to pads table

$db = new mysqli('localhost', 'root', '', 'rental_db');

if ($db->connect_error) {
    die('Connection failed: ' . $db->connect_error);
}

echo "Starting migration...\n\n";

// Step 1: Create caretakers table if it doesn't exist
echo "Step 1: Creating caretakers table if it doesn't exist...\n";
$sql1 = "CREATE TABLE IF NOT EXISTS `caretakers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `status` enum('active','disabled') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`),
  KEY `idx_status` (`status`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($db->query($sql1)) {
    echo "✓ Caretakers table ready\n\n";
} else {
    echo "Error creating caretakers table: " . $db->error . "\n\n";
}

// Step 2: Check if caretaker_id column exists
echo "Step 2: Checking if caretaker_id column exists...\n";
$check = $db->query("SHOW COLUMNS FROM pads LIKE 'caretaker_id'");
if ($check->num_rows > 0) {
    echo "✓ Column caretaker_id already exists\n\n";
} else {
    echo "Adding caretaker_id column...\n";
    $sql2 = "ALTER TABLE `pads` ADD COLUMN `caretaker_id` INT(11) DEFAULT NULL AFTER `status`";
    if ($db->query($sql2)) {
        echo "✓ Column caretaker_id added successfully\n\n";
        
        // Step 3: Add index
        echo "Step 3: Adding index...\n";
        $sql3 = "ALTER TABLE `pads` ADD KEY `idx_caretaker_id` (`caretaker_id`)";
        if ($db->query($sql3)) {
            echo "✓ Index added successfully\n\n";
        } else {
            echo "Note: Index may already exist or error: " . $db->error . "\n\n";
        }
        
        // Step 4: Add foreign key constraint
        echo "Step 4: Adding foreign key constraint...\n";
        $sql4 = "ALTER TABLE `pads` ADD CONSTRAINT `fk_pads_caretaker` 
                 FOREIGN KEY (`caretaker_id`) REFERENCES `caretakers` (`id`) 
                 ON DELETE SET NULL ON UPDATE CASCADE";
        if ($db->query($sql4)) {
            echo "✓ Foreign key constraint added successfully\n\n";
        } else {
            echo "Note: Foreign key may already exist or error: " . $db->error . "\n\n";
        }
    } else {
        echo "Error adding column: " . $db->error . "\n\n";
    }
}

echo "Migration completed!\n";

$db->close();
