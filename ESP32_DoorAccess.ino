  /*
  * ESP32 DOOR ACCESS SYSTEM
  * Receives PIN registration from website
  * Sends to Arduino via Hardware Serial2 (GPIO16/17)
  * 
  * WIRING:
  * ESP32 GPIO17 (TX2) → Arduino RX (Pin 0) or Pin 10
  * ESP32 GPIO16 (RX2) → Arduino TX (Pin 1) or Pin 11
  * ESP32 GND → Arduino GND (IMPORTANT!)
  */

  #include <WiFi.h>
  #include <WebServer.h>
  #include <ArduinoJson.h>
  #include <HTTPClient.h>
  #include <Wire.h>
  #include <LiquidCrystal_I2C.h>

  // WiFi Configuration - CHANGE THESE!
  const char* ssid = "SANA_KUNG_PWEDE_NA_PWEDE_PA";      // I-change ni sa imong WiFi name
  const char* password = "xyxy12345";   // I-change ni sa imong WiFi password

  // Server Configuration - CHANGE THIS TO YOUR LAPTOP'S IP!
  const char* serverIP = "172.20.10.4";  // Current laptop Wi-Fi IP running the website (NOT ESP32 IP!)
  const char* apiEndpoint = "/Rental/public/api/log-access";
  const int HTTP_CONNECT_TIMEOUT_MS = 2000;
  const int HTTP_READ_TIMEOUT_MS = 5000;
  const int LOG_SEND_RETRIES = 2;

  // Web Server
  WebServer server(80);

  // Enrollment tracking
  String enrollmentStatus = "idle"; // idle, in_progress, success, failed
  String enrollmentMessage = "";
  int enrollmentFingerprintId = -1;
  String learnedServerIP = "";

  // Hardware Serial2 for Arduino communication (GPIO16=RX2, GPIO17=TX2)
  #define ARDUINO_RX 16  // ESP32 RX2 → Arduino TX
  #define ARDUINO_TX 17  // ESP32 TX2 → Arduino RX

  // LCD Configuration (I2C)
  LiquidCrystal_I2C lcd(0x27, 16, 2); // Address 0x27, 16 columns, 2 rows

  // Display timing
  unsigned long lastUpdate = 0;
  const unsigned long DISPLAY_TIMEOUT = 5000; // 5 seconds
  bool displayActive = false;

  String getActiveServerIP() {
    if (learnedServerIP.length() > 0) {
      return learnedServerIP;
    }
    return String(serverIP);
  }

  void captureRequesterIP(const char* source) {
    IPAddress remote = server.client().remoteIP();
    if (remote == IPAddress((uint32_t)0)) {
      return;
    }

    String remoteIP = remote.toString();
    String localIP = WiFi.localIP().toString();

    // Ignore requests originating from the ESP32 itself.
    if (remoteIP == localIP || remoteIP == "0.0.0.0") {
      return;
    }

    if (learnedServerIP != remoteIP) {
      learnedServerIP = remoteIP;
      Serial.print("[NET] Learned backend IP from ");
      Serial.print(source);
      Serial.print(": ");
      Serial.println(learnedServerIP);
    }
  }

  void setup() {
    // Debug Serial (USB)
    Serial.begin(115200);
    delay(1000);
    
    Serial.println("\n\n=== ESP32 DOOR ACCESS SYSTEM ===");
    
    // Initialize LCD
    Wire.begin(21, 22); // SDA=21, SCL=22
    lcd.init();
    lcd.backlight();
    lcd.clear();
    
    // Show startup message on LCD
    lcd.setCursor(0, 0);
    lcd.print("  DOOR LOCK     ");
    lcd.setCursor(0, 1);
    lcd.print("  Booting...    ");
    Serial.println("✓ LCD initialized");
    
    // Arduino Serial2 (Hardware UART)
    Serial2.begin(9600, SERIAL_8N1, ARDUINO_RX, ARDUINO_TX);
    Serial.println("✓ Serial2 initialized (9600 baud)");
    
    // Connect to WiFi
    Serial.print("Connecting to WiFi: ");
    Serial.println(ssid);
    
    WiFi.mode(WIFI_STA);
    WiFi.begin(ssid, password);
    
    int attempts = 0;
    while (WiFi.status() != WL_CONNECTED && attempts < 30) {
      delay(500);
      Serial.print(".");
      attempts++;
    }
    
    if (WiFi.status() == WL_CONNECTED) {
      Serial.println("\n✓ WiFi Connected!");
      Serial.print("IP Address: ");
      Serial.println(WiFi.localIP());
      Serial.print("Signal Strength: ");
      Serial.print(WiFi.RSSI());
      Serial.println(" dBm");
      
      // Show WiFi success on LCD
      lcd.clear();
      lcd.setCursor(0, 0);
      lcd.print(" WiFi Connected ");
      lcd.setCursor(0, 1);
      lcd.print(WiFi.localIP().toString());
      delay(2000);
    } else {
      Serial.println("\n✗ WiFi Connection Failed!");
      Serial.println("Check SSID and Password!");
      Serial.println("Make sure 'Maximize Compatibility' is ON in iPhone hotspot settings!");
      
      // Show WiFi error on LCD
      lcd.clear();
      lcd.setCursor(0, 0);
      lcd.print(" WiFi  Failed!  ");
      lcd.setCursor(0, 1);
      lcd.print(" Check Settings ");
      delay(2000);
    }
    
    // Setup web server routes
    server.on("/", HTTP_GET, handleRoot);
    server.on("/register-pin", HTTP_POST, handleRegisterPin);
    server.on("/register-pin", HTTP_OPTIONS, handleOptions);
    server.on("/delete-pin", HTTP_POST, handleDeletePin);
    server.on("/delete-pin", HTTP_OPTIONS, handleOptions);
    server.on("/enroll-fingerprint", HTTP_POST, handleEnrollFingerprint);
    server.on("/enroll-fingerprint", HTTP_OPTIONS, handleOptions);
    server.on("/enrollment-status", HTTP_GET, handleEnrollmentStatus);
    server.on("/enrollment-status", HTTP_OPTIONS, handleOptions);
    // Compatibility alias for firmware variants used by current web UI polling.
    server.on("/register-status", HTTP_GET, handleEnrollmentStatus);
    server.on("/register-status", HTTP_OPTIONS, handleOptions);
    server.on("/delete-fingerprint", HTTP_POST, handleDeleteFingerprint);
    server.on("/delete-fingerprint", HTTP_OPTIONS, handleOptions);
    server.on("/disable-fingerprint", HTTP_POST, handleDisableFingerprint);
    server.on("/disable-fingerprint", HTTP_OPTIONS, handleOptions);
    server.on("/enable-fingerprint", HTTP_POST, handleEnableFingerprint);
    server.on("/enable-fingerprint", HTTP_OPTIONS, handleOptions);
    server.on("/clear-eeprom", HTTP_GET, handleClearEEPROM);
    server.onNotFound(handleNotFound);
    
    server.begin();
    Serial.println("✓ Web server started");
    Serial.println("================================\n");
    
    // Show ready screen on LCD
    showReadyScreen();
    
    // Send boot test to Arduino
    delay(2000);
    Serial.println("Sending BOOT_TEST to Arduino...");
    Serial2.println("BOOT_TEST");
  }

  void loop() {
    server.handleClient();
    
    // Check for responses from Arduino
    if (Serial2.available()) {
      String response = Serial2.readStringUntil('\n');
      response.trim();
      Serial.print("[Arduino Response] ");
      Serial.println(response);
      
      // Check for enrollment responses
      bool enrollmentSuccessSignal = response.startsWith("OK:ENROLLED")
        || response.startsWith("OK:REGISTERED")
        || response.indexOf("Fingerprint enrolled") >= 0
        || response.indexOf("SUCCESS! Fingerprint enrolled") >= 0;

      bool enrollmentFailureSignal = response.startsWith("ERROR:")
        || response.indexOf("Fingerprints did not match") >= 0
        || response.indexOf("Error storing model") >= 0
        || response.indexOf("Error converting") >= 0
        || response.indexOf("Failed to read second image") >= 0
        || response.indexOf("Timeout waiting") >= 0
        || response.indexOf("removed too early") >= 0
        || response.indexOf("NO_SENSOR") >= 0
        || response.indexOf("Invalid ENROLL ID") >= 0
        || response.indexOf("Invalid REGISTER ID") >= 0;

      if (enrollmentSuccessSignal) {
        enrollmentStatus = "success";
        enrollmentMessage = "Fingerprint enrolled successfully";
        showEnrollmentSuccess();
        Serial.println("[Enrollment] SUCCESS - Fingerprint enrolled");
      }
      else if (enrollmentFailureSignal) {
        enrollmentStatus = "failed";
        if (response.startsWith("ERROR:")) {
          enrollmentMessage = response.substring(6); // Get error message after "ERROR:"
        } else {
          enrollmentMessage = response;
        }
        Serial.println("[Enrollment] FAILED - " + enrollmentMessage);
      }
      
      // Update LCD based on Arduino messages
      if (response.indexOf("ACCESS GRANTED") >= 0) {
        if (response.indexOf("FINGERPRINT") >= 0) {
          showAccessGranted("FINGERPRINT");
        } else if (response.indexOf("KEYPAD") >= 0) {
          showAccessGranted("KEYPAD");
        }
      }
      else if (response.indexOf("disabled for access") >= 0 || response.indexOf("disabled=1") >= 0) {
        showAccessDeniedDisabled();
      }
      else if (response.indexOf("ACCESS DENIED") >= 0) {
        showAccessDenied();
      }
      else if (response.indexOf("Fingerprint enrolled") >= 0) {
        showEnrollmentSuccess();
      }
      
      // Check if it's an access log
      if (response.startsWith("LOG:")) {
        handleAccessLog(response);
      }
    }
    
    // Return to ready screen after timeout
    if (displayActive && (millis() - lastUpdate > DISPLAY_TIMEOUT)) {
      showReadyScreen();
      displayActive = false;
    }
  }

  // CORS handler for preflight requests
  void handleOptions() {
    captureRequesterIP("OPTIONS");
    server.sendHeader("Access-Control-Allow-Origin", "*");
    server.sendHeader("Access-Control-Allow-Methods", "POST, GET, OPTIONS");
    server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
    server.send(204);
  }

  // Helper function to add CORS headers
  void sendCORSHeaders() {
    captureRequesterIP("HTTP request");
    server.sendHeader("Access-Control-Allow-Origin", "*");
    server.sendHeader("Access-Control-Allow-Methods", "POST, GET, OPTIONS");
    server.sendHeader("Access-Control-Allow-Headers", "Content-Type");
  }

  bool waitForArduinoAck(const String &expectedAck, unsigned long timeoutMs, String &failureReason) {
    unsigned long start = millis();

    while (millis() - start < timeoutMs) {
      if (Serial2.available()) {
        String response = Serial2.readStringUntil('\n');
        response.trim();
        if (response.length() == 0) {
          continue;
        }

        Serial.print("[Arduino Response] ");
        Serial.println(response);

        if (response == expectedAck || response.startsWith(expectedAck + ":")) {
          return true;
        }

        if (response.startsWith("ERROR:")) {
          failureReason = response.substring(6);
          failureReason.trim();
          if (failureReason.length() == 0) {
            failureReason = "Arduino returned an unknown error";
          }
          return false;
        }

        if (response.startsWith("LOG:")) {
          handleAccessLog(response);
        }
      }

      delay(10);
    }

    failureReason = "No Arduino acknowledgment for " + expectedAck + ". Please upload latest Arduino_All_In_One firmware.";
    return false;
  }

  // Root page
  void handleRoot() {
    String html = "<!DOCTYPE html><html><head><title>ESP32 Door Access</title></head>";
    html += "<body style='font-family:Arial;padding:20px;'>";
    html += "<h1>🚪 ESP32 Door Access System</h1>";
    html += "<p><strong>Status:</strong> Online</p>";
    html += "<p><strong>IP:</strong> " + WiFi.localIP().toString() + "</p>";
    html += "<p><strong>Signal:</strong> " + String(WiFi.RSSI()) + " dBm</p>";
    html += "<hr>";
    html += "<h3>API Endpoints:</h3>";
    html += "<ul>";
    html += "<li>POST /register-pin - Register new PIN</li>";
    html += "<li>POST /delete-pin - Delete PIN</li>";
    html += "<li>POST /enroll-fingerprint - Enroll new fingerprint</li>";
    html += "<li>POST /delete-fingerprint - Delete fingerprint</li>";
    html += "<li>POST /disable-fingerprint - Disable fingerprint access</li>";
    html += "<li>POST /enable-fingerprint - Enable fingerprint access</li>";
    html += "<li>GET /clear-eeprom - Clear all PINs from EEPROM</li>";
    html += "</ul>";
    html += "<p style='color:#666;font-size:12px;'>ESP32 Hardware Serial2 Communication</p>";
    html += "</body></html>";
    
    sendCORSHeaders();
    server.send(200, "text/html", html);
    Serial.println("[Web] Root page accessed");
  }

  // Register PIN endpoint
  void handleRegisterPin() {
    Serial.println("\n[Web] POST /register-pin received");
    
    // Check if request has body
    if (!server.hasArg("plain")) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"No data received\"}");
      Serial.println("[Error] No POST data");
      return;
    }
    
    String body = server.arg("plain");
    Serial.print("[Request Body] ");
    Serial.println(body);
    
    // Parse JSON
    StaticJsonDocument<512> doc;
    DeserializationError error = deserializeJson(doc, body);
    
    if (error) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Invalid JSON\"}");
      Serial.print("[Error] JSON parse failed: ");
      Serial.println(error.c_str());
      return;
    }
    
    // Extract data
    const char* tenant_id = doc["tenant_id"] | "";
    const char* pad = doc["pad_id"] | doc["pad"] | "";  // Accept both pad_id and pad
    const char* pin = doc["pin"] | "";
    
    Serial.printf("[Data] tenant_id=%s, pad=%s, pin=%s\n", tenant_id, pad, pin);
    
    // Validate
    if (strlen(tenant_id) == 0 || strlen(pad) == 0 || strlen(pin) == 0) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Missing required fields\"}");
      Serial.println("[Error] Missing required fields");
      return;
    }
    
    // Send to Arduino via Serial2
    String command = "REGISTER:" + String(tenant_id) + ":" + String(pad) + ":" + String(pin);
    Serial2.println(command);
    
    Serial.print("[Serial2] Sent to Arduino: ");
    Serial.println(command);
    
    // Wait for Arduino ACK - must confirm PIN was actually registered
    String failureReason = "";
    bool acked = waitForArduinoAck("OK:REGISTERED", 2500, failureReason);
    if (!acked) {
      String errorMessage = "Arduino did not confirm PIN registration";
      if (failureReason.length() > 0) {
        errorMessage += ": " + failureReason;
      }
      errorMessage.replace("\"", "\\\"");
      
      sendCORSHeaders();
      server.send(502, "application/json", "{\"success\":false,\"error\":\"" + errorMessage + "\"}");
      return;
    }
    
    // Send success response only after Arduino confirms
    String response = "{\"success\":true,\"message\":\"PIN registered successfully\"}";
    sendCORSHeaders();
    server.send(200, "application/json", response);
    
    Serial.println("[Web] Response sent: Success");
    
    // Show on LCD
    showPinRegistered(String(tenant_id), String(pad));
  }

  // Delete PIN endpoint
  void handleDeletePin() {
    Serial.println("\n[Web] POST /delete-pin received");
    
    if (!server.hasArg("plain")) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"No data received\"}");
      return;
    }
    
    String body = server.arg("plain");
    Serial.print("[Request Body] ");
    Serial.println(body);
    
    StaticJsonDocument<512> doc;
    DeserializationError error = deserializeJson(doc, body);
    
    if (error) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Invalid JSON\"}");
      return;
    }
    
    const char* tenant_id = doc["tenant_id"] | "";
    
    if (strlen(tenant_id) == 0) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Missing tenant_id\"}");
      return;
    }
    
    // Send to Arduino
    String command = "DELETE:" + String(tenant_id);
    Serial2.println(command);
    
    Serial.print("[Serial2] Sent to Arduino: ");
    Serial.println(command);
    
    // Wait for Arduino ACK - must confirm PIN was actually deleted
    String failureReason = "";
    bool acked = waitForArduinoAck("OK:DELETED", 2500, failureReason);
    if (!acked) {
      String errorMessage = "Arduino did not confirm PIN deletion";
      if (failureReason.length() > 0) {
        errorMessage += ": " + failureReason;
      }
      errorMessage.replace("\"", "\\\"");
      
      sendCORSHeaders();
      server.send(502, "application/json", "{\"success\":false,\"error\":\"" + errorMessage + "\"}");
      return;
    }
    
    // Send success response only after Arduino confirms
    String response = "{\"success\":true,\"message\":\"PIN deleted successfully\"}";
    sendCORSHeaders();
    server.send(200, "application/json", response);
    
    Serial.println("[Web] Response sent: Success");
    
    // Show on LCD
    showPinDeleted();
  }

  // Enroll Fingerprint endpoint
  void handleEnrollFingerprint() {
    Serial.println("\n[Web] POST /enroll-fingerprint received");
    
    if (!server.hasArg("plain")) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"No data received\"}");
      return;
    }
    
    String body = server.arg("plain");
    Serial.print("[Request Body] ");
    Serial.println(body);
    
    StaticJsonDocument<512> doc;
    DeserializationError error = deserializeJson(doc, body);
    
    if (error) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Invalid JSON\"}");
      return;
    }
    
    // Get fingerprint ID (default to 1 if not provided)
    int fingerprint_id = doc["fingerprint_id"] | 1;
    
    // Validate ID (1-50 to match Arduino enrollment policy)
    if (fingerprint_id < 1 || fingerprint_id > 50) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Invalid fingerprint_id (1-50)\"}");
      return;
    }
    
    // Send enrollment command to Arduino
    String command = "ENROLL:" + String(fingerprint_id);
    Serial2.println(command);
    
    Serial.print("[Serial2] Sent to Arduino: ");
    Serial.println(command);
    
    // Show on LCD
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" ENROLLING ID");
    lcd.print(fingerprint_id);
    lcd.setCursor(0, 1);
    lcd.print(" Place finger...");
    
    // Set enrollment status to in_progress
    enrollmentStatus = "in_progress";
    enrollmentFingerprintId = fingerprint_id;
    enrollmentMessage = "Enrollment in progress for ID " + String(fingerprint_id);
    
    // Send response immediately (enrollment happens async)
    String response = "{\"success\":true,\"message\":\"Enrollment started for ID " + String(fingerprint_id) + "\",\"fingerprint_id\":" + String(fingerprint_id) + "}";
    sendCORSHeaders();
    server.send(200, "application/json", response);
    
    Serial.println("[Web] Response sent: Enrollment started");
  }

  // Get Enrollment Status endpoint
  void handleEnrollmentStatus() {
    Serial.println("\n[Web] GET /enrollment-status received");
    
    String response = "{\"status\":\"" + enrollmentStatus + "\",\"message\":\"" + enrollmentMessage + "\",\"fingerprint_id\":" + String(enrollmentFingerprintId) + "}";
    sendCORSHeaders();
    server.send(200, "application/json", response);
    
    Serial.println("[Web] Enrollment status: " + enrollmentStatus);
  }

  // Delete Fingerprint endpoint
  void handleDeleteFingerprint() {
    Serial.println("\n[Web] POST /delete-fingerprint received");
    
    if (!server.hasArg("plain")) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"No data received\"}");
      return;
    }
    
    String body = server.arg("plain");
    Serial.print("[Request Body] ");
    Serial.println(body);
    
    StaticJsonDocument<512> doc;
    DeserializationError error = deserializeJson(doc, body);
    
    if (error) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Invalid JSON\"}");
      return;
    }
    
    int fingerprint_id = doc["fingerprint_id"] | 0;
    
    if (fingerprint_id < 1 || fingerprint_id > 50) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Invalid fingerprint_id (1-50)\"}");
      return;
    }
    
    // Send delete command to Arduino
    String command = "DELETE_FP:" + String(fingerprint_id);
    Serial2.println(command);
    
    Serial.print("[Serial2] Sent to Arduino: ");
    Serial.println(command);
    
    delay(100);
    
    String response = "{\"success\":true,\"message\":\"Fingerprint ID " + String(fingerprint_id) + " deleted\"}";
    sendCORSHeaders();
    server.send(200, "application/json", response);
    
    Serial.println("[Web] Response sent: Fingerprint deleted");
    
    // Show on LCD
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" FINGERPRINT    ");
    lcd.setCursor(0, 1);
    lcd.print(" ID");
    lcd.print(fingerprint_id);
    lcd.print(" DELETED ");
    displayActive = true;
    lastUpdate = millis();
  }

  void handleDisableFingerprint() {
    Serial.println("\n[Web] POST /disable-fingerprint received");

    if (!server.hasArg("plain")) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"No data received\"}");
      return;
    }

    String body = server.arg("plain");
    Serial.print("[Request Body] ");
    Serial.println(body);

    StaticJsonDocument<512> doc;
    DeserializationError error = deserializeJson(doc, body);

    if (error) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Invalid JSON\"}");
      return;
    }

    int fingerprint_id = doc["fingerprint_id"] | 0;

    if (fingerprint_id < 1 || fingerprint_id > 50) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Invalid fingerprint_id (1-50)\"}");
      return;
    }

    String command = "DISABLE_FP:" + String(fingerprint_id);
    Serial2.println(command);
    Serial.print("[Serial2] Sent to Arduino: ");
    Serial.println(command);

    String failureReason = "";
    bool acked = waitForArduinoAck("OK:FP_DISABLED", 2500, failureReason);
    if (!acked) {
      String errorMessage = "Arduino did not confirm fingerprint disable";
      if (failureReason.length() > 0) {
        errorMessage += ": " + failureReason;
      }
      errorMessage.replace("\"", "\\\"");

      sendCORSHeaders();
      server.send(502, "application/json", "{\"success\":false,\"error\":\"" + errorMessage + "\"}");
      return;
    }

    String response = "{\"success\":true,\"message\":\"Fingerprint ID " + String(fingerprint_id) + " disabled\"}";
    sendCORSHeaders();
    server.send(200, "application/json", response);

    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" FP ACCESS OFF  ");
    lcd.setCursor(0, 1);
    lcd.print(" ID");
    lcd.print(fingerprint_id);
    lcd.print(" BLOCKED ");
    displayActive = true;
    lastUpdate = millis();
  }

  void handleEnableFingerprint() {
    Serial.println("\n[Web] POST /enable-fingerprint received");

    if (!server.hasArg("plain")) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"No data received\"}");
      return;
    }

    String body = server.arg("plain");
    Serial.print("[Request Body] ");
    Serial.println(body);

    StaticJsonDocument<512> doc;
    DeserializationError error = deserializeJson(doc, body);

    if (error) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Invalid JSON\"}");
      return;
    }

    int fingerprint_id = doc["fingerprint_id"] | 0;

    if (fingerprint_id < 1 || fingerprint_id > 50) {
      sendCORSHeaders();
      server.send(400, "application/json", "{\"success\":false,\"error\":\"Invalid fingerprint_id (1-50)\"}");
      return;
    }

    String command = "ENABLE_FP:" + String(fingerprint_id);
    Serial2.println(command);
    Serial.print("[Serial2] Sent to Arduino: ");
    Serial.println(command);

    String failureReason = "";
    bool acked = waitForArduinoAck("OK:FP_ENABLED", 2500, failureReason);
    if (!acked) {
      String errorMessage = "Arduino did not confirm fingerprint enable";
      if (failureReason.length() > 0) {
        errorMessage += ": " + failureReason;
      }
      errorMessage.replace("\"", "\\\"");

      sendCORSHeaders();
      server.send(502, "application/json", "{\"success\":false,\"error\":\"" + errorMessage + "\"}");
      return;
    }

    String response = "{\"success\":true,\"message\":\"Fingerprint ID " + String(fingerprint_id) + " enabled\"}";
    sendCORSHeaders();
    server.send(200, "application/json", response);

    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" FP ACCESS ON   ");
    lcd.setCursor(0, 1);
    lcd.print(" ID");
    lcd.print(fingerprint_id);
    lcd.print(" ACTIVE  ");
    displayActive = true;
    lastUpdate = millis();
  }

  // Clear EEPROM endpoint
  void handleClearEEPROM() {
    Serial.println("\n[Web] GET /clear-eeprom received");
    
    // Send clear command to Arduino
    Serial2.println("CLEAR_EEPROM");
    
    Serial.println("[Serial2] Sent to Arduino: CLEAR_EEPROM");
    
    delay(500);  // Wait for Arduino to clear
    
    String response = "{\"success\":true,\"message\":\"EEPROM cleared successfully\"}";
    sendCORSHeaders();
    server.send(200, "application/json", response);
    
    Serial.println("[Web] Response sent: EEPROM Cleared");
    
    // Show on LCD
    showEEPROMCleared();
  }

  // 404 handler
  void handleNotFound() {
    String message = "{\"success\":false,\"error\":\"Endpoint not found\"}";
    sendCORSHeaders();
    server.send(404, "application/json", message);
    Serial.println("[Web] 404 - Endpoint not found");
  }

  // Handle access log from Arduino
  void handleAccessLog(String logData) {
    Serial.println("\n[LOG] Processing access log from Arduino");
    Serial.print("[LOG Data] ");
    Serial.println(logData);
    
    // Parse: LOG:tenant_id:pad:pin:status
    // Remove "LOG:" prefix
    logData = logData.substring(4);
    logData.trim(); // Remove any whitespace or newlines
    
    int colon1 = logData.indexOf(':');
    int colon2 = logData.indexOf(':', colon1 + 1);
    int colon3 = logData.indexOf(':', colon2 + 1);
    
    if (colon1 == -1 || colon2 == -1 || colon3 == -1) {
      Serial.println("[LOG Error] Invalid log format");
      return;
    }
    
    String tenant_id = logData.substring(0, colon1);
    String pad = logData.substring(colon1 + 1, colon2);
    String pin = logData.substring(colon2 + 1, colon3);
    String statusWithMeta = logData.substring(colon3 + 1);
    String status = statusWithMeta;
    int failedAttempt = 0;
    bool pinLocked = false;
    int lockSeconds = 0;
    bool fingerprintDisabled = false;
    
    // Trim all values to remove whitespace
    tenant_id.trim();
    pad.trim();
    pin.trim();
    status.trim();

    int metadataSeparator = statusWithMeta.indexOf('|');
    if (metadataSeparator >= 0) {
      status = statusWithMeta.substring(0, metadataSeparator);
      String metadata = statusWithMeta.substring(metadataSeparator + 1);
      status.trim();

      while (metadata.length() > 0) {
        int tokenSeparator = metadata.indexOf('|');
        String token = tokenSeparator >= 0 ? metadata.substring(0, tokenSeparator) : metadata;
        token.trim();

        int equalIndex = token.indexOf('=');
        if (equalIndex > 0) {
          String metaKey = token.substring(0, equalIndex);
          String metaValue = token.substring(equalIndex + 1);
          metaKey.trim();
          metaValue.trim();
          metaKey.toLowerCase();

          if (metaKey == "attempt") {
            failedAttempt = metaValue.toInt();
          } else if (metaKey == "locked") {
            metaValue.toLowerCase();  
            pinLocked = (metaValue == "1" || metaValue == "true" || metaValue == "yes");
          } else if (metaKey == "lock_seconds") {
            lockSeconds = metaValue.toInt();
          } else if (metaKey == "disabled") {
            metaValue.toLowerCase();
            fingerprintDisabled = (metaValue == "1" || metaValue == "true" || metaValue == "yes");
          }
        }

        if (tokenSeparator < 0) {
          break;
        }
        metadata = metadata.substring(tokenSeparator + 1);
      }
    }

    status.toLowerCase();
    bool isDenied = (status == "denied");
    
    // Validate data before sending (pin can be empty for fingerprint access)
    if (tenant_id.length() == 0 || pad.length() == 0 || status.length() == 0) {
      Serial.println("[LOG Error] Empty required fields detected - skipping log");
      return;
    }
    
    // For denied keypad attempts, unknown tenant logs are important for security alerts.
    if ((tenant_id == "unknown" || tenant_id == "Unknown") && !isDenied) {
      Serial.println("[LOG] Skipping unknown non-denied access");
      return;
    }
    
    Serial.printf("[LOG] TID=%s, PAD=%s, PIN=%s, Status=%s\n", 
                  tenant_id.c_str(), pad.c_str(), pin.c_str(), status.c_str());
    
    // Build website URL
    String activeServerIP = getActiveServerIP();
    String websiteUrl = "http://" + activeServerIP + String(apiEndpoint);
    
    Serial.print("[LOG] Sending to website: ");
    Serial.println(websiteUrl);
    Serial.print("[LOG] Active server IP: ");
    Serial.print(activeServerIP);
    Serial.print(" (fallback: ");
    Serial.print(serverIP);
    Serial.println(")");
    // Build JSON payload with explicit type conversion
    StaticJsonDocument<512> doc;
    
    // Determine access type based on data
    String accessType = "keypad"; // Default to keypad
    bool isFingerprintAccess = (tenant_id == "fingerprint" || pad.startsWith("ID"));
    if (isFingerprintAccess) {
      // Fingerprint access: LOG:fingerprint:ID#::granted
      accessType = "fingerprint";
      Serial.println("[LOG] 🔍 FINGERPRINT ACCESS DETECTED!");
      Serial.print("[LOG] Original pad value: ");
      Serial.println(pad);
      // For fingerprint, the "pad" field contains "ID#", extract just the number
      if (pad.startsWith("ID")) {
        pad = pad.substring(2); // Remove "ID" prefix, keep just the number
        Serial.print("[LOG] Extracted fingerprint_id: ");
        Serial.println(pad);
      }
    } else {
      Serial.println("[LOG] Keypad access detected");
    }

    if (isDenied && isFingerprintAccess && fingerprintDisabled) {
      showAccessDeniedDisabled();
    }
    
    doc["tenant_id"] = tenant_id.c_str(); // Explicit string conversion
    doc["pad_id"] = pad.c_str();
    doc["pin"] = pin.c_str(); 
    doc["status"] = status.c_str();
    doc["access_type"] = accessType.c_str(); // Now dynamic!
    doc["failed_attempt"] = failedAttempt;
    doc["pin_locked"] = pinLocked;
    doc["lock_seconds"] = lockSeconds;
    
    String jsonPayload;
    serializeJson(doc, jsonPayload);
    
    Serial.println("\n[LOG] ===== ACCESS LOG DETAILS =====");
    Serial.print("[LOG] Type: ");
    Serial.println(accessType);
    Serial.print("[LOG] Tenant ID: ");
    Serial.println(tenant_id);
    Serial.print("[LOG] Pad ID: ");
    Serial.println(pad);
    Serial.print("[LOG] PIN: ");
    Serial.println(pin.length() > 0 ? pin : "(empty)");
    Serial.print("[LOG] Status: ");
    Serial.println(status);
    Serial.print("[LOG] Failed Attempt: ");
    Serial.println(failedAttempt);
    Serial.print("[LOG] PIN Locked: ");
    Serial.println(pinLocked ? "true" : "false");
    Serial.print("[LOG] Lock Seconds: ");
    Serial.println(lockSeconds);
    Serial.print("[LOG] JSON Payload: ");
    Serial.println(jsonPayload);
    Serial.println("[LOG] ================================\n");
    
    // Validate JSON is not empty
    if (jsonPayload.length() < 10) {
      Serial.println("[LOG Error] JSON payload too short - aborting");
      return;
    }
    
    if (WiFi.status() != WL_CONNECTED) {
      Serial.println("[LOG Error] WiFi disconnected - skipping access log send");
      return;
    }

    bool sent = false;
    for (int attempt = 1; attempt <= LOG_SEND_RETRIES; attempt++) {
      HTTPClient http;
      http.useHTTP10(true); // Avoid chunked/keep-alive quirks that can trigger read timeouts
      http.begin(websiteUrl);
      http.addHeader("Content-Type", "application/json");
      http.setConnectTimeout(HTTP_CONNECT_TIMEOUT_MS);
      http.setTimeout(HTTP_READ_TIMEOUT_MS);

      Serial.printf("[LOG] Send attempt %d/%d\n", attempt, LOG_SEND_RETRIES);
      int httpCode = http.POST(jsonPayload);

      if (httpCode > 0) {
        String payload = http.getString();
        Serial.printf("[LOG] Response code: %d\n", httpCode);
        Serial.print("[LOG] Response: ");
        Serial.println(payload);

        if (httpCode == 200) {
          sent = true;
          http.end();
          break;
        }

        Serial.println("[LOG Error] Server returned non-200 response");
      } else {
        Serial.printf("[LOG Error] Failed to send: %s\n", http.errorToString(httpCode).c_str());
      }

      http.end();
      delay(150);
    }

    if (!sent) {
      Serial.println("[LOG Error] Access log was not delivered after retries");
      Serial.println("[LOG Hint] Check serverIP, WiFi network, and backend response time");
    }
  }

  // ========== LCD DISPLAY FUNCTIONS ==========

  void showReadyScreen() {
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("   SYSTEM       ");
    lcd.setCursor(0, 1);
    lcd.print("    READY       ");
    Serial.println("[LCD] Ready Screen");
  }

  void showAccessGranted(String method) {
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" ACCESS GRANTED ");
    lcd.setCursor(0, 1);
    if (method.length() <= 16) {
      int padding = (16 - method.length()) / 2;
      lcd.setCursor(padding, 1);
      lcd.print(method);
    } else {
      lcd.print(method);
    }
    
    displayActive = true;
    lastUpdate = millis();
    Serial.println("[LCD] Access Granted - " + method);
  }

  void showAccessDenied() {
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" ACCESS  DENIED ");
    lcd.setCursor(0, 1);
    lcd.print("  INVALID PIN   ");
    
    displayActive = true;
    lastUpdate = millis();
    Serial.println("[LCD] Access Denied");
  }

  void showAccessDeniedDisabled() {
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" ACCESS DENIED  ");
    lcd.setCursor(0, 1);
    lcd.print("    DISABLED    ");

    displayActive = true;
    lastUpdate = millis();
    Serial.println("[LCD] Access Denied - Disabled");
  }

  void showEnrollmentSuccess() {
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" FINGERPRINT    ");
    lcd.setCursor(0, 1);
    lcd.print(" ENROLLED! :)   ");
    
    displayActive = true;
    lastUpdate = millis();
    Serial.println("[LCD] Enrollment Success");
  }

  void showPinRegistered(String tenant, String pad) {
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" PIN REGISTERED ");
    lcd.setCursor(0, 1);
    String info = "T:" + tenant + " P:" + pad;
    if (info.length() > 16) {
      info = info.substring(0, 16);
    }
    lcd.print(info);
    
    displayActive = true;
    lastUpdate = millis();
    Serial.println("[LCD] PIN Registered");
  }

  void showPinDeleted() {
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("  PIN  DELETED  ");
    lcd.setCursor(0, 1);
    lcd.print("   Successfully ");
    
    displayActive = true;
    lastUpdate = millis();
    Serial.println("[LCD] PIN Deleted");
  }

  void showEEPROMCleared() {
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" EEPROM CLEARED ");
    lcd.setCursor(0, 1);
    lcd.print("  All Pins Gone ");
    
    displayActive = true;
    lastUpdate = millis();
    Serial.println("[LCD] EEPROM Cleared");
  }
