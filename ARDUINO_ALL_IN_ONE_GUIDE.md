# ARDUINO ALL-IN-ONE DOOR LOCK - SETUP GUIDE

## SYSTEM OVERVIEW

**TANAN SA ARDUINO NA!**
- ✅ Keypad (4x4 matrix)
- ✅ LCD 1602 I2C
- ✅ Buzzer (passive/active)
- ✅ Servo motor
- ✅ Fingerprint sensor AS608 (SoftwareSerial)
- ✅ ESP32 communication (optional - for WiFi)

---

## HARDWARE WIRING

### Complete Arduino Wiring

```
┌──────────────────── ARDUINO UNO/NANO ────────────────────┐
│                                                           │
│  Pin 0 (RX)     ← ESP32 TX (GPIO17) - optional           │
│  Pin 1 (TX)     → ESP32 RX (GPIO16) - optional           │
│                                                           │
│  Pin 2-5        → Keypad COLS (C1-C4)                    │
│  Pin 6-9        → Keypad ROWS (R1-R4)                    │
│                                                           │
│  Pin 10 (RX)    ← AS608 TX (Yellow wire)                 │
│  Pin 11 (TX)    → AS608 RX (Green wire)                  │
│                                                           │
│  Pin 12         → Servo Signal (Orange wire)             │
│                                                           │
│  A0             → Buzzer (+)                             │
│  A4 (SDA)       → LCD SDA                                │
│  A5 (SCL)       → LCD SCL                                │
│                                                           │
│  3.3V           → AS608 VCC (Red wire) ⚠️ IMPORTANT!     │
│  5V             → LCD VCC, Servo VCC                     │
│  GND            → All GND (shared)                       │
└───────────────────────────────────────────────────────────┘

┌──────────── FINGERPRINT SENSOR AS608 ─────────────┐
│                                                    │
│  VCC  (RED)     → Arduino 3.3V  ⚠️                 │
│  GND  (BLACK)   → Arduino GND                      │
│  TX   (YELLOW)  → Arduino Pin 10 (RX)              │
│  RX   (GREEN)   → Arduino Pin 11 (TX)              │
│                                                    │
│  Note: Some sensors label TX as "D+" and           │
│        RX as "D-" - this is still UART!            │
└────────────────────────────────────────────────────┘
```

### Important Notes:
⚠️ **AS608 sensor MUST use 3.3V, NOT 5V!**
⚠️ If your sensor has "D+" and "D-" labels, these are just TX/RX!
⚠️ Pins 10/11 are SoftwareSerial (NOT hardware serial like pins 0/1)

---

## SOFTWARE SETUP

### Step 1: Install Library

1. Open **Arduino IDE**
2. Go to **Tools → Manage Libraries**
3. Search: `Adafruit Fingerprint`
4. Click **Install**
5. Install all dependencies

### Step 2: Test Fingerprint Sensor

Before using the full system, test the sensor first:

1. Upload **test_fingerprint_arduino.ino** to Arduino
2. Open **Serial Monitor** (9600 baud)
3. You should see:
```
=== ARDUINO FINGERPRINT TEST ===
Initializing sensor...
✓ Fingerprint sensor found!

Sensor info:
  Capacity: 200
  Security Level: 2
  Enrolled: 0

========== COMMANDS ==========
ENROLL <ID>  - Enroll fingerprint (1-127)
SCAN         - Test scanning
COUNT        - Count enrolled
DELETE <ID>  - Delete fingerprint
CLEAR        - Clear all
===============================
```

❌ **If you see "Sensor NOT found":**
- Check 3.3V power (use multimeter)
- Check GND connection
- Try swapping pins 10 and 11 (TX ↔ RX)
- Make sure sensor is AS608/R307 (UART type)

### Step 3: Enroll Test Fingerprint

In Serial Monitor, type:
```
ENROLL 1
```

Follow the prompts:
```
========== ENROLLMENT ==========
Enrolling ID: 1
Place finger on sensor...
✓ Image captured
Remove finger...
Place SAME finger again...
✓ Image captured
Creating model...
✓ Model created
Storing at ID 1...
✓✓✓ SUCCESS! Fingerprint enrolled! ✓✓✓
```

### Step 4: Test Scanning

Type in Serial Monitor:
```
SCAN
```

Place your enrolled finger:
```
Place finger on sensor...
✓ MATCH! ID: 1
```

✅ If this works, your sensor is ready!

---

## FULL SYSTEM UPLOAD

### Upload Main Code

1. Close test program
2. Upload **Arduino_All_In_One.ino** to Arduino
3. Open Serial Monitor (9600 baud)
4. You should see:
```
=== ALL-IN-ONE DOOR LOCK ===
Init fingerprint...OK
Ready
```

LCD will show:
```
┌────────────────┐
│ PIN or FINGER  │
│ Enter PIN: *** │
└────────────────┘
```

If fingerprint sensor not found:
```
┌────────────────┐
│  SYSTEM READY  │
│ Enter PIN: *** │
└────────────────┘
```

---

## USAGE

### Method 1: Keypad Entry

1. Type 6-digit PIN (e.g., 123456)
2. Press **#** to submit
3. LCD shows:
```
┌────────────────┐
│  ACCESS GRANT  │
│     KEYPAD     │
└────────────────┘
```
4. Door unlocks!

### Method 2: Fingerprint

1. Place enrolled finger on sensor
2. LCD shows:
```
┌────────────────┐
│  ACCESS GRANT  │
│  FINGERPRINT   │
└────────────────┘
```
3. Door unlocks!

---

## ENROLLMENT VIA SERIAL

### Enroll Fingerprint (Arduino Serial Monitor)

1. Make sure Arduino is powered
2. Open Serial Monitor (9600 baud)
3. Type command:
```
ENROLL:1
```

4. LCD will guide you:
```
Step 1:
┌────────────────┐
│ ENROLLMENT ID 1│
│ Place finger...│
└────────────────┘

Step 2:
┌────────────────┐
│ Image taken    │
│ Remove finger  │
└────────────────┘

Step 3:
┌────────────────┐
│ Place SAME     │
│ finger again...│
└────────────────┘

Step 4:
┌────────────────┐
│ Creating model │
│ Please wait... │
└────────────────┘

Success:
┌────────────────┐
│   SUCCESS!     │
│ ID 1 enrolled  │
└────────────────┘
```

5. Buzzer will beep 5 times (success)

### Delete Fingerprint

```
DELETE_FP:1
```

### Enroll Multiple IDs

```
ENROLL:1    → Your thumb
ENROLL:2    → Your index finger
ENROLL:3    → Family member
ENROLL:4    → Tenant 1
...
ENROLL:127  → Maximum ID
```

---

## SERIAL COMMANDS (9600 baud)

| Command | Description | Example |
|---------|-------------|---------|
| `ENROLL:<ID>` | Enroll fingerprint (1-127) | `ENROLL:1` |
| `DELETE_FP:<ID>` | Delete fingerprint ID | `DELETE_FP:1` |
| `REGISTER:<TID>:<PAD>:<PIN>` | Add keypad PIN | `REGISTER:T001:A101:123456` |
| `DELETE:<TID>` | Delete keypad PIN | `DELETE:T001` |
| `CLEAR_EEPROM` | Clear all PINs | `CLEAR_EEPROM` |

---

## DUAL ACCESS SYSTEM

Your system now has **2 independent** access methods:

### 🔑 Keypad Access
- Store up to 5 PINs in EEPROM
- 6-digit PIN codes
- Press # to submit
- Press * to clear

### 👆 Fingerprint Access
- Store up to 127 fingerprints
- Instant recognition (<1 second)
- Auto-scan (always active)
- More secure than PINs

**Both methods:**
- Show message on LCD
- Beep buzzer (different tones)
- Unlock servo motor
- Log to Serial Monitor

---

## TROUBLESHOOTING

### ❌ Fingerprint sensor not detected

**Check wiring:**
```
AS608 VCC (RED)    → Arduino 3.3V  ⚠️ NOT 5V!
AS608 GND (BLACK)  → Arduino GND
AS608 TX (YELLOW)  → Pin 10
AS608 RX (GREEN)   → Pin 11
```

**Try:**
1. Measure 3.3V with multimeter (should be 3.2-3.4V)
2. Swap pins 10 and 11 (TX ↔ RX)
3. Upload test code first (test_fingerprint_arduino.ino)
4. Check sensor type (must be UART, not USB)

### ❌ "No match found" even with enrolled finger

**Solutions:**
1. Clean your finger (no sweat/dirt)
2. Clean sensor window (soft cloth)
3. Press firmly (don't slide)
4. Try different angle
5. Re-enroll finger (use different ID)

### ❌ Enrollment fails "MISMATCH!"

**Tips:**
1. Use same finger both times
2. Same position/angle on sensor
3. Press firmly and hold still (2-3 seconds)
4. Clean finger and sensor
5. Dry your finger completely
6. Try again with different finger

### ❌ LCD shows "NO FINGERPRINT - Keypad Only"

**System will still work with keypad!**
- Fingerprint is optional
- Keypad always functional
- Fix fingerprint sensor when you can

### ❌ Memory issues / crashes

**Arduino Uno RAM is limited!**
- Maximum 5 PINs (already optimized)
- Maximum 127 fingerprints (stored in sensor, not Arduino)
- If crashes, reduce MAX_PINS to 3

---

## SYSTEM BEHAVIOR

### Startup Sequence

1. **LCD shows**: "DOOR ACCESS SYSTEM" (2 seconds)
2. **Buzzer**: 2 quick beeps (3000Hz, 3500Hz)
3. **Fingerprint**: Auto-detect sensor
4. **LCD shows**: 
   - If sensor OK: "PIN or FINGER"
   - If sensor fail: "SYSTEM READY"
5. **Ready**: LCD shows "Enter PIN: ***"

### Access Granted (Keypad)

1. LCD: "VERIFYING..." (1 second)
2. LCD: "ACCESS GRANT - KEYPAD" (2 seconds)
3. Buzzer: 2 short beeps (2500Hz)
4. LCD: "DOOR OPENING" + servo unlocks (90°)
5. Buzzer: Ascending tones (1500→2000→2500Hz)
6. Wait 2.5 seconds
7. LCD: "DOOR CLOSING" + servo locks (0°)
8. Buzzer: Descending tones (2000→1500Hz)
9. LCD: Returns to "Enter PIN: ***"

### Access Granted (Fingerprint)

1. LCD: "ACCESS GRANT - FINGERPRINT" (2 seconds)
2. Buzzer: 2 short beeps (2500Hz)
3. LCD: "DOOR OPENING" + servo unlocks
4. [Same as keypad from step 5]

### Access Denied

1. LCD: "ACCESS DENIED - INVALID PIN" (2 seconds)
2. Buzzer: 3 long error beeps (1000Hz)
3. LCD: Returns to "Enter PIN: ***"

### Fingerprint Enrollment Success

1. LCD: "SUCCESS! - ID X enrolled" (2 seconds)
2. Buzzer: 5 quick celebration beeps (2500Hz)
3. LCD: Returns to "Enter PIN: ***"

---

## TIPS & BEST PRACTICES

### Fingerprint Enrollment

1. **Enroll each finger 2-3 times** (different angles):
   - ID 1 = Thumb (center)
   - ID 2 = Thumb (tilted left)
   - ID 3 = Thumb (tilted right)

2. **Enroll multiple fingers** per person:
   - ID 1-5 = Your fingers
   - ID 6-10 = Family member
   - ID 11+ = Tenants

3. **Best fingers to use**:
   - ✅ Thumb (most reliable)
   - ✅ Index finger (convenient)
   - ❌ Pinky (too small, unreliable)

### Daily Usage

1. **Fingerprint first** (fastest - <1 second)
2. **Keypad backup** (if finger dirty/wet/injured)
3. **Keep sensor clean** (wipe weekly)
4. **Test weekly** (both methods)

### Security

1. **Don't share PINs** (each person unique)
2. **Don't share fingerprint IDs** (track who = which ID)
3. **Change PINs regularly** (every 3-6 months)
4. **Delete old fingerprints** (when tenants leave)
5. **Test backup access** (keep one admin PIN always)

### Maintenance

- **Daily**: Visual inspection
- **Weekly**: Clean sensor, test both methods
- **Monthly**: Check all connections, tighten screws
- **Yearly**: Re-enroll fingerprints (can degrade)

---

## POWER REQUIREMENTS

| Component | Current | Notes |
|-----------|---------|-------|
| Arduino Uno | 50mA | Microcontroller |
| LCD 1602 I2C | 30mA | Backlight ON |
| Fingerprint AS608 | 50-150mA | 50mA idle, 150mA scanning |
| Servo SG90 | 200mA | Peak during movement |
| Buzzer | 20mA | Active buzzing |
| **Total Peak** | **450mA** | All active simultaneously |
| **Recommended** | **5V/2A** | USB adapter or power supply |

⚠️ **Fingerprint sensor uses 3.3V from Arduino's regulator**
- Arduino's 3.3V pin can supply ~50mA
- AS608 draws 50-150mA (may exceed limit!)
- If sensor unstable, use external 3.3V regulator

---

## ADVANCED SETUP

### Use External 3.3V Regulator (Optional)

If fingerprint sensor is unstable:

```
┌─────────────┐
│  5V Power   │
│   Supply    │
└──────┬──────┘
       │
       ├──→ Arduino VIN (5V)
       │
       └──→ 3.3V Regulator (AMS1117-3.3)
                 │
                 └──→ AS608 VCC
```

### Record Fingerprint IDs

Keep a list:
```
ID 1  = Juan Dela Cruz (Owner) - Thumb
ID 2  = Juan Dela Cruz (Owner) - Index
ID 3  = Maria Santos (Family) - Thumb
ID 4  = Tenant A101 - Pedro
ID 5  = Tenant A102 - Ana
...
```

Save this in a notebook or spreadsheet!

---

## NEXT STEPS

### Current Features ✅
- ✅ Keypad PIN entry (5 slots)
- ✅ Fingerprint access (127 slots)
- ✅ LCD display feedback
- ✅ Buzzer audio feedback
- ✅ Servo door lock
- ✅ EEPROM PIN storage
- ✅ Serial commands

### Future Enhancements (Optional)
- 🔲 Web interface for enrollment (ESP32)
- 🔲 Access logs with timestamps
- 🔲 RFID card access
- 🔲 Mobile app control
- 🔲 Door open sensor
- 🔲 Battery backup

---

**SYSTEM COMPLETE! 🎉**

Karon naa kay:
- ✅ **Keypad** - 6-digit PIN
- ✅ **Fingerprint** - Touch access
- ✅ **LCD** - Visual feedback
- ✅ **Buzzer** - Audio feedback
- ✅ **Servo** - Door lock/unlock

**Both access methods work independently!** 👍
