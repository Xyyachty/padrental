# Caretaker Management System Guide

## Overview
The admin can now create, view, update, and manage caretaker accounts with a **separate dedicated database table**. Caretakers are stored independently from the users table.

## What Has Been Implemented

### 1. Database Updates
- Created separate `caretakers` table with all caretaker-specific data
- Migration script: `create_caretakers_table.sql`
- Completely independent from the `users` table

### 2. Backend (Server-side)

#### New/Updated Files:
- **app/Models/CaretakerModel.php** (NEW)
  - Dedicated model for caretaker operations
  - Methods: `createCaretaker()`, `updateCaretaker()`, `getAllCaretakers()`, `getActiveCaretakers()`, `updateStatus()`, `verifyPassword()`

- **app/Controllers/Admin.php**
  - Added CaretakerModel to constructor
  - Created API endpoints:
    - `GET admin/api/caretakers` - Get all caretakers
    - `POST admin/api/caretakers/create` - Create new caretaker
    - `POST admin/api/caretakers/update/{id}` - Update caretaker
    - `POST admin/api/caretakers/toggle-status/{id}` - Enable/Disable caretaker
    - `POST admin/api/caretakers/delete/{id}` - Delete caretaker

- **app/Config/Routes.php**
  - Added routes for all caretaker API endpoints

### 3. Frontend (Client-side)

#### Updated Files:
- **app/Views/Admin/caretakers.php**
  - Dynamic loading of caretakers from database
  - AJAX-based Create, Read, Update operations
  - Enable/Disable caretaker accounts
  - Real-time table updates
  - Search functionality

### 4. Staff Access Removed
Caretaker management has been removed from all Staff views:
- Staff dashboard
- Staff bookings
- Staff tenants
- Staff pads
- Staff reports
- Staff reminders
- Staff notifications
- Staff controller (removed caretakers method)

## How to Use

### Creating a New Caretaker
1. Login as Admin
2. Go to **Manage Caretaker** page
3. Click **"Add Caretaker"** button
4. Fill in the form:
   - First Name & Last Name (required)
   - Email (required, must be unique)
   - Username (optional, must be unique if provided)
   - Contact Number (required, 10 digits)
   - Password (required, minimum 6 characters)
   - Status (Active/Disabled)
5. Click **"Save Caretaker"**

### Viewing/Editing Caretaker
1. Click **"View"** button on any caretaker row
2. Update the information as needed
3. To change password, enter a new password (min 6 characters)
4. Click **"Update"** to save changes

### Disabling/Enabling Caretaker Account
1. Click **"View"** on the caretaker
2. Click **"Disable Account"** or **"Enable Account"** button
3. Confirm the action

### Searching Caretakers
- Use the search box to filter caretakers by name, email, username, or contact number
- Search is real-time and case-insensitive

## Database Schema

### Caretakers Table (Separate Table)
```sql
CREATE TABLE caretakers (
  id INT(11) PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255) NOT NULL UNIQUE,
  username VARCHAR(100) UNIQUE,
  password VARCHAR(255) NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  contact_number VARCHAR(20) NOT NULL,
  status ENUM('active', 'disabled') DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Important**: Caretakers are now stored in their own dedicated table, completely separate from the `users` table. This allows for:
- Independent management of caretaker data
- Custom fields specific to caretakers
- Better data isolation and security
- No role conflicts with other user types

## Caretaker Account Details
- **Storage**: Caretakers are stored in a separate `caretakers` table
- **Authentication**: Independent authentication system for caretakers
- **Login**: Caretakers can login using their email or username
- **Status**: Active accounts can login, Disabled accounts cannot
- **Password**: Hashed using PHP's password_hash() with PASSWORD_DEFAULT
- **Data Isolation**: Completely separate from admin and customer data

## API Response Format

### Success Response
```json
{
  "success": true,
  "message": "Operation completed successfully",
  "data": {...}
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error message",
  "errors": {...}
}
```

## Security Features
- AJAX requests require `X-Requested-With: XMLHttpRequest` header
- All routes protected by Admin filter
- Passwords are hashed before storage
- Email and username uniqueness validation
- Form validation on both client and server side

## Testing
1. Access: `http://localhost/Rental/admin/caretakers`
2. Try creating a caretaker with:
   - Email: test.caretaker@example.com
   - Username: test.caretaker
   - Password: password123
   - First Name: Test
   - Last Name: Caretaker
   - Contact: 09123456789

3. Verify in database:
```sql
SELECT * FROM caretakers WHERE email = 'test.caretaker@example.com';
```

## Notes
- Caretakers have their own dedicated `caretakers` table
- The system uses MariaDB (comes with XAMPP)
- All timestamps are automatically managed by the database
- Contact numbers can be 10-20 characters (flexible for different formats)
- Caretakers are completely independent from the users table

## Database Architecture

**Before (Shared Table):**
```
users table: [admin, staff, customer] → All in one table
```

**After (Separate Table):**
```
users table: [admin, customer] → Users table
caretakers table: [caretakers] → Separate dedicated table
```

**Benefits:**
- ✅ Better data organization
- ✅ Independent authentication for caretakers
- ✅ Easier to add caretaker-specific fields
- ✅ No role conflicts or confusion
- ✅ Can add custom features for caretakers without affecting users table

## Troubleshooting

### If no caretakers appear:
1. Check browser console for JavaScript errors
2. Check network tab for failed API requests
3. Verify caretakers table exists: `SHOW TABLES LIKE 'caretakers';`
4. Verify table structure: `DESCRIBE caretakers;`
5. Check if admin is logged in properly

### If creation fails:
1. Check validation errors returned in the response
2. Verify database connection
3. Check if email/username is already in use
4. Ensure all required fields are filled

## Migration Files

1. **create_caretakers_table.sql** - Creates the caretakers table
2. **add_username_status_to_users.sql** - (Old file, for reference only)

To run migration manually:
```bash
Get-Content create_caretakers_table.sql | C:\xampp\mysql\bin\mysql.exe -u root rental_db
```

## Future Enhancements
- Delete caretaker functionality (currently has endpoint but no UI button)
- Bulk operations (enable/disable multiple caretakers)
- Export caretakers list to CSV/PDF
- Avatar upload for caretakers
- Activity logs for caretaker actions
