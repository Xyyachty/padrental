# Online Payment Method Implementation (GCash/Paymaya)

## Overview
This implementation adds online payment functionality (GCash/Paymaya) to the Customer Fees page, allowing tenants to submit monthly rental payments with proof for admin/staff verification.

## Implementation Date
March 10, 2026

---

## Features Implemented

### 1. **Customer Side - Payment Submission**
- ✅ "Pay Now" button added to Fees page for pending/overdue schedules
- ✅ Payment modal with GCash/Paymaya selection
- ✅ Payment receipt/screenshot upload (PNG, JPG, JPEG, PDF up to 5MB)
- ✅ Reference number input field
- ✅ Optional notes/message textarea
- ✅ Real-time file validation and preview
- ✅ Form validation before submission
- ✅ Success/error flash messages

### 2. **Payment Status Management**
- ✅ New status: `pending_verification` (awaiting admin/staff confirmation)
- ✅ Existing statuses: `pending`, `paid`, `overdue`
- ✅ Status badge display with color coding:
  - 🟡 **Pending** - Yellow (unpaid, not yet due or not overdue)
  - 🔵 **Pending Verification** - Blue (payment submitted, awaiting confirmation)
  - 🟢 **Paid** - Green (confirmed by admin/staff)
  - 🔴 **Overdue** - Red (past due date)

### 3. **Database Updates**
- ✅ Added `payment_receipt` column to `rental_schedules` table
- ✅ Updated status ENUM to include `pending_verification`
- ✅ SQL migration script: `add_payment_receipt_column.sql`

### 4. **Backend Processing**
- ✅ New controller method: `Tenants::submitSchedulePayment()`
- ✅ File upload handling with validation
- ✅ Receipt storage in `writable/uploads/receipts/`
- ✅ Security: tenant email verification
- ✅ Duplicate payment prevention

### 5. **Routes Configuration**
Added POST route to all three customer route groups:
- `customer/submitSchedulePayment`
- `Customer/submitSchedulePayment`
- `tenants/submitSchedulePayment`

---

## Files Modified

### Views
1. **app/Views/Customer/fees.php**
   - Added "Pay Now" button (conditional display)
   - Created payment submission modal with form
   - Added flash message display
   - Implemented JavaScript functions:
     - `openPaymentModal()` - Opens payment form
     - `closePaymentModal()` - Closes and resets form
     - `displayFileName()` - Shows uploaded file name
     - `clearFile()` - Removes selected file
   - Updated status display to include pending_verification

### Controllers
2. **app/Controllers/Tenants.php**
   - Added `submitSchedulePayment()` method
   - Input validation for payment data
   - File upload handling (max 5MB, image/PDF only)
   - Database update with payment info
   - Flash message feedback

### Models
3. **app/Models/RentalScheduleModel.php**
   - Added `payment_receipt` to `$allowedFields` array

### Routes
4. **app/Config/Routes.php**
   - Added POST route for payment submission in all customer groups

### Database
5. **add_payment_receipt_column.sql** (NEW FILE)
   - Adds `payment_receipt` VARCHAR(255) column
   - Updates status ENUM to include `pending_verification`

---

## User Flow

### Customer Payment Process
1. Customer navigates to **Fees** page
2. Views rental schedule with monthly payments
3. Clicks **"Pay Now"** for pending/overdue payment
4. Payment modal opens with:
   - Payment summary (Month, Due Date, Amount)
   - Payment method selection (GCash/Paymaya)
   - Reference number input
   - Receipt upload
   - Optional notes
5. Customer submits payment
6. Status changes to **"Pending Verification"** (blue badge)
7. "Pay Now" button disappears (prevent duplicate submission)
8. Success message displayed

### Admin/Staff Verification (To Be Implemented)
1. Admin/Staff views submitted payments in dashboard
2. Verifies payment receipt and reference number
3. Confirms or rejects payment
4. Status updates to **"Paid"** (green) or back to **"Pending"** (yellow)
5. Customer receives notification

---

## Payment Data Stored

When customer submits payment, the following fields are updated in `rental_schedules`:

| Field | Description | Example |
|-------|-------------|---------|
| `payment_method` | GCash or Paymaya | `gcash` |
| `payment_reference` | Transaction reference number | `GC123456789` |
| `payment_receipt` | Uploaded file name | `1710057600_15_receipt.jpg` |
| `payment_date` | Submission timestamp | `2026-03-10 14:30:00` |
| `notes` | Customer notes + verification status | `Customer submitted payment for verification. Paid via GCash` |
| `status` | Payment status | `pending_verification` |

---

## Security Features

### 1. **Authentication**
- Route protected by `customer` filter
- Session email verification

### 2. **Authorization**
- Verifies schedule belongs to logged-in tenant
- Prevents unauthorized payment submission

### 3. **Validation**
- File type: PNG, JPG, JPEG, PDF only
- File size: Maximum 5MB
- Required fields: payment method, reference, receipt
- Schedule status check (no duplicate payments)

### 4. **File Upload**
- Unique filename: `timestamp_scheduleId_originalName`
- Secure storage in `writable/uploads/receipts/`
- Directory auto-creation with proper permissions (0755)

---

## Next Steps (Future Enhancements)

### Admin/Staff Verification Interface
- [ ] Add "Pending Payments" section in Staff/Admin dashboard
- [ ] Display submitted payment details with receipt preview
- [ ] Add "Confirm Payment" and "Reject Payment" buttons
- [ ] Update status to `paid` upon confirmation
- [ ] Add admin notes on rejection

### Notifications
- [ ] Email notification to customer on status change
- [ ] Admin/Staff notification when new payment is submitted
- [ ] SMS notification integration (optional)

### Receipt Management
- [ ] View/download receipt from Admin/Staff dashboard
- [ ] Receipt gallery/viewer modal
- [ ] PDF receipt generation for confirmed payments

### Reporting
- [ ] Payment history report (customer)
- [ ] Payment verification report (admin/staff)
- [ ] Monthly collection summary
- [ ] Overdue payment alerts

---

## Testing Checklist

### Customer Side
- [x] ✅ View Fees page with rental schedule
- [x] ✅ Click "Pay Now" button
- [x] ✅ Select GCash payment method
- [x] ✅ Enter reference number
- [x] ✅ Upload receipt (image/PDF)
- [x] ✅ Submit payment form
- [x] ✅ Verify success message
- [x] ✅ Check status changed to "Pending Verification"
- [x] ✅ Verify "Pay Now" button hidden after submission
- [x] ✅ Test file size validation (>5MB)
- [x] ✅ Test file type validation (invalid formats)

### Database
- [ ] Run SQL migration: `add_payment_receipt_column.sql`
- [ ] Verify `payment_receipt` column exists
- [ ] Verify status ENUM includes `pending_verification`
- [ ] Check uploaded files in `writable/uploads/receipts/`

### Admin/Staff (Pending Implementation)
- [ ] View submitted payments in dashboard
- [ ] Preview payment receipt
- [ ] Confirm payment → status changes to `paid`
- [ ] Reject payment → status reverts to `pending`

---

## SQL Migration Instructions

### Run this SQL script in your database:

```sql
-- File: add_payment_receipt_column.sql

-- 1. Add payment_receipt column
ALTER TABLE `rental_schedules` 
ADD COLUMN `payment_receipt` VARCHAR(255) NULL DEFAULT NULL 
AFTER `payment_reference`;

-- 2. Update status enum to include pending_verification
ALTER TABLE `rental_schedules` 
MODIFY COLUMN `status` 
ENUM('pending', 'paid', 'overdue', 'pending_verification') 
DEFAULT 'pending';
```

### Verify Migration:
```sql
-- Check table structure
DESCRIBE rental_schedules;

-- Check for pending verification payments
SELECT * FROM rental_schedules 
WHERE status = 'pending_verification';
```

---

## Error Handling

### Common Errors and Solutions

| Error | Cause | Solution |
|-------|-------|----------|
| "Payment schedule not found" | Invalid schedule ID | Verify schedule exists and belongs to tenant |
| "This payment has already been made" | Duplicate submission | Status is already `paid` or `pending_verification` |
| "Failed to upload receipt file" | File upload error | Check file size (<5MB), format (image/PDF), and directory permissions |
| "Please fill all required fields" | Form validation failed | Ensure payment method, reference, and receipt are provided |
| "Unauthorized access" | Email mismatch | Schedule doesn't belong to logged-in tenant |

---

## System Requirements

- **PHP Version**: 7.4 or higher
- **Database**: MySQL 5.7 or higher
- **Storage**: Minimum 100MB for receipt uploads
- **Extensions**: 
  - `php_fileinfo` (file type validation)
  - `php_gd` or `php_imagick` (image processing)

---

## Maintenance Notes

### File Cleanup
- Periodically review `writable/uploads/receipts/` folder
- Archive receipts older than 1 year (optional)
- Implement file size monitoring

### Database Optimization
- Index on `status` column for faster queries
- Index on `payment_date` for reporting

### Logging
- Log payment submissions for audit trail
- Log file upload errors
- Track verification actions (admin/staff)

---

## Support

For issues or questions:
1. Check error logs: `writable/logs/`
2. Verify database structure matches migration
3. Ensure file upload directory exists and is writable
4. Clear cache: `writable/cache/`

---

## Version History

### v1.0 (March 10, 2026)
- ✅ Initial implementation of online payment submission
- ✅ GCash/Paymaya payment method selection
- ✅ Receipt upload functionality
- ✅ Status management and display
- ✅ Basic validation and security

### v1.1 (Pending)
- ⏳ Admin/Staff payment verification interface
- ⏳ Email notifications
- ⏳ Receipt preview/download
- ⏳ Payment history reporting

---

**End of Documentation**
