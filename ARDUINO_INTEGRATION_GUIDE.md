# 🔐 Complete Arduino + ESP8266 Door Access Integration Guide

## Overview
Kini nga system nag-integrate sa imong web application uban sa physical door access control gamit ang:
- **ESP8266** - Network connectivity (Wi-Fi)
- **Arduino** - Keypad ug door lock control
- **Web App** - Admin/Staff PIN registration

---

## 📋 Hardware Requirements

### ESP8266 Module
- ESP8266 NodeMCU or Wemos D1 Mini
- Micro USB cable for programming
- Power supply (5V)

### Arduino Board
- Arduino Uno/Nano/Mega
- USB cable for programming
- Power supply (9-12V recommended)

### Keypad & Access Control
- 4x4 Matrix Keypad
- 5V Relay Module (for door lock)
- Electric door lock (12V solenoid or mortise lock)
- 16x2 LCD Display with I2C module
- Buzzer (optional but recommended)
- LEDs (red, green, status)

### Wiring & Power
- Jumper wires
- Breadboard (for testing)
- 12V power supply (for door lock)
- Power adapter or battery pack

---

## 🔌 Wiring Diagram

### ESP8266 Connections
```
ESP8266 NodeMCU:
- D4 (GPIO2)  → Built-in LED (status)
- D6 (GPIO12) → Arduino TX (via level shifter or voltage divider)
- D7 (GPIO13) → Arduino RX
- GND         → Arduino GND (common ground)
- VIN         → 5V power
```

### Arduino Connections

#### Keypad (4x4 Matrix)
```
Keypad Pin → Arduino Pin
Row 1      → Pin 9
Row 2      → Pin 8
Row 3      → Pin 7
Row 4      → Pin 6
Col 1      → Pin 5
Col 2      → Pin 4
Col 3      → Pin 3
Col 4      → Pin 2
```

#### Other Components
```
Component          → Arduino Pin
Relay Module IN    → Pin 12
Green LED (+)      → A0 (with 220Ω resistor)
Red LED (+)        → A1 (with 220Ω resistor)
Buzzer (+)         → A2
Status LED (+)     → Pin 13 (built-in)
LCD SDA            → A4 (I2C)
LCD SCL            → A5 (I2C)
ESP8266 TX         → Pin 10 (SoftwareSerial RX)
ESP8266 RX         → Pin 11 (SoftwareSerial TX)
```

#### Door Lock Wiring
```
12V Power Supply (+) → Relay COM
Relay NO (Normally Open) → Door Lock (+)
Door Lock (-)       → 12V Power Supply (-)
```

**⚠️ IMPORTANT:** 
- Common ground between all devices
- Use level shifter for ESP8266 ↔ Arduino (3.3V ↔ 5V)
- Separate power supply for door lock (high current)
- Add flyback diode across relay coil

---

## 💻 Software Installation

### Step 1: Install Arduino IDE
1. Download from https://www.arduino.cc/en/software
2. Install Arduino IDE sa imong computer

### Step 2: Install ESP8266 Board Support
1. Open Arduino IDE
2. Go to **File** → **Preferences**
3. Sa "Additional Board Manager URLs", add:
   ```
   http://arduino.esp8266.com/stable/package_esp8266com_index.json
   ```
4. Go to **Tools** → **Board** → **Boards Manager**
5. Search "ESP8266" ug install

### Step 3: Install Required Libraries

#### For ESP8266:
```
Library Manager (Ctrl+Shift+I):
- ESP8266WiFi (included with ESP8266 board)
- ESP8266WebServer (included)
- ArduinoJson (by Benoit Blanchon)
- SoftwareSerial (included)
```

#### For Arduino:
```
Library Manager:
- Keypad (by Mark Stanley)
- LiquidCrystal_I2C (by Frank de Brabander)
- SoftwareSerial (included with Arduino)
```

---

## 🚀 Programming the Devices

### Step 1: Program ESP8266

1. Open `ESP8266_DoorAccess.ino`
2. Update WiFi credentials:
   ```cpp
   const char* ssid = "YOUR_WIFI_NAME";
   const char* password = "YOUR_WIFI_PASSWORD";
   ```
3. Connect ESP8266 via USB
4. Select board: **Tools** → **Board** → **NodeMCU 1.0 (ESP-12E Module)**
5. Select COM port: **Tools** → **Port** → (select your port)
6. Upload speed: **115200**
7. Click **Upload** (arrow button)
8. Wait for "Done uploading"
9. Open Serial Monitor (Ctrl+Shift+M)
10. Set baud rate to **115200**
11. Note the IP address displayed (e.g., 192.168.1.100)

### Step 2: Program Arduino

1. Open `Arduino_DoorLock.ino`
2. Update Pad ID if needed:
   ```cpp
   String currentPadID = "A1";  // Change for each door
   ```
3. Connect Arduino via USB
4. Select board: **Tools** → **Board** → **Arduino Uno** (or your board)
5. Select COM port: **Tools** → **Port** → (select your port)
6. Click **Upload**
7. Wait for "Done uploading"
8. Open Serial Monitor (115200 baud)
9. System should show "Door Lock System Ready"

---

## ⚙️ Web Application Configuration

### Update Admin Controller

Edit `app/Controllers/Admin.php` line ~309:

```php
// Change this to your ESP8266 IP address
$arduinoUrl = 'http://192.168.1.100/register-pin';
```

Replace `192.168.1.100` with the actual IP address nga gi-display sa ESP8266!

### Update Staff Controller

Edit `app/Controllers/Staff.php` line ~309:

```php
$arduinoUrl = 'http://192.168.1.100/register-pin';
```

### Update Environment Config (Optional but Recommended)

Edit `.env` file:

```env
# Arduino/ESP8266 Configuration
arduino.ip.address = 192.168.1.100
arduino.port = 80
arduino.timeout = 5
```

Then update controllers to use:
```php
$arduinoUrl = 'http://' . env('arduino.ip.address') . '/register-pin';
```

---

## 🧪 Testing the System

### Test 1: ESP8266 Web Interface
1. Open browser
2. Go to: `http://192.168.1.100` (your ESP8266 IP)
3. You should see "Vista Living Door Access System"
4. Status should show "Online"

### Test 2: Register PIN from Web App
1. Login to admin/staff dashboard
2. Go to **Tenants** page
3. Click tenant's "View Details"
4. Enter PIN (e.g., 1234)
5. Click "Set PIN"
6. Check:
   - Web app shows success message
   - Arduino LCD shows "New PIN Added"
   - Serial monitor shows registration
   - ESP8266 web interface shows updated PIN count

### Test 3: Door Access
1. On keypad, enter the registered PIN: `1234`
2. Press `#` to submit
3. Expected behavior:
   - LCD shows "Verifying..."
   - Green LED lights up
   - Success beep sounds
   - LCD shows "ACCESS GRANTED"
   - Door unlocks for 3 seconds
   - LCD shows countdown
   - Door locks automatically

### Test 4: Invalid PIN
1. Enter wrong PIN: `9999#`
2. Expected behavior:
   - LCD shows "ACCESS DENIED"
   - Red LED lights up
   - Error beep sounds
   - Door remains locked

---

## 🔍 Troubleshooting

### Problem: ESP8266 Hindi Nag-connect sa WiFi
**Solutions:**
```
✓ Check WiFi credentials (case-sensitive)
✓ Check WiFi network (2.4GHz only, not 5GHz)
✓ Check router settings (MAC filtering, etc.)
✓ Try moving ESP8266 closer to router
✓ Check serial monitor for error messages
```

### Problem: Web App Says "Arduino Offline"
**Solutions:**
```
✓ Verify ESP8266 IP address is correct
✓ Ping the IP: cmd → ping 192.168.1.100
✓ Check if devices are on same network
✓ Check firewall settings
✓ Visit http://[IP]/status to test
```

### Problem: Keypad Hindi Nag-respond
**Solutions:**
```
✓ Check wiring connections
✓ Test keypad with separate sketch
✓ Check row/col pin assignments
✓ Try pressing harder on keypad
✓ Check for loose connections
```

### Problem: Door Lock Hindi Nag-unlock
**Solutions:**
```
✓ Check relay wiring
✓ Test relay with separate code
✓ Measure relay output voltage
✓ Check door lock power supply (12V)
✓ Listen for relay click sound
✓ Add flyback diode protection
```

### Problem: Arduino ug ESP8266 Hindi Nag-communicate
**Solutions:**
```
✓ Check TX/RX connections (TX→RX, RX→TX)
✓ Check baud rate (9600 sa both devices)
✓ Use common ground
✓ Add level shifter (3.3V ↔ 5V)
✓ Check serial monitor output
```

---

## 📊 System Architecture

```
┌─────────────────────────────────────────────────┐
│         Web Application (PHP/CodeIgniter)        │
│  Admin/Staff registers PIN via web interface    │
└────────────────┬────────────────────────────────┘
                 │ HTTP POST (JSON)
                 │ POST /register-pin
                 ▼
┌─────────────────────────────────────────────────┐
│           ESP8266 (WiFi Module)                  │
│  - Receives PIN from web app                     │
│  - Stores PINs in memory                         │
│  - Web server for status/management              │
│  - Forwards to Arduino via Serial                │
└────────────────┬────────────────────────────────┘
                 │ Serial Communication
                 │ REGISTER:tenant_id:pad_id:pin
                 ▼
┌─────────────────────────────────────────────────┐
│           Arduino (Door Controller)              │
│  - Handles keypad input                          │
│  - Stores PINs locally (backup)                  │
│  - Controls door lock relay                      │
│  - LCD display feedback                          │
│  - Verifies PINs (online/offline)                │
└─────────────────┬───────────────────────────────┘
                  │ Relay Output
                  ▼
         ┌────────────────┐
         │   Door Lock     │
         │  (12V Solenoid) │
         └────────────────┘
```

---

## 🔐 Security Features

1. **Dual Storage:** PINs stored sa both ESP8266 ug Arduino (offline backup)
2. **Encrypted Communication:** Use HTTPS sa production
3. **Timeout Protection:** Door auto-locks after 3 seconds
4. **Failed Attempt Logging:** Track invalid PIN entries
5. **Network Fallback:** Works offline kung ESP8266 na-disconnect

---

## 🛠️ Advanced Configuration

### Multiple Pads Setup

For multiple doors, you need:
- 1 Arduino + keypad per door
- 1 ESP8266 (can handle multiple Arduinos)

**Arduino Configuration (per pad):**
```cpp
String currentPadID = "A1";  // Pad A1
String currentPadID = "A2";  // Pad A2
String currentPadID = "B1";  // Pad B1
```

### Add LCD Messages Customization

```cpp
// Edit sa Arduino code:
lcd.print("Vista Living");      // Company name
lcd.print("Welcome Back!");     // Welcome message
lcd.print("Salamat!");          // Thank you message
```

### Adjust Door Unlock Time

```cpp
// Edit sa Arduino code:
const int DOOR_UNLOCK_TIME = 5000; // 5 seconds instead of 3
```

---

## 📝 API Endpoints

Ang ESP8266 nag-expose sani nga endpoints:

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/` | GET | Web dashboard |
| `/register-pin` | POST | Register new PIN |
| `/verify-pin` | POST | Verify PIN code |
| `/list-pins` | GET | List all registered PINs |
| `/delete-pin` | POST | Delete a PIN |
| `/status` | GET | System status (JSON) |

---

## 🎯 Next Steps

1. ✅ Setup hardware ug wiring
2. ✅ Program ESP8266 ug Arduino
3. ✅ Update web app configuration
4. ✅ Test PIN registration
5. ✅ Test door access
6. 🔄 Deploy to production
7. 🔄 Add additional security features
8. 🔄 Monitor system logs

---

## 💡 Tips ug Best Practices

1. **Power Supply:** Use reliable power supply, especially for door lock
2. **Enclosure:** Put devices in protective enclosure (weatherproof)
3. **Backup:** Keep backup PINs sa paper in case of system failure
4. **Monitoring:** Check system status regularly via web interface
5. **Updates:** Keep Arduino ug ESP8266 firmware updated
6. **Security:** Change WiFi password regularly
7. **Testing:** Test system weekly to ensure reliability

---

## 📞 Support

If naa kay problema or questions:
1. Check troubleshooting section
2. Check serial monitor outputs
3. Test individual components
4. Review wiring diagram
5. Check system logs sa `writable/logs/`

---

## 📚 Additional Resources

- Arduino Reference: https://www.arduino.cc/reference/
- ESP8266 Docs: https://arduino-esp8266.readthedocs.io/
- Keypad Library: https://playground.arduino.cc/Code/Keypad/
- I2C LCD Guide: https://arduinogetstarted.com/tutorials/arduino-lcd-i2c

---

**🎉 Congratulations!** Imong door access control system is now fully integrated!

Para sa updates ug improvements, check ang repository or contact the development team.

**Vista Living - Smart Living Solutions** 🏠🔐
