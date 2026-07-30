<?php
$pdo = new PDO('mysql:host=localhost;dbname=rental_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$allApproved = $pdo->query("SELECT id, user_id, tenant_name, tenant_email, pad_id, payment_method, status FROM bookings WHERE status='approved'")->fetchAll();

$normalizePad = static function ($pad): string {
    $normalized = trim((string) $pad);
    $normalized = strtoupper(trim((string) preg_replace('/^PAD\s+/i', '', $normalized)));
    if ($normalized !== '' && ctype_digit($normalized)) {
        $normalized = (string) ((int) $normalized);
    }
    return $normalized;
};

$buildKey = static function (array $booking) use ($normalizePad): string {
    $padKey = $normalizePad($booking['pad_id'] ?? '');
    if ($padKey === '') {
        return '';
    }

    $userId = (int) ($booking['user_id'] ?? 0);
    if ($userId > 0) {
        return 'user:' . $userId . '|pad:' . $padKey;
    }

    $email = strtolower(trim((string) ($booking['tenant_email'] ?? '')));
    if ($email !== '') {
        return 'email:' . $email . '|pad:' . $padKey;
    }

    $name = strtolower(trim((string) ($booking['tenant_name'] ?? '')));
    if ($name !== '') {
        return 'name:' . $name . '|pad:' . $padKey;
    }

    return '';
};

$renewalLookup = [];
foreach ($allApproved as $row) {
    $method = strtolower(trim((string) ($row['payment_method'] ?? '')));
    if ($method !== 'renewal') {
        continue;
    }

    $k = $buildKey($row);
    if ($k !== '') {
        $renewalLookup[$k] = true;
    }
}

foreach ($allApproved as $row) {
    if (!in_array((int) $row['id'], [19, 20], true)) {
        continue;
    }

    $key = $buildKey($row);
    $isRenewed = $key !== '' && isset($renewalLookup[$key]);

    echo sprintf(
        "#%d %s | key=%s | is_renewed=%s\n",
        (int) $row['id'],
        (string) ($row['tenant_name'] ?? '-'),
        $key,
        $isRenewed ? 'true' : 'false'
    );
}
