# Vista Living - Pad Rental Booking System

## Overview
This booking system allows customers to browse available pads and submit booking requests. Admins can then approve or reject these bookings through the admin panel.

## Features

### Customer Features (Tenants)
- **Navigation Sidebar**: Access all features through a convenient sidebar menu
  - Click the blue menu button (☰) in the top-left corner to open
- **Browse Pads**: View all 10 available pads with details
- **Book a Pad**: Submit booking requests with personal information
- **Track Bookings**: View status of all submitted bookings (Pending/Approved/Rejected)

### Admin Features
- **View All Bookings**: See all booking requests in one place
- **Filter Bookings**: Filter by status (All, Pending, Approved, Rejected)
- **Approve Bookings**: Accept tenant booking requests
- **Reject Bookings**: Decline bookings with a reason/note
- **Delete Bookings**: Remove bookings from the system

## Data Storage
All booking data is stored in JSON format at:
```
writable/data/bookings.json
```

No database configuration is required!

## How to Use

### For Customers (Tenants)
1. Visit: `http://localhost/Rental/tenants/pads`
2. Click on any pad to view details
3. Click "Book Now" to submit a booking request
4. Fill in your information and submit
   - **Note**: Rental duration must be between 6 and 12 months
5. Check "My Bookings" from the sidebar to track status

### For Admins
1. Visit: `http://localhost/Rental/admin/bookings`
2. View all pending booking requests
3. Click "Approve" to accept a booking
4. Click "Reject" to decline (provide a reason)
5. Tenants will see the status update in their bookings page

## File Structure
```
app/
├── Controllers/
│   ├── Tenants.php       # Tenant booking controllers
│   └── Admin.php         # Admin booking management
├── Models/
│   └── BookingModel.php  # JSON-based booking storage
└── Views/
    ├── Tenants/
    │   ├── sidebar.php   # Navigation sidebar component
    │   ├── pads.php      # Browse pads
    │   ├── booking.php   # Booking form
    │   └── mybookings.php # Track booking status
    └── Admin/
        └── bookings.php  # Admin booking management

writable/
└── data/
    └── bookings.json     # All booking data stored here
```

## Routes
### Tenant Routes
- `/tenants/pads` - Browse available pads
- `/tenants/booking` - Submit a new booking
- `/tenants/bookings` - View my bookings

### Admin Routes
- `/admin/bookings` - Manage all bookings
- `/admin/booking/approve/{id}` - Approve a booking
- `/admin/booking/reject/{id}` - Reject a booking
- `/admin/booking/delete/{id}` - Delete a booking

## Booking Status Flow
1. **Pending**: Customer submits booking → Admin reviews
2. **Approved**: Admin accepts → Customer can proceed to payment
3. **Rejected**: Admin declines → Customer sees reason

## Notes
- The sidebar appears on all tenant pages
- Booking data persists in JSON format
- No database setup required
- Admin notes are visible to customers when bookings are rejected
