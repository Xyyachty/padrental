<?php
// Get the actual HTML error from the endpoint
$url = 'http://192.168.1.40/Rental/public/staff/get-access-logs';

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "========================================\n";
echo "URL: $url\n";
echo "HTTP Code: $code\n";
echo "========================================\n\n";
echo "Response:\n";
echo $response;
