/*
 * ARDUINO ALL-IN-ONE DOOR LOCK (NO LCD)
 * - Keypad (Pins 2-9)
 * - Buzzer (A0)
 * - Servo (Pin 12)
 * - Fingerprint AS608 (Pins 10=RX, 11=TX via SoftwareSerial)
 * - ESP32 Serial (Arduino RX/TX for commands)
 * - Serial Monitor for feedback
 * 
 * WIRING:
 *  AS608 3.3V --> Arduino 3.3V
 *  AS608 GND  --> Arduino GND
 *  AS608 TX (D+) --> Pin 10 (Arduino RX)
 *  AS608 RX (D-) --> Pin 11 (Arduino TX)
 */

#include <Keypad.h>
#include <Servo.h>
#include <EEPROM.h>
#include <SoftwareSerial.h>
#include <Adafruit_Fingerprint.h>

// ========== BUZZER ==========
const int BUZZER_PIN = A0;

// ========== FINGERPRINT ==========
SoftwareSerial fingerprintSerial(10, 11); // RX=10, TX=11
Adafruit_Fingerprint finger = Adafruit_Fingerprint(&fingerprintSerial);

bool fingerprintEnabled = false;
bool enrollMode = false;
const int MAX_FINGERPRINT_IDS = 50;
bool fingerprintAccessDisabled[MAX_FINGERPRINT_IDS + 1] = {false};
const bool SKIP_FINGERPRINT_INIT_ON_BOOT = false;

// ========== KEYPAD ==========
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

// ========== SERVO ==========
Servo doorServo;
const int SERVO_PIN = 12;
const int LOCK_POSITION = 0;
const int UNLOCK_POSITION = 90;

// ========== PIN STORAGE ==========
const uint8_t TENANT_ID_SIZE = 10;
const uint8_t PAD_SIZE = 5;
const uint8_t PIN_SIZE = 7;

struct PINRecord {
  // Keep fixed sizes small to preserve EEPROM and RAM.
  char tenant_id[TENANT_ID_SIZE];
  char pad[PAD_SIZE];
  char pin[PIN_SIZE];
  uint8_t active;
} __attribute__((packed));

const int MAX_PIN_SLOTS_CONFIGURED = 50;

// ========== INPUT BUFFER ==========
char inputPIN[7] = "";
byte pinLength = 0;

// ========== KEYPAD LOCKOUT POLICY ==========
const uint8_t MAX_FAILED_PIN_ATTEMPTS = 3;
const unsigned long PIN_LOCKOUT_DURATION_MS = 180000; // 3 minutes
uint8_t failedPinAttempts = 0;
unsigned long pinLockoutUntilMs = 0;
unsigned long lastLockNoticeMs = 0;

// ========== TIMING ==========
unsigned long lastKeyPress = 0;
const unsigned long KEY_TIMEOUT = 10000;
const unsigned long ENROLL_SCAN_TIMEOUT = 15000;
const unsigned long ENROLL_REMOVE_TIMEOUT = 10000;
const unsigned long ENROLL_HOLD_TIME = 5000;
const unsigned long ENROLL_NOFINGER_GRACE_MS = 900;

int getMaxPinSlots() {
  int eepromSlots = EEPROM.length() / (int) sizeof(PINRecord);
  if (eepromSlots < 1) {
    return 1;
  }

  if (eepromSlots < MAX_PIN_SLOTS_CONFIGURED) {
    return eepromSlots;
  }

  return MAX_PIN_SLOTS_CONFIGURED;
}

int pinRecordAddressForIndex(int index) {
  return index * (int) sizeof(PINRecord);
}

bool isPinRecordActive(const PINRecord &record) {
  return record.active == 1 && record.tenant_id[0] != '\0' && (uint8_t) record.tenant_id[0] != 0xFF;
}

void clearPinRecord(PINRecord &record) {
  memset(&record, 0, sizeof(PINRecord));
  record.active = 0;
}

void readPinRecord(int index, PINRecord &record) {
  EEPROM.get(pinRecordAddressForIndex(index), record);
  if (!isPinRecordActive(record)) {
    clearPinRecord(record);
  }
}

void writePinRecord(int index, const PINRecord &record) {
  EEPROM.put(pinRecordAddressForIndex(index), record);
}

void logFingerprintStatus(int status) {
  switch (status) {
    case FINGERPRINT_OK:
      Serial.println(F("[FP] Status: OK"));
      break;
    case FINGERPRINT_NOFINGER:
      Serial.println(F("[FP] Status: NO FINGER"));
      break;
    case FINGERPRINT_PACKETRECIEVEERR:
      Serial.println(F("[FP] Status: PACKET RECEIVE ERROR"));
      break;
    case FINGERPRINT_IMAGEFAIL:
      Serial.println(F("[FP] Status: IMAGE FAIL"));
      break;
    case FINGERPRINT_IMAGEMESS:
      Serial.println(F("[FP] Status: IMAGE TOO MESSY"));
      break;
    case FINGERPRINT_FEATUREFAIL:
      Serial.println(F("[FP] Status: FEATURE EXTRACTION FAILED"));
      break;
    case FINGERPRINT_INVALIDIMAGE:
      Serial.println(F("[FP] Status: INVALID IMAGE"));
      break;
    case FINGERPRINT_ENROLLMISMATCH:
      Serial.println(F("[FP] Status: ENROLL MISMATCH"));
      break;
    case FINGERPRINT_BADLOCATION:
      Serial.println(F("[FP] Status: BAD LOCATION"));
      break;
    case FINGERPRINT_FLASHERR:
      Serial.println(F("[FP] Status: FLASH WRITE ERROR"));
      break;
    default:
      Serial.print(F("[FP] Status code: "));
      Serial.println(status);
      break;
  }
}

bool isRetryableImageConvertError(int status) {
  return status == FINGERPRINT_PACKETRECIEVEERR
    || status == FINGERPRINT_IMAGEFAIL
    || status == FINGERPRINT_IMAGEMESS
    || status == FINGERPRINT_FEATUREFAIL
    || status == FINGERPRINT_INVALIDIMAGE;
}

const __FlashStringHelper* getImageConvertErrorMessage(int status) {
  switch (status) {
    case FINGERPRINT_PACKETRECIEVEERR:
      return F("ERROR:Sensor communication issue while converting image");
    case FINGERPRINT_IMAGEFAIL:
      return F("ERROR:Could not read image from sensor");
    case FINGERPRINT_IMAGEMESS:
      return F("ERROR:Image too messy. Clean sensor and finger, then try again");
    case FINGERPRINT_FEATUREFAIL:
      return F("ERROR:Could not extract fingerprint features. Press finger flatter");
    case FINGERPRINT_INVALIDIMAGE:
      return F("ERROR:Invalid fingerprint image. Reposition finger and retry");
    default:
      return F("ERROR:Error converting image - image quality too low");
  }
}

const __FlashStringHelper* getStoreModelErrorMessage(int status) {
  switch (status) {
    case FINGERPRINT_PACKETRECIEVEERR:
      return F("ERROR:Error storing model - packet receive error");
    case FINGERPRINT_BADLOCATION:
      return F("ERROR:Error storing model - invalid ID location");
    case FINGERPRINT_FLASHERR:
      return F("ERROR:Error storing model - flash write error");
    default:
      return F("ERROR:Error storing model - unknown sensor error");
  }
}

bool refreshTemplateCount() {
  int status = finger.getTemplateCount();
  if (status != FINGERPRINT_OK) {
    fingerprintEnabled = false;
    Serial.println(F("[FP] Could not read template count"));
    logFingerprintStatus(status);
    Serial.println(F("ERROR:Fingerprint sensor count read failed"));
    return false;
  }

  Serial.print(F("[FP] Stored fingerprints: "));
  Serial.print(finger.templateCount);
  Serial.print(F("/"));
  Serial.println(MAX_FINGERPRINT_IDS);
  return true;
}

bool waitForFingerImage(const __FlashStringHelper* timeoutMessage, unsigned long timeoutMs) {
  unsigned long start = millis();
  unsigned long lastLog = 0;

  while (millis() - start < timeoutMs) {
    int status = finger.getImage();
    if (status == FINGERPRINT_OK) {
      return true;
    }

    if (status != FINGERPRINT_NOFINGER && millis() - lastLog >= 1000) {
      logFingerprintStatus(status);
      lastLog = millis();
    }

    delay(50);
  }

  Serial.println(timeoutMessage);
  Serial.println(F("ERROR:Enrollment timeout while waiting for finger"));
  return false;
}

bool waitForFingerRemoval(unsigned long timeoutMs) {
  unsigned long start = millis();
  unsigned long lastLog = 0;

  while (millis() - start < timeoutMs) {
    int status = finger.getImage();
    if (status == FINGERPRINT_NOFINGER) {
      return true;
    }

    if (millis() - lastLog >= 1000) {
      Serial.print(F("[FP] Waiting for finger removal, status="));
      Serial.println(status);
      lastLog = millis();
    }

    delay(50);
  }

  Serial.println(F("✗ Timeout waiting for finger removal"));
  Serial.println(F("ERROR:Remove finger completely, then try again"));
  return false;
}

bool isFingerprintAccessDisabled(int fingerprintId) {
  if (fingerprintId < 1 || fingerprintId > MAX_FINGERPRINT_IDS) {
    return false;
  }

  return fingerprintAccessDisabled[fingerprintId];
}

void setFingerprintAccessDisabled(int fingerprintId, bool disabled) {
  if (fingerprintId < 1 || fingerprintId > MAX_FINGERPRINT_IDS) {
    return;
  }

  fingerprintAccessDisabled[fingerprintId] = disabled;
}

void setup() {
  // Initialize Serial
  Serial.begin(9600);
  delay(500);
  
  Serial.println(F("\n=== DOOR LOCK (NO LCD) ==="));
  Serial.println(F("Initializing..."));
  
  // Initialize buzzer
  pinMode(BUZZER_PIN, OUTPUT);
  digitalWrite(BUZZER_PIN, LOW);
  
  // Initialize servo
  doorServo.attach(SERVO_PIN);
  doorServo.write(LOCK_POSITION);
  Serial.println(F("Servo: OK"));
  
  // Initialize PIN storage
  loadPINsFromEEPROM();
  Serial.println(F("EEPROM: OK"));
  
  // Initialize fingerprint sensor
  if (SKIP_FINGERPRINT_INIT_ON_BOOT) {
    fingerprintEnabled = false;
    Serial.println(F("Fingerprint init skipped (boot override)."));
  } else {
    initFingerprint();
  }
  
  // Startup beep
  tone(BUZZER_PIN, 3000, 100);
  delay(150);
  tone(BUZZER_PIN, 3500, 100);
  
  Serial.println(F("\n========== READY =========="));
  if (fingerprintEnabled) {
    Serial.println(F("Access: Keypad OR Fingerprint"));
  } else {
    Serial.println(F("Access: Keypad ONLY"));
  }
  Serial.println(F("Waiting for input..."));
  Serial.println(F("===========================\n"));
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
  
  // Check fingerprint (if enabled and not in enroll mode)
  if (fingerprintEnabled && !enrollMode) {
    int fpID = scanFingerprint();
    if (fpID > 0) {
      if (isFingerprintAccessDisabled(fpID)) {
        Serial.print(F("LOG:fingerprint:ID"));
        Serial.print(fpID);
        Serial.println(F("::denied|disabled=1"));
        Serial.print(F("Fingerprint ID "));
        Serial.print(fpID);
        Serial.println(F(" is disabled for access"));

        showAccessDenied();
        clearInput();
      } else {
        // Fingerprint matched and allowed.
        Serial.print(F("LOG:fingerprint:ID"));
        Serial.print(fpID);
        Serial.println(F("::granted"));

        showAccessGranted("FINGERPRINT");
        unlockDoor();
        clearInput();
      }
    }
  }
  
  // Check keypad input
  char key = keypad.getKey();
  
  if (key) {
    lastKeyPress = millis();
    handleKeypad(key);
  }

  // Auto-clear lock state once cooldown expires.
  if (pinLockoutUntilMs != 0 && !isPinTemporarilyLocked()) {
    pinLockoutUntilMs = 0;
    failedPinAttempts = 0;
    lastLockNoticeMs = 0;
    Serial.println(F("PIN lockout expired. Keypad access restored."));
    tone(BUZZER_PIN, 2300, 120);
    delay(150);
    noTone(BUZZER_PIN);
  }
  
  // Timeout check
  if (pinLength > 0 && (millis() - lastKeyPress > KEY_TIMEOUT)) {
    Serial.println(F("Timeout - input cleared"));
    clearInput();
  }
}

// ========== FINGERPRINT FUNCTIONS ==========
void initFingerprint() {
  Serial.println(F("Fingerprint sensor: detecting..."));

  const uint8_t maxAttempts = 3;
  fingerprintEnabled = false;

  // Keep init path simple to avoid startup stalls on some boards.
  // If sensor is absent, we quickly fall back to keypad-only mode.
  fingerprintSerial.begin(57600);
  finger.begin(57600);
  delay(150);

  for (uint8_t attempt = 1; attempt <= maxAttempts; attempt++) {
    Serial.print(F("  Detect attempt "));
    Serial.print(attempt);
    Serial.print(F("/"));
    Serial.print(maxAttempts);
    Serial.print(F("..."));

    unsigned long verifyStart = millis();
    bool sensorReady = finger.verifyPassword();
    unsigned long verifyDurationMs = millis() - verifyStart;

    if (sensorReady) {
      fingerprintEnabled = true;
      Serial.print(F("OK ("));
      Serial.print(verifyDurationMs);
      Serial.println(F(" ms)"));
      Serial.print(F("  Capacity: "));
      Serial.println(finger.capacity);
      Serial.print(F("  Security Level: "));
      Serial.println(finger.security_level);
      refreshTemplateCount();
      return;
    }

    Serial.print(F("FAILED ("));
    Serial.print(verifyDurationMs);
    Serial.println(F(" ms)"));
    delay(250);
  }

  Serial.println(F("Fingerprint sensor NOT FOUND"));
  Serial.println(F("  Keypad access only"));
}

bool ensureFingerprintSensorReady() {
  if (fingerprintEnabled) {
    return true;
  }

  Serial.println(F("[FP] Sensor offline - retrying detection"));
  initFingerprint();

  if (!fingerprintEnabled) {
    Serial.println(F("ERROR:NO_SENSOR - Check wiring (3.3V,GND,TX->D10,RX->D11)"));
    return false;
  }

  Serial.println(F("[FP] Sensor recovered"));
  return true;
}

int scanFingerprint() {
  int p = finger.getImage();
  
  if (p != FINGERPRINT_OK) {
    return 0;  // No finger or error
  }
  
  // Convert image
  p = finger.image2Tz();
  if (p != FINGERPRINT_OK) {
    return -1;
  }
  
  // Search for match
  p = finger.fingerSearch();
  if (p == FINGERPRINT_OK) {
    return finger.fingerID;  // Match found!
  }
  
  return -1;  // No match or error
}

void enrollFingerprint(int id) {
  enrollMode = true;
  Serial.println(F("\n========== ENROLLMENT =========="));
  Serial.print(F("Enrolling ID: "));
  Serial.println(id);

  if (id < 1 || id > MAX_FINGERPRINT_IDS) {
    Serial.print(F("ERROR:Invalid fingerprint ID. Use 1-"));
    Serial.println(MAX_FINGERPRINT_IDS);
    tone(BUZZER_PIN, 1000, 500);
    enrollMode = false;
    return;
  }

  if (!refreshTemplateCount()) {
    tone(BUZZER_PIN, 1000, 500);
    enrollMode = false;
    return;
  }

  // If target ID is beyond current count and policy limit is reached, block enrollment.
  if (id > finger.templateCount && finger.templateCount >= MAX_FINGERPRINT_IDS) {
    Serial.println(F("ERROR:Fingerprint storage limit reached (20 max)"));
    tone(BUZZER_PIN, 1000, 500);
    enrollMode = false;
    return;
  }
  
  Serial.println(F("✓ Sensor ready"));
  Serial.println(F("Place finger and hold for 5 seconds..."));
  
  if (!waitForFingerImage(F("✗ Timeout waiting for first finger placement"), ENROLL_SCAN_TIMEOUT)) {
    tone(BUZZER_PIN, 1000, 500);
    enrollMode = false;
    return;
  }
  
  int p;
  
  tone(BUZZER_PIN, 2000, 100);
  Serial.println(F("✓ Image captured"));

  // Keep finger on sensor for a short hold period for a simpler one-step UX.
  Serial.println(F("Hold finger steady..."));
  unsigned long holdStart = millis();
  unsigned long lastHoldLog = 0;
  unsigned long noFingerSince = 0;
  while (millis() - holdStart < ENROLL_HOLD_TIME) {
    int holdStatus = finger.getImage();
    if (holdStatus == FINGERPRINT_NOFINGER) {
      // The AS608 can briefly report NOFINGER even when a finger is still present.
      if (noFingerSince == 0) {
        noFingerSince = millis();
      } else if (millis() - noFingerSince >= ENROLL_NOFINGER_GRACE_MS) {
        Serial.println(F("✗ Finger removed too early"));
        Serial.println(F("ERROR:Keep finger on sensor for 5 seconds"));
        tone(BUZZER_PIN, 1000, 500);
        enrollMode = false;
        return;
      }
    } else {
      noFingerSince = 0;
    }

    if (millis() - lastHoldLog >= 1000) {
      Serial.print(F("[FP] Holding... "));
      Serial.print((millis() - holdStart) / 1000);
      Serial.println(F("s"));
      lastHoldLog = millis();
    }

    delay(80);
  }
  Serial.println(F("✓ Hold complete"));
  
  // Convert first image template with retries for noisy/partial captures.
  const uint8_t MAX_IMAGE_CONVERT_ATTEMPTS = 3;
  bool firstTemplateReady = false;
  for (uint8_t attempt = 1; attempt <= MAX_IMAGE_CONVERT_ATTEMPTS; attempt++) {
    p = finger.image2Tz(1);
    if (p == FINGERPRINT_OK) {
      firstTemplateReady = true;
      break;
    }

    Serial.print(F("✗ Error converting first image (attempt "));
    Serial.print(attempt);
    Serial.println(F(")"));
    logFingerprintStatus(p);

    if (!isRetryableImageConvertError(p) || attempt >= MAX_IMAGE_CONVERT_ATTEMPTS) {
      Serial.println(getImageConvertErrorMessage(p));
      tone(BUZZER_PIN, 1000, 500);
      enrollMode = false;
      return;
    }

    Serial.println(F("[FP] Reposition finger and hold steady..."));
    if (!waitForFingerImage(F("✗ Timeout while recapturing first image"), ENROLL_SCAN_TIMEOUT)) {
      tone(BUZZER_PIN, 1000, 500);
      enrollMode = false;
      return;
    }
    delay(180);
  }

  if (!firstTemplateReady) {
    Serial.println(F("ERROR:Could not prepare first fingerprint template"));
    tone(BUZZER_PIN, 1000, 500);
    enrollMode = false;
    return;
  }

  // Capture and convert second sample with retries.
  bool secondTemplateReady = false;
  for (uint8_t attempt = 1; attempt <= MAX_IMAGE_CONVERT_ATTEMPTS; attempt++) {
    if (!waitForFingerImage(F("✗ Timeout waiting for second finger sample"), ENROLL_SCAN_TIMEOUT)) {
      tone(BUZZER_PIN, 1000, 500);
      enrollMode = false;
      return;
    }

    p = finger.image2Tz(2);
    if (p == FINGERPRINT_OK) {
      tone(BUZZER_PIN, 2000, 100);
      Serial.println(F("✓ Second image captured"));
      secondTemplateReady = true;
      break;
    }

    Serial.print(F("✗ Error converting second image (attempt "));
    Serial.print(attempt);
    Serial.println(F(")"));
    logFingerprintStatus(p);

    if (!isRetryableImageConvertError(p) || attempt >= MAX_IMAGE_CONVERT_ATTEMPTS) {
      Serial.println(getImageConvertErrorMessage(p));
      tone(BUZZER_PIN, 1000, 500);
      enrollMode = false;
      return;
    }

    Serial.println(F("[FP] Keep the same finger centered and try again..."));
    delay(180);
  }

  if (!secondTemplateReady) {
    Serial.println(F("ERROR:Could not prepare second fingerprint template"));
    tone(BUZZER_PIN, 1000, 500);
    enrollMode = false;
    return;
  }
  
  // Create model
  Serial.println(F("Creating model..."));
  p = finger.createModel();
  if (p != FINGERPRINT_OK) {
    Serial.println(F("✗ Fingerprints did not match!"));
    logFingerprintStatus(p);
    Serial.println(F("ERROR:Fingerprints did not match - use same finger"));
    tone(BUZZER_PIN, 1000, 500);
    enrollMode = false;
    return;
  }
  Serial.println(F("✓ Model created"));
  
  // Store model
  Serial.print(F("Storing at ID "));
  Serial.print(id);
  Serial.println(F("..."));
  p = finger.storeModel(id);
  if (p == FINGERPRINT_OK) {
    setFingerprintAccessDisabled(id, false);
    Serial.println(F("✓✓✓ SUCCESS! Fingerprint enrolled! ✓✓✓"));
    
    // Send both success tokens for compatibility with different ESP32 firmware builds.
    Serial.println(F("OK:ENROLLED"));
    Serial.println(F("OK:REGISTERED"));
    Serial.flush(); // Make sure message is sent before delays
    
    // Success beep (5 short beeps) - AFTER sending OK message
    for (int i = 0; i < 5; i++) {
      tone(BUZZER_PIN, 2500, 100);
      delay(150);
    }
    noTone(BUZZER_PIN); // Stop tone completely
  } else {
    Serial.println(F("✗ Error storing model"));
    logFingerprintStatus(p);
    Serial.println(getStoreModelErrorMessage(p));
    tone(BUZZER_PIN, 1000, 500);
  }
  
  Serial.println(F("================================\n"));
  enrollMode = false;
}

// ========== FEEDBACK FUNCTIONS ==========
void showAccessGranted(const char* method) {
  Serial.print(F("✓✓✓ ACCESS GRANTED - "));
  Serial.println(method);
  
  // Success beep (2 short beeps)
  tone(BUZZER_PIN, 2500, 200);
  delay(250);
  tone(BUZZER_PIN, 2500, 200);
  delay(250);
  noTone(BUZZER_PIN); // Stop tone before servo movement
}

void showAccessDenied() {
  Serial.println(F("✗✗✗ ACCESS DENIED - Invalid PIN"));
  
  // Error beep (3 long beeps)
  for (int i = 0; i < 3; i++) {
    tone(BUZZER_PIN, 1000, 300);
    delay(400);
  }
  delay(800);
}

bool isPinTemporarilyLocked() {
  return pinLockoutUntilMs != 0 && (long) (pinLockoutUntilMs - millis()) > 0;
}

unsigned long getPinLockoutRemainingSeconds() {
  if (!isPinTemporarilyLocked()) {
    return 0;
  }

  unsigned long remainingMs = pinLockoutUntilMs - millis();
  return (remainingMs + 999) / 1000;
}

void showPinTemporarilyLocked() {
  unsigned long remainingSeconds = getPinLockoutRemainingSeconds();
  Serial.print(F("⚠ PIN TEMPORARILY LOCKED. Try again in "));
  Serial.print(remainingSeconds);
  Serial.println(F(" second(s)."));

  tone(BUZZER_PIN, 900, 180);
  delay(220);
  noTone(BUZZER_PIN);
}

// ========== KEYPAD HANDLING ==========
void handleKeypad(char key) {
  if (isPinTemporarilyLocked()) {
    clearInput();

    // Avoid spamming lock beeps/messages for every keypress.
    if (millis() - lastLockNoticeMs >= 1000) {
      lastLockNoticeMs = millis();
      showPinTemporarilyLocked();
    }
    return;
  }

  // Beep on keypress
  tone(BUZZER_PIN, 2000, 100);
  
  if (key == '#') {
    // Submit PIN
    if (pinLength <= 0) {
      Serial.println(F("No PIN entered. Input ignored."));
      return;
    }

    inputPIN[pinLength] = '\0';
    
    Serial.print(F("Verifying PIN: "));
    for (int i = 0; i < pinLength; i++) {
      Serial.print('*');
    }
    Serial.println();
    
    int slotIndex = verifyLocalPIN(inputPIN);
    if (slotIndex >= 0) {
      failedPinAttempts = 0;
      pinLockoutUntilMs = 0;

      PINRecord matchedRecord;
      readPinRecord(slotIndex, matchedRecord);

      Serial.print(F("LOG:"));
      Serial.print(matchedRecord.tenant_id);
      Serial.print(F(":"));
      Serial.print(matchedRecord.pad);
      Serial.print(F(":"));
      Serial.print(inputPIN);
      Serial.println(F(":granted"));
      
      showAccessGranted("KEYPAD");
      unlockDoor();
    } else {
      failedPinAttempts++;
      uint8_t attemptNumber = failedPinAttempts;
      bool isNowLocked = false;
      unsigned long lockSeconds = 0;

      Serial.print(F("FAILED ATTEMPT "));
      Serial.print(attemptNumber);
      Serial.print(F("/"));
      Serial.println(MAX_FAILED_PIN_ATTEMPTS);

      if (failedPinAttempts >= MAX_FAILED_PIN_ATTEMPTS) {
        isNowLocked = true;
        pinLockoutUntilMs = millis() + PIN_LOCKOUT_DURATION_MS;
        lockSeconds = PIN_LOCKOUT_DURATION_MS / 1000;
        lastLockNoticeMs = 0;
        Serial.println(F("KEYPAD LOCKOUT ACTIVATED (3 minutes)."));
      }

      Serial.print(F("LOG:unknown:unknown:"));
      Serial.print(inputPIN);
      Serial.print(F(":denied|attempt="));
      Serial.print(attemptNumber);
      Serial.print(F("|locked="));
      Serial.print(isNowLocked ? 1 : 0);
      Serial.print(F("|lock_seconds="));
      Serial.println(lockSeconds);
      
      if (isNowLocked) {
        failedPinAttempts = 0;
        showPinTemporarilyLocked();
      } else {
        showAccessDenied();
      }
    }
    
    clearInput();
    
  } else if (key == '*') {
    Serial.println(F("Input cleared"));
    clearInput();
    
  } else if (key >= '0' && key <= '9') {
    if (pinLength < 6) {
      inputPIN[pinLength++] = key;
      Serial.print(F("PIN: "));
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
    Serial.println(F("ARDUINO_READY"));
    return;
  }
  
  if (command == "CLEAR_EEPROM") {
    clearAllPINs();
    return;
  }
  
  // Check for ENROLL command
  if (command.startsWith("ENROLL:")) {
    if (!ensureFingerprintSensorReady()) {
      return;
    }

    int id = command.substring(7).toInt();
    if (id >= 1 && id <= MAX_FINGERPRINT_IDS) {
      enrollFingerprint(id);
    } else {
      Serial.print(F("ERROR:Invalid ENROLL ID. Use 1-"));
      Serial.println(MAX_FINGERPRINT_IDS);
    }
    return;
  }

  // Legacy compatibility: some ESP32 builds send REGISTER:<fingerprint_id>
  // instead of ENROLL:<fingerprint_id> for fingerprint registration.
  if (command.startsWith("REGISTER:")) {
    String registerParams = command.substring(9);
    if (registerParams.indexOf(':') == -1) {
      if (!ensureFingerprintSensorReady()) {
        return;
      }

      int id = registerParams.toInt();
      if (id >= 1 && id <= MAX_FINGERPRINT_IDS) {
        enrollFingerprint(id);
      } else {
        Serial.print(F("ERROR:Invalid REGISTER ID. Use 1-"));
        Serial.println(MAX_FINGERPRINT_IDS);
      }
      return;
    }
  }
  
  // Check for DELETE_FP command
  if (command.startsWith("DELETE_FP:")) {
    if (!ensureFingerprintSensorReady()) {
      return;
    }

    int id = command.substring(10).toInt();
    if (id >= 1 && id <= MAX_FINGERPRINT_IDS) {
      finger.deleteModel(id);
      setFingerprintAccessDisabled(id, false);
      Serial.print(F("Fingerprint ID "));
      Serial.print(id);
      Serial.println(F(" deleted"));
      Serial.println(F("OK:FP_DELETED"));
      refreshTemplateCount();
    } else {
      Serial.print(F("ERROR:Invalid DELETE_FP ID. Use 1-"));
      Serial.println(MAX_FINGERPRINT_IDS);
    }
    return;
  }

  if (command.startsWith("DISABLE_FP:")) {
    int id = command.substring(11).toInt();
    if (id >= 1 && id <= MAX_FINGERPRINT_IDS) {
      setFingerprintAccessDisabled(id, true);
      Serial.print(F("Fingerprint ID "));
      Serial.print(id);
      Serial.println(F(" disabled for access"));
      Serial.println(F("OK:FP_DISABLED"));
    } else {
      Serial.print(F("ERROR:Invalid DISABLE_FP ID. Use 1-"));
      Serial.println(MAX_FINGERPRINT_IDS);
    }
    return;
  }

  if (command.startsWith("ENABLE_FP:")) {
    int id = command.substring(10).toInt();
    if (id >= 1 && id <= MAX_FINGERPRINT_IDS) {
      setFingerprintAccessDisabled(id, false);
      Serial.print(F("Fingerprint ID "));
      Serial.print(id);
      Serial.println(F(" enabled for access"));
      Serial.println(F("OK:FP_ENABLED"));
    } else {
      Serial.print(F("ERROR:Invalid ENABLE_FP ID. Use 1-"));
      Serial.println(MAX_FINGERPRINT_IDS);
    }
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
  int colon1 = params.indexOf(':');
  int colon2 = params.indexOf(':', colon1 + 1);
  if (colon1 == -1 || colon2 == -1) {
    Serial.println(F("ERROR:Invalid REGISTER command format"));
    return;
  }
  
  String tenant_id = params.substring(0, colon1);
  String pad = params.substring(colon1 + 1, colon2);
  String pin = params.substring(colon2 + 1);

  char tenantKey[TENANT_ID_SIZE];
  tenant_id.toCharArray(tenantKey, sizeof(tenantKey));

  if (tenant_id.length() >= sizeof(tenantKey)) {
    Serial.print(F("[WARN] tenant_id truncated for Arduino storage: "));
    Serial.println(tenant_id);
  }

  int maxPins = getMaxPinSlots();
  int existingSlot = -1;
  int freeSlot = -1;
  PINRecord record;

  for (int i = 0; i < maxPins; i++) {
    readPinRecord(i, record);
    if (isPinRecordActive(record)) {
      if (strcmp(record.tenant_id, tenantKey) == 0) {
        existingSlot = i;
        break;
      }
    } else if (freeSlot == -1) {
      freeSlot = i;
    }
  }

  int slot = (existingSlot >= 0) ? existingSlot : freeSlot;
  if (slot == -1) {
    Serial.println(F("ERROR:Memory full - cannot add PIN"));
    return;
  }

  PINRecord newRecord;
  clearPinRecord(newRecord);
  strncpy(newRecord.tenant_id, tenantKey, sizeof(newRecord.tenant_id));
  newRecord.tenant_id[sizeof(newRecord.tenant_id) - 1] = '\0';
  pad.toCharArray(newRecord.pad, sizeof(newRecord.pad));
  pin.toCharArray(newRecord.pin, sizeof(newRecord.pin));
  newRecord.active = 1;
  writePinRecord(slot, newRecord);

  Serial.print(F("✓ PIN registered - Tenant: "));
  Serial.print(tenant_id);
  Serial.print(F(", Pad: "));
  Serial.println(pad);
  Serial.println(F("OK:REGISTERED"));
}

void handleDeleteCommand(String tenant_id) {
  char tenantKey[TENANT_ID_SIZE];
  tenant_id.toCharArray(tenantKey, sizeof(tenantKey));

  bool found = false;
  int maxPins = getMaxPinSlots();
  PINRecord record;

  for (int i = 0; i < maxPins; i++) {
    readPinRecord(i, record);
    if (isPinRecordActive(record) && strcmp(record.tenant_id, tenantKey) == 0) {
      clearPinRecord(record);
      writePinRecord(i, record);
      found = true;
    }
  }
  
  if (found) {
    Serial.print(F("✓ PIN deleted - Tenant: "));
    Serial.println(tenant_id);
    Serial.println(F("OK:DELETED"));
  } else {
    Serial.print(F("ERROR:Tenant PIN not found: "));
    Serial.println(tenant_id);
  }
}

// ========== PIN VERIFICATION ==========
int verifyLocalPIN(const char* pin) {
  int maxPins = getMaxPinSlots();
  PINRecord record;

  for (int i = 0; i < maxPins; i++) {
    readPinRecord(i, record);
    if (isPinRecordActive(record) && strcmp(record.pin, pin) == 0) {
      return i;
    }
  }
  return -1;
}

// ========== DOOR CONTROL ==========
void unlockDoor() {
  Serial.println(F("🚪 DOOR OPENING..."));
  
  // Door opening sound (ascending tones)
  tone(BUZZER_PIN, 1500, 150);
  delay(200);
  tone(BUZZER_PIN, 2000, 150);
  delay(200);
  tone(BUZZER_PIN, 2500, 200);
  delay(250);
  noTone(BUZZER_PIN); // STOP tone before servo
  
  // Move servo to unlock position
  doorServo.write(UNLOCK_POSITION);
  delay(500); // Give servo time to move
  Serial.println(F("ACCESS_GRANTED"));
  
  delay(2500);
  
  Serial.println(F("🚪 DOOR CLOSING..."));
  
  // Door closing sound (descending tone)
  tone(BUZZER_PIN, 2000, 200);
  delay(250);
  tone(BUZZER_PIN, 1500, 200);
  delay(250);
  noTone(BUZZER_PIN); // STOP tone before servo
  
  // Move servo to lock position
  doorServo.write(LOCK_POSITION);
  Serial.println(F("🔒 Door locked\n"));
  delay(750);
}

// ========== UTILITIES ==========
void clearInput() {
  pinLength = 0;
  inputPIN[0] = '\0';
}

void clearAllPINs() {
  Serial.println(F("Clearing all PINs..."));

  int maxPins = getMaxPinSlots();
  PINRecord emptyRecord;
  clearPinRecord(emptyRecord);

  for (int i = 0; i < maxPins; i++) {
    writePinRecord(i, emptyRecord);
  }

  Serial.println(F("✓ All PINs cleared"));
  Serial.println(F("OK:CLEARED"));
}

void loadPINsFromEEPROM() {
  int maxPins = getMaxPinSlots();
  int activePins = 0;
  PINRecord record;

  for (int i = 0; i < maxPins; i++) {
    readPinRecord(i, record);
    if (isPinRecordActive(record)) {
      activePins++;
    }
  }

  Serial.print(F("PIN slots active: "));
  Serial.print(activePins);
  Serial.print(F("/"));
  Serial.println(maxPins);
}
