<?php
$pdo = new PDO('mysql:host=localhost;dbname=rental_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$email = 'soydelz@gmail.com';
$pad = '5';

echo "Bookings (by email + pad)\n";
echo "======================\n";
$stmt = $pdo->prepare(
    "SELECT id, pad_id, tenant_name, tenant_email, payment_method, status, rent_start_date, rent_end_date, move_in_date, created_at, updated_at
     FROM bookings
     WHERE LOWER(tenant_email) = LOWER(?) AND CAST(pad_id AS CHAR) = ?
     ORDER BY id DESC"
);
$stmt->execute([$email, $pad]);
$bookings = $stmt->fetchAll();

foreach ($bookings as $row) {
    echo sprintf(
        "#%d | pad=%s | status=%s | method=%s | start=%s | end=%s | created=%s\n",
        $row['id'],
        $row['pad_id'],
        $row['status'] ?? '-',
        $row['payment_method'] ?? '-',
        $row['rent_start_date'] ?? '-',
        $row['rent_end_date'] ?? '-',
        $row['created_at'] ?? '-'
    );
}

if (empty($bookings)) {
    echo "(none)\n";
}

echo "\nBackup table rows\n";
echo "=================\n";
$backupTable = 'bookings_backup_duplicate_cleanup_20260410';
$exists = (int) $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = '{$backupTable}'")->fetchColumn();
if ($exists > 0) {
    $stmt = $pdo->prepare(
        "SELECT id, pad_id, tenant_name, tenant_email, payment_method, status, rent_start_date, rent_end_date, move_in_date, created_at, updated_at
         FROM `{$backupTable}`
         WHERE LOWER(tenant_email) = LOWER(?) AND CAST(pad_id AS CHAR) = ?
         ORDER BY id DESC"
    );
    $stmt->execute([$email, $pad]);
    $backupRows = $stmt->fetchAll();

    foreach ($backupRows as $row) {
        echo sprintf(
            "#%d | pad=%s | status=%s | method=%s | start=%s | end=%s | created=%s\n",
            $row['id'],
            $row['pad_id'],
            $row['status'] ?? '-',
            $row['payment_method'] ?? '-',
            $row['rent_start_date'] ?? '-',
            $row['rent_end_date'] ?? '-',
            $row['created_at'] ?? '-'
        );
    }

    if (empty($backupRows)) {
        echo "(none)\n";
    }
} else {
    echo "Backup table not found.\n";
}

echo "\nRental schedules for known booking IDs\n";
echo "====================================\n";
$allBookingIds = array_map(static function(array $r): int { return (int) $r['id']; }, $bookings);
if (!empty($backupRows)) {
    foreach ($backupRows as $r) {
        $allBookingIds[] = (int) $r['id'];
    }
}
$allBookingIds = array_values(array_unique(array_filter($allBookingIds, static fn($id) => $id > 0)));

if (empty($allBookingIds)) {
    echo "No booking IDs to inspect schedules.\n";
    exit(0);
}

$idList = implode(',', $allBookingIds);
$schedules = $pdo->query(
    "SELECT booking_id, MIN(due_date) AS first_due, MAX(due_date) AS last_due, COUNT(*) AS total_rows
     FROM rental_schedules
     WHERE booking_id IN ({$idList})
     GROUP BY booking_id
     ORDER BY booking_id"
)->fetchAll();

foreach ($schedules as $s) {
    echo sprintf(
        "booking #%d | first_due=%s | last_due=%s | rows=%d\n",
        $s['booking_id'],
        $s['first_due'] ?? '-',
        $s['last_due'] ?? '-',
        $s['total_rows'] ?? 0
    );
}

if (empty($schedules)) {
    echo "(no schedule rows found)\n";
}
