/*
 * ESP32 FINGERPRINT DOOR LOCK
 * Sensor: AS608 / R307 / ZFM-20
 * Wiring: RED=3.3V, BLACK=GND, YELLOW=GPIO25(RX), GREEN=GPIO26(TX)
 * 
 * Serial Commands:
 * - ENROLL <ID>  = Enroll fingerprint to ID (1-127)
 * - DELETE <ID>  = Delete fingerprint ID
 * - CLEAR        = Delete all fingerprints
 * - COUNT        = Show enrolled count
 * 
 * Auto-scans for fingerprints and unlocks door when matched
 */

#include <Adafruit_Fingerprint.h>

// ========== FINGERPRINT SENSOR ==========
// GPIO25 = RX (connect to sensor TX - YELLOW wire)
// GPIO26 = TX (connect to sensor RX - GREEN wire)
HardwareSerial fingerprintSerial(1);  // Use Serial1 (UART1)
Adafruit_Fingerprint finger = Adafruit_Fingerprint(&fingerprintSerial);

// ========== ARDUINO COMMUNICATION ==========
// GPIO16 = RX from Arduino TX
// GPIO17 = TX to Arduino RX
HardwareSerial arduinoSerial(2);  // Use Serial2 (UART2)

// ========== SETTINGS ==========
const int LED_BUILTIN_PIN = 2;  // Built-in LED for status
bool enrollMode = false;
int enrollID = 0;

void setup() {
  // USB Serial for debugging
  Serial.begin(115200);
  delay(1000);
  Serial.println("\n\n=== ESP32 FINGERPRINT DOOR LOCK ===");
  
  // Built-in LED
  pinMode(LED_BUILTIN_PIN, OUTPUT);
  digitalWrite(LED_BUILTIN_PIN, LOW);
  
  // Arduino Serial (GPIO16=RX, GPIO17=TX, 9600 baud)
  arduinoSerial.begin(9600, SERIAL_8N1, 16, 17);
  Serial.println("Arduino Serial: OK (9600 baud, GPIO16/17)");
  
  // Fingerprint Serial (GPIO25=RX, GPIO26=TX, 57600 baud)
  fingerprintSerial.begin(57600, SERIAL_8N1, 25, 26);
  delay(100);
  
  // Initialize fingerprint sensor
  Serial.println("\nInitializing fingerprint sensor...");
  finger.begin(57600);
  
  delay(500);
  if (finger.verifyPassword()) {
    Serial.println("✓ Fingerprint sensor found!");
    blinkLED(2, 200);  // 2 quick blinks
  } else {
    Serial.println("✗ Fingerprint sensor not found!");
    Serial.println("Check wiring:");
    Serial.println("  RED → 3.3V");
    Serial.println("  BLACK → GND");
    Serial.println("  YELLOW → GPIO25");
    Serial.println("  GREEN → GPIO26");
    while (1) {
      blinkLED(5, 100);  // Fast error blink
      delay(1000);
    }
  }
  
  // Get sensor parameters
  finger.getParameters();
  Serial.print("Sensor type: 0x");
  Serial.println(finger.status_reg, HEX);
  Serial.print("Capacity: ");
  Serial.println(finger.capacity);
  Serial.print("Security Level: ");
  Serial.println(finger.security_level);
  Serial.print("Packet Length: ");
  Serial.println(finger.packet_len);
  Serial.print("Baud Rate: ");
  Serial.println(finger.baud_rate * 9600);
  
  // Count enrolled fingerprints
  int count = countEnrolled();
  Serial.print("\nEnrolled fingerprints: ");
  Serial.println(count);
  
  Serial.println("\n========== READY ==========");
  Serial.println("Commands:");
  Serial.println("  ENROLL <ID>  - Enroll fingerprint (ID: 1-127)");
  Serial.println("  DELETE <ID>  - Delete fingerprint");
  Serial.println("  CLEAR        - Delete all");
  Serial.println("  COUNT        - Show enrolled count");
  Serial.println("\nScanning for fingerprints...\n");
  
  digitalWrite(LED_BUILTIN_PIN, HIGH);  // Ready
}

void loop() {
  // Check for USB Serial commands (enrollment, etc.)
  if (Serial.available()) {
    String cmd = Serial.readStringUntil('\n');
    cmd.trim();
    handleCommand(cmd);
  }
  
  // Auto-scan for fingerprints
  if (!enrollMode) {
    int result = scanFingerprint();
    if (result > 0) {
      // Match found!
      Serial.print("✓ MATCH! ID: ");
      Serial.println(result);
      
      // Send unlock command to Arduino
      arduinoSerial.println("UNLOCK");
      Serial.println("→ Sent UNLOCK to Arduino");
      
      blinkLED(3, 300);  // Success blink
      delay(3000);  // Wait before next scan
    }
  }
  
  delay(50);  // Small delay to prevent flooding
}

// ========== FINGERPRINT SCANNING ==========
int scanFingerprint() {
  int p = finger.getImage();
  
  if (p == FINGERPRINT_NOFINGER) {
    return 0;  // No finger detected
  }
  
  if (p != FINGERPRINT_OK) {
    return -1;  // Error
  }
  
  // Convert image to template
  p = finger.image2Tz();
  if (p != FINGERPRINT_OK) {
    return -1;
  }
  
  // Search for match
  p = finger.fingerSearch();
  if (p == FINGERPRINT_OK) {
    return finger.fingerID;  // Return matched ID
  } else if (p == FINGERPRINT_NOTFOUND) {
    Serial.println("✗ No match found");
    blinkLED(5, 100);  // Error blink
    delay(2000);
    return -1;
  }
  
  return -1;  // Error
}

// ========== COMMAND HANDLING ==========
void handleCommand(String cmd) {
  cmd.toUpperCase();
  
  if (cmd.startsWith("ENROLL ")) {
    int id = cmd.substring(7).toInt();
    if (id >= 1 && id <= 127) {
      enrollFingerprint(id);
    } else {
      Serial.println("✗ ID must be 1-127");
    }
  }
  else if (cmd.startsWith("DELETE ")) {
    int id = cmd.substring(7).toInt();
    deleteFingerprint(id);
  }
  else if (cmd == "CLEAR") {
    clearAllFingerprints();
  }
  else if (cmd == "COUNT") {
    int count = countEnrolled();
    Serial.print("Enrolled: ");
    Serial.println(count);
  }
  else {
    Serial.println("✗ Unknown command");
  }
}

// ========== ENROLLMENT ==========
void enrollFingerprint(int id) {
  enrollMode = true;
  enrollID = id;
  
  Serial.println("\n========== ENROLLMENT ==========");
  Serial.print("Enrolling ID: ");
  Serial.println(id);
  Serial.println("Place finger on sensor...");
  
  int p = -1;
  // Wait for finger
  while (p != FINGERPRINT_OK) {
    p = finger.getImage();
    if (p == FINGERPRINT_OK) {
      Serial.println("✓ Image captured");
    } else if (p == FINGERPRINT_NOFINGER) {
      // Waiting...
    } else {
      Serial.println("✗ Error reading image");
      enrollMode = false;
      return;
    }
    delay(50);
  }
  
  // Convert image
  p = finger.image2Tz(1);
  if (p != FINGERPRINT_OK) {
    Serial.println("✗ Error converting image");
    enrollMode = false;
    return;
  }
  
  Serial.println("Remove finger...");
  delay(2000);
  
  // Wait for finger removal
  while (finger.getImage() != FINGERPRINT_NOFINGER) {
    delay(50);
  }
  
  Serial.println("Place SAME finger again...");
  
  // Wait for same finger
  p = -1;
  while (p != FINGERPRINT_OK) {
    p = finger.getImage();
    if (p == FINGERPRINT_OK) {
      Serial.println("✓ Image captured");
    } else if (p == FINGERPRINT_NOFINGER) {
      // Waiting...
    } else {
      Serial.println("✗ Error reading image");
      enrollMode = false;
      return;
    }
    delay(50);
  }
  
  // Convert second image
  p = finger.image2Tz(2);
  if (p != FINGERPRINT_OK) {
    Serial.println("✗ Error converting image");
    enrollMode = false;
    return;
  }
  
  // Create model
  Serial.println("Creating model...");
  p = finger.createModel();
  if (p == FINGERPRINT_OK) {
    Serial.println("✓ Model created");
  } else if (p == FINGERPRINT_ENROLLMISMATCH) {
    Serial.println("✗ Fingerprints did not match");
    enrollMode = false;
    return;
  } else {
    Serial.println("✗ Error creating model");
    enrollMode = false;
    return;
  }
  
  // Store model
  Serial.print("Storing model at ID ");
  Serial.print(id);
  Serial.println("...");
  p = finger.storeModel(id);
  if (p == FINGERPRINT_OK) {
    Serial.println("✓✓✓ SUCCESS! Fingerprint enrolled ✓✓✓");
    blinkLED(5, 200);  // Celebration blink
  } else {
    Serial.println("✗ Error storing model");
  }
  
  enrollMode = false;
  Serial.println("================================\n");
}

// ========== DELETE ==========
void deleteFingerprint(int id) {
  Serial.print("Deleting ID ");
  Serial.print(id);
  Serial.println("...");
  
  int p = finger.deleteModel(id);
  if (p == FINGERPRINT_OK) {
    Serial.println("✓ Deleted");
  } else {
    Serial.println("✗ Error deleting");
  }
}

void clearAllFingerprints() {
  Serial.println("Clearing all fingerprints...");
  
  int p = finger.emptyDatabase();
  if (p == FINGERPRINT_OK) {
    Serial.println("✓ All fingerprints cleared");
  } else {
    Serial.println("✗ Error clearing database");
  }
}

// ========== UTILITIES ==========
int countEnrolled() {
  int count = 0;
  for (int i = 1; i <= 127; i++) {
    if (finger.loadModel(i) == FINGERPRINT_OK) {
      count++;
    }
  }
  return count;
}

void blinkLED(int times, int delayMs) {
  for (int i = 0; i < times; i++) {
    digitalWrite(LED_BUILTIN_PIN, LOW);
    delay(delayMs);
    digitalWrite(LED_BUILTIN_PIN, HIGH);
    delay(delayMs);
  }
}
