# ESP32 with I2C LCD Wiring Guide

## Hardware Requirements
- ESP32 Development Board
- I2C LCD 16x2 or 20x4 (with I2C adapter/backpack)
- 4 jumper wires

## Wiring Connections

### I2C LCD → ESP32
```
LCD Pin    →  ESP32 Pin
─────────────────────────
GND        →  GND
VCC        →  5V (or 3.3V depending on LCD)
SDA        →  GPIO 21 (default SDA)
SCL        →  GPIO 22 (default SCL)
```

## Visual Diagram
```
┌─────────────────┐
│   I2C LCD 16x2  │
└─────────────────┘
  │  │  │  │
  │  │  │  └─── SCL ──→ GPIO 22 ─┐
  │  │  └────── SDA ──→ GPIO 21 ─┤
  │  └───────── VCC ──→ 5V ───────┤  ┌──────────────┐
  └──────────── GND ──→ GND ──────┴──┤   ESP32      │
                                      │  Dev Board   │
                                      └──────────────┘
```

## ESP32 I2C Pins (Default)
- **SDA** (Data): GPIO 21
- **SCL** (Clock): GPIO 22

### Alternative Pins (if needed)
You can use other GPIO pins by defining them in code:
```cpp
Wire.begin(SDA_PIN, SCL_PIN); // Example: Wire.begin(19, 23);
```

## Common I2C LCD Addresses
- **0x27** (most common)
- **0x3F** (alternative)

Use I2C scanner to find your LCD address if unsure.

## Power Requirements
- **5V LCD**: Connect VCC to ESP32 5V pin (VIN)
- **3.3V LCD**: Connect VCC to ESP32 3.3V pin

⚠️ **Note**: Most I2C LCDs work with both 3.3V and 5V logic levels.

## Complete System Wiring (ESP32 + Arduino + LCD)

```
┌──────────────┐                    ┌──────────────┐
│   ESP32      │                    │  Arduino Uno │
│              │                    │              │
│ GPIO 21 ─────┼──── SDA ───┐      │  Pin 0 (RX)  │
│ GPIO 22 ─────┼──── SCL ───┤      │  Pin 1 (TX)  │
│ GND ─────────┼──── GND ───┤      │  Pin 2-9     │──→ Keypad
│ 5V ──────────┼──── VCC ───┤      │  Pin 10      │──→ Fingerprint RX
│              │             │      │  Pin 11      │──→ Fingerprint TX
│ GPIO 16 (RX2)│────────────┼──────│  Pin 1 (TX)  │
│ GPIO 17 (TX2)│────────────┼──────│  Pin 0 (RX)  │
│              │             │      │  Pin 12      │──→ Servo
│              │        ┌────┴────┐ │  Pin A0      │──→ Buzzer
└──────────────┘        │ I2C LCD │ └──────────────┘
                        │  16x2   │
                        └─────────┘
```

## Code Setup
Required library: `LiquidCrystal_I2C`

```cpp
#include <Wire.h>
#include <LiquidCrystal_I2C.h>

// Initialize LCD (address 0x27, 16 columns, 2 rows)
LiquidCrystal_I2C lcd(0x27, 16, 2);

void setup() {
  Wire.begin(21, 22); // SDA=21, SCL=22 (default)
  lcd.init();
  lcd.backlight();
  lcd.setCursor(0, 0);
  lcd.print("System Ready");
}
```

## Testing Steps
1. Connect LCD to ESP32 using 4 wires
2. Upload I2C scanner code to find LCD address
3. Update ESP32 code with correct LCD address
4. Test display output

## Notes
✅ ESP32 can handle LCD while Arduino handles sensors
✅ ESP32 receives status from Arduino via Serial
✅ LCD shows real-time access logs and system status
✅ Separate power domains (ESP32 logic, Arduino sensors)
