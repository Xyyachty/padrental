# 🔍 ACCESS LOGS TROUBLESHOOTING GUIDE
## Ngano wa ko makita ang access logs sa admin/staff?

---

## ✅ **FIX #1: GI-ADD NA NAKO ANG ACCESS LOGS SA STAFF VIEW**

Gi-update na nako ang `app/Views/Staff/reports.php`:
- Naa na'y bag-ong **"Access Logs Report"** card (purple)
- Makita na nimo ang fingerprint ug keypad access logs
- Auto-sorted by date/time (newest first)

**To view logs:**
1. Login as Staff
2. Go to **Reports** tab
3. Click **"Access Logs Report"**
4. Makita ang tanan logs!

---

## 🔍 **DEBUGGING STEPS**

Kung wa gihapon ka makita logs, sundan ni:

### **Step 1: Check Database**

Run this command sa terminal:
```powershell
cd c:\xampp\htdocs\Rental
php test_access_logs_display.php
```

**Possible Results:**
- ✅ **"Total logs: X"** - Naa'y logs! Ang problema is display ra
- ❌ **"Total logs: 0"** - Wa'y logs sa database, check next steps

---

### **Step 2: Check Arduino Serial Monitor**

1. **Open Arduino IDE**
2. **Connect Arduino via USB**
3. **Tools → Serial Monitor** (set to 9600 baud)
4. **Try to access using keypad or fingerprint**

**Expected Output (Success):**
```
Verifying PIN: ****
LOG:123:A1:1234:granted   ← DAPAT MAY ANI!
ACCESS GRANTED - KEYPAD
Door unlocked
```

**OR (Fingerprint):**
```
LOG:fingerprint:ID5::granted   ← DAPAT MAY ANI!
ACCESS GRANTED - FINGERPRINT
Door unlocked
```

**If wa ka makita "LOG:..."** - Arduino code problem, check:
- Line 129: `Serial.print(F("LOG:fingerprint:ID"));`
- Line 341-347: Keypad LOG message
- Make sure using `Arduino_All_In_One_CLEAN.ino`

---

### **Step 3: Check ESP32 Serial Monitor**

1. **Open Arduino IDE** (or ESP32 tool)
2. **Connect ESP32 via USB**
3. **Tools → Serial Monitor** (set to 115200 baud)
4. **Try to access door**

**Expected Output:**
```
[Arduino Response] LOG:123:A1:1234:granted   ← ESP32 receives from Arduino
[LOG] Processing access log from Arduino
[LOG Data] LOG:123:A1:1234:granted
[LOG] TID=123, PAD=A1, PIN=1234, Status=granted
[LOG] Sending to website: http://192.168.1.40/Rental/public/api/log-access
[LOG] Response code: 200   ← Success!
[LOG] Response: {"success":true,"message":"Access log saved successfully"}
```

**If wa ka makita "Arduino Response" messages:**
- ❌ **ESP32 wa ga-receive from Arduino!**
- Check wiring:
  - Arduino TX (Pin 1 or 11) → ESP32 RX2 (GPIO16)
  - Arduino RX (Pin 0 or 10) → ESP32 TX2 (GPIO17)
  - GND → GND (IMPORTANT!)

**If "Response code: 200" but not saving:**
- Check CodeIgniter logs at `writable/logs/log-YYYY-MM-DD.log`

---

### **Step 4: Check ESP32 WiFi Connection**

Kung wa ka makita HTTP response sa ESP32, check:

**In ESP32_DoorAccess.ino:**
- Line 15: `const char* ssid = "Iphone XR";` - Correct ba?
- Line 16: `const char* password = "W07V3R1N3@15";` - Correct ba?
- Line 19: `const char* serverIP = "192.168.1.40";` - IP sa laptop/PC nga nag-run sa website

**To check ESP32 IP:**
```
Open Serial Monitor at 115200 baud
Look for:
✓ WiFi Connected!
IP Address: 172.20.10.3   ← This is ESP32's IP
```

**To check laptop/PC IP:**
```powershell
ipconfig
# Look for WiFi adapter IP (same network as ESP32)
```

**Change serverIP sa ESP32 code if needed:**
```cpp
const char* serverIP = "192.168.1.40";  // ← Change ni to actual laptop IP
```

---

### **Step 5: Check API Endpoint**

**Test manually using curl or browser:**

```powershell
# Test if API is accessible
curl -X POST http://192.168.1.40/Rental/public/api/log-access `
  -H "Content-Type: application/json" `
  -d '{\"tenant_id\":\"123\",\"pad_id\":\"A1\",\"pin\":\"1234\",\"status\":\"granted\",\"access_type\":\"keypad\"}'
```

**Expected Response:**
```json
{"success":true,"message":"Access log saved successfully"}
```

**If error:**
- Check `app/Config/Routes.php` - Line 24 should have: `$routes->post('log-access', 'Admin::logAccess');`
- Check `app/Controllers/Admin.php` - Line 851 should have `public function logAccess()`
- Check `writable/logs/log-YYYY-MM-DD.log` for errors

---

### **Step 6: Check Database Table Structure**

Make sure `access_logs` table exists:

```sql
-- Run this sa phpMyAdmin or MySQL
USE your_database_name;

DESCRIBE access_logs;

-- Should have columns:
-- id, tenant_id, tenant_name, pad_id, pin, status, access_type, access_date, access_time, created_at
```

**If table doesn't exist:**
```sql
CREATE TABLE access_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id VARCHAR(50),
    tenant_name VARCHAR(255),
    pad_id VARCHAR(10),
    pin VARCHAR(10),
    status VARCHAR(20),
    access_type VARCHAR(20) DEFAULT 'keypad',
    access_date DATE,
    access_time TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🎯 **COMMON PROBLEMS & SOLUTIONS**

### **Problem 1: Logs not saving to database**

**Solution:**
```php
// Check AccessLogModel.php
// Make sure logAccess() method exists and has correct table name
```

### **Problem 2: ESP32 can't connect to laptop**

**Solution:**
- Make sure laptop and ESP32 are on SAME network
- Disable Windows Firewall temporarily
- Use laptop's WiFi adapter IP (not Ethernet)

### **Problem 3: Arduino not sending to ESP32**

**Solution:**
- Check Serial wiring (TX→RX, RX→TX, GND→GND)
- Make sure Arduino code has `Serial.println("LOG:...")` statements
- Use correct Arduino file: `Arduino_All_In_One_CLEAN.ino`

### **Problem 4: Staff can see logs but Admin can't (or vice versa)**

**Solution:**
- Both should use same database
- Check `app/Config/Database.php`
- Both Admin and Staff have `getAccessLogs()` methods

---

## 📝 **QUICK CHECKLIST**

✅ Arduino sends "LOG:..." messages (check Serial Monitor)
✅ ESP32 receives "LOG:..." from Arduino (check Serial Monitor)
✅ ESP32 connected to WiFi (check Serial Monitor)
✅ ESP32 sends HTTP POST to website (check Serial Monitor)
✅ Website API responds with 200 (check Serial Monitor)
✅ `access_logs` table exists in database (check phpMyAdmin)
✅ Staff/Admin can view reports page (check browser)
✅ "Access Logs Report" card appears (check browser)

**If ALL checked but still no logs:**
- Run `php test_access_logs_display.php`
- Check CodeIgniter logs at `writable/logs/`
- Check ESP32 Serial Monitor for HTTP errors

---

## 🚀 **NEXT STEPS**

1. **Run the test script:** `php test_access_logs_display.php`
2. **Check Arduino Serial Monitor** when accessing door
3. **Check ESP32 Serial Monitor** for HTTP response
4. **Login to Staff/Admin** and go to Reports → Access Logs Report

Good luck! 🎉
