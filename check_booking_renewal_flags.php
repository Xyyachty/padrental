<?php
$pdo = new PDO('mysql:host=localhost;dbname=rental_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$ids = [19, 20];
$idList = implode(',', $ids);

$rows = $pdo->query("SELECT id, tenant_name, pad_id, payment_method, status, rent_start_date, rent_end_date, duration_months FROM bookings WHERE id IN ({$idList}) ORDER BY id")->fetchAll();

foreach ($rows as $row) {
    echo sprintf(
        "#%d | %s | pad=%s | method=%s | status=%s | start=%s | end=%s | duration=%s\n",
        (int) $row['id'],
        (string) ($row['tenant_name'] ?? '-'),
        (string) ($row['pad_id'] ?? '-'),
        (string) ($row['payment_method'] ?? '-'),
        (string) ($row['status'] ?? '-'),
        (string) ($row['rent_start_date'] ?? '-'),
        (string) ($row['rent_end_date'] ?? '-'),
        (string) ($row['duration_months'] ?? '-')
    );
}
