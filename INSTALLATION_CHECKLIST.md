# 📋 Arduino Integration Quick Start Checklist

## Pre-Installation Checklist

### ☐ Hardware Ready
- [ ] ESP8266 NodeMCU/Wemos D1 Mini
- [ ] Arduino Uno/Nano
- [ ] 4x4 Matrix Keypad
- [ ] 16x2 I2C LCD Display
- [ ] 5V Relay Module
- [ ] 12V Electric Door Lock
- [ ] LEDs (Red, Green)
- [ ] Buzzer (5V)
- [ ] Level Shifter (3.3V-5V)
- [ ] Jumper Wires (30+)
- [ ] 5V Power Supply (2A)
- [ ] 12V Power Supply (1A)
- [ ] USB cables for programming

### ☐ Software Ready
- [ ] Arduino IDE installed
- [ ] ESP8266 board support added
- [ ] Required libraries installed:
  - [ ] ArduinoJson
  - [ ] Keypad
  - [ ] LiquidCrystal_I2C
  - [ ] SoftwareSerial

---

## Step-by-Step Installation

### 1. Hardware Assembly (2-3 hours)

#### ☐ Phase 1: Keypad & Display
- [ ] Connect keypad to Arduino (Pins 2-9)
- [ ] Connect I2C LCD (A4=SDA, A5=SCL)
- [ ] Test display shows messages
- [ ] Test keypad input works

#### ☐ Phase 2: LEDs & Buzzer
- [ ] Connect Green LED to A0 (with 220Ω resistor)
- [ ] Connect Red LED to A1 (with 220Ω resistor)
- [ ] Connect Buzzer to A2
- [ ] Test all indicators work

#### ☐ Phase 3: Relay & Door Lock
- [ ] Connect Relay to Pin 12
- [ ] Wire relay to 12V power supply
- [ ] Connect door lock to relay NO terminal
- [ ] **⚠️ Add flyback diode protection**
- [ ] Test relay clicks when activated

#### ☐ Phase 4: ESP8266 Connection
- [ ] Connect ESP8266 D7 → Arduino D10 (via level shifter)
- [ ] Connect ESP8266 D6 → Arduino D11 (via level shifter)
- [ ] Connect common ground
- [ ] Verify voltage levels (3.3V ↔ 5V)

#### ☐ Phase 5: Power Supply
- [ ] Connect 5V supply to ESP8266 VIN
- [ ] Connect 5V supply to Arduino
- [ ] Connect 12V supply to door lock circuit
- [ ] **⚠️ Verify all grounds are common**
- [ ] Check for shorts before powering on

---

### 2. ESP8266 Programming (30 minutes)

- [ ] Open `ESP8266_DoorAccess.ino` in Arduino IDE
- [ ] Update WiFi credentials:
  ```cpp
  const char* ssid = "YOUR_WIFI_NAME";
  const char* password = "YOUR_WIFI_PASSWORD";
  ```
- [ ] Select board: NodeMCU 1.0 (ESP-12E Module)
- [ ] Select correct COM port
- [ ] Upload code to ESP8266
- [ ] Open Serial Monitor (115200 baud)
- [ ] **✓ Note the IP address displayed** (e.g., 192.168.1.100)
- [ ] Test web interface: `http://[IP]` in browser
- [ ] Verify status shows "Online"

---

### 3. Arduino Programming (30 minutes)

- [ ] Open `Arduino_DoorLock.ino` in Arduino IDE
- [ ] Update Pad ID for this door:
  ```cpp
  String currentPadID = "A1";  // Change as needed
  ```
- [ ] Select board: Arduino Uno (or your board)
- [ ] Select correct COM port
- [ ] Upload code to Arduino
- [ ] Open Serial Monitor (9600 baud)
- [ ] **✓ Verify LCD shows "Enter PIN:"**
- [ ] Test keypad by pressing keys
- [ ] Check feedback (beeps, LCD updates)

---

### 4. Web Application Configuration (15 minutes)

#### ☐ Update Admin Controller
File: `app/Controllers/Admin.php` (line ~309)
```php
// OLD:
$arduinoUrl = 'http://192.168.1.100/register-pin';

// NEW (replace with your ESP8266 IP):
$arduinoUrl = 'http://192.168.1.XXX/register-pin';
```

#### ☐ Update Staff Controller
File: `app/Controllers/Staff.php` (line ~309)
```php
$arduinoUrl = 'http://192.168.1.XXX/register-pin';
```

#### ☐ Update Environment Config
File: `.env`
```env
arduino.ip.address = 192.168.1.XXX
arduino.port = 80
arduino.timeout = 5
```

---

### 5. System Testing (1 hour)

#### ☐ Test 1: Network Connectivity
- [ ] Run: `php test_arduino_connection.php`
- [ ] Verify ESP8266 is reachable
- [ ] Check status endpoint works
- [ ] Confirm WiFi signal strength

#### ☐ Test 2: PIN Registration from Web
- [ ] Login to admin/staff account
- [ ] Navigate to Tenants page
- [ ] Click "View Details" on a tenant
- [ ] Enter test PIN: `1234`
- [ ] Click "Set PIN"
- [ ] **✓ Check for success message**
- [ ] **✓ Arduino LCD shows "New PIN Added"**
- [ ] **✓ ESP8266 web shows updated PIN count**

#### ☐ Test 3: Door Access with Valid PIN
- [ ] On keypad, enter: `1` `2` `3` `4`
- [ ] Press `#` to submit
- [ ] **Expected Results:**
  - [ ] LCD shows "Verifying..."
  - [ ] Green LED lights up
  - [ ] Success beep sounds
  - [ ] LCD shows "ACCESS GRANTED"
  - [ ] Relay clicks (door unlocks)
  - [ ] 3-second countdown on LCD
  - [ ] Door locks automatically
  - [ ] System returns to "Enter PIN:" screen

#### ☐ Test 4: Door Access with Invalid PIN
- [ ] On keypad, enter: `9` `9` `9` `9`
- [ ] Press `#` to submit
- [ ] **Expected Results:**
  - [ ] LCD shows "Verifying..."
  - [ ] Red LED lights up
  - [ ] Error beep sounds
  - [ ] LCD shows "ACCESS DENIED"
  - [ ] Door remains locked
  - [ ] System returns to "Enter PIN:" screen

#### ☐ Test 5: Special Keys
- [ ] Press `*` key - should clear input
- [ ] Enter 7+ digits - should reject with error beep
- [ ] Enter 3 digits + `#` - should show "Invalid Length"
- [ ] Test all number keys (0-9)

#### ☐ Test 6: Offline Mode
- [ ] Disconnect ESP8266 WiFi
- [ ] Try entering PIN on keypad
- [ ] **Should still work** (using local Arduino storage)
- [ ] Reconnect ESP8266
- [ ] Verify system syncs

---

### 6. Production Deployment (2-3 hours)

#### ☐ Physical Installation
- [ ] Mount Arduino in weatherproof enclosure
- [ ] Mount ESP8266 in accessible location
- [ ] Secure keypad to wall/door frame
- [ ] Mount LCD display (visible from outside)
- [ ] Install relay in secure location
- [ ] Mount door lock on door
- [ ] Route wiring through conduit
- [ ] Label all connections

#### ☐ Power Management
- [ ] Install dedicated power outlets
- [ ] Add surge protectors
- [ ] Consider UPS/battery backup
- [ ] Test power failure recovery
- [ ] Verify automatic reconnection

#### ☐ Security Measures
- [ ] Lock enclosures with key/padlock
- [ ] Cover exposed wiring
- [ ] Add tamper detection (optional)
- [ ] Document manual override procedure
- [ ] Create emergency access plan
- [ ] Keep backup mechanical keys

#### ☐ Documentation
- [ ] Take photos of wiring
- [ ] Document IP addresses
- [ ] List all PINs in secure location
- [ ] Create user manual
- [ ] Train staff on system operation
- [ ] Post emergency contact info

---

### 7. Post-Installation Testing (1 hour)

#### ☐ Full System Test
- [ ] Power cycle entire system
- [ ] Verify system boots correctly
- [ ] Test PIN registration from web
- [ ] Test multiple door access attempts
- [ ] Verify logging works
- [ ] Check system status dashboard
- [ ] Test emergency procedures

#### ☐ Performance Testing
- [ ] Measure door unlock response time (should be < 2 seconds)
- [ ] Test multiple rapid PIN entries
- [ ] Verify system handles incorrect PINs
- [ ] Check WiFi stability over time
- [ ] Monitor power consumption

#### ☐ User Acceptance Testing
- [ ] Have staff test the system
- [ ] Collect feedback
- [ ] Make adjustments as needed
- [ ] Train end users (tenants)
- [ ] Document common issues

---

## Troubleshooting Quick Reference

### Problem: ESP8266 Won't Connect to WiFi
**Solutions:**
- [ ] Check SSID/password (case-sensitive)
- [ ] Verify 2.4GHz network (not 5GHz)
- [ ] Move closer to router
- [ ] Check router MAC filtering
- [ ] Try different WiFi channel

### Problem: Arduino Not Responding
**Solutions:**
- [ ] Check USB connection
- [ ] Verify correct COM port selected
- [ ] Try different USB cable
- [ ] Check power supply
- [ ] Reset Arduino

### Problem: Keypad Not Working
**Solutions:**
- [ ] Check wiring connections
- [ ] Verify pin assignments in code
- [ ] Test with multimeter
- [ ] Try different keypad
- [ ] Check for short circuits

### Problem: Door Won't Unlock
**Solutions:**
- [ ] Check relay wiring
- [ ] Verify 12V power supply
- [ ] Test relay separately
- [ ] Check door lock voltage
- [ ] Inspect flyback diode
- [ ] Measure current draw

### Problem: "Arduino Offline" Message
**Solutions:**
- [ ] Check ESP8266 IP address
- [ ] Ping ESP8266 from computer
- [ ] Verify same network
- [ ] Check firewall settings
- [ ] Restart ESP8266

---

## Maintenance Schedule

### Daily
- [ ] Check system status dashboard
- [ ] Verify door operates smoothly
- [ ] Monitor access logs

### Weekly
- [ ] Test backup PINs
- [ ] Check power supplies
- [ ] Clean keypad buttons
- [ ] Verify LCD display brightness

### Monthly
- [ ] Full system test
- [ ] Update firmware if needed
- [ ] Check all connections
- [ ] Test emergency procedures
- [ ] Backup PIN database
- [ ] Review access logs

### Quarterly
- [ ] Deep clean components
- [ ] Replace batteries (if applicable)
- [ ] Inspect door lock mechanism
- [ ] Update security policies
- [ ] Audit user access

---

## Emergency Procedures

### System Failure
1. Use manual override/backup keys
2. Check power supplies first
3. Restart ESP8266 and Arduino
4. Check network connectivity
5. Contact technical support

### Lost WiFi Connection
1. System continues working offline
2. PINs stored locally on Arduino
3. Restore WiFi when possible
4. System auto-reconnects

### Power Outage
1. Door locks automatically (fail-secure)
2. Use mechanical key for access
3. System resumes when power restored
4. Check for data integrity

---

## Support & Resources

📚 **Documentation:**
- `ARDUINO_INTEGRATION_GUIDE.md` - Complete setup guide
- `WIRING_DIAGRAM.md` - Detailed wiring instructions
- `ARDUINO_SETUP.md` - Original setup document

🔧 **Utilities:**
- `test_arduino_connection.php` - Connection test script
- `view_pins.php` - View registered PINs
- `verify_pads.php` - Verify pad configuration

🌐 **Online Resources:**
- Arduino Reference: https://www.arduino.cc/reference/
- ESP8266 Docs: https://arduino-esp8266.readthedocs.io/
- Keypad Library: https://playground.arduino.cc/Code/Keypad/

📞 **Emergency Contacts:**
- System Admin: [Your Contact]
- Technical Support: [Support Contact]
- Hardware Vendor: [Vendor Contact]

---

## ✅ Final Sign-Off

Installation completed by: ____________________

Date: ____________________

Tested by: ____________________

Approved by: ____________________

Notes: ________________________________________________

____________________________________________________

____________________________________________________

---

**🎉 Congratulations! Your Vista Living Door Access System is now operational!**

*For questions or issues, refer to the documentation or contact support.*

**Vista Living - Smart Living Solutions** 🏠🔐
