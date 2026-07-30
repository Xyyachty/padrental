<?php
$pdo = new PDO('mysql:host=localhost;dbname=rental_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$stmt = $pdo->prepare("SELECT id, tenant_name, tenant_email, pad_id, status, payment_method, rent_start_date, rent_end_date, duration_months FROM bookings WHERE id = 20");
$stmt->execute();
$row = $stmt->fetch();

if (!$row) {
    echo "Booking #20 not found.\n";
    exit(0);
}

print_r($row);
