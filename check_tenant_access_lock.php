<?php
/**
 * Diagnostic helper for contract-end / completed-rent access lock.
 *
 * Usage:
 *   php check_tenant_access_lock.php "James Reid"
 *   php check_tenant_access_lock.php "tenant@example.com"
 *   php check_tenant_access_lock.php 123
 */

$query = trim((string) ($argv[1] ?? ''));
if ($query === '') {
    $query = 'James Reid';
}

function normalize_date(string $raw): string
{
    $raw = trim($raw);
    if ($raw === '') {
        return '';
    }

    $ts = strtotime($raw);
    if ($ts === false) {
        return '';
    }

    return date('Y-m-d', $ts);
}

function load_json_assoc(string $path): array
{
    if (!is_file($path)) {
        return [];
    }

    $content = file_get_contents($path);
    if (!is_string($content) || trim($content) === '') {
        return [];
    }

    $decoded = json_decode($content, true);
    return is_array($decoded) ? $decoded : [];
}

function print_section(string $title): void
{
    echo "\n";
    echo str_repeat('=', 80) . "\n";
    echo $title . "\n";
    echo str_repeat('=', 80) . "\n";
}

$pdo = new PDO('mysql:host=localhost;dbname=rental_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$today = date('Y-m-d');

print_section('Query');
echo 'Input: ' . $query . "\n";
echo 'Today: ' . $today . "\n";

$bookings = [];

if (ctype_digit($query)) {
    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = ?');
    $stmt->execute([(int) $query]);
    $row = $stmt->fetch();
    if ($row) {
        $bookings[] = $row;
    }
} elseif (strpos($query, '@') !== false) {
    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE LOWER(tenant_email) = LOWER(?) ORDER BY created_at DESC LIMIT 10');
    $stmt->execute([$query]);
    $bookings = $stmt->fetchAll() ?: [];
} else {
    $parts = array_values(array_filter(preg_split('/\s+/', $query) ?: []));

    $sql = 'SELECT * FROM bookings WHERE 1=1';
    $params = [];
    foreach ($parts as $part) {
        $sql .= ' AND tenant_name LIKE ?';
        $params[] = '%' . $part . '%';
    }
    $sql .= ' ORDER BY created_at DESC LIMIT 10';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $bookings = $stmt->fetchAll() ?: [];
}

print_section('Bookings');
echo 'Matched bookings: ' . count($bookings) . "\n";

$writableDir = __DIR__ . DIRECTORY_SEPARATOR . 'writable' . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR;
$fingerprintOverridesPath = $writableDir . 'fingerprint_access_overrides.json';
$pinOverridesPath = $writableDir . 'pin_access_overrides.json';
$fingerprintManualPath = $writableDir . 'fingerprint_overdue_manual_overrides.json';
$overdueStatePath = $writableDir . 'overdue_access_state.json';

$fingerprintOverrides = load_json_assoc($fingerprintOverridesPath);
$pinOverrides = load_json_assoc($pinOverridesPath);
$fingerprintManual = load_json_assoc($fingerprintManualPath);
$overdueState = load_json_assoc($overdueStatePath);

foreach ($bookings as $booking) {
    $bookingId = (int) ($booking['id'] ?? 0);
    $status = strtolower(trim((string) ($booking['status'] ?? '')));

    $rentEnd = normalize_date((string) ($booking['rent_end_date'] ?? ''));

    $schedulesStmt = $pdo->prepare('SELECT id, month_number, due_date, status FROM rental_schedules WHERE booking_id = ? ORDER BY month_number ASC, due_date ASC, id ASC');
    $schedulesStmt->execute([$bookingId]);
    $schedules = $schedulesStmt->fetchAll() ?: [];

    $allSchedulesPaid = !empty($schedules);
    foreach ($schedules as $s) {
        $sStatus = strtolower(trim((string) ($s['status'] ?? 'pending')));
        if ($sStatus !== 'paid') {
            $allSchedulesPaid = false;
            break;
        }
    }

    // Mirrors OverdueAccessService::findContractEndInfo logic.
    $contractEndShouldLock = false;
    if ($status === 'completed') {
        $contractEndShouldLock = true;
    } elseif ($rentEnd !== '') {
        if ($rentEnd < $today) {
            $contractEndShouldLock = true;
        } elseif ($rentEnd === $today) {
            $contractEndShouldLock = $allSchedulesPaid;
        }
    }

    // Mirrors Admin/Staff/Tenants completed-rent helper logic (after latest patch).
    $completedRentPolicy = false;
    if ($status === 'completed') {
        $completedRentPolicy = true;
    } elseif ($status === 'approved') {
        if ($rentEnd !== '' && $rentEnd < $today) {
            $completedRentPolicy = $allSchedulesPaid;
        }
    }

    echo "\n";
    echo '- Booking #' . $bookingId . "\n";
    echo '  tenant_name: ' . (string) ($booking['tenant_name'] ?? '') . "\n";
    echo '  tenant_email: ' . (string) ($booking['tenant_email'] ?? '') . "\n";
    echo '  pad_id: ' . (string) ($booking['pad_id'] ?? '') . "\n";
    echo '  status: ' . (string) ($booking['status'] ?? '') . "\n";
    echo '  rent_start_date: ' . normalize_date((string) ($booking['rent_start_date'] ?? '')) . "\n";
    echo '  rent_end_date: ' . ($rentEnd !== '' ? $rentEnd : '(missing/unparseable)') . "\n";
    echo '  schedules: ' . count($schedules) . ' | all_paid=' . ($allSchedulesPaid ? 'yes' : 'no') . "\n";
    echo '  policy(contract_end_should_lock): ' . ($contractEndShouldLock ? 'YES' : 'no') . "\n";
    echo '  policy(completed_rent_helper): ' . ($completedRentPolicy ? 'YES' : 'no') . "\n";

    $fpOverrideRow = $fingerprintOverrides[(string) $bookingId] ?? null;
    $pinOverrideRow = $pinOverrides[(string) $bookingId] ?? null;
    $manualRow = $fingerprintManual[(string) $bookingId] ?? null;
    $stateRow = $overdueState[(string) $bookingId] ?? null;

    echo '  overrides(fingerprint_access): ' . (empty($fpOverrideRow) ? 'enabled(default)' : 'DISABLED') . "\n";
    echo '  overrides(pin_access): ' . (empty($pinOverrideRow) ? 'enabled(default)' : 'DISABLED') . "\n";
    echo '  overrides(fingerprint_manual_overdue): ' . (!empty($manualRow) ? 'ENABLED' : 'disabled(default)') . "\n";
    echo '  state(overdue_access_state): ';
    if (is_array($stateRow)) {
        echo json_encode($stateRow, JSON_UNESCAPED_SLASHES) . "\n";
    } else {
        echo '(none)' . "\n";
    }

    // Fingerprint records.
    $fpStmt = $pdo->prepare('SELECT id, tenant_id, customer_id, pad_id, fingerprint_id, finger_label, status, updated_at FROM fingerprints WHERE tenant_id = ? ORDER BY updated_at DESC, id DESC');
    $fpStmt->execute([$bookingId]);
    $fps = $fpStmt->fetchAll() ?: [];

    echo '  fingerprints(rows): ' . count($fps) . "\n";
    foreach ($fps as $fp) {
        echo '    - ' . json_encode($fp, JSON_UNESCAPED_SLASHES) . "\n";
    }
}

print_section('Override Files');
echo 'fingerprint_access_overrides.json: ' . (is_file($fingerprintOverridesPath) ? $fingerprintOverridesPath : '(missing)') . "\n";
echo 'pin_access_overrides.json: ' . (is_file($pinOverridesPath) ? $pinOverridesPath : '(missing)') . "\n";
echo 'fingerprint_overdue_manual_overrides.json: ' . (is_file($fingerprintManualPath) ? $fingerprintManualPath : '(missing)') . "\n";
echo 'overdue_access_state.json: ' . (is_file($overdueStatePath) ? $overdueStatePath : '(missing)') . "\n";
