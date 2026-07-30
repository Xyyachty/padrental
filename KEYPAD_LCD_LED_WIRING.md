# ARDUINO KEYPAD WITH LCD 1602 + RED/GREEN LED WIRING

## 🔌 COMPLETE WIRING DIAGRAM

```
┌────────────────────────────────────────────────────────────────┐
│                    ARDUINO UNO/NANO                            │
│                                                                │
│   5V ──────┬────────┬──────┬──────┬──────┐                    │
│            │        │      │      │      │                    │
│   GND ─────┼────────┼──────┼──────┼──────┼────┐               │
│            │        │      │      │      │    │               │
│   Pin 12 ──┼────────┼──────┼──────┼──────┼────┼──► Servo     │
│   Pin 11 ──┼────────┼──────┼──────┼──────┼────┼──► LCD D7    │
│   Pin 10 ──┼────────┼──────┼──────┼──────┼────┼──► LCD D6    │
│   Pin 9  ──┼────────┼──────┼──────┼──────┼────┼──► Keypad R1 │
│   Pin 8  ──┼────────┼──────┼──────┼──────┼────┼──► Keypad R2 │
│   Pin 7  ──┼────────┼──────┼──────┼──────┼────┼──► Keypad R3 │
│   Pin 6  ──┼────────┼──────┼──────┼──────┼────┼──► Keypad R4 │
│   Pin 5  ──┼────────┼──────┼──────┼──────┼────┼──► Keypad C1 │
│   Pin 4  ──┼────────┼──────┼──────┼──────┼────┼──► Keypad C2 │
│   Pin 3  ──┼────────┼──────┼──────┼──────┼────┼──► Keypad C3 │
│   Pin 2  ──┼────────┼──────┼──────┼──────┼────┼──► Keypad C4 │
│   Pin A0 ──┼────────┼──────┼──────┼──────┼────┼──► Green LED │
│   Pin A1 ──┼────────┼──────┼──────┼──────┼────┼──► Red LED   │
│   Pin A2 ──┼────────┼──────┼──────┼──────┼────┼──► LCD RS    │
│   Pin A3 ──┼────────┼──────┼──────┼──────┼────┼──► LCD E     │
│   Pin A4 ──┼────────┼──────┼──────┼──────┼────┼──► LCD D4    │
│   Pin A5 ──┼────────┼──────┼──────┼──────┼────┼──► LCD D5    │
│            │        │      │      │      │    │               │
│   RX(0) ◄──┼───ESP32│GPIO17│(TX2) │      │    │               │
│   TX(1) ►──┼───ESP32│GPIO16│(RX2) │      │    │               │
└────────────┴────────┴──────┴──────┴──────┴────┴───────────────┘
             ▼        ▼      ▼      ▼      ▼    ▼
      ┌──────────────────────────────────────────────┐
      │         COMPONENT CONNECTIONS                │
      └──────────────────────────────────────────────┘
```

---

## 📺 LCD 1602 I2C MODULE

**If using I2C LCD (RECOMMENDED - only 4 wires!):**

| LCD Pin | Arduino Pin | Wire Color |
|---------|-------------|------------|
| **GND** | GND         | Black      |
| **VCC** | 5V          | Red        |
| **SDA** | A4 (SDA)    | Blue       |
| **SCL** | A5 (SCL)    | Yellow     |

---

**If using standard LCD 16-pin (more wires):**

| LCD Pin | Function | Arduino Pin | Wire Color |
|---------|----------|-------------|------------|
| 1 - VSS | Ground   | GND         | Black      |
| 2 - VDD | +5V      | 5V          | Red        |
| 3 - V0  | Contrast | 10KΩ pot → GND | -     |
| 4 - RS  | Register | A2          | Orange     |
| 5 - RW  | R/W      | GND         | Black      |
| 6 - E   | Enable   | A3          | Yellow     |
| 7-10    | Not used | -           | -          |
| 11 - D4 | Data 4   | A4          | Green      |
| 12 - D5 | Data 5   | A5          | Blue       |
| 13 - D6 | Data 6   | 10          | Purple     |
| 14 - D7 | Data 7   | 11          | Gray       |
| 15- LED+| Backlight| 5V (220Ω)   | Red        |
| 16- LED-| Backlight| GND         | Black      |

---

## 🔴🟢 LED CONNECTIONS

### Green LED (Access Granted)
```
Arduino A0 ──[220Ω Resistor]──► LED (+) ──► GND
              ┌──────────┐
              │ 220Ω     │
              └──────────┘
```

| Component | Connection |
|-----------|------------|
| Arduino A0 | → 220Ω Resistor |
| Resistor | → Green LED Long Leg (+) |
| LED Short Leg (-) | → GND |

### Red LED (Access Denied)
```
Arduino A1 ──[220Ω Resistor]──► LED (+) ──► GND
              ┌──────────┐
              │ 220Ω     │
              └──────────┘
```

| Component | Connection |
|-----------|------------|
| Arduino A1 | → 220Ω Resistor |
| Resistor | → Red LED Long Leg (+) |
| LED Short Leg (-) | → GND |

---

## ⌨️ 4X4 KEYPAD

| Keypad Pin | Arduino Pin |
|------------|-------------|
| Row 1      | 9           |
| Row 2      | 8           |
| Row 3      | 7           |
| Row 4      | 6           |
| Col 1      | 5           |
| Col 2      | 4           |
| Col 3      | 3           |
| Col 4      | 2           |

---

## 🔧 SERVO MOTOR (SG90)

| Servo Wire | Arduino Pin |
|------------|-------------|
| 🟤 Brown (GND) | GND     |
| 🔴 Red (VCC)   | 5V      |
| 🟠 Orange (Signal) | 12  |

---

## 🔌 ESP32 CONNECTION

| Arduino | ESP32 | Function |
|---------|-------|----------|
| RX (Pin 0) | GPIO 17 (TX2) | Receive commands |
| TX (Pin 1) | GPIO 16 (RX2) | Send responses |
| GND | GND | Common ground |

---

## 📊 COMPLETE PIN MAPPING TABLE

| Arduino Pin | Component | Notes |
|-------------|-----------|-------|
| **0 (RX)** | ESP32 TX (GPIO17) | Hardware Serial |
| **1 (TX)** | ESP32 RX (GPIO16) | Hardware Serial |
| **2** | Keypad Col 4 | - |
| **3** | Keypad Col 3 | - |
| **4** | Keypad Col 2 | - |
| **5** | Keypad Col 1 | - |
| **6** | Keypad Row 4 | - |
| **7** | Keypad Row 3 | - |
| **8** | Keypad Row 2 | - |
| **9** | Keypad Row 1 | - |
| **10** | LCD D6 | (if standard LCD) |
| **11** | LCD D7 | (if standard LCD) |
| **12** | Servo Signal | SG90 Motor |
| **A0** | Green LED | Via 220Ω resistor |
| **A1** | Red LED | Via 220Ω resistor |
| **A2** | LCD RS | (if standard LCD) |
| **A3** | LCD E | (if standard LCD) |
| **A4** | LCD D4 / SDA | Standard or I2C |
| **A5** | LCD D5 / SCL | Standard or I2C |
| **5V** | Power rails | LCD, Servo, LEDs |
| **GND** | Ground rails | All components |

---

## 🛒 SHOPPING LIST

| Item | Quantity | Notes |
|------|----------|-------|
| Arduino Uno/Nano | 1 | Main controller |
| ESP32 Dev Board | 1 | WiFi bridge |
| LCD 1602 I2C | 1 | **Recommended** (easier) |
| 4x4 Matrix Keypad | 1 | Membrane type |
| SG90 Servo Motor | 1 | 180° rotation |
| Green LED (5mm) | 1 | Access granted indicator |
| Red LED (5mm) | 1 | Access denied indicator |
| 220Ω Resistors | 2 | For LEDs |
| Jumper Wires | 20-30 | Male-to-male/female |
| Breadboard | 1 | Optional for testing |
| 5V Power Supply | 1 | 2A recommended |

---

## ⚡ POWER CONSIDERATIONS

- **Arduino Total Power:** ~300mA
  - LCD: ~30-50mA
  - Servo (idle): ~10mA
  - Servo (moving): ~200mA
  - LEDs: ~20mA each
  - Keypad: ~5mA

- **Recommendation:** 
  - USB power OK for testing
  - Use external 5V/2A supply for final installation
  - Connect external power to Arduino Vin pin + GND

---

## 🎨 BREADBOARD LAYOUT (Top View)

```
         Power Rails
         ┌────────────────────────────────┐
    +5V  │ ████████████████████████████ │
         │                              │
    GND  │ ████████████████████████████ │
         └────────────────────────────────┘

         Component Area
         ┌────────────────────────────────┐
         │                              │
         │  [Arduino Uno]               │
         │                              │
         │  [Servo]  [LEDs]             │
         │                              │
         │  [LCD I2C]                   │
         │                              │
         │  [Keypad]                    │
         │                              │
         └────────────────────────────────┘
```

---

## ✅ WIRING CHECKLIST

### Step 1: Power Connections
- [ ] Connect Arduino 5V to power rail (+)
- [ ] Connect Arduino GND to power rail (-)
- [ ] Verify voltage with multimeter (4.8-5.2V)

### Step 2: LCD Connection (I2C)
- [ ] LCD GND → Arduino GND
- [ ] LCD VCC → Arduino 5V
- [ ] LCD SDA → Arduino A4
- [ ] LCD SCL → Arduino A5

### Step 3: LED Connections
- [ ] Green LED: A0 → 220Ω → LED+ → GND
- [ ] Red LED: A1 → 220Ω → LED+ → GND
- [ ] Check polarity (long leg = +)

### Step 4: Keypad Matrix
- [ ] Connect 8 wires (4 rows + 4 cols) to pins 2-9
- [ ] Use ribbon cable or individual wires

### Step 5: Servo Motor
- [ ] Brown → GND
- [ ] Red → 5V
- [ ] Orange → Pin 12

### Step 6: ESP32 Communication
- [ ] Arduino RX(0) ← ESP32 TX(GPIO17)
- [ ] Arduino TX(1) → ESP32 RX(GPIO16)
- [ ] Arduino GND ↔ ESP32 GND

---

## 🧪 TESTING PROCEDURE

1. **Power Test:** Upload blink sketch, verify Arduino powers on
2. **LCD Test:** Upload LCD I2C scanner, find address (usually 0x27 or 0x3F)
3. **LED Test:** Blink each LED individually
4. **Keypad Test:** Print each key press to Serial Monitor
5. **Servo Test:** Sweep 0° to 90° and back
6. **Integration Test:** Upload full code with all components

---

## 📝 NOTES

- **I2C LCD Address:** Usually 0x27 or 0x3F (use I2C scanner to find)
- **LED Current:** 220Ω resistor limits current to ~15-20mA
- **Servo Power:** May cause voltage drops; use external supply if unstable
- **Wire Colors:** Use consistent colors (Red=5V, Black=GND, others=signals)

---

## 🔍 TROUBLESHOOTING

| Problem | Solution |
|---------|----------|
| LCD shows boxes | Adjust contrast pot / check I2C address |
| LEDs too dim | Use lower resistor (150Ω) |
| LEDs too bright | Use higher resistor (330Ω) |
| Servo jitters | Add capacitor (100µF) across 5V/GND |
| Keypad not responding | Check 8 connections to pins 2-9 |

---

Need help with the code? Ready to proceed! 🚀
