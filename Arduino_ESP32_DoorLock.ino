/*
 * ARDUINO DOOR LOCK - ESP32 VERSION
 * Receives commands from ESP32 via Hardware Serial
 * Controls keypad, servo, and access control
 * 
 * COMMANDS FROM ESP32:
 * - REGISTER:tenant_id:pad:pin
 * - DELETE:tenant_id
 * - BOOT_TEST (ESP32 startup confirmation)
 * 
 * WIRING:
 * Arduino RX (Pin 0) ← ESP32 GPIO17 (TX2)
 * Arduino TX (Pin 1) → ESP32 GPIO16 (RX2)
 * Arduino GND ↔ ESP32 GND (IMPORTANT!)
 * 
 * Keypad: Rows→9,8,7,6 / Cols→5,4,3,2
 * Servo: Signal→Pin 12, VCC→5V, GND→GND
 */

#include <Keypad.h>
#include <Servo.h>
#include <EEPROM.h>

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
const unsigned long KEY_TIMEOUT = 10000; // 10 seconds

// ========== FUNCTION DECLARATIONS ==========
void savePINsToEEPROM();
void loadPINsFromEEPROM();
void initializePINStorage();

void setup() {
  // Initialize Serial for ESP32 communication
  Serial.begin(9600);
  delay(500);
  
  Serial.println("\n=== ARDUINO DOOR LOCK SYSTEM ===");
  Serial.println("Waiting for ESP32...");
  
  // Initialize servo
  doorServo.attach(SERVO_PIN);
  doorServo.write(LOCK_POSITION);
  
  // Initialize PIN storage
  initializePINStorage();
  
  Serial.println("✓ System ready");
  Serial.println("================================\n");
}

void loop() {
  // Check for commands from ESP32
  if (Serial.available()) {
    String command = Serial.readStringUntil('\n');
    command.trim();
    
    if (command.length() > 0) {
      Serial.print("[ESP32] Received: ");
      Serial.println(command);
      handleESP32Command(command);
    }
  }
  
  // Check keypad input
  char key = keypad.getKey();
  
  if (key) {
    lastKeyPress = millis();
    handleKeypad(key);
  }
  
  // Timeout check
  if (pinLength > 0 && (millis() - lastKeyPress > KEY_TIMEOUT)) {
    Serial.println("[Timeout] Input cleared");
    clearInput();
  }
}

// ========== KEYPAD HANDLING ==========
void handleKeypad(char key) {
  Serial.print("[Keypad] Key pressed: ");
  Serial.println(key);
  
  if (key == '#') {
    // Submit PIN
    inputPIN[pinLength] = '\0';
    
    Serial.print("[Check] Verifying PIN: ");
    Serial.println(inputPIN);
    
    int slotIndex = verifyLocalPIN(inputPIN);
    if (slotIndex >= 0) {
      Serial.println("[✓] ACCESS GRANTED (Local)");
      
      // Send access log to ESP32
      String logData = "LOG:" + String(localPINs[slotIndex].tenant_id) + ":" + 
                       String(localPINs[slotIndex].pad) + ":" + 
                       String(inputPIN) + ":granted";
      Serial.println(logData);
      
      unlockDoor();
    } else {
      Serial.println("[✗] ACCESS DENIED");
      
      // Send denied log to ESP32
      String logData = "LOG:unknown:unknown:" + String(inputPIN) + ":denied";
      Serial.println(logData);
      
      errorFeedback();
    }
    
    clearInput();
    
  } else if (key == '*') {
    // Clear input
    clearInput();
    Serial.println("[Clear] Input cleared");
    
  } else if (key >= '0' && key <= '9') {
    // Add digit
    if (pinLength < 6) {
      inputPIN[pinLength++] = key;
      Serial.print("[Input] ");
      for (int i = 0; i < pinLength; i++) {
        Serial.print('*');
      }
      Serial.println();
    }
  }
}

// ========== ESP32 COMMAND HANDLING ==========
void handleESP32Command(String command) {
  if (command == "BOOT_TEST") {
    Serial.println("[Response] ARDUINO_READY");
    successBeep();
    return;
  }
  
  if (command == "CLEAR_EEPROM") {
    clearAllPINs();
    return;
  }
  
  // Parse command: REGISTER:tid:pad:pin or DELETE:tid
  int firstColon = command.indexOf(':');
  if (firstColon == -1) {
    Serial.println("[Error] Invalid command format");
    return;
  }
  
  String cmd = command.substring(0, firstColon);
  String params = command.substring(firstColon + 1);
  
  if (cmd == "REGISTER") {
    handleRegisterCommand(params);
  } else if (cmd == "DELETE") {
    handleDeleteCommand(params);
  } else {
    Serial.print("[Error] Unknown command: ");
    Serial.println(cmd);
  }
}

void handleRegisterCommand(String params) {
  // Parse: tenant_id:pad:pin
  int colon1 = params.indexOf(':');
  int colon2 = params.indexOf(':', colon1 + 1);
  
  if (colon1 == -1 || colon2 == -1) {
    Serial.println("[Error] Invalid REGISTER format");
    return;
  }
  
  String tenant_id = params.substring(0, colon1);
  String pad = params.substring(colon1 + 1, colon2);
  String pin = params.substring(colon2 + 1);
  
  Serial.print("[Register] TID=");
  Serial.print(tenant_id);
  Serial.print(", PAD=");
  Serial.print(pad);
  Serial.print(", PIN=");
  Serial.println(pin);
  
  // Find empty slot or existing tenant
  int slot = -1;
  for (int i = 0; i < MAX_PINS; i++) {
    if (!localPINs[i].active || strcmp(localPINs[i].tenant_id, tenant_id.c_str()) == 0) {
      slot = i;
      break;
    }
  }
  
  if (slot == -1) {
    Serial.println("[Error] No available slots");
    return;
  }
  
  // Store PIN
  tenant_id.toCharArray(localPINs[slot].tenant_id, 10);
  pad.toCharArray(localPINs[slot].pad, 5);
  pin.toCharArray(localPINs[slot].pin, 7);
  localPINs[slot].active = true;
  
  // Save to EEPROM (permanent storage)
  savePINsToEEPROM();
  
  Serial.print("[✓] PIN registered in slot ");
  Serial.println(slot);
  Serial.println("[Response] OK:REGISTERED");
  
  successBeep();
}

void handleDeleteCommand(String tenant_id) {
  Serial.print("[Delete] TID=");
  Serial.println(tenant_id);
  
  bool found = false;
  for (int i = 0; i < MAX_PINS; i++) {
    if (localPINs[i].active && strcmp(localPINs[i].tenant_id, tenant_id.c_str()) == 0) {
      localPINs[i].active = false;
      memset(localPINs[i].tenant_id, 0, 10);
      memset(localPINs[i].pad, 0, 5);
      memset(localPINs[i].pin, 0, 7);
      
      Serial.print("[✓] PIN deleted from slot ");
      Serial.println(i);
      found = true;
    }
  }
  
  if (found) {
    // Save to EEPROM (permanent storage)
    savePINsToEEPROM();
    Serial.println("[Response] OK:DELETED");
  } else {
    Serial.println("[Warning] Tenant ID not found");
  }
}

// ========== PIN VERIFICATION ==========
int verifyLocalPIN(const char* pin) {
  for (int i = 0; i < MAX_PINS; i++) {
    if (localPINs[i].active) {
      if (strcmp(localPINs[i].pin, pin) == 0) {
        Serial.print("[Match] Slot ");
        Serial.print(i);
        Serial.print(" - PAD ");
        Serial.println(localPINs[i].pad);
        return i;  // Return slot index
      }
    }
  }
  return -1;  // Not found
}

// ========== DOOR CONTROL ==========
void unlockDoor() {
  Serial.println("[Servo] Unlocking...");
  doorServo.write(UNLOCK_POSITION);
  
  // Send ACCESS_GRANTED log to ESP32
  Serial.println("ACCESS_GRANTED");
  
  delay(3000); // Keep unlocked for 3 seconds
  
  Serial.println("[Servo] Locking...");
  doorServo.write(LOCK_POSITION);
  
  Serial.println("[Ready] Enter PIN");
}

// ========== FEEDBACK ==========
void successBeep() {
  // Simple success indication via Serial
  Serial.println("[Beep] Success tone");
}

void errorFeedback() {
  Serial.println("[Beep] Error tone");
  delay(500);
}

// ========== UTILITIES ==========
void clearInput() {
  pinLength = 0;
  inputPIN[0] = '\0';
}

void initializePINStorage() {
  // Load PINs from EEPROM (persistent storage)
  loadPINsFromEEPROM();
  Serial.println("[Storage] Loaded from EEPROM (10 slots)");
}

// Save all PINs to EEPROM (permanent storage)
void savePINsToEEPROM() {
  int address = 0;
  for (int i = 0; i < MAX_PINS; i++) {
    EEPROM.put(address, localPINs[i]);
    address += sizeof(PINRecord);
  }
  Serial.println("[EEPROM] PINs saved to permanent storage");
}

// Clear all PINs from memory and EEPROM
void clearAllPINs() {
  Serial.println("[CLEAR] Wiping all PINs from EEPROM...");
  
  // Clear all slots in memory
  for (int i = 0; i < MAX_PINS; i++) {
    localPINs[i].tenant_id[0] = '\0';
    localPINs[i].pad[0] = '\0';
    localPINs[i].pin[0] = '\0';
    localPINs[i].active = false;
  }
  
  // Save cleared data to EEPROM
  savePINsToEEPROM();
  
  Serial.println("[✓] All PINs cleared! EEPROM reset complete.");
  Serial.println("[Response] OK:CLEARED");
  successBeep();
}

// Load all PINs from EEPROM
void loadPINsFromEEPROM() {
  int address = 0;
  for (int i = 0; i < MAX_PINS; i++) {
    EEPROM.get(address, localPINs[i]);
    address += sizeof(PINRecord);
    
    // Validate loaded data - Check if tenant_id is valid (not garbage)
    if (localPINs[i].active) {
      // Check if tenant_id contains valid characters
      bool isValid = false;
      if (localPINs[i].tenant_id[0] != '\0' && localPINs[i].tenant_id[0] != 0xFF) {
        // Check if first character is alphanumeric
        if ((localPINs[i].tenant_id[0] >= '0' && localPINs[i].tenant_id[0] <= '9') ||
            (localPINs[i].tenant_id[0] >= 'A' && localPINs[i].tenant_id[0] <= 'Z') ||
            (localPINs[i].tenant_id[0] >= 'a' && localPINs[i].tenant_id[0] <= 'z')) {
          isValid = true;
        }
      }
      
      if (isValid) {
        Serial.print("[EEPROM] Loaded slot ");
        Serial.print(i);
        Serial.print(": TID=");
        Serial.print(localPINs[i].tenant_id);
        Serial.print(", PAD=");
        Serial.print(localPINs[i].pad);
        Serial.print(", PIN=");
        Serial.println(localPINs[i].pin);
      } else {
        // Garbage data detected - mark as inactive
        localPINs[i].active = false;
        Serial.print("[EEPROM] Slot ");
        Serial.print(i);
        Serial.println(" contains garbage - marked inactive");
      }
    }
  }
}
