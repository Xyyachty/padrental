# Arduino Door Access Setup Guide

This guide explains how to connect your Arduino to receive PIN codes from the Rental Management System.

## Overview
When an admin or staff member registers a PIN for a tenant:
1. The PIN is **saved to a JSON file** (`writable/data/pins.json`) for backup
2. The PIN is **sent to your Arduino** for door access control

Data sent to Arduino:
- `tenant_id`: Unique ID of the tenant
- `tenant_name`: Name of the tenant
- `pad_id`: Pad number they are assigned to
- `pin`: The PIN code (4-6 digits)

## PIN Storage

### Local JSON Storage
All PINs are stored in: `writable/data/pins.json`

Example structure:
```json
[
    {
        "tenant_id": "123",
        "tenant_name": "John Doe",
        "pad_id": "A1",
        "pin": "1234",
        "created_at": "2026-02-11 10:30:00",
        "updated_at": "2026-02-11 10:30:00"
    }
]
```

To view all PINs, run: `php view_pins.php`

## Configuration Steps

### 1. Update Arduino IP Address
In `app/Controllers/Admin.php` (line ~280) and `app/Controllers/Staff.php` (line ~280), update the Arduino IP:

```php
$arduinoUrl = 'http://192.168.1.100/register-pin'; // Change to your Arduino IP
```

Replace `192.168.1.100` with your actual Arduino IP address on your local network.

### 2. Arduino Web Server Code Example

Here's a basic Arduino sketch to receive PIN data:

```cpp
#include <WiFi.h>
#include <WebServer.h>
#include <ArduinoJson.h>

// WiFi credentials
const char* ssid = "YOUR_WIFI_SSID";
const char* password = "YOUR_WIFI_PASSWORD";

// Create web server on port 80
WebServer server(80);

// Store up to 100 PINs
struct TenantPIN {
    String tenantId;
    String tenantName;
    String padId;
    String pin;
};

TenantPIN tenantPins[100];
int pinCount = 0;

void setup() {
    Serial.begin(115200);
    
    // Connect to WiFi
    WiFi.begin(ssid, password);
    Serial.print("Connecting to WiFi");
    while (WiFi.status() != WL_CONNECTED) {
        delay(500);
        Serial.print(".");
    }
    Serial.println("\nConnected!");
    Serial.print("IP Address: ");
    Serial.println(WiFi.localIP());
    
    // Setup web server route
    server.on("/register-pin", HTTP_POST, handleRegisterPIN);
    
    server.begin();
    Serial.println("Arduino web server started");
}

void loop() {
    server.handleClient();
}

void handleRegisterPIN() {
    if (server.hasArg("plain") == false) {
        server.send(400, "application/json", "{\"error\":\"No data received\"}");
        return;
    }
    
    String body = server.arg("plain");
    Serial.println("Received PIN registration:");
    Serial.println(body);
    
    // Parse JSON
    StaticJsonDocument<300> doc;
    DeserializationError error = deserializeJson(doc, body);
    
    if (error) {
        Serial.print("JSON parse error: ");
        Serial.println(error.c_str());
        server.send(400, "application/json", "{\"error\":\"Invalid JSON\"}");
        return;
    }
    
    // Extract data
    String tenantId = doc["tenant_id"].as<String>();
    String tenantName = doc["tenant_name"].as<String>();
    String padId = doc["pad_id"].as<String>();
    String pin = doc["pin"].as<String>();
    
    // Store PIN (check if tenant already exists)
    bool found = false;
    for (int i = 0; i < pinCount; i++) {
        if (tenantPins[i].tenantId == tenantId) {
            // Update existing PIN
            tenantPins[i].pin = pin;
            tenantPins[i].tenantName = tenantName;
            tenantPins[i].padId = padId;
            found = true;
            Serial.println("Updated existing PIN for tenant: " + tenantName);
            break;
        }
    }
    
    if (!found && pinCount < 100) {
        // Add new PIN
        tenantPins[pinCount].tenantId = tenantId;
        tenantPins[pinCount].tenantName = tenantName;
        tenantPins[pinCount].padId = padId;
        tenantPins[pinCount].pin = pin;
        pinCount++;
        Serial.println("Registered new PIN for tenant: " + tenantName);
    }
    
    // Print all stored PINs
    Serial.println("\n--- Stored PINs ---");
    for (int i = 0; i < pinCount; i++) {
        Serial.print(tenantPins[i].tenantName);
        Serial.print(" (Pad ");
        Serial.print(tenantPins[i].padId);
        Serial.print("): ");
        Serial.println(tenantPins[i].pin);
    }
    Serial.println("------------------\n");
    
    // Send success response
    server.send(200, "application/json", "{\"success\":true,\"message\":\"PIN registered\"}");
}

// Function to check if entered PIN is valid
bool checkPIN(String enteredPIN) {
    for (int i = 0; i < pinCount; i++) {
        if (tenantPins[i].pin == enteredPIN) {
            Serial.println("Access granted for: " + tenantPins[i].tenantName);
            return true;
        }
    }
    Serial.println("Access denied - Invalid PIN");
    return false;
}
```

### 3. Required Arduino Libraries
Install these libraries via Arduino Library Manager:
- `WiFi` (built-in for ESP32/ESP8266)
- `WebServer` (built-in for ESP32)
- `ArduinoJson` by Benoit Blanchon

### 4. Hardware Connection
Connect a keypad and door lock mechanism to your Arduino:
- **Keypad**: For PIN entry
- **Relay Module**: To control electric door lock
- **LED Indicators**: Green (access granted), Red (access denied)

### 5. Testing
1. Upload the code to your Arduino
2. Note the IP address shown in Serial Monitor
3. Update the IP in `Staff.php`
4. In the tenant management system, register a PIN
5. Check Arduino Serial Monitor to see if PIN was received

## Troubleshooting

### "Arduino connection failed"
- Verify Arduino is powered on and connected to WiFi
- Check Arduino IP address is correct in `Staff.php`
- Ensure Arduino and server are on the same network
- Check Arduino Serial Monitor for errors

### PIN not working
- Verify PIN was received (check Serial Monitor)
- Ensure keypad is properly connected
- Test the `checkPIN()` function manually

## Security Notes
- Store PINs in EEPROM for persistence across power cycles
- Consider encrypting PIN transmission (HTTPS)
- Implement rate limiting to prevent brute force attacks
- Add PIN expiration dates if needed
- Log all access attempts with timestamps

## Additional Features to Implement
1. **EEPROM Storage**: Save PINs permanently
2. **Time-based Access**: Allow access only during certain hours
3. **Access Logs**: Log all entry attempts with timestamps
4. **RFID Support**: Add RFID card reader as alternative access method
5. **Remote Door Control**: Add endpoint to unlock door remotely
6. **Status Monitoring**: Send door status back to web system
