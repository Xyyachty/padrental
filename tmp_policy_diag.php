<?php
$db = new mysqli('localhost','root','','rental_db');
if ($db->connect_error) { fwrite(STDERR, $db->connect_error . PHP_EOL); exit(1); }
$today = date('Y-m-d');
$res = $db->query("SELECT id,tenant_name,status,rent_end_date,tenant_email,pad_id FROM bookings WHERE status IN ('approved','completed') ORDER BY id ASC");
$pinOverrides = json_decode(@file_get_contents(__DIR__ . '/writable/data/pin_access_overrides.json'), true);
$fpOverrides = json_decode(@file_get_contents(__DIR__ . '/writable/data/fingerprint_access_overrides.json'), true);
if (!is_array($pinOverrides)) $pinOverrides=[];
if (!is_array($fpOverrides)) $fpOverrides=[];
while ($b = $res->fetch_assoc()) {
    $id = (int)$b['id'];
    $rentEnd = trim((string)($b['rent_end_date'] ?? ''));
    $isCompleted = false;
    if ($rentEnd !== '') {
        $rentEndTs = strtotime($rentEnd);
        if ($rentEndTs !== false && date('Y-m-d', $rentEndTs) < $today) {
            $s = $db->query("SELECT status FROM rental_schedules WHERE booking_id=" . $id);
            $allPaid = true;
            $count = 0;
            while ($row = $s->fetch_assoc()) {
                $count++;
                if (strtolower(trim((string)$row['status'])) !== 'paid') {
                    $allPaid = false;
                }
            }
            if ($count > 0 && $allPaid) {
                $isCompleted = true;
            }
        }
    }
    $pinEnabled = !isset($pinOverrides[(string)$id]);
    $fpEnabled = !isset($fpOverrides[(string)$id]);
    echo implode(' | ', [
        $id,
        $b['tenant_name'],
        $b['status'],
        $rentEnd,
        $isCompleted ? 'completedPolicy=Y' : 'completedPolicy=N',
        $pinEnabled ? 'pin=EN' : 'pin=DIS',
        $fpEnabled ? 'fp=EN' : 'fp=DIS',
        $b['pad_id']
    ]) . PHP_EOL;
}
$db->close();
?>
