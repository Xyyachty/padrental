/*
 * ARDUINO DOOR LOCK - SOFTWARE SERIAL VERSION (FIX FOR GARBLED TEXT)
 * Use this if hardware Serial (pins 0/1) has problems
 * 
 * NEW WIRING:
 * Arduino Pin 10 (RX) ← ESP32 GPIO17 (TX2)
 * Arduino Pin 11 (TX) → ESP32 GPIO16 (RX2)
 * Arduino GND ↔ ESP32 GND
 */

#include <Keypad.h>
#include <Servo.h>
#include <EEPROM.h>
#include <SoftwareSerial.h>

// ========== SOFTWARE SERIAL ==========
SoftwareSerial esp32Serial(10, 11); // RX=10, TX=11

// ========== KEYPAD CONFIGURATION ==========
const byte ROWS = 4;
const byte COLS = 4;

char keys[ROWS][COLS] = {
  {'1','2','3','A'},
  {'4','5','6','B'},
  {'7','8','9','C'},
  {'*','0','#','D'}
};

byte rowPins[ROWS] = {9, 8, 7, 6};
byte colPins[COLS] = {5, 4, 3, 2};

Keypad keypad = Keypad(makeKeymap(keys), rowPins, colPins, ROWS, COLS);

// ========== SERVO CONFIGURATION ==========
Servo doorServo;
const int SERVO_PIN = 12;
const int LOCK_POSITION = 0;
const int UNLOCK_POSITION = 90;

// ========== PIN STORAGE ==========
struct PINRecord {
  char tenant_id[10];
  char pad[5];
  char pin[7];
  bool active;
};

const int MAX_PINS = 10;
PINRecord localPINs[MAX_PINS];

// ========== INPUT BUFFER ==========
char inputPIN[7] = "";
byte pinLength = 0;

// ========== TIMING ==========
unsigned long lastKeyPress = 0;
const unsigned long KEY_TIMEOUT = 10000;

void setup() {
  // Debug serial (USB)
  Serial.begin(115200);
  
  // ESP32 communication (SoftwareSerial)
  esp32Serial.begin(9600);
  delay(500);
  
  Serial.println("\n=== ARDUINO DOOR LOCK (SoftwareSerial) ===");
  
  doorServo.attach(SERVO_PIN);
  doorServo.write(LOCK_POSITION);
  
  initializePINStorage();
  
  Serial.println("✓ System ready");
}

void loop() {
  // Check for commands from ESP32
  if (esp32Serial.available()) {
    String command = esp32Serial.readStringUntil('\n');
    command.trim();
    
    if (command.length() > 0) {
      Serial.print("[ESP32 CMD] ");
      Serial.println(command);
      handleESP32Command(command);
    }
  }
  
  // Keypad input
  char key = keypad.getKey();
  if (key) {
    handleKeyPress(key);
  }
  
  // Check timeout
  if (pinLength > 0 && (millis() - lastKeyPress > KEY_TIMEOUT)) {
    Serial.println("⏱ Timeout - clearing input");
    clearInput();
  }
}

void handleESP32Command(String command) {
  if (command == "BOOT_TEST") {
    esp32Serial.println("✓ Arduino ready - SoftwareSerial working!");
    Serial.println("[Response] Boot test OK");
    return;
  }
  
  if (command.startsWith("REGISTER:")) {
    // Parse: REGISTER:tenant_id:pad:pin
    command = command.substring(9);
    
    int colon1 = command.indexOf(':');
    int colon2 = command.indexOf(':', colon1 + 1);
    
    String tenant_id = command.substring(0, colon1);
    String pad = command.substring(colon1 + 1, colon2);
    String pin = command.substring(colon2 + 1);
    
    registerPIN(tenant_id, pad, pin);
  }
  else if (command.startsWith("DELETE:")) {
    String tenant_id = command.substring(7);
    deletePIN(tenant_id);
  }
  else if (command == "CLEAR_EEPROM") {
    clearAllPINs();
  }
  else if (command == "UNLOCK") {
    unlockDoor();
  }
}

void registerPIN(String tenant_id, String pad, String pin) {
  Serial.print("Registering: ");
  Serial.print(tenant_id);
  Serial.print(" / ");
  Serial.print(pad);
  Serial.print(" / ");
  Serial.println(pin);
  
  // Find empty slot
  for (int i = 0; i < MAX_PINS; i++) {
    if (!localPINs[i].active) {
      tenant_id.toCharArray(localPINs[i].tenant_id, 10);
      pad.toCharArray(localPINs[i].pad, 5);
      pin.toCharArray(localPINs[i].pin, 7);
      localPINs[i].active = true;
      
      savePINsToEEPROM();
      
      esp32Serial.println("✓ PIN registered");
      Serial.println("✓ Saved to EEPROM");
      return;
    }
  }
  
  esp32Serial.println("✗ Storage full");
}

void deletePIN(String tenant_id) {
  for (int i = 0; i < MAX_PINS; i++) {
    if (localPINs[i].active && String(localPINs[i].tenant_id) == tenant_id) {
      localPINs[i].active = false;
      savePINsToEEPROM();
      
      esp32Serial.println("✓ PIN deleted");
      Serial.println("✓ PIN deleted");
      return;
    }
  }
  
  esp32Serial.println("✗ PIN not found");
}

void clearAllPINs() {
  for (int i = 0; i < MAX_PINS; i++) {
    localPINs[i].active = false;
  }
  savePINsToEEPROM();
  
  esp32Serial.println("✓ All PINs cleared");
  Serial.println("✓ EEPROM cleared");
}

void handleKeyPress(char key) {
  lastKeyPress = millis();
  
  Serial.print("Key: ");
  Serial.println(key);
  
  if (key == '#') {
    // Submit PIN
    if (pinLength > 0) {
      verifyPIN();
    }
    clearInput();
  }
  else if (key == '*') {
    // Clear input
    clearInput();
  }
  else if (pinLength < 6) {
    // Add digit
    inputPIN[pinLength] = key;
    pinLength++;
    inputPIN[pinLength] = '\0';
    
    Serial.print("Input: ");
    Serial.println(inputPIN);
  }
}

void verifyPIN() {
  Serial.print("Verifying PIN: ");
  Serial.println(inputPIN);
  
  for (int i = 0; i < MAX_PINS; i++) {
    if (localPINs[i].active && strcmp(localPINs[i].pin, inputPIN) == 0) {
      Serial.println("✓ Access GRANTED");
      
      // Send log to ESP32
      String logData = "LOG:" + String(localPINs[i].tenant_id) + ":" + 
                       String(localPINs[i].pad) + ":" + 
                       String(inputPIN) + ":granted";
      esp32Serial.println(logData);
      
      unlockDoor();
      return;
    }
  }
  
  Serial.println("✗ Access DENIED");
  
  // Send failed log
  String logData = "LOG:unknown:Unknown:" + String(inputPIN) + ":denied";
  esp32Serial.println(logData);
}

void unlockDoor() {
  Serial.println("🔓 UNLOCKING DOOR");
  
  doorServo.write(UNLOCK_POSITION);
  delay(5000);
  doorServo.write(LOCK_POSITION);
  
  Serial.println("🔒 LOCKED");
}

void clearInput() {
  pinLength = 0;
  inputPIN[0] = '\0';
}

void initializePINStorage() {
  loadPINsFromEEPROM();
  
  Serial.print("Loaded PINs: ");
  int count = 0;
  for (int i = 0; i < MAX_PINS; i++) {
    if (localPINs[i].active) count++;
  }
  Serial.println(count);
}

void savePINsToEEPROM() {
  int addr = 0;
  for (int i = 0; i < MAX_PINS; i++) {
    EEPROM.put(addr, localPINs[i]);
    addr += sizeof(PINRecord);
  }
}

void loadPINsFromEEPROM() {
  int addr = 0;
  for (int i = 0; i < MAX_PINS; i++) {
    EEPROM.get(addr, localPINs[i]);
    addr += sizeof(PINRecord);
    
    // Validate
    if (localPINs[i].active) {
      bool valid = true;
      
      // Check for invalid characters
      for (int j = 0; j < 10; j++) {
        if (localPINs[i].tenant_id[j] != 0 && 
            (localPINs[i].tenant_id[j] < 32 || localPINs[i].tenant_id[j] > 126)) {
          valid = false;
          break;
        }
      }
      
      if (!valid) {
        localPINs[i].active = false;
      }
    }
  }
}
