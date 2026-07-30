<?php
mysqli_report(MYSQLI_REPORT_OFF);
$m = @new mysqli('127.0.0.1','root','','rental_db');
if($m->connect_errno){ echo 'DB_FAIL:'.$m->connect_error; exit(0);} 
$res = $m->query("SELECT id,title,event_key,message,created_at FROM notifications WHERE event_key LIKE 'household-fingerprint-registered:%' ORDER BY id DESC LIMIT 10");
if(!$res){ echo 'QUERY_FAIL:'.$m->error; exit(0);} 
$count=0;
while($r=$res->fetch_assoc()){ $count++; echo implode(' | ',[$r['id'],$r['title'],$r['event_key'],$r['message'],$r['created_at']])."\n"; }
echo 'ROW_COUNT:'.$count."\n";
