<?php
// Read-only diagnostics for duplicate approved bookings by pad.
// This script does not update or delete data.

$pdo = new PDO('mysql:host=localhost;dbname=rental_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$rows = $pdo->query(
    "SELECT id, pad_id, tenant_name, tenant_email, payment_method, rent_start_date, rent_end_date, move_in_date, updated_at, created_at
     FROM bookings
     WHERE status = 'approved'"
)->fetchAll();

$todayTs = strtotime(date('Y-m-d'));
if ($todayTs === false) {
    $todayTs = time();
}

$toTimestamp = static function ($value): int {
    $normalized = trim((string) $value);
    if ($normalized === '') {
        return 0;
    }

    $ts = strtotime($normalized);

    return $ts !== false ? (int) $ts : 0;
};

$getStartTs = static function (array $booking) use ($toTimestamp): int {
    $start = trim((string) ($booking['rent_start_date'] ?? ''));
    if ($start === '') {
        $start = trim((string) ($booking['move_in_date'] ?? ''));
    }

    return $toTimestamp($start);
};

$getFreshnessTs = static function (array $booking) use ($toTimestamp): int {
    $updated = trim((string) ($booking['updated_at'] ?? ''));
    if ($updated !== '') {
        return $toTimestamp($updated);
    }

    return $toTimestamp($booking['created_at'] ?? '');
};

$isCurrent = static function (array $booking) use ($todayTs, $toTimestamp, $getStartTs): bool {
    $startTs = $getStartTs($booking);
    $endTs = $toTimestamp($booking['rent_end_date'] ?? '');

    if ($startTs > 0 && $startTs > $todayTs) {
        return false;
    }

    if ($endTs > 0 && $endTs < $todayTs) {
        return false;
    }

    return $startTs > 0 || $endTs > 0;
};

$padGroups = [];
foreach ($rows as $row) {
    $pad = trim((string) ($row['pad_id'] ?? ''));
    $normalizedPad = strtoupper(trim((string) preg_replace('/^PAD\s+/i', '', $pad)));
    if ($normalizedPad !== '' && ctype_digit($normalizedPad)) {
        $normalizedPad = (string) ((int) $normalizedPad);
    }

    if ($normalizedPad === '') {
        $normalizedPad = 'EMPTY_PAD_' . (string) ($row['id'] ?? uniqid('', true));
    }

    if (!isset($padGroups[$normalizedPad])) {
        $padGroups[$normalizedPad] = [];
    }

    $padGroups[$normalizedPad][] = $row;
}

$duplicateGroups = [];
foreach ($padGroups as $padKey => $group) {
    if (count($group) <= 1) {
        continue;
    }

    usort($group, static function (array $a, array $b) use ($isCurrent, $getStartTs, $getFreshnessTs): int {
        $aCurrent = $isCurrent($a);
        $bCurrent = $isCurrent($b);
        if ($aCurrent !== $bCurrent) {
            return $aCurrent ? -1 : 1;
        }

        $aRenewal = strtolower(trim((string) ($a['payment_method'] ?? ''))) === 'renewal';
        $bRenewal = strtolower(trim((string) ($b['payment_method'] ?? ''))) === 'renewal';
        if ($aRenewal !== $bRenewal) {
            return $aRenewal ? 1 : -1;
        }

        $aStart = $getStartTs($a);
        $bStart = $getStartTs($b);
        if ($aStart !== $bStart) {
            return $aStart > $bStart ? -1 : 1;
        }

        $aFresh = $getFreshnessTs($a);
        $bFresh = $getFreshnessTs($b);
        if ($aFresh !== $bFresh) {
            return $aFresh > $bFresh ? -1 : 1;
        }

        return ((int) $b['id']) <=> ((int) $a['id']);
    });

    $keep = $group[0];
    $dropCandidates = array_slice($group, 1);
    $drop = [];

    foreach ($dropCandidates as $candidate) {
        $method = strtolower(trim((string) ($candidate['payment_method'] ?? '')));

        // Approved renewal rows are historical artifacts; do not auto-flag them for cleanup.
        if ($method === 'renewal') {
            continue;
        }

        $drop[] = $candidate;
    }

    if (empty($drop)) {
        continue;
    }

    $duplicateGroups[] = [
        'pad' => $padKey,
        'keep' => $keep,
        'drop' => $drop,
    ];
}

if (empty($duplicateGroups)) {
    echo "No duplicate approved bookings found by pad.\n";
    exit(0);
}

$allDropIds = [];

echo "Duplicate approved booking groups by pad:\n\n";
foreach ($duplicateGroups as $group) {
    $keep = $group['keep'];
    echo 'Pad ' . $group['pad'] . ' -> keep booking #' . $keep['id'] . ' (' . ($keep['tenant_name'] ?? 'Unknown') . ")\n";

    foreach ($group['drop'] as $drop) {
        $allDropIds[] = (int) $drop['id'];
        echo '  drop #' . $drop['id']
            . ' | tenant=' . ($drop['tenant_name'] ?? '')
            . ' | email=' . ($drop['tenant_email'] ?? '')
            . ' | start=' . ($drop['rent_start_date'] ?? '')
            . ' | end=' . ($drop['rent_end_date'] ?? '')
            . ' | method=' . ($drop['payment_method'] ?? '')
            . "\n";
    }

    echo "\n";
}

$allDropIds = array_values(array_unique($allDropIds));
sort($allDropIds);

if (!empty($allDropIds)) {
    echo 'Suggested duplicate IDs to archive/remove: ' . implode(', ', $allDropIds) . "\n";
}
