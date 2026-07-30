# 👆 STAFF FINGERPRINT ENROLLMENT GUIDE

## Overview
The Staff can now manage tenant fingerprint enrollment for biometric door access. This feature allows Staff members to enroll, re-enroll, and delete fingerprints directly from the tenant management interface.

---

## 🚀 Features

### 1. **Fingerprint Enrollment**
- Enroll tenant fingerprints for biometric door access
- Automatic fingerprint ID assignment (1-127)
- Real-time enrollment feedback
- Integration with ESP32/Arduino fingerprint sensor

### 2. **Fingerprint Management**
- View fingerprint enrollment status
- Re-enroll fingerprints if needed
- Delete fingerprints when tenant moves out
- Track fingerprint IDs in database

### 3. **Visual Feedback**
- Enrollment status badges (Enrolled/Not Enrolled)
- Fingerprint ID display
- Step-by-step enrollment instructions
- Success/failure notifications

---

## 📋 Setup Instructions

### Step 1: Database Migration
Run the SQL migration to create the separate fingerprints table:

```bash
# Using MySQL command line
mysql -u root rental_db < create_fingerprints_table.sql

# OR using phpMyAdmin:
# 1. Open phpMyAdmin
# 2. Select your database (rental_db)
# 3. Go to SQL tab
# 4. Copy and paste contents of create_fingerprints_table.sql
# 5. Click "Go"
```

This creates a **separate `fingerprints` table** - NOT adding to bookings table!

### Step 2: Configure ESP32 Endpoints
Ensure your ESP32 has the following endpoints configured:

1. **POST /enroll-fingerprint**
   - Receives: `{tenant_id, tenant_name, pad_id, fingerprint_id}`
   - Returns: Enrollment status

2. **POST /delete-fingerprint**
   - Receives: `{tenant_id, fingerprint_id}`
   - Returns: Deletion status

Update the ESP32 IP address in `app/Controllers/Staff.php`:
```php
// Line ~732 and ~850
$arduinoUrl = 'http://172.20.10.3/enroll-fingerprint'; // Update this IP
```

### Step 3: Test the Feature
1. Navigate to Staff dashboard
2. Click "Tenants" in sidebar
3. Click "View Details" on any tenant
4. Scroll to "Fingerprint Management" section
5. Click "Enroll Now" button

---

## 🎯 How to Use

### Enrolling a Fingerprint

1. **Access Tenant Details**
   - Go to Staff → Tenants
   - Click "View Details" on the tenant
   
2. **Start Enrollment**
   - In the modal, find "Fingerprint Management" section
   - Click "Enroll Now" button
   - Read the enrollment instructions
   - Click "Start Enrollment"

3. **Follow Device Instructions**
   - Place finger on sensor when prompted
   - Remove finger when asked
   - Place same finger again for verification
   - Wait for confirmation

4. **Verify Success**
   - Check for "Fingerprint Enrolled Successfully!" message
   - Note the assigned Fingerprint ID
   - The badge should show "Enrolled" in green

### Re-enrolling a Fingerprint

If a fingerprint needs to be re-enrolled (damaged finger, sensor issues, etc.):

1. Open tenant details
2. Click "Re-enroll" button (shown only if already enrolled)
3. Follow the same enrollment process
4. The old fingerprint will be replaced with the new one

### Deleting a Fingerprint

When a tenant moves out or no longer needs fingerprint access:

1. Open tenant details
2. Click the red trash icon (🗑️) button
3. Confirm deletion
4. The fingerprint will be removed from:
   - Arduino/ESP32 sensor
   - Database records
   - JSON backup file

---

## 📊 Data Storage

### 1. Separate Fingerprints Table
```sql
CREATE TABLE fingerprints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tenant_id INT NOT NULL,
  tenant_name VARCHAR(255),
  pad_id VARCHAR(50),
  fingerprint_id INT(3) NOT NULL,
  status ENUM('active', 'deleted'),
  enrolled_by VARCHAR(100),
  created_at DATETIME,
  updated_at DATETIME
);
```

**Key Features:**
- Completely separate from bookings table
- Unique constraint on tenant_id (one fingerprint per active tenant)
- Unique constraint on fingerprint_id (no duplicate sensor IDs)
- Soft delete using status field
- Tracks who enrolled the fingerprint

### 2. JSON File (writable/data/fingerprints.json)
```json
[
  {
    "tenant_id": "123",
    "tenant_name": "Juan Dela Cruz",
    "pad_id": "A1",
    "fingerprint_id": 5,
    "created_at": "2026-03-06 10:30:00",
    "updated_at": "2026-03-06 10:30:00"
  }
]
```

### 3. ESP32/Arduino Flash Memory
- Fingerprints are stored directly in the sensor
- Persistent across power cycles
- Maximum 127-200 fingerprints (depends on sensor model)

---

## 🔧 Technical Details

### API Endpoints

#### 1. Enroll Fingerprint
**Endpoint:** `POST /staff/enroll-fingerprint`

**Request:**
```json
{
  "tenant_id": "123",
  "tenant_name": "Juan Dela Cruz",
  "pad_id": "A1"
}
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Fingerprint enrolled successfully",
  "fingerprint_id": 5,
  "arduino_response": "OK"
}
```

#### 2. Delete Fingerprint
**Endpoint:** `POST /staff/delete-fingerprint`

**Request:**
```json
{
  "tenant_id": "123",
  "tenant_name": "Juan Dela Cruz",
  "pad_id": "A1"
}
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Fingerprint deleted successfully",
  "arduino_response": "OK"
}
```

---

## 🎨 UI Components

### Tenant Details Modal
The fingerprint management section includes:

1. **Status Badge**
   - 🟢 Green "Enrolled" - Fingerprint is registered
   - ⚪ Gray "Not Enrolled" - No fingerprint registered

2. **Fingerprint ID Display**
   - Shows assigned ID (e.g., "ID #5")
   - Shows "Not assigned" if no fingerprint

3. **Action Buttons**
   - **Enroll Now** (green) - First time enrollment
   - **Re-enroll** (orange) - Replace existing fingerprint
   - **Delete** (red trash icon) - Remove fingerprint

### Enrollment Dialog
Shows:
- Tenant name and pad
- Step-by-step instructions
- Warning about sensor readiness
- Loading state during enrollment
- Success/failure feedback

---

## ⚠️ Troubleshooting

### Issue: "Arduino offline" error
**Solution:**
- Check ESP32 is powered on
- Verify ESP32 IP address (172.20.10.3)
- Check network connection
- Update IP in Staff.php if changed

### Issue: Enrollment fails
**Possible causes:**
- Fingerprint sensor not connected
- Dirty sensor surface
- Weak/damaged fingerprint
- Timeout (30 seconds)

**Solutions:**
- Clean sensor with soft cloth
- Try different finger
- Ensure sensor is properly wired
- Check Arduino serial monitor for errors

### Issue: Fingerprint not recognized during access
**Solutions:**
- Re-enroll the fingerprint
- Try placing finger at different angle
- Ensure finger is clean and dry
- Check sensor quality/sensitivity

### Issue: Duplicate fingerprint IDs
**Prevention:**
- System automatically finds next available ID (1-127)
- Checks existing fingerprints.json
- Won't reuse IDs unless deleted

---

## 📝 Biometric Access Log

All fingerprint access attempts are logged in:
- **Staff → Tenants → Biometric Access Log tab**
- Shows: Tenant name, date, time, pad, status (Success/Failed)
- Auto-refresh option available (5-second intervals)

---

## 🔐 Security Considerations

1. **Fingerprint Data**
   - Actual fingerprint images are NOT stored
   - Only mathematical templates stored in sensor
   - Cannot be reverse-engineered to recreate fingerprint

2. **Access Control**
   - Only Staff can enroll/delete fingerprints
   - Customers cannot enroll themselves
   - Admin oversight through access logs

3. **Backup & Recovery**
   - JSON file provides backup of assignments
   - Database stores tenant-fingerprint mapping
   - Re-enrollment always possible

---

## 🚀 Future Enhancements

Potential improvements:
- Bulk fingerprint enrollment
- Fingerprint quality assessment
- Multi-finger enrollment per tenant
- Temporary fingerprint access (visitors)
- Mobile app integration
- Fingerprint expiry dates

---

## 📞 Support

For issues or questions:
1. Check Arduino serial monitor for sensor messages
2. Review access logs for failed attempts
3. Verify database migration completed
4. Check network connectivity to ESP32

---

## 🎉 Summary

The fingerprint enrollment feature provides:
✅ Easy fingerprint management for Staff
✅ Seamless integration with existing door access system
✅ Visual feedback and status tracking
✅ Automatic ID assignment and conflict prevention
✅ Secure biometric access for tenants
✅ Complete access logging and monitoring

The system now supports BOTH PIN and Fingerprint access methods, giving tenants flexibility in how they access their pads!
