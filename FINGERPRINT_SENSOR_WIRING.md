# AS608 / ZA620_MS FINGERPRINT SENSOR WIRING

## 🔌 FINGERPRINT SENSOR TO ESP32 WIRING

```
┌──────────────────────────────────────────────────┐
│        ESP32 Development Board                   │
│                                                  │
│   3.3V ────────┐                                 │
│   GND ─────────┼────┐                            │
│   GPIO 25 (RX)─┼────┼───┐                        │
│   GPIO 26 (TX)─┼────┼───┼───┐                    │
│                │    │   │   │                    │
└────────────────┼────┼───┼───┼────────────────────┘
                 │    │   │   │
                 │    │   │   │
        ┌────────┴────┴───┴───┴─────┐
        │  AS608/ZA620_MS Sensor    │
        │  (6-pin JST Connector)    │
        │                           │
        │  RED    → ESP32 3.3V      │
        │  BLACK  → ESP32 GND       │
        │  YELLOW → ESP32 GPIO 25   │
        │  GREEN  → ESP32 GPIO 26   │
        │  WHITE  → Not used        │
        │  BLUE   → Not used        │
        └───────────────────────────┘
```

---

## 📋 PINOUT TABLE

| Sensor Wire | ESP32 Pin | Function | Notes |
|-------------|-----------|----------|-------|
| **RED** | 3.3V | Power | DO NOT use 5V! |
| **BLACK** | GND | Ground | Common ground |
| **YELLOW** | GPIO 25 | TX (Sensor) | Sensor transmits data |
| **GREEN** | GPIO 26 | RX (Sensor) | Sensor receives data |
| WHITE | - | Not connected | Optional/unused |
| BLUE | - | Not connected | Optional/unused |

---

## ⚠️ IMPORTANT NOTES:

### **1. Power Supply:**
- ✅ **3.3V ONLY** (from ESP32 3.3V pin)
- ❌ **DO NOT use 5V** - this will damage the sensor!
- Power consumption: ~50-120mA during operation

### **2. Serial Connection:**
- Sensor TX (YELLOW) → ESP32 GPIO 25 (RX)
- Sensor RX (GREEN) → ESP32 GPIO 26 (TX)
- Baud rate: **57600** (standard for AS608/ZA620)

### **3. Wiring Colors:**
Common color schemes:
- **RED** = VCC (+3.3V)
- **BLACK** = GND
- **YELLOW** = TX (Sensor transmit)
- **GREEN** = RX (Sensor receive)
- **WHITE/BLUE** = Usually not used

---

## 🔍 SENSOR IDENTIFICATION

### **AS608 (Recommended):**
```
- Standard UART fingerprint sensor
- 6-pin JST connector (2.0mm pitch)
- Working voltage: 3.3V - 5V (prefer 3.3V)
- Communication: Serial UART
- Baud: 57600
- Capacitive fingerprint reader
```

### **ZA620_MS (Alternative):**
```
- 6-pin JST connector
- Working voltage: 3.3V
- Similar to AS608 but may have different protocol
- UART communication
- May not work with standard libraries
```

---

## 📝 PHYSICAL CONNECTION STEPS:

### **Step 1: Identify Wires**
Look at the JST connector coming from sensor:
- Count 6 wires
- Identify RED (power) and BLACK (ground) first
- Remaining 4: Usually YELLOW, GREEN, WHITE, BLUE

### **Step 2: Connect Power First**
```
RED wire    → ESP32 3.3V pin
BLACK wire  → ESP32 GND pin
```
⚠️ **Test:** Power on ESP32 - sensor LED should light up!

### **Step 3: Connect Serial**
```
YELLOW wire → ESP32 GPIO 25
GREEN wire  → ESP32 GPIO 26
```

### **Step 4: Upload Test Code**
Use **test_za620_simple.ino** to verify connection

---

## 🧪 TESTING:

### **Quick Test:**
1. Power on ESP32
2. Sensor LED/light should turn ON (red or blue)
3. Upload test code
4. Open Serial Monitor (115200 baud)
5. Should see: "✓ Sensor detected and responding!"

### **If Sensor Not Detected:**
- ✅ Check 3.3V connection (measure with multimeter)
- ✅ Check GND connection
- ✅ Swap YELLOW and GREEN (TX/RX reversed?)
- ✅ Try different GPIO pins (16/17 instead of 25/26)

---

## 🔧 ALTERNATIVE GPIO PINS:

If GPIO 25/26 not working, try:
```cpp
// In code, change to:
HardwareSerial fingerSerial(2);
fingerSerial.begin(57600, SERIAL_8N1, 16, 17);  // RX=16, TX=17
```

Then rewire:
- YELLOW → GPIO 16
- GREEN → GPIO 17

---

## 💡 TROUBLESHOOTING:

| Problem | Solution |
|---------|----------|
| No LED on sensor | Check 3.3V and GND wiring |
| "Sensor not responding" | Swap TX/RX wires |
| Garbled data | Check baud rate (57600) |
| Intermittent connection | Check JST connector not loose |
| Can't enroll | Use test_za620_simple.ino (no library) |

---

## 📦 COMPLETE SYSTEM WIRING:

```
ESP32 System with Fingerprint + Arduino
═════════════════════════════════════════

ESP32:
  3.3V     → Fingerprint RED
  GND      → Fingerprint BLACK (shared with Arduino)
  GPIO 25  → Fingerprint YELLOW (TX)
  GPIO 26  → Fingerprint GREEN (RX)
  GPIO 16  → Arduino TX (Pin 1)
  GPIO 17  → Arduino RX (Pin 0)
  
Arduino:
  Pin 0 (RX)  → ESP32 GPIO 17
  Pin 1 (TX)  → ESP32 GPIO 16
  Pin 2-9     → Keypad
  Pin 12      → Servo
  A4 (SDA)    → LCD SDA
  A5 (SCL)    → LCD SCL
  A0          → Buzzer (+)
  GND         → Shared ground with ESP32
```

---

## 🚀 NEXT STEPS:

1. ✅ Wire sensor following diagram above
2. ✅ Upload **test_za620_simple.ino** to ESP32
3. ✅ Test sensor detection
4. ✅ Enroll test fingerprint (ID 1-10)
5. ✅ Test access control

---

Need help? Check test_za620_simple.ino for enrollment code! 👍
