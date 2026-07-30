<?php
$pdo = new PDO('mysql:host=localhost;dbname=rental_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$rows = $pdo->query("SELECT id, user_id, tenant_name, tenant_email, pad_id, payment_method, status, rent_start_date, rent_end_date FROM bookings WHERE id IN (19,20,22) ORDER BY id")->fetchAll();

echo "Bookings table rows:\n";
foreach ($rows as $row) {
    echo sprintf(
        "#%d | user_id=%s | %s | %s | pad=%s | method=%s | status=%s | %s -> %s\n",
        (int) $row['id'],
        (string) ($row['user_id'] ?? 'NULL'),
        (string) ($row['tenant_name'] ?? '-'),
        (string) ($row['tenant_email'] ?? '-'),
        (string) ($row['pad_id'] ?? '-'),
        (string) ($row['payment_method'] ?? '-'),
        (string) ($row['status'] ?? '-'),
        (string) ($row['rent_start_date'] ?? '-'),
        (string) ($row['rent_end_date'] ?? '-')
    );
}

$backupExists = (int) $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'bookings_backup_duplicate_cleanup_20260410'")->fetchColumn();
if ($backupExists > 0) {
    $backupRows = $pdo->query("SELECT id, user_id, tenant_name, tenant_email, pad_id, payment_method, status, rent_start_date, rent_end_date FROM bookings_backup_duplicate_cleanup_20260410 WHERE id IN (22) ORDER BY id")->fetchAll();
    echo "\nBackup table rows:\n";
    foreach ($backupRows as $row) {
        echo sprintf(
            "#%d | user_id=%s | %s | %s | pad=%s | method=%s | status=%s | %s -> %s\n",
            (int) $row['id'],
            (string) ($row['user_id'] ?? 'NULL'),
            (string) ($row['tenant_name'] ?? '-'),
            (string) ($row['tenant_email'] ?? '-'),
            (string) ($row['pad_id'] ?? '-'),
            (string) ($row['payment_method'] ?? '-'),
            (string) ($row['status'] ?? '-'),
            (string) ($row['rent_start_date'] ?? '-'),
            (string) ($row['rent_end_date'] ?? '-')
        );
    }
}
