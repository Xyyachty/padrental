# 🔌 COMPLETE SYSTEM WIRING DIAGRAM

## System Overview
- **Arduino Uno**: Handles keypad, fingerprint sensor, servo, buzzer
- **ESP32**: WiFi communication, LCD display, web server
- **I2C LCD 16x2**: Shows access status in real-time

---

## 📍 PART 1: I2C LCD → ESP32

```
┌─────────────────────┐
│   I2C LCD 16x2      │  (with I2C adapter on back)
│  ┌──────────────┐   │
│  │ Blue PCB     │   │
│  └──────────────┘   │
│  GND VCC SDA SCL    │
└────┬───┬───┬───┬────┘
     │   │   │   │
   BLACK RED BLUE YELLOW
     │   │   │   │
     ▼   ▼   ▼   ▼
   ┌─────────────────┐
   │     ESP32       │
   │ GND 5V 21  22   │
   └─────────────────┘
```

**Connections:**
| LCD Pin | ESP32 Pin | Wire Color (suggestion) |
|---------|-----------|-------------------------|
| GND     | GND       | Black                   |
| VCC     | 5V        | Red                     |
| SDA     | GPIO 21   | Blue/Green              |
| SCL     | GPIO 22   | Yellow/White            |

---

## 📍 PART 2: Arduino ↔ ESP32 Communication

```
┌──────────────────┐          ┌──────────────────┐
│   Arduino Uno    │          │      ESP32       │
│                  │          │                  │
│  TX (Pin 1) ─────┼──────────┼─→ GPIO 16 (RX2)  │
│  RX (Pin 0) ─────┼──────────┼─→ GPIO 17 (TX2)  │
│  GND ────────────┼──────────┼─→ GND            │
└──────────────────┘          └──────────────────┘
```

**Connections:**
| Arduino Pin | ESP32 Pin | Function                        |
|-------------|-----------|----------------------------------|
| TX (Pin 1)  | GPIO 16   | Arduino sends data to ESP32      |
| RX (Pin 0)  | GPIO 17   | Arduino receives from ESP32      |
| GND         | GND       | Common ground (IMPORTANT!)       |

⚠️ **IMPORTANT**: 
- **DO NOT connect 5V to 5V** between boards
- Each board gets power separately (USB or external)
- Only share GND wire

---

## 📍 PART 3: Keypad → Arduino

```
┌─────────────────┐
│  4x4 Keypad     │
│  1 2 3 A        │
│  4 5 6 B        │
│  7 8 9 C        │
│  * 0 # D        │
└─┬─┬─┬─┬─┬─┬─┬───┘
  │ │ │ │ │ │ │
  Rows + Columns (8 wires)
  │ │ │ │ │ │ │
  ▼ ▼ ▼ ▼ ▼ ▼ ▼
  9 8 7 6 5 4 3 2
┌─────────────────┐
│   Arduino Uno   │
└─────────────────┘
```

**Connections:**
| Keypad Pin | Arduino Pin | Function    |
|------------|-------------|-------------|
| Row 1      | Pin 9       | Keypad Row  |
| Row 2      | Pin 8       | Keypad Row  |
| Row 3      | Pin 7       | Keypad Row  |
| Row 4      | Pin 6       | Keypad Row  |
| Col 1      | Pin 5       | Keypad Col  |
| Col 2      | Pin 4       | Keypad Col  |
| Col 3      | Pin 3       | Keypad Col  |
| Col 4      | Pin 2       | Keypad Col  |

---

## 📍 PART 4: AS608 Fingerprint Sensor → Arduino

```
┌──────────────────┐
│ AS608 Sensor     │
│ [Fingerprint]    │
└──┬──┬──┬──┬──────┘
   │  │  │  │
 RED BLK YEL GRN
 VCC GND TX  RX
   │  │  │  │
   ▼  ▼  ▼  ▼
  3.3 GND 10 11
┌──────────────────┐
│   Arduino Uno    │
└──────────────────┘
```

**Connections:**
| Sensor Pin | Color  | Arduino Pin | Function          |
|------------|--------|-------------|-------------------|
| VCC        | RED    | 3.3V        | Power (3.3V!)     |
| GND        | BLACK  | GND         | Ground            |
| TX (D+)    | YELLOW | Pin 10      | Arduino RX        |
| RX (D-)    | GREEN  | Pin 11      | Arduino TX        |

⚠️ **CRITICAL**: Use **3.3V**, NOT 5V! Sensor will damage at 5V.

---

## 📍 PART 5: Servo Motor → Arduino

```
┌──────────────┐
│ SG90 Servo   │
└──┬──┬──┬─────┘
   │  │  │
 ORG RED BRN
 SIG VCC GND
   │  │  │
   ▼  ▼  ▼
  12  5V GND
┌──────────────┐
│ Arduino Uno  │
└──────────────┘
```

**Connections:**
| Servo Wire       | Color         | Arduino Pin |
|------------------|---------------|-------------|
| Signal           | Orange/Yellow | Pin 12      |
| Power            | Red           | 5V          |
| Ground           | Brown/Black   | GND         |

---

## 📍 PART 6: Buzzer → Arduino

```
┌─────────┐
│ Buzzer  │
│  + -    │
└──┬──┬───┘
   │  │
   ▼  ▼
   A0 GND
┌──────────┐
│ Arduino  │
└──────────┘
```

**Connections:**
| Buzzer Pin | Arduino Pin |
|------------|-------------|
| Positive   | Pin A0      |
| Negative   | GND         |

---

## 🔋 POWER CONNECTIONS

### Arduino Uno Power Options:
1. **USB Cable** → PC/USB charger (easiest)
2. **DC Barrel Jack** → 7-12V power adapter
3. **VIN Pin** → 7-12V external supply

### ESP32 Power Options:
1. **USB Cable** → PC/USB charger (easiest)
2. **VIN/5V Pin** → 5V regulated supply

### Power Distribution:
```
Arduino Power (USB/DC):
  ├─→ Arduino board (5V logic)
  ├─→ Fingerprint sensor (3.3V pin)
  ├─→ Servo (5V pin)
  └─→ Buzzer (A0 pin)

ESP32 Power (USB):
  ├─→ ESP32 board (3.3V logic, 5V input)
  └─→ LCD (5V pin)

⚠️ Each board powered separately!
✅ Only GND wire shared between boards
```

---

## 📊 COMPLETE SYSTEM DIAGRAM

```
                    ┌─────────────────┐
                    │   I2C LCD 16x2  │
                    │  (Access Status)│
                    └────────┬────────┘
                             │ I2C (SDA/SCL)
                             │
        ┌────────────────────┴────────────────────┐
        │           ESP32 Dev Board               │
        │  • WiFi Connection                      │
        │  • Web Server (PIN registration)        │
        │  • LCD Display Controller               │
        │  • Access Log Sender                    │
        └────────────────┬────────────────────────┘
                         │ Serial (TX/RX)
                         │
        ┌────────────────┴────────────────────────┐
        │          Arduino Uno                    │
        │  • Keypad PIN Input                     │
        │  • Fingerprint Scanning                 │
        │  • Servo Door Lock Control              │
        │  • Buzzer Feedback                      │
        │  • Local PIN Storage (EEPROM)           │
        └─┬───────┬──────────┬──────────┬─────────┘
          │       │          │          │
    ┌─────┴──┐ ┌──┴─────┐ ┌─┴────┐ ┌───┴────┐
    │ 4x4    │ │ AS608  │ │ SG90 │ │ Buzzer │
    │ Keypad │ │ Finger │ │ Servo│ │        │
    └────────┘ └────────┘ └──────┘ └────────┘
```

---

## 📝 PIN SUMMARY TABLE

### Arduino Connections
| Device           | Arduino Pin(s)              | Notes                  |
|------------------|-----------------------------|------------------------|
| Keypad Rows      | 9, 8, 7, 6                  | Digital pins           |
| Keypad Cols      | 5, 4, 3, 2                  | Digital pins           |
| Fingerprint RX   | 10                          | SoftwareSerial RX      |
| Fingerprint TX   | 11                          | SoftwareSerial TX      |
| Servo            | 12                          | PWM signal             |
| Buzzer           | A0                          | Analog pin as digital  |
| ESP32 TX         | 0 (RX)                      | Hardware Serial RX     |
| ESP32 RX         | 1 (TX)                      | Hardware Serial TX     |

### ESP32 Connections
| Device           | ESP32 Pin(s)                | Notes                  |
|------------------|-----------------------------|------------------------|
| LCD SDA          | GPIO 21                     | I2C Data               |
| LCD SCL          | GPIO 22                     | I2C Clock              |
| Arduino TX       | GPIO 16 (RX2)               | Hardware Serial2 RX    |
| Arduino RX       | GPIO 17 (TX2)               | Hardware Serial2 TX    |

### Power Connections
| Device           | Power Source  | Voltage     |
|------------------|---------------|-------------|
| Arduino Board    | USB/DC Jack   | 5V/7-12V    |
| ESP32 Board      | USB/VIN       | 5V          |
| Fingerprint      | Arduino 3.3V  | 3.3V ⚠️     |
| Servo            | Arduino 5V    | 5V          |
| Buzzer           | Arduino 5V    | 5V          |
| LCD              | ESP32 5V      | 5V          |

---

## ✅ PRE-FLIGHT CHECKLIST

Before powering on:
- [ ] LCD connected to ESP32 (4 wires: GND, VCC, SDA, SCL)
- [ ] Arduino TX → ESP32 GPIO 16
- [ ] Arduino RX → ESP32 GPIO 17
- [ ] Arduino GND → ESP32 GND (common ground!)
- [ ] Keypad 8 wires to Arduino pins 2-9
- [ ] Fingerprint to Arduino (VCC=3.3V, check twice!)
- [ ] Servo to Arduino Pin 12
- [ ] Buzzer to Arduino A0
- [ ] Both boards powered separately (USB or DC)
- [ ] No 5V-to-5V connection between Arduino and ESP32

⚠️ **DOUBLE CHECK FINGERPRINT POWER = 3.3V!**

---

## 🧪 TESTING SEQUENCE

### Test 1: LCD Test
1. Upload **ESP32_I2C_Scanner.ino** to ESP32
2. Check Serial Monitor for LCD address
3. Update address in ESP32_DoorAccess.ino if needed
4. Upload ESP32_DoorAccess.ino
5. LCD should show "DOOR LOCK" then "SYSTEM READY"

### Test 2: WiFi Test
1. ESP32 Serial Monitor should show IP address
2. Open browser: `http://[ESP32_IP]/`
3. Should see "ESP32 Door Access System" page

### Test 3: Arduino Test
1. Upload Arduino_DoorLock_FIXED.ino to Arduino
2. Arduino Serial Monitor should show "Servo: OK", "EEPROM: OK"
3. If fingerprint connected, should show "Fingerprint sensor...OK"

### Test 4: Communication Test
1. Both devices powered on
2. ESP32 Serial Monitor should show "[Arduino Response] Servo: OK"
3. Confirms serial communication working

### Test 5: PIN Access Test
1. Enter 6-digit PIN on keypad + press #
2. Arduino processes PIN
3. ESP32 receives LOG message
4. LCD shows "ACCESS GRANTED - KEYPAD" or "ACCESS DENIED"
5. Servo unlocks if valid PIN

### Test 6: Fingerprint Test
1. Enroll fingerprint: Type `ENROLL:1` in Arduino Serial Monitor
2. Follow prompts to scan finger twice
3. Place enrolled finger on sensor
4. Arduino recognizes fingerprint
5. ESP32 receives success message
6. LCD shows "ACCESS GRANTED - FINGERPRINT"
7. Servo unlocks

### Test 7: Web Registration Test
1. Open Postman or browser
2. POST to `http://[ESP32_IP]/register-pin`
3. JSON body: `{"tenant_id":"T001","pad":"A101","pin":"123456"}`
4. LCD should show "PIN REGISTERED T:T001 P:A101"
5. Arduino stores PIN in EEPROM

---

## 🐛 COMMON ISSUES

### LCD shows nothing
- Check VCC = 5V (not 3.3V)
- Adjust contrast pot on I2C adapter (blue screw)
- Run I2C scanner to verify address

### LCD shows squares
- Wrong I2C address in code
- Bad SDA/SCL connection

### Servo doesn't move
- Buzzer tone() interferes - make sure noTone() is called
- Check power (5V + GND)
- Try external 5V power for servo

### Fingerprint not detected
- Check power = 3.3V (NOT 5V!)
- Swap TX/RX wires
- Check baud rate = 57600

### No communication Arduino ↔ ESP32
- Check common GND connected
- TX → RX crossed correctly
- Baud rate = 9600 on both

### ESP32 won't upload
- Hold BOOT button while uploading
- Install CH340/CP2102 drivers
- Try different USB cable

---

## 🎯 SUCCESS CRITERIA

System working correctly when:
✅ LCD shows "SYSTEM READY" on idle
✅ Valid PIN → Servo unlocks + LCD shows "ACCESS GRANTED"
✅ Invalid PIN → Buzzer beeps + LCD shows "ACCESS DENIED"
✅ Fingerprint scan → Servo unlocks + LCD shows "ACCESS GRANTED"
✅ Web API registers PIN → LCD confirms "PIN REGISTERED"
✅ Access logs sent to website via WiFi
✅ No interference between components

---

**System ready for deployment! 🚀**
