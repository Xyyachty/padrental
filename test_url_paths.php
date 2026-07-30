<?php
// Test different URL paths
$urls = [
    'http://192.168.1.40/staff/get-access-logs',
    'http://192.168.1.40/Rental/staff/get-access-logs',
    'http://192.168.1.40/Rental/public/staff/get-access-logs',
    'http://localhost/Rental/staff/get-access-logs',
    'http://192.168.1.40/Rental/public/index.php/staff/get-access-logs'
];

echo "Testing different URL paths:\n";
echo "========================================\n\n";

foreach ($urls as $url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "$url\n";
    echo "  → HTTP $code";
    
    if ($code == 200) {
        $json = json_decode($response, true);
        if ($json && isset($json['success'])) {
            echo " ✅ VALID API RESPONSE";
            if (isset($json['logs'])) {
                echo " (" . count($json['logs']) . " logs)";
            }
        } else {
            echo " ⚠️ HTML response";
        }
    }
    
    echo "\n\n";
}
