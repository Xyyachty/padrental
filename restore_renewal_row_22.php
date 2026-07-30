<?php
$pdo = new PDO('mysql:host=localhost;dbname=rental_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$backupTable = 'bookings_backup_duplicate_cleanup_20260410';
$targetId = 22;

$backupExists = (int) $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = '{$backupTable}'")->fetchColumn();
if ($backupExists <= 0) {
    echo "Backup table {$backupTable} not found.\n";
    exit(1);
}

$existsInBookings = (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE id = {$targetId}")->fetchColumn();
if ($existsInBookings > 0) {
    echo "Booking #{$targetId} already exists in bookings. No restore needed.\n";
    exit(0);
}

$existsInBackup = (int) $pdo->query("SELECT COUNT(*) FROM {$backupTable} WHERE id = {$targetId}")->fetchColumn();
if ($existsInBackup <= 0) {
    echo "Booking #{$targetId} not found in backup table.\n";
    exit(1);
}

$inserted = $pdo->exec("INSERT INTO bookings SELECT * FROM {$backupTable} WHERE id = {$targetId}");

if ($inserted > 0) {
    echo "Restored booking #{$targetId} from {$backupTable}.\n";
} else {
    echo "Restore command ran but no row inserted.\n";
    exit(1);
}
