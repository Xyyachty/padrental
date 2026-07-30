# ESP32 + LCD Setup Guide

## 📦 What You Need
1. **ESP32 Development Board**
2. **I2C LCD 16x2** (with I2C adapter - usually blue/green PCB on back)
3. **4 Jumper Wires** (Female-to-Female recommended)
4. **USB Cable** for ESP32 programming

## 🔌 Step 1: Physical Wiring

### LCD to ESP32 Connections
```
I2C LCD Pin     ESP32 Pin       Wire Color (suggestion)
─────────────────────────────────────────────────────────
GND        →    GND             Black
VCC        →    5V (VIN)        Red
SDA        →    GPIO 21         Blue/Green
SCL        →    GPIO 22         Yellow/White
```

### Visual Guide
```
         I2C LCD (back view)
    ┌────────────────────────┐
    │  ┌──────────────────┐  │
    │  │  I2C Adapter PCB │  │
    │  └──────────────────┘  │
    │   GND VCC SDA SCL      │
    └─────┬───┬───┬───┬──────┘
          │   │   │   │
      Black Red Blue Yellow
          │   │   │   │
          ▼   ▼   ▼   ▼
        ┌───────────────────┐
        │      ESP32        │
        │  GND VIN 21  22   │
        └───────────────────┘
```

### ⚠️ Important Notes
- **VCC = 5V**: Most I2C LCDs need 5V power
- **SDA/SCL Logic**: I2C adapter handles 3.3V/5V conversion automatically
- **Double-check connections** before powering on

## 📝 Step 2: Install Libraries

### In Arduino IDE:
1. Go to **Sketch → Include Library → Manage Libraries**
2. Search for: **LiquidCrystal I2C** by Frank de Brabander
3. Click **Install**

### Alternative Manual Install:
Download from: https://github.com/johnrickman/LiquidCrystal_I2C

## 🔍 Step 3: Find Your LCD Address

### 3.1 Upload I2C Scanner
1. Open `ESP32_I2C_Scanner.ino`
2. Select board: **ESP32 Dev Module**
3. Select correct COM port
4. Upload to ESP32

### 3.2 Read Address
1. Open Serial Monitor (115200 baud)
2. You'll see output like:
   ```
   I2C device found at address 0x27 !
   ```
3. **Write down this address** (usually 0x27 or 0x3F)

### 3.3 Common Addresses
- **0x27** (most common - PCF8574)
- **0x3F** (alternative - PCF8574A)

## 🖥️ Step 4: Upload LCD Code

### 4.1 Configure LCD Address
Open `ESP32_DoorLock_LCD.ino` and check line 18:
```cpp
LiquidCrystal_I2C lcd(0x27, 16, 2); // Change 0x27 to your address if different
```

### 4.2 Configure LCD Size
If you have **20x4 LCD** instead of 16x2:
```cpp
LiquidCrystal_I2C lcd(0x27, 20, 4); // 20 columns, 4 rows
```

### 4.3 Upload Code
1. Open `ESP32_DoorLock_LCD.ino`
2. Select board: **ESP32 Dev Module**
3. Upload to ESP32

### 4.4 Test LCD
You should see:
```
  DOOR LOCK
  SYSTEM v1.0
```
Then after 2 seconds:
```
   SYSTEM
    READY
```

## 🔗 Step 5: Connect Arduino to ESP32

### Serial Connection (for communication)
```
Arduino Pin     ESP32 Pin       Function
────────────────────────────────────────
TX (Pin 1)  →   GPIO 16 (RX2)  Arduino sends data to ESP32
RX (Pin 0)  →   GPIO 17 (TX2)  Arduino receives commands
GND         →   GND            Common ground
```

### ⚠️ Important
- **DO NOT connect 5V to 5V** (each board has separate power)
- **Only share GND wire** between Arduino and ESP32
- Power Arduino via USB or external supply
- Power ESP32 via separate USB or external supply

## 📱 Step 6: Complete System Wiring

```
┌──────────────────┐           ┌──────────────────┐
│     ESP32        │           │   Arduino Uno    │
│                  │           │                  │
│ GPIO 21 ── SDA ──┼───┐       │ Pin 0 (RX) ──────┼─── From ESP32 TX2
│ GPIO 22 ── SCL ──┼───┤       │ Pin 1 (TX) ──────┼─── To ESP32 RX2
│ 5V ──────────────┼─┐ │       │ Pins 2-9 ────────┼─── 4x4 Keypad
│ GND ─────────────┼─┼─┼───────┼─ GND             │
│ GPIO 16 (RX2) ───┼─┼─┼───────┼─ Pin 1 (TX)      │ Pin 10 (RX) ──── Fingerprint TX
│ GPIO 17 (TX2) ───┼─┼─┼───────┼─ Pin 0 (RX)      │ Pin 11 (TX) ──── Fingerprint RX
│                  │ │ │       │ Pin 12 ──────────┼─── Servo Signal
│ USB Power        │ │ │       │ Pin A0 ──────────┼─── Buzzer
└──────────────────┘ │ │       │ 3.3V ────────────┼─── Fingerprint VCC
          │          │ │       │ GND ─────────────┼─── Fingerprint GND
          │          │ │       │ 5V ──────────────┼─── Servo VCC
          │      ┌───┴─┴───┐   │ USB Power        │
          │      │ I2C LCD │   └──────────────────┘
          │      │  16x2   │
          │      └─────────┘
          ▼
    ESP32 USB Power
```

## 🧪 Step 7: Testing

### Test 1: LCD Display
1. Power on ESP32
2. LCD should show "SYSTEM READY"

### Test 2: Arduino Communication
1. Power on Arduino
2. Arduino sends startup messages
3. ESP32 Serial Monitor (115200) shows: "Arduino: Servo: OK"

### Test 3: Access Display
1. Enter valid PIN on keypad (e.g., 111111#)
2. LCD should show:
   ```
    ACCESS GRANTED
        KEYPAD
   ```

### Test 4: Fingerprint Display
1. Place enrolled finger on sensor
2. LCD should show:
   ```
    ACCESS GRANTED
      FINGERPRINT
   ```

## 🐛 Troubleshooting

### LCD Not Lighting Up
- ✅ Check VCC connected to 5V (not 3.3V)
- ✅ Check GND connection
- ✅ Try adjusting potentiometer on I2C adapter (small blue screw)

### LCD Shows Squares/Garbage
- ✅ Wrong I2C address - run scanner again
- ✅ Bad wiring - check SDA/SCL not swapped
- ✅ Adjust contrast potentiometer

### LCD Blank but Backlight On
- ✅ Adjust contrast potentiometer (turn clockwise)
- ✅ Check I2C address in code matches scanner result

### No Communication with Arduino
- ✅ Check RX2/TX2 wiring (should be crossed: Arduino TX → ESP32 RX2)
- ✅ Check common GND between boards
- ✅ Check baud rate matches (9600) in both codes
- ✅ Open ESP32 Serial Monitor to see Arduino messages

### ESP32 Upload Failed
- ✅ Hold BOOT button while uploading
- ✅ Try different USB cable/port
- ✅ Install CP2102 or CH340 drivers

## 📊 System Messages

### LCD will display:
- **"SYSTEM READY"** - Waiting for input
- **"ACCESS GRANTED - KEYPAD"** - Valid PIN entered
- **"ACCESS GRANTED - FINGERPRINT"** - Valid fingerprint scanned
- **"ACCESS DENIED"** - Invalid PIN or fingerprint
- **"FINGERPRINT ENROLLED! :)"** - New fingerprint added

## 🎯 Features
✅ Real-time access status display
✅ Shows access method (Keypad or Fingerprint)
✅ Auto-timeout to ready screen (5 seconds)
✅ Separate Arduino/ESP32 power domains
✅ Non-blocking communication
✅ Clean visual feedback

## 🔧 Customization

### Change Display Timeout
In `ESP32_DoorLock_LCD.ino`, line 24:
```cpp
const unsigned long DISPLAY_TIMEOUT = 5000; // Change to 10000 for 10 seconds
```

### Change LCD Messages
Modify the `show...()` functions to customize text

### Add WiFi/Web Interface
ESP32 can handle WiFi while displaying on LCD - add WiFi code separately

## 📚 Next Steps
1. ✅ Test all access methods
2. ✅ Verify LCD displays correctly
3. ✅ Consider adding WiFi dashboard
4. ✅ Add logging to SD card or cloud
5. ✅ Create mobile app for remote access

---
**Need help?** Check Serial Monitor outputs from both devices!
