<?php
$db = new mysqli('localhost', 'root', '', 'rental_db', 3306);
if ($db->connect_error) {
    fwrite(STDERR, 'DB_CONNECT_ERROR: ' . $db->connect_error . PHP_EOL);
    exit(1);
}

$currentMonth = date('Y-m');
$escapedMonth = $db->real_escape_string($currentMonth);

$rawSql = "SELECT COALESCE(SUM(amount), 0) AS total, COUNT(*) AS cnt
           FROM rental_schedules
           WHERE status='paid' AND payment_date LIKE '{$escapedMonth}%'";

$postedSql = "SELECT COALESCE(SUM(amount), 0) AS total, COUNT(*) AS cnt
              FROM rental_schedules
              WHERE status='paid'
                AND payment_date LIKE '{$escapedMonth}%'
                AND (
                    payment_method NOT IN ('cash', 'pay-arrival')
                    OR (
                        payment_method IN ('cash', 'pay-arrival')
                        AND (
                            payment_reference LIKE 'REMIT-CASH-%'
                            OR notes LIKE '%submitted for admin remittance verification%'
                            OR notes LIKE '%manual cash payment recorded by admin%'
                            OR (payment_reference LIKE 'CASH-%' AND payment_reference NOT LIKE 'CASH-RECV-%')
                        )
                    )
                )";

$raw = $db->query($rawSql)?->fetch_assoc();
$posted = $db->query($postedSql)?->fetch_assoc();

echo 'CURRENT_MONTH=' . $currentMonth . PHP_EOL;
echo 'RAW_PAID_TOTAL=' . ($raw['total'] ?? '0') . '; RAW_COUNT=' . ($raw['cnt'] ?? '0') . PHP_EOL;
echo 'POSTED_TOTAL=' . ($posted['total'] ?? '0') . '; POSTED_COUNT=' . ($posted['cnt'] ?? '0') . PHP_EOL;
