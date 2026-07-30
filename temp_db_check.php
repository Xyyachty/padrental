<?php
$mysqli = new mysqli('localhost','root','','rental_db',3306);
if ($mysqli->connect_error) {
    echo 'CONNECT_ERR: ' . $mysqli->connect_error . PHP_EOL;
    exit(1);
}
echo 'CONNECTED' . PHP_EOL;
$start = microtime(true);
$res = $mysqli->query('SELECT 1 as ok');
if (!$res) {
    echo 'QUERY_ERR: ' . $mysqli->error . PHP_EOL;
    exit(1);
}
$row = $res->fetch_assoc();
echo 'RESULT=' . $row['ok'] . PHP_EOL;
echo 'ELAPSED=' . (microtime(true) - $start) . PHP_EOL;
