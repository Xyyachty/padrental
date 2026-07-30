<?php
mysqli_report(MYSQLI_REPORT_OFF);
$databases = ['rental_db','rental_management','rental','ci4'];
foreach($databases as $dbName){
    $m = @new mysqli('127.0.0.1','root','',$dbName);
    if($m->connect_errno){
        echo "DB_FAIL:$dbName:{$m->connect_error}\n";
        continue;
    }
    echo "DB_OK:$dbName\n";
    $sql = "SELECT id,title,message,type,recipient_role,IFNULL(recipient_email,'' ) as recipient_email,IFNULL(recipient_user_id,0) as recipient_user_id,IFNULL(booking_id,0) as booking_id,IFNULL(pad_id,'') as pad_id,event_key,created_at FROM notifications WHERE event_key LIKE 'household-fingerprint-%' OR title LIKE 'Household%fingerprint%' ORDER BY id DESC LIMIT 60";
    $res = $m->query($sql);
    if(!$res){
        echo "QUERY_FAIL:$dbName:{$m->error}\n";
        $m->close();
        continue;
    }
    $count = 0;
    while($r = $res->fetch_assoc()){
        $count++;
        echo implode(' | ', [
            $r['id'],
            $r['title'],
            $r['type'],
            $r['recipient_role'],
            $r['recipient_email'],
            $r['recipient_user_id'],
            $r['booking_id'],
            $r['pad_id'],
            $r['event_key'],
            $r['message']
        ]) . "\n";
    }
    echo "ROW_COUNT:$count\n";
    $res->free();
    $m->close();
}
?>
