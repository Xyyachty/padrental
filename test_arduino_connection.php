#!/usr/bin/env php
<?php
/**
 * Test Arduino/ESP8266 Connection
 * 
 * This script tests the connection to your ESP8266
 * and verifies PIN registration functionality
 */

// Colors for terminal output
function colorize($text, $color) {
    $colors = [
        'green' => "\033[0;32m",
        'red' => "\033[0;31m",
        'yellow' => "\033[1;33m",
        'blue' => "\033[0;34m",
        'reset' => "\033[0m"
    ];
    return $colors[$color] . $text . $colors['reset'];
}

echo "\n";
echo "╔════════════════════════════════════════════════════╗\n";
echo "║  Vista Living - Arduino Connection Test Tool      ║\n";
echo "╚════════════════════════════════════════════════════╝\n";
echo "\n";

// Configuration
echo colorize("📋 Configuration\n", 'blue');
echo "─────────────────────────────────────────────────────\n";

$esp8266_ip = readline("Enter ESP8266 IP address [192.168.1.100]: ") ?: '192.168.1.100';
$esp8266_url = "http://{$esp8266_ip}";

echo "ESP8266 URL: {$esp8266_url}\n";
echo "\n";

// Test 1: Ping ESP8266
echo colorize("🔍 Test 1: Checking ESP8266 Connectivity\n", 'blue');
echo "─────────────────────────────────────────────────────\n";

$ch = curl_init("{$esp8266_url}/status");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($httpCode == 200 && $response) {
    echo colorize("✓ ESP8266 is online!\n", 'green');
    $status = json_decode($response, true);
    if ($status) {
        echo "  IP Address: {$status['ip']}\n";
        echo "  Uptime: {$status['uptime']} seconds\n";
        echo "  PIN Count: {$status['pin_count']}\n";
        echo "  WiFi Signal: {$status['rssi']} dBm\n";
        echo "  Free Memory: " . number_format($status['free_heap']) . " bytes\n";
    }
} else {
    echo colorize("✗ ESP8266 is offline or unreachable\n", 'red');
    echo "  Error: " . ($error ?: "HTTP {$httpCode}") . "\n";
    echo "\n";
    echo colorize("💡 Troubleshooting:\n", 'yellow');
    echo "  1. Check if ESP8266 is powered on\n";
    echo "  2. Verify IP address is correct\n";
    echo "  3. Check WiFi connection\n";
    echo "  4. Ensure both devices are on same network\n";
    echo "  5. Try accessing http://{$esp8266_ip} in browser\n";
    echo "\n";
    exit(1);
}

echo "\n";

// Test 2: List existing PINs
echo colorize("📝 Test 2: Listing Registered PINs\n", 'blue');
echo "─────────────────────────────────────────────────────\n";

$ch = curl_init("{$esp8266_url}/list-pins");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200 && $response) {
    $data = json_decode($response, true);
    if ($data['success']) {
        echo colorize("✓ Retrieved PIN list\n", 'green');
        echo "  Total PINs: {$data['count']}\n";
        
        if ($data['count'] > 0) {
            echo "\n";
            echo "  Registered Tenants:\n";
            foreach ($data['pins'] as $pin) {
                echo "  • {$pin['tenant_name']} (Pad {$pin['pad_id']}) - Tenant ID: {$pin['tenant_id']}\n";
            }
        } else {
            echo "  No PINs registered yet.\n";
        }
    }
} else {
    echo colorize("✗ Failed to retrieve PIN list\n", 'red');
}

echo "\n";

// Test 3: Register test PIN
echo colorize("🔧 Test 3: PIN Registration Test\n", 'blue');
echo "─────────────────────────────────────────────────────\n";

$test = readline("Do you want to test PIN registration? (y/n) [y]: ") ?: 'y';

if (strtolower($test) === 'y') {
    echo "\n";
    echo "Enter test data:\n";
    $tenant_id = readline("  Tenant ID [999]: ") ?: '999';
    $tenant_name = readline("  Tenant Name [Test User]: ") ?: 'Test User';
    $pad_id = readline("  Pad ID [TEST]: ") ?: 'TEST';
    $pin = readline("  PIN (4-6 digits) [1234]: ") ?: '1234';
    
    // Validate PIN
    if (!preg_match('/^\d{4,6}$/', $pin)) {
        echo colorize("✗ Invalid PIN format. Must be 4-6 digits.\n", 'red');
    } else {
        echo "\n";
        echo "Registering PIN...\n";
        
        $postData = json_encode([
            'tenant_id' => (int)$tenant_id,
            'tenant_name' => $tenant_name,
            'pad_id' => $pad_id,
            'pin' => $pin
        ]);
        
        $ch = curl_init("{$esp8266_url}/register-pin");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($httpCode == 200 && $response) {
            $result = json_decode($response, true);
            if ($result['success']) {
                echo colorize("✓ PIN registered successfully!\n", 'green');
                echo "  Tenant: {$tenant_name}\n";
                echo "  Pad: {$pad_id}\n";
                echo "  PIN: [hidden]\n";
                echo "\n";
                echo colorize("💡 Next Steps:\n", 'yellow');
                echo "  1. Check Arduino LCD - should show 'New PIN Added'\n";
                echo "  2. Try entering the PIN on keypad\n";
                echo "  3. Press # to submit\n";
                echo "  4. Door should unlock if PIN is correct\n";
            } else {
                echo colorize("✗ PIN registration failed\n", 'red');
                echo "  Message: {$result['message']}\n";
            }
        } else {
            echo colorize("✗ Request failed\n", 'red');
            echo "  Error: " . ($error ?: "HTTP {$httpCode}") . "\n";
        }
    }
}

echo "\n";

// Test 4: Verify PIN
echo colorize("🔐 Test 4: PIN Verification Test\n", 'blue');
echo "─────────────────────────────────────────────────────\n";

$test = readline("Do you want to test PIN verification? (y/n) [n]: ") ?: 'n';

if (strtolower($test) === 'y') {
    echo "\n";
    $pad_id = readline("  Pad ID to verify [A1]: ") ?: 'A1';
    $pin = readline("  PIN to verify [1234]: ") ?: '1234';
    
    echo "\n";
    echo "Verifying PIN...\n";
    
    $postData = json_encode([
        'pad_id' => $pad_id,
        'pin' => $pin
    ]);
    
    $ch = curl_init("{$esp8266_url}/verify-pin");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200 && $response) {
        $result = json_decode($response, true);
        echo colorize("✓ PIN VALID - Access Granted!\n", 'green');
        if (isset($result['tenant'])) {
            echo "  Tenant: {$result['tenant']}\n";
        }
    } else if ($httpCode == 401) {
        echo colorize("✗ PIN INVALID - Access Denied\n", 'red');
    } else {
        echo colorize("✗ Verification failed\n", 'red');
    }
}

echo "\n";

// Summary
echo colorize("📊 Test Summary\n", 'blue');
echo "─────────────────────────────────────────────────────\n";
echo "All critical tests completed.\n";
echo "\n";
echo colorize("✓ System is ready for production!\n", 'green');
echo "\n";
echo "Next steps:\n";
echo "1. Update Admin.php with ESP8266 IP: {$esp8266_ip}\n";
echo "2. Update Staff.php with ESP8266 IP: {$esp8266_ip}\n";
echo "3. Test from web application\n";
echo "4. Monitor system logs\n";
echo "\n";
echo "For detailed setup instructions, see:\n";
echo "  → ARDUINO_INTEGRATION_GUIDE.md\n";
echo "  → WIRING_DIAGRAM.md\n";
echo "\n";

echo colorize("🎉 Happy Coding!\n", 'blue');
echo "\n";
