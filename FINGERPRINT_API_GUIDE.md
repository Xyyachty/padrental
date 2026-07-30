# 🔐 Fingerprint Enrollment API Guide

## 📍 ESP32 Endpoints Added

### 1. **Enroll Fingerprint**
**Endpoint:** `POST http://192.168.1.22/enroll-fingerprint`

**Request Body (JSON):**
```json
{
    "fingerprint_id": 1
}
```

**Response (Success):**
```json
{
    "success": true,
    "message": "Enrollment started for ID 1",
    "fingerprint_id": 1
}
```

**Notes:**
- Fingerprint ID must be between 1-127
- Enrollment happens asynchronously on Arduino
- User must place finger twice when prompted
- Arduino Serial Monitor shows enrollment progress

---

### 2. **Delete Fingerprint**
**Endpoint:** `POST http://192.168.1.22/delete-fingerprint`

**Request Body (JSON):**
```json
{
    "fingerprint_id": 1
}
```

**Response (Success):**
```json
{
    "success": true,
    "message": "Fingerprint ID 1 deleted"
}
```

---

## 💻 PHP/Laravel Implementation

### **Controller Example** (BookingController.php or similar)

```php
<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class BiometricController extends BaseController
{
    private $esp32_ip = "http://192.168.1.22"; // ESP32 IP Address
    
    /**
     * Enroll fingerprint for a tenant
     */
    public function enrollFingerprint()
    {
        $tenant_id = $this->request->getPost('tenant_id');
        $fingerprint_id = $this->request->getPost('fingerprint_id') ?? 1; // Default to ID 1
        
        // Validate inputs
        if (empty($tenant_id)) {
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Tenant ID required'
            ]);
        }
        
        // Validate fingerprint ID (1-127)
        if ($fingerprint_id < 1 || $fingerprint_id > 127) {
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Invalid fingerprint ID (must be 1-127)'
            ]);
        }
        
        // Send to ESP32
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->post($this->esp32_ip . '/enroll-fingerprint', [
                'json' => [
                    'fingerprint_id' => $fingerprint_id
                ],
                'timeout' => 5
            ]);
            
            $result = json_decode($response->getBody(), true);
            
            if ($result['success']) {
                // Save to database
                $db = \Config\Database::connect();
                $db->table('fingerprints')->insert([
                    'tenant_id' => $tenant_id,
                    'fingerprint_id' => $fingerprint_id,
                    'enrolled_at' => date('Y-m-d H:i:s'),
                    'status' => 'enrolling' // Will be updated to 'active' after confirmation
                ]);
                
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Fingerprint enrollment started. Please place finger on sensor.',
                    'fingerprint_id' => $fingerprint_id
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'error' => $result['error'] ?? 'ESP32 enrollment failed'
                ]);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'ESP32 enrollment error: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Failed to connect to ESP32: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Delete fingerprint for a tenant
     */
    public function deleteFingerprint()
    {
        $fingerprint_id = $this->request->getPost('fingerprint_id');
        
        if (empty($fingerprint_id)) {
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Fingerprint ID required'
            ]);
        }
        
        // Send to ESP32
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->post($this->esp32_ip . '/delete-fingerprint', [
                'json' => [
                    'fingerprint_id' => $fingerprint_id
                ],
                'timeout' => 5
            ]);
            
            $result = json_decode($response->getBody(), true);
            
            if ($result['success']) {
                // Delete from database
                $db = \Config\Database::connect();
                $db->table('fingerprints')
                   ->where('fingerprint_id', $fingerprint_id)
                   ->delete();
                
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Fingerprint deleted successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'error' => $result['error'] ?? 'ESP32 deletion failed'
                ]);
            }
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Failed to connect to ESP32'
            ]);
        }
    }
}
```

---

## 🗄️ Database Schema

### **Create fingerprints table:**

```sql
CREATE TABLE fingerprints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id VARCHAR(10) NOT NULL,
    fingerprint_id INT NOT NULL,
    enrolled_at DATETIME NOT NULL,
    status ENUM('enrolling', 'active', 'deleted') DEFAULT 'enrolling',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fingerprint_id (fingerprint_id),
    FOREIGN KEY (tenant_id) REFERENCES tenants(tenant_id) ON DELETE CASCADE
);
```

---

## 🌐 Frontend (JavaScript/AJAX)

### **Enroll Button Click:**

```javascript
// Enroll Now button click
$('#enrollFingerprintBtn').click(function() {
    const tenantId = $('#tenant_id').val();
    const fingerprintId = $('#fingerprint_id').val() || 1; // Auto-assign or manual
    
    if (!tenantId) {
        alert('Please select a tenant');
        return;
    }
    
    // Disable button during enrollment
    $(this).prop('disabled', true).text('Enrolling...');
    
    $.ajax({
        url: '/biometric/enroll-fingerprint',
        method: 'POST',
        data: {
            tenant_id: tenantId,
            fingerprint_id: fingerprintId
        },
        success: function(response) {
            if (response.success) {
                alert('Enrollment started! Please place your finger on the sensor.');
                
                // Show instructions modal
                $('#enrollmentModal').modal('show');
                $('#enrollmentInstructions').html(`
                    <ol>
                        <li>Place your finger on the sensor</li>
                        <li>Remove finger when you hear a beep</li>
                        <li>Place the SAME finger again</li>
                        <li>Wait for success confirmation (5 beeps)</li>
                    </ol>
                    <p>Enrolling ID: <strong>${response.fingerprint_id}</strong></p>
                `);
                
                // Optional: Poll for enrollment status
                checkEnrollmentStatus(fingerprintId);
            } else {
                alert('Error: ' + response.error);
            }
        },
        error: function(xhr) {
            alert('Failed to start enrollment. Check ESP32 connection.');
        },
        complete: function() {
            $('#enrollFingerprintBtn').prop('disabled', false).text('Enroll Now');
        }
    });
});

// Check enrollment status (optional)
function checkEnrollmentStatus(fingerprintId) {
    // Poll Arduino/ESP32 Serial output or database status
    // Update UI when enrollment confirmed
}
```

---

## 📋 Routes (routes.php)

```php
$routes->group('biometric', function($routes) {
    $routes->post('enroll-fingerprint', 'BiometricController::enrollFingerprint');
    $routes->post('delete-fingerprint', 'BiometricController::deleteFingerprint');
});
```

---

## 🧪 Testing with Postman

### **Test Enrollment:**

**Request:**
```
POST http://192.168.1.22/enroll-fingerprint
Content-Type: application/json

{
    "fingerprint_id": 1
}
```

**Expected Response:**
```json
{
    "success": true,
    "message": "Enrollment started for ID 1",
    "fingerprint_id": 1
}
```

**Then on Arduino Serial Monitor (9600 baud):**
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
Storing at ID 1...
✓✓✓ SUCCESS! Fingerprint enrolled! ✓✓✓
OK:ENROLLED
================================
```

---

## 🎯 Complete Workflow

### **Enrollment Flow:**

1. **User clicks "Enroll Now" button** on website
2. **Frontend sends AJAX request** to `/biometric/enroll-fingerprint`
3. **Backend (PHP) validates** tenant_id and fingerprint_id
4. **Backend sends POST request** to ESP32: `http://192.168.1.22/enroll-fingerprint`
5. **ESP32 receives request** and sends `ENROLL:1` to Arduino via Serial2
6. **Arduino starts enrollment:**
   - Prompt user to place finger
   - Capture first image
   - Prompt to remove and place again
   - Capture second image
   - Create and store fingerprint model
7. **Arduino sends response:** `OK:ENROLLED`
8. **ESP32 receives confirmation** (optional: forward to backend via webhook)
9. **Backend updates database** status to 'active'
10. **Frontend shows success** message

### **Access Flow:**

1. **Tenant places finger** on sensor
2. **Arduino scans and matches** fingerprint
3. **Arduino sends log:** `LOG:fingerprint:ID1::granted`
4. **ESP32 receives log** via Serial2
5. **ESP32 sends to backend:** `POST http://192.168.1.22/Rental/public/api/log-access`
6. **Backend logs access** to database
7. **Servo unlocks door**
8. **LCD shows:** "ACCESS GRANTED - FINGERPRINT"

---

## 🔧 Fingerprint ID Management

### **Auto-Assign Strategy:**

```php
// Get next available fingerprint ID
function getNextFingerprintId()
{
    $db = \Config\Database::connect();
    $query = $db->query("SELECT MAX(fingerprint_id) as max_id FROM fingerprints");
    $row = $query->getRow();
    
    $next_id = ($row->max_id ?? 0) + 1;
    
    // Ensure within valid range (1-127)
    return min($next_id, 127);
}
```

### **Manual Assignment:**

Let admin specify fingerprint ID (useful for organization):
- IDs 1-50: Building A tenants
- IDs 51-100: Building B tenants
- IDs 101-127: Staff

---

## ⚠️ Important Notes

1. **Enrollment is blocking** - Arduino waits for finger placement (can take 10-30 seconds)
2. **One enrollment at a time** - Don't trigger multiple enrollments simultaneously
3. **User must be present** - Physical finger placement required
4. **Success confirmation** - Listen for 5 beeps from Arduino buzzer
5. **Clean sensor** - Ensure fingerprint sensor is clean for best results
6. **Fingerprint storage** - AS608 can store up to 200 fingerprints (IDs 1-200, but typically use 1-127)

---

## 🐛 Troubleshooting

### **Enrollment fails:**
- Check fingerprint sensor connected (Arduino pins 10/11)
- Verify sensor power (3.3V)
- Ensure sensor is clean
- Try different finger
- Check Arduino Serial Monitor for error messages

### **ESP32 not responding:**
- Verify ESP32 WiFi connection
- Check ESP32 IP address (may change after reboot)
- Test endpoint with Postman first
- Check ESP32 Serial Monitor (115200 baud) for errors

### **Database not updating:**
- Check backend API route is correct
- Verify database table exists
- Check PHP error logs
- Ensure tenant_id foreign key exists

---

**System is now ready for fingerprint enrollment via website! 🎉**
