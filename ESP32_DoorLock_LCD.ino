/*
 * ESP32 LCD DISPLAY FOR DOOR LOCK SYSTEM
 * Receives access logs from Arduino and displays on I2C LCD
 * 
 * WIRING:
 *   LCD SDA → GPIO 21
 *   LCD SCL → GPIO 22
 *   LCD VCC → 5V
 *   LCD GND → GND
 *   
 *   Arduino TX (Pin 1) → ESP32 RX2 (GPIO 16)
 *   Arduino RX (Pin 0) → ESP32 TX2 (GPIO 17)
 *   Arduino GND → ESP32 GND
 */

#include <Wire.h>
#include <LiquidCrystal_I2C.h>

// LCD Configuration
LiquidCrystal_I2C lcd(0x27, 16, 2); // Address 0x27, 16 columns, 2 rows

// Serial2 for Arduino communication
#define ARDUINO_SERIAL Serial2
#define RX2_PIN 16
#define TX2_PIN 17

// Display timing
unsigned long lastUpdate = 0;
const unsigned long DISPLAY_TIMEOUT = 5000; // 5 seconds

// Current display state
String currentLine1 = "";
String currentLine2 = "";
bool displayActive = false;

void setup() {
  // Debug serial
  Serial.begin(115200);
  Serial.println("\n=== ESP32 LCD Controller ===");
  
  // Initialize LCD
  Wire.begin(21, 22); // SDA=21, SCL=22
  lcd.init();
  lcd.backlight();
  lcd.clear();
  
  // Show startup message
  lcd.setCursor(0, 0);
  lcd.print("  DOOR LOCK     ");
  lcd.setCursor(0, 1);
  lcd.print("  SYSTEM v1.0   ");
  delay(2000);
  
  // Initialize Arduino serial communication
  ARDUINO_SERIAL.begin(9600, SERIAL_8N1, RX2_PIN, TX2_PIN);
  
  // Show ready message
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("   SYSTEM       ");
  lcd.setCursor(0, 1);
  lcd.print("    READY       ");
  
  Serial.println("LCD: Initialized");
  Serial.println("Waiting for Arduino data...");
}

void loop() {
  // Check for data from Arduino
  if (ARDUINO_SERIAL.available()) {
    String data = ARDUINO_SERIAL.readStringUntil('\n');
    data.trim();
    
    if (data.length() > 0) {
      Serial.print("Arduino: ");
      Serial.println(data);
      handleArduinoMessage(data);
    }
  }
  
  // Return to ready screen after timeout
  if (displayActive && (millis() - lastUpdate > DISPLAY_TIMEOUT)) {
    showReadyScreen();
    displayActive = false;
  }
}

void handleArduinoMessage(String message) {
  // Parse access logs: LOG:tenant_id:pad:pin:status
  if (message.startsWith("LOG:")) {
    handleAccessLog(message);
  }
  // Handle enrollment success
  else if (message.indexOf("ACCESS GRANTED") >= 0) {
    if (message.indexOf("FINGERPRINT") >= 0) {
      showAccessGranted("FINGERPRINT");
    } else if (message.indexOf("KEYPAD") >= 0) {
      showAccessGranted("KEYPAD");
    }
  }
  // Handle access denied
  else if (message.indexOf("ACCESS DENIED") >= 0) {
    showAccessDenied();
  }
  // Handle enrollment
  else if (message.indexOf("SUCCESS! Fingerprint enrolled") >= 0) {
    showEnrollmentSuccess();
  }
  // Handle system status
  else if (message.startsWith("Servo: OK")) {
    // System initialization messages
  }
}

void handleAccessLog(String log) {
  // Format: LOG:tenant_id:pad:pin:status
  // or: LOG:fingerprint:ID1::granted
  
  int idx1 = log.indexOf(':');
  int idx2 = log.indexOf(':', idx1 + 1);
  int idx3 = log.indexOf(':', idx2 + 1);
  int idx4 = log.indexOf(':', idx3 + 1);
  
  if (idx1 > 0 && idx4 > 0) {
    String tenant = log.substring(idx1 + 1, idx2);
    String pad = log.substring(idx2 + 1, idx3);
    String status = log.substring(idx4 + 1);
    
    if (status == "granted") {
      if (tenant == "fingerprint") {
        showAccessGranted("FINGERPRINT");
      } else {
        showAccessGranted("KEYPAD");
        // Show tenant info on second line
        lcd.setCursor(0, 1);
        lcd.print("Tenant:" + tenant + " " + pad);
      }
    } else {
      showAccessDenied();
    }
  }
}

void showAccessGranted(String method) {
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print(" ACCESS GRANTED ");
  lcd.setCursor(0, 1);
  lcd.print("     " + method);
  
  displayActive = true;
  lastUpdate = millis();
  
  Serial.println("LCD: Access Granted - " + method);
}

void showAccessDenied() {
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print(" ACCESS  DENIED ");
  lcd.setCursor(0, 1);
  lcd.print("  INVALID PIN   ");
  
  displayActive = true;
  lastUpdate = millis();
  
  Serial.println("LCD: Access Denied");
}

void showEnrollmentSuccess() {
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print(" FINGERPRINT    ");
  lcd.setCursor(0, 1);
  lcd.print(" ENROLLED! :)   ");
  
  displayActive = true;
  lastUpdate = millis();
  
  Serial.println("LCD: Enrollment Success");
}

void showReadyScreen() {
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("   SYSTEM       ");
  lcd.setCursor(0, 1);
  lcd.print("    READY       ");
  
  Serial.println("LCD: Ready Screen");
}

void updateLCD(String line1, String line2) {
  if (line1 != currentLine1 || line2 != currentLine2) {
    lcd.clear();
    
    lcd.setCursor(0, 0);
    lcd.print(line1);
    
    lcd.setCursor(0, 1);
    lcd.print(line2);
    
    currentLine1 = line1;
    currentLine2 = line2;
    
    displayActive = true;
    lastUpdate = millis();
  }
}
