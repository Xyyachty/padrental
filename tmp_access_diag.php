<?php
$db = new mysqli('localhost','root','','rental_db');
if ($db->connect_error) { fwrite(STDERR, $db->connect_error . PHP_EOL); exit(1); }
$sql = "SELECT a.id,a.tenant_id,a.customer_id,a.tenant_name,a.pad_id,a.pin,a.access_type,a.status,a.access_date,a.access_time,
               b.status AS booking_status,b.rent_end_date,b.tenant_email
        FROM access_logs a
        LEFT JOIN bookings b ON b.id = a.tenant_id
        ORDER BY a.id DESC LIMIT 120";
$res = $db->query($sql);
if (!$res) { fwrite(STDERR, $db->error . PHP_EOL); exit(1); }
while ($r = $res->fetch_assoc()) {
    echo implode(' | ', [
        $r['id'],
        'tid=' . ($r['tenant_id'] ?? 'null'),
        'cid=' . ($r['customer_id'] ?? 'null'),
        $r['tenant_name'] ?? '',
        'pad=' . ($r['pad_id'] ?? ''),
        'type=' . ($r['access_type'] ?? ''),
        'status=' . ($r['status'] ?? ''),
        'bStatus=' . ($r['booking_status'] ?? 'null'),
        'end=' . ($r['rent_end_date'] ?? ''),
        $r['access_date'] . ' ' . $r['access_time']
    ]) . PHP_EOL;
}
$db->close();
?>
