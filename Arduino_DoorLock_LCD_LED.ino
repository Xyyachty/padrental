/*
 * ARDUINO DOOR LOCK - LCD ONLY (MEMORY OPTIMIZED)
 * LCD 1602 I2C: A4=SDA, A5=SCL
 * Keypad + Servo + EEPROM Storage
 */

#include <Keypad.h>
#include <Servo.h>
#include <EEPROM.h>
#include <LiquidCrystal_I2C.h>

LiquidCrystal_I2C lcd(0x27, 16, 2);  // Change to 0x3F if scanner shows 0x3F

// ========== BUZZER ==========
const int BUZZER_PIN = A0;
const bool USE_ACTIVE_BUZZER = false;  // Change to true if using active buzzer

// Helper function for beep
void beep(int duration) {
  if (USE_ACTIVE_BUZZER) {
    digitalWrite(BUZZER_PIN, HIGH);
    delay(duration);
    digitalWrite(BUZZER_PIN, LOW);
  } else {
    tone(BUZZER_PIN, 2000, duration);
  }
}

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

const int MAX_PINS = 20;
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
void updateLCD();
void showAccessGranted();
void showAccessDenied();

void setup() {
  // Initialize Serial for ESP32 communication
  Serial.begin(9600);
  delay(500);
  
  Serial.println(F("\n=== LCD DOOR LOCK ==="));
  Serial.println(F("Init..."));
  
  // Initialize buzzer
  pinMode(BUZZER_PIN, OUTPUT);
  digitalWrite(BUZZER_PIN, LOW);
  
  // Initialize LCD
  lcd.init();
  lcd.backlight();
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("  DOOR ACCESS  ");
  lcd.setCursor(0, 1);
  lcd.print("   SYSTEM      ");
  delay(2000);
  
  // Initialize servo
  doorServo.attach(SERVO_PIN);
  doorServo.write(LOCK_POSITION);
  
  // Initialize PIN storage
  initializePINStorage();
  
  // Show ready screen
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("  SYSTEM READY  ");
  lcd.setCursor(0, 1);
  lcd.print(" Enter PIN: *** ");
  
  // Startup beep
  tone(BUZZER_PIN, 3000, 100);
  delay(150);
  tone(BUZZER_PIN, 3500, 100);
  
  Serial.println(F("Ready"));
}

void loop() {
  // Check for commands from ESP32
  if (Serial.available()) {
    String command = Serial.readStringUntil('\n');
    command.trim();
    
    if (command.length() > 0) {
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
    clearInput();
    updateLCD();
  }
}

// ========== LCD DISPLAY FUNCTIONS ==========
void updateLCD() {
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print(" Enter PIN:");
  
  lcd.setCursor(0, 1);
  lcd.print(" ");
  for (int i = 0; i < pinLength; i++) {
    lcd.print("*");
  }
  
  // Show underscore for next digit
  if (pinLength < 6) {
    lcd.print("_");
  }
}

void showAccessGranted() {
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("  ACCESS GRANT  ");
  lcd.setCursor(0, 1);
  lcd.print("  WELCOME!      ");
  
  // Success beep (2 short beeps)
  tone(BUZZER_PIN, 2500, 200);
  delay(250);
  tone(BUZZER_PIN, 2500, 200);
  delay(1750);
}

void showAccessDenied() {
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("  ACCESS DENIED ");
  lcd.setCursor(0, 1);
  lcd.print("  INVALID PIN   ");
  
  // Error beep (3 long beeps)
  for (int i = 0; i < 3; i++) {
    tone(BUZZER_PIN, 1000, 300);
    delay(400);
  }
  delay(800);
}

// ========== KEYPAD HANDLING ==========
void handleKeypad(char key) {
  // Beep on keypress
  tone(BUZZER_PIN, 2000, 100);
  
  if (key == '#') {
    // Submit PIN
    inputPIN[pinLength] = '\0';
    
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" VERIFYING...   ");
    lcd.setCursor(0, 1);
    lcd.print(" Please wait... ");
    
    int slotIndex = verifyLocalPIN(inputPIN);
    if (slotIndex >= 0) {
      Serial.print(F("LOG:"));
      Serial.print(localPINs[slotIndex].tenant_id);
      Serial.print(F(":"));
      Serial.print(localPINs[slotIndex].pad);
      Serial.print(F(":"));
      Serial.print(inputPIN);
      Serial.println(F(":granted"));
      
      showAccessGranted();
      unlockDoor();
    } else {
      Serial.print(F("LOG:unknown:unknown:"));
      Serial.print(inputPIN);
      Serial.println(F(":denied"));
      
      showAccessDenied();
    }
    
    clearInput();
    updateLCD();
    
  } else if (key == '*') {
    clearInput();
    
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("   CLEARED      ");
    lcd.setCursor(0, 1);
    lcd.print(" Enter new PIN  ");
    delay(1000);
    updateLCD();
    
  } else if (key >= '0' && key <= '9') {
    // Add digit
    if (pinLength < 6) {
      inputPIN[pinLength++] = key;
      updateLCD();
    }
  }
}

// ========== ESP32 COMMAND HANDLING ==========
void handleESP32Command(String command) {
  if (command == "BOOT_TEST") {
    Serial.println(F("ARDUINO_READY"));
    
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" ESP32 CONNECT  ");
    lcd.setCursor(0, 1);
    lcd.print("     OK!        ");
    delay(1000);
    updateLCD();
    return;
  }
  
  if (command == "UNLOCK") {
    // Direct unlock from fingerprint
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print(" FINGERPRINT OK ");
    lcd.setCursor(0, 1);
    lcd.print("  VERIFIED!     ");
    delay(1000);
    unlockDoor();
    return;
  }
  
  if (command == "CLEAR_EEPROM") {
    clearAllPINs();
    return;
  }
  
  int firstColon = command.indexOf(':');
  if (firstColon == -1) return;
  
  String cmd = command.substring(0, firstColon);
  String params = command.substring(firstColon + 1);
  
  if (cmd == "REGISTER") {
    handleRegisterCommand(params);
  } else if (cmd == "DELETE") {
    handleDeleteCommand(params);
  }
}

void handleRegisterCommand(String params) {
  // Parse: tenant_id:pad:pin
  int colon1 = params.indexOf(':');
  int colon2 = params.indexOf(':', colon1 + 1);
  if (colon1 == -1 || colon2 == -1) return;
  
  String tenant_id = params.substring(0, colon1);
  String pad = params.substring(colon1 + 1, colon2);
  String pin = params.substring(colon2 + 1);

  char tenantKey[sizeof(localPINs[0].tenant_id)];
  tenant_id.toCharArray(tenantKey, sizeof(tenantKey));
  
  // Find empty slot or existing tenant
  int slot = -1;
  for (int i = 0; i < MAX_PINS; i++) {
    if (!localPINs[i].active || strcmp(localPINs[i].tenant_id, tenantKey) == 0) {
      slot = i;
      break;
    }
  }
  
  if (slot == -1) {
    
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("  MEMORY FULL   ");
    lcd.setCursor(0, 1);
    lcd.print("  Can't add PIN ");
    delay(2000);
    updateLCD();
    return;
  }
  
  // Store PIN
  strncpy(localPINs[slot].tenant_id, tenantKey, sizeof(localPINs[slot].tenant_id));
  localPINs[slot].tenant_id[sizeof(localPINs[slot].tenant_id) - 1] = '\0';
  pad.toCharArray(localPINs[slot].pad, 5);
  pin.toCharArray(localPINs[slot].pin, 7);
  localPINs[slot].active = true;
  
  savePINsToEEPROM();
  Serial.println(F("OK:REGISTERED"));
  
  // Show on LCD
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("  PIN ADDED!    ");
  lcd.setCursor(0, 1);
  lcd.print("  Tenant: ");
  lcd.print(tenant_id);
  delay(2000);
  updateLCD();
}

void handleDeleteCommand(String tenant_id) {
  char tenantKey[sizeof(localPINs[0].tenant_id)];
  tenant_id.toCharArray(tenantKey, sizeof(tenantKey));
  
  bool found = false;
  for (int i = 0; i < MAX_PINS; i++) {
    if (localPINs[i].active && strcmp(localPINs[i].tenant_id, tenantKey) == 0) {
      localPINs[i].active = false;
      memset(localPINs[i].tenant_id, 0, sizeof(localPINs[i].tenant_id));
      memset(localPINs[i].pad, 0, sizeof(localPINs[i].pad));
      memset(localPINs[i].pin, 0, sizeof(localPINs[i].pin));
      found = true;
    }
  }
  
  if (found) {
    savePINsToEEPROM();
    Serial.println(F("OK:DELETED"));
    
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("  PIN DELETED   ");
    lcd.setCursor(0, 1);
    lcd.print("  TID: ");
    lcd.print(tenant_id);
    delay(2000);
    updateLCD();
  }
}

// ========== PIN VERIFICATION ==========
int verifyLocalPIN(const char* pin) {
  for (int i = 0; i < MAX_PINS; i++) {
    if (localPINs[i].active && strcmp(localPINs[i].pin, pin) == 0) {
      return i;
    }
  }
  return -1;  // Not found
}

// ========== DOOR CONTROL ==========
void unlockDoor() {
  
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("  DOOR OPENING  ");
  lcd.setCursor(0, 1);
  lcd.print("   Please wait  ");
  
  // Door opening sound (ascending tones)
  tone(BUZZER_PIN, 1500, 150);
  delay(200);
  tone(BUZZER_PIN, 2000, 150);
  delay(200);
  tone(BUZZER_PIN, 2500, 200);
  
  doorServo.write(UNLOCK_POSITION);
  Serial.println(F("ACCESS_GRANTED"));
  
  delay(2500);
  
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("  DOOR CLOSING  ");
  lcd.setCursor(0, 1);
  lcd.print("   Thank you!   ");
  
  // Door closing sound (descending tone)
  tone(BUZZER_PIN, 2000, 200);
  delay(250);
  tone(BUZZER_PIN, 1500, 200);
  
  doorServo.write(LOCK_POSITION);
  delay(750);
  updateLCD();
}

// ========== UTILITIES ==========
void clearInput() {
  pinLength = 0;
  inputPIN[0] = '\0';
}

void initializePINStorage() {
  loadPINsFromEEPROM();
}

void savePINsToEEPROM() {
  int address = 0;
  for (int i = 0; i < MAX_PINS; i++) {
    EEPROM.put(address, localPINs[i]);
    address += sizeof(PINRecord);
  }
}

void clearAllPINs() {
  
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("   CLEARING...  ");
  lcd.setCursor(0, 1);
  lcd.print("  Please wait   ");
  
  for (int i = 0; i < MAX_PINS; i++) {
    localPINs[i].tenant_id[0] = '\0';
    localPINs[i].pad[0] = '\0';
    localPINs[i].pin[0] = '\0';
    localPINs[i].active = false;
  }
  
  savePINsToEEPROM();
  Serial.println(F("OK:CLEARED"));
  
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("  ALL CLEARED!  ");
  lcd.setCursor(0, 1);
  lcd.print("  System reset  ");
  delay(2000);
  updateLCD();
}

void loadPINsFromEEPROM() {
  int address = 0;
  for (int i = 0; i < MAX_PINS; i++) {
    EEPROM.get(address, localPINs[i]);
    address += sizeof(PINRecord);
    if (localPINs[i].active) {
      if (localPINs[i].tenant_id[0] == '\0' || localPINs[i].tenant_id[0] == 0xFF) {
        localPINs[i].active = false;
      }
    }
  }
}
