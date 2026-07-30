# FINGERPRINT DOOR LOCK - USAGE GUIDE

## HARDWARE SETUP

### Fingerprint Sensor Wiring (AS608/R307)
```
Sensor Pin  →  ESP32 Pin     Wire Color
─────────────────────────────────────────
VCC (3.3V)  →  3.3V          RED
GND         →  GND           BLACK
TX          →  GPIO25 (RX)   YELLOW
RX          →  GPIO26 (TX)   GREEN
```

### Complete System
```
┌─────────────┐                    ┌──────────────┐
│  ESP32      │                    │  Arduino     │
│             │                    │              │
│  GPIO25(RX) │←─ YELLOW ← TX  ┐   │  Keypad      │
│  GPIO26(TX) │→─ GREEN → RX   │   │  LCD 1602    │
│  3.3V       │→─ RED          ├───│  Buzzer      │
│  GND        │→─ BLACK        │   │  Servo       │
│             │                    │              │
│  GPIO17(TX) │──────────────→ RX  │              │
│  GPIO16(RX) │←──────────────  TX │              │
│  GND        │───────────────  GND│              │
└─────────────┘                    └──────────────┘
     ↓                                      ↓
  Fingerprint                          Door Lock
   Sensor                              Hardware
```

---

## SOFTWARE INSTALLATION

### 1. Install Adafruit Fingerprint Library

**Arduino IDE:**
1. Open Arduino IDE
2. Go to: **Tools → Manage Libraries**
3. Search: `Adafruit Fingerprint`
4. Click **Install** on "Adafruit Fingerprint Sensor Library"
5. Click **Install All** for dependencies

---

## UPLOAD CODE

### Step 1: Upload to Arduino
1. Open `Arduino_DoorLock_LCD_LED.ino`
2. Select: **Tools → Board → Arduino Uno** (or your Arduino board)
3. Select correct **Port**
4. Click **Upload**
5. Wait for "Done uploading"

### Step 2: Upload to ESP32
1. Open `ESP32_Fingerprint_DoorLock.ino`
2. Select: **Tools → Board → ESP32 Dev Module**
3. Select correct **Port**
4. Click **Upload**
5. Wait for "Done uploading"

---

## TESTING

### 1. Check Sensor Connection

1. Open **Serial Monitor** (ESP32)
2. Set baud rate: **115200**
3. You should see:
```
=== ESP32 FINGERPRINT DOOR LOCK ===
Arduino Serial: OK (9600 baud, GPIO16/17)
Initializing fingerprint sensor...
✓ Fingerprint sensor found!
Sensor type: 0x88
Capacity: 200
Enrolled fingerprints: 0
========== READY ==========
Scanning for fingerprints...
```

❌ **If you see "Fingerprint sensor not found":**
- Check wiring (RED=3.3V, BLACK=GND, YELLOW=GPIO25, GREEN=GPIO26)
- Make sure sensor is AS608/R307 (UART type, NOT USB type)
- Try swapping YELLOW and GREEN wires (TX↔RX)

---

## ENROLLMENT (REGISTER FINGERPRINT)

### Enroll Your First Fingerprint

1. Open **Serial Monitor** (ESP32, 115200 baud)
2. Type command: `ENROLL 1` (press Enter)
3. Follow the prompts:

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
Storing model at ID 1...
✓✓✓ SUCCESS! Fingerprint enrolled ✓✓✓
================================
```

4. LED will blink 5 times on success

### Enroll More Fingerprints

```
ENROLL 2    → Enroll second fingerprint to ID 2
ENROLL 3    → Enroll third fingerprint to ID 3
...
ENROLL 127  → Maximum ID is 127
```

**Tips:**
- Use different IDs for different people
- ID 1 = Owner
- ID 2-10 = Family
- ID 11+ = Tenants
- Remember which ID belongs to who!

---

## TESTING DOOR UNLOCK

### Test Fingerprint

1. Make sure Serial Monitor shows: `Scanning for fingerprints...`
2. Place your enrolled finger on sensor
3. You should see:
```
✓ MATCH! ID: 1
→ Sent UNLOCK to Arduino
```

4. Arduino LCD should show:
```
 FINGERPRINT OK
   VERIFIED!
```

5. Buzzer will beep (ascending tones)
6. Servo will unlock (90°)
7. LCD shows: "DOOR OPENING"
8. After 2.5 seconds, door locks again

---

## SERIAL COMMANDS

Type these in Serial Monitor (115200 baud):

| Command | Description | Example |
|---------|-------------|---------|
| `ENROLL <ID>` | Enroll fingerprint to ID (1-127) | `ENROLL 1` |
| `DELETE <ID>` | Delete specific fingerprint | `DELETE 1` |
| `CLEAR` | Delete ALL fingerprints | `CLEAR` |
| `COUNT` | Show enrolled fingerprint count | `COUNT` |

---

## HOW IT WORKS

### System Flow

```
1. ESP32 continuously scans fingerprint sensor
2. When finger placed → ESP32 checks if enrolled
3. If MATCH → ESP32 sends "UNLOCK" to Arduino
4. Arduino shows "FINGERPRINT OK" on LCD
5. Arduino beeps buzzer (ascending tones)
6. Arduino unlocks servo (90°)
7. After 2.5 seconds → Arduino locks servo (0°)
8. LCD returns to "Enter PIN" screen
```

### Dual Access System

Your system now has **2 ways** to unlock:
1. **Keypad** (Arduino) - Enter 6-digit PIN + press #
2. **Fingerprint** (ESP32) - Place enrolled finger

Both work independently!

---

## TROUBLESHOOTING

### ❌ "Fingerprint sensor not found"
- **Check wiring** (use multimeter to verify 3.3V)
- **Swap TX/RX** wires (YELLOW ↔ GREEN)
- **Check sensor type** (must be UART, not USB)
- **Try different GPIO pins** (edit code: 25/26 → 16/17, but move Arduino serial to 25/26)

### ❌ "No match found" (even with enrolled finger)
- **Clean your finger** (no sweat, dirt, oil)
- **Clean sensor** (use soft cloth)
- **Press firmly** but don't slide
- **Re-enroll** finger (try different angle)
- **Increase security level** (edit sensor settings)

### ❌ Door not unlocking
- **Check Arduino serial connection** (GPIO16=RX, GPIO17=TX)
- **Open Arduino Serial Monitor** (9600 baud) - you should see "UNLOCK" when fingerprint matched
- **Test servo manually** (upload simple servo test code)

### ❌ Enrollment fails "Fingerprints did not match"
- **Use same finger** both times
- **Same position/angle** on sensor
- **Press firmly** and hold still
- **Clean finger and sensor**
- Try again

---

## TIPS & BEST PRACTICES

### Enrollment Tips
1. **Enroll each finger 2-3 times** (different angles) using different IDs
   - ID 1 = Thumb (center)
   - ID 2 = Thumb (left angle)
   - ID 3 = Thumb (right angle)

2. **Enroll multiple fingers** per person
   - ID 1-3 = Your thumbs/index
   - ID 4-6 = Family member

3. **Clean hands** before enrollment

### Usage Tips
1. **Press firmly** on sensor (not too hard)
2. **Center your finger** on sensor window
3. **Hold still** for 1-2 seconds
4. **Keep sensor clean** (wipe weekly)

### Security Tips
1. **Keypad backup** - Always keep keypad working (in case sensor fails)
2. **Record IDs** - Write down which ID = which person
3. **Regular cleaning** - Clean sensor weekly
4. **Test regularly** - Test both keypad and fingerprint weekly

---

## POWER CONSUMPTION

| Component | Current | Notes |
|-----------|---------|-------|
| ESP32 | 80mA | Active scanning |
| Fingerprint Sensor | 50mA | Idle |
| Fingerprint Sensor | 150mA | Scanning/Enrolling |
| Arduino + LCD + Servo | 250mA | Peak |
| **Total** | **480mA** | Use 5V/2A adapter |

---

## NEXT STEPS

### Optional Enhancements
1. **Add button** for enrollment mode (no need Serial Monitor)
2. **Add OLED** to ESP32 to show fingerprint status
3. **Store names** in ESP32 EEPROM (ID → Name mapping)
4. **Web interface** for enrollment (add fingerprint via website)
5. **Access logs** with fingerprint ID + timestamp

### Maintenance Schedule
- **Daily**: Test system
- **Weekly**: Clean sensor, test backup keypad
- **Monthly**: Check all wiring connections
- **Yearly**: Re-enroll fingerprints (fingerprints can degrade over time)

---

## SUPPORT

### Check Sensor Status
```
COUNT           → Show enrolled count
ENROLL 99       → Test enrollment (use test ID)
DELETE 99       → Delete test fingerprint
```

### Reset Everything
```
CLEAR           → Delete all fingerprints (ESP32)
```

Arduino Serial Monitor (9600 baud):
```
CLEAR_EEPROM    → Clear all PINs (Arduino)
```

---

**System Ready! 🎉**

Karon pwede naka mo-gamit ug:
1. **Fingerprint** - butangi lang daliri
2. **Keypad** - type 6-digit PIN + press #

Both mo-abri ang door! 🚪✨
