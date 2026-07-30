<?php
$db = new mysqli('localhost','root','','rental_db');
if ($db->connect_error) { fwrite(STDERR, $db->connect_error . PHP_EOL); exit(1); }
$sql = "SELECT b.id,b.tenant_name,b.tenant_email,b.pad_id,b.status,b.rent_end_date,
        SUM(CASE WHEN LOWER(COALESCE(rs.status,'pending'))='paid' THEN 1 ELSE 0 END) AS paid_count,
        COUNT(rs.id) AS total_schedules
        FROM bookings b
        LEFT JOIN rental_schedules rs ON rs.booking_id = b.id
        GROUP BY b.id,b.tenant_name,b.tenant_email,b.pad_id,b.status,b.rent_end_date
        ORDER BY b.id DESC
        LIMIT 80";
$res = $db->query($sql);
if (!$res) { fwrite(STDERR, $db->error . PHP_EOL); exit(1); }
while ($r = $res->fetch_assoc()) {
    echo implode(' | ', [
        $r['id'],
        $r['tenant_name'],
        $r['status'],
        $r['rent_end_date'] ?? '',
        $r['paid_count'] . '/' . $r['total_schedules'],
        $r['pad_id'],
        $r['tenant_email']
    ]) . PHP_EOL;
}
$db->close();
?>
