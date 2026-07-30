<?php
$pdo = new PDO('mysql:host=localhost;dbname=rental_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$row = $pdo->query("SELECT id, pad_id, tenant_name, tenant_email, payment_method, status, rent_start_date, rent_end_date, duration_months, created_at, updated_at FROM bookings_backup_duplicate_cleanup_20260410 WHERE id = 22")->fetch();

if (!$row) {
    echo "Row #22 not found in backup table.\n";
    exit(0);
}

print_r($row);
