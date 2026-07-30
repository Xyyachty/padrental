<?php
// Backup and cleanup script for duplicate approved bookings identified by diagnostics.
// Target IDs should come from check_duplicate_approved_bookings.php.
// Keep this list empty until you intentionally choose non-renewal IDs to remove.
$duplicateIds = [];
$backupTable = 'bookings_backup_duplicate_cleanup_20260410';

if (empty($duplicateIds)) {
    echo "No duplicate IDs configured. Nothing to clean.\n";
    exit(0);
}

$duplicateIds = array_values(array_unique(array_map('intval', $duplicateIds)));
$idList = implode(', ', $duplicateIds);

$pdo = new PDO('mysql:host=localhost;dbname=rental_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

try {
    // MySQL DDL statements (CREATE TABLE) can cause implicit commits,
    // so ensure backup table exists before opening a transaction.
    $pdo->exec("CREATE TABLE IF NOT EXISTS `{$backupTable}` LIKE `bookings`");

    $pdo->beginTransaction();

    $rowsToBackup = $pdo->query("SELECT id, pad_id, tenant_name, tenant_email, status FROM bookings WHERE id IN ({$idList}) FOR UPDATE")->fetchAll();

    if (empty($rowsToBackup)) {
        $backupCount = (int) $pdo->query("SELECT COUNT(*) AS total FROM `{$backupTable}` WHERE id IN ({$idList})")->fetchColumn();

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        echo "No matching booking rows found for IDs: {$idList}\n";
        echo "Rows already present in backup table {$backupTable}: {$backupCount}\n";
        exit(0);
    }

    $pdo->exec("INSERT IGNORE INTO `{$backupTable}` SELECT * FROM bookings WHERE id IN ({$idList})");

    $deleted = $pdo->exec("DELETE FROM bookings WHERE id IN ({$idList}) AND status = 'approved' AND LOWER(TRIM(COALESCE(payment_method, ''))) != 'renewal'");

    $pdo->commit();

    echo "Backup table: {$backupTable}\n";
    echo "Rows locked/found: " . count($rowsToBackup) . "\n";
    echo "Rows deleted from bookings (approved only): {$deleted}\n";

    foreach ($rowsToBackup as $row) {
        echo "- ID {$row['id']} | Pad {$row['pad_id']} | {$row['tenant_name']} | {$row['tenant_email']} | status={$row['status']}\n";
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    fwrite(STDERR, "Cleanup failed: " . $e->getMessage() . "\n");
    exit(1);
}
