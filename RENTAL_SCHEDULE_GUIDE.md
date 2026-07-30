# Monthly Rental Schedule System

## Overview
Automatic generation of monthly rental payment schedules when Admin approves a tenant booking.

## How It Works

### 1. When Admin Approves a Booking
When an administrator approves a tenant booking:
- The system automatically calculates the number of rental months (from start date to end date)
- Generates individual payment schedules for each month
- Each schedule tracks: due date, amount, payment status

### 2. Schedule Generation Logic
```
Example Booking:
- Start Date: March 6, 2026
- End Date: August 6, 2026
- Duration: 5 months
- Monthly Rent: ₱2,500

Generated Schedules:
Month 1: Due March 6, 2026  - ₱2,500 - Status: pending
Month 2: Due April 6, 2026   - ₱2,500 - Status: pending
Month 3: Due May 6, 2026     - ₱2,500 - Status: pending
Month 4: Due June 6, 2026    - ₱2,500 - Status: pending
Month 5: Due July 6, 2026    - ₱2,500 - Status: pending
```

### 3. Payment Status Options
- **pending** - Payment not yet made
- **paid** - Payment received and confirmed
- **overdue** - Due date has passed without payment
- **cancelled** - Schedule cancelled (e.g., booking rejected or tenant moved out early)

## Database Structure

### rental_schedules Table
| Field             | Type         | Description                          |
|-------------------|--------------|--------------------------------------|
| id                | int unsigned | Primary key                          |
| booking_id        | int unsigned | Reference to bookings table          |
| tenant_name       | varchar(100) | Tenant name (for quick reference)    |
| tenant_email      | varchar(100) | Tenant email                         |
| pad_id            | varchar(10)  | Pad/apartment unit                   |
| month_number      | int          | Month sequence (1, 2, 3...)          |
| due_date          | date         | Payment due date                     |
| amount            | decimal      | Monthly rent amount                  |
| status            | enum         | pending/paid/overdue/cancelled       |
| payment_date      | date         | Date payment was received            |
| payment_method    | varchar(50)  | GCash/PayMaya/Cash/etc.              |
| payment_reference | varchar(100) | Transaction reference number         |
| notes             | text         | Admin notes                          |
| created_at        | datetime     | Record creation timestamp            |
| updated_at        | datetime     | Last update timestamp                |

## Files Created/Modified

### New Files
1. **create_rental_schedules_table.sql**
   - Database migration for rental_schedules table
   - Includes foreign key constraint to bookings table

2. **app/Models/RentalScheduleModel.php**
   - Model for rental schedule operations
   - Key methods:
     - `generateSchedules($booking)` - Create schedules when booking approved
     - `getSchedulesByBooking($bookingId)` - Fetch all schedules for a booking
     - `markAsPaid($scheduleId, $paymentData)` - Mark schedule as paid
     - `updateOverdueSchedules()` - Auto-mark overdue payments
     - `getUpcomingSchedules($days)` - Get schedules due soon
     - `getOverdueSchedules()` - Get all overdue schedules
     - `cancelSchedules($bookingId)` - Cancel schedules (e.g., booking rejected)

### Modified Files
1. **app/Controllers/Admin.php**
   - Added `RentalScheduleModel` import and initialization
   - Updated `approveBooking()` method to generate schedules automatically
   - Success message updated to confirm schedule generation

## Usage

### Admin Workflow
1. Admin reviews pending booking in Booking Management
2. Admin verifies payment receipt (for GCash/PayMaya)
3. Admin clicks "Approve" button
4. System:
   - Approves the booking
   - Generates monthly rental schedules
   - Shows success message: "Booking approved successfully! Monthly rental schedule has been generated."

### Future Features (To Be Implemented)
- **Payment Tracking View**: Dashboard showing all rental schedules
- **Overdue Notifications**: Email/SMS reminders for overdue payments
- **Payment Recording**: Interface for admin to mark schedules as paid
- **Tenant View**: Allow tenants to see their payment schedules
- **Reports**: Generate monthly/yearly rental payment reports
- **Auto Reminders**: Send payment reminders 3 days before due date

## Benefits

### For Admin
- Automated schedule creation (no manual tracking needed)
- Clear overview of expected rental income
- Easy tracking of paid vs pending payments
- Identification of overdue payments
- Historical payment records

### For Tenants
- Clear payment schedule
- Reminder system (planned)
- Payment history
- Receipt management

### For Business
- Better cash flow prediction
- Automated accounting
- Reduced manual errors
- Professional tenant management
- Scalable system for multiple properties

## Testing

To test the schedule generation:
```bash
php test_rental_schedule.php
```

This will:
1. Find a pending booking
2. Generate rental schedules
3. Display the generated schedules
4. Verify the system is working correctly

## Implementation Notes

### Error Handling
- Schedule generation wrapped in try-catch
- Booking approval succeeds even if schedule generation fails
- Errors logged to system error log
- Admin notified of any issues

### Performance
- Batch insert for multiple schedules (efficient)
- Indexed fields: booking_id, status, due_date
- Optimized queries for schedule retrieval

### Security
- Foreign key constraint ensures data integrity
- CASCADE delete: schedules deleted if booking deleted
- Validation in model layer
- Protected fields list defined

## Next Steps

1. **Create Admin Schedule View**
   - Display all rental schedules in a table
   - Filter by: status, tenant, pad, date range
   - Mark as paid functionality

2. **Create Tenant Schedule View**
   - Show tenant their own payment schedules
   - Upload payment receipts
   - View payment history

3. **Implement Reminders**
   - Email reminders 3 days before due
   - SMS notifications for overdue payments
   - Admin dashboard alerts

4. **Add Reports**
   - Monthly collection report
   - Overdue accounts report
   - Revenue projection report
   - Tenant payment history

## Support

For issues or questions:
- Check error logs: `writable/logs/`
- Verify table exists: `SHOW TABLES LIKE 'rental_schedules'`
- Test schedule generation: `php test_rental_schedule.php`
- Check booking status: Must be 'pending' before approval