<?php
// Test the get-access-logs endpoint
$url = 'http://192.168.1.40/staff/get-access-logs';

echo "========================================\n";
echo "Testing: $url\n";
echo "========================================\n\n";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Error: " . ($error ?: 'None') . "\n\n";

echo "Response (first 2000 chars):\n";
echo "========================================\n";
echo substr($response, 0, 2000) . "\n";
echo "========================================\n\n";

// Try to decode as JSON
$json = json_decode($response, true);
if ($json) {
    echo "✅ Valid JSON response\n";
    echo "Keys: " . implode(', ', array_keys($json)) . "\n";
    if (isset($json['success'])) {
        echo "Success: " . ($json['success'] ? 'TRUE' : 'FALSE') . "\n";
    }
    if (isset($json['logs'])) {
        echo "Logs count: " . count($json['logs']) . "\n";
    }
} else {
    echo "❌ NOT valid JSON!\n";
    echo "JSON error: " . json_last_error_msg() . "\n";
}
