# Role-Based Authentication System - Setup Guide

## Overview
This application now has a comprehensive role-based authentication system with three user roles:
- **Admin**: Full access to admin dashboard and management features
- **Staff**: Access to staff dashboard and operational features
- **Customer**: Access to customer portal (requires signup completion via booking)

## Database Setup

### Step 1: Configure Database Connection
1. Open `app/Config/Database.php`
2. Update the database connection settings:
```php
public array $default = [
    'hostname' => 'localhost',
    'username' => 'your_username',
    'password' => 'your_password',
    'database' => 'your_database_name',
    'DBDriver' => 'MySQLi',
    // ... other settings
];
```

### Step 2: Run Database Migration
Run the following command to create the users table:
```bash
php spark migrate
```

This will create the `users` table with the following structure:
- id (Primary Key)
- email (Unique)
- password (Hashed)
- first_name
- last_name
- contact_number
- role (admin, staff, customer)
- is_verified
- signup_completed
- created_at
- updated_at

## Default User Accounts

The migration automatically creates two default accounts:

### Admin Account
- **Email**: admin@vistaliving.com
- **Password**: admin123
- **Role**: admin

### Staff Account
- **Email**: staff@vistaliving.com
- **Password**: staff123
- **Role**: staff

## User Flows

### 1. Admin Login Flow
1. Navigate to `/login`
2. Login with admin credentials
3. Automatically redirected to `/admin/dashboard`
4. Has full access to all admin features

### 2. Staff Login Flow
1. Navigate to `/login`
2. Login with staff credentials
3. Automatically redirected to `/staff/dashboard`
4. Has access to staff operational features

### 3. Customer Signup & Login Flow
1. Navigate to `/signup`
2. Fill out registration form (email, name, contact, password)
3. Submit form - account is created with role "customer"
4. Automatically logged in and redirected to `/customer/booking`
5. **IMPORTANT**: Customer must complete a booking to gain full access
6. After submitting booking, `signup_completed` is set to true
7. Customer can now access all customer portal features

### 4. Customer Returning Login Flow
1. Customer logs in at `/login`
2. System checks `signup_completed` status
3. If completed: Redirected to `/customer/home`
4. If not completed: Redirected to `/customer/booking` to complete signup

## Authentication Components

### Models
- **UserModel** (`app/Models/UserModel.php`)
  - Handles user CRUD operations
  - Password hashing
  - User validation
  - Signup status management

### Controllers
- **Auth Controller** (`app/Controllers/Auth.php`)
  - `login()`: Processes login and role-based redirection
  - `signup()`: Handles customer registration
  - `logout()`: Destroys session and redirects to home
  - `completeSignup()`: Marks customer signup as completed

### Filters
- **AuthFilter** (`app/Filters/AuthFilter.php`)
  - Basic authentication check (user logged in)
  
- **AdminFilter** (`app/Filters/AdminFilter.php`)
  - Ensures user has admin role
  - Protects all `/admin/*` routes
  
- **StaffFilter** (`app/Filters/StaffFilter.php`)
  - Ensures user has staff role
  - Protects all `/staff/*` routes
  
- **CustomerFilter** (`app/Filters/CustomerFilter.php`)
  - Ensures user has customer role
  - Checks signup completion status
  - Allows access to `/customer/booking` even if signup not completed
  - Redirects to booking page if signup not completed
  - Protects all `/customer/*` and `/tenants/*` routes

### Routes Configuration
All routes are now protected with appropriate filters:
```php
// Admin routes use 'admin' filter
$routes->group('admin', ['filter' => 'admin'], function($routes) { ... });

// Staff routes use 'staff' filter
$routes->group('staff', ['filter' => 'staff'], function($routes) { ... });

// Customer routes use 'customer' filter
$routes->group('customer', ['filter' => 'customer'], function($routes) { ... });
```

## Session Data Structure

When a user logs in, the following session data is set:
```php
[
    'user_id' => 1,
    'user_email' => 'user@example.com',
    'user_name' => 'John Doe',
    'user_first_name' => 'John',
    'user_last_name' => 'Doe',
    'user_role' => 'customer', // or 'admin' or 'staff'
    'signup_completed' => 1, // 0 or 1
    'is_logged_in' => true
]
```

## Security Features

1. **Password Hashing**: All passwords are hashed using PHP's `password_hash()` with `PASSWORD_DEFAULT`
2. **Email Uniqueness**: Email addresses must be unique across all users
3. **Role-Based Access Control**: Each route is protected by appropriate filters
4. **Signup Completion Check**: Customers must complete booking before accessing full features
5. **Session-Based Authentication**: Uses CodeIgniter's session library
6. **Remember Me**: Optional "remember me" cookie for persistent login

## Testing the System

### Test Admin Access
1. Go to `/login`
2. Enter: admin@vistaliving.com / admin123
3. Verify redirect to `/admin/dashboard`
4. Try accessing `/staff` - should be denied
5. Try accessing `/customer` - should be denied

### Test Staff Access
1. Go to `/login`
2. Enter: staff@vistaliving.com / staff123
3. Verify redirect to `/staff/dashboard`
4. Try accessing `/admin` - should be denied
5. Try accessing `/customer` - should be denied

### Test Customer Signup & Booking Flow
1. Go to `/signup`
2. Register a new customer account
3. Verify redirect to `/customer/booking`
4. Try accessing `/customer/home` - should redirect back to booking
5. Submit a booking
6. Verify `signup_completed` is set to true
7. Now `/customer/home` and other pages should be accessible

### Test Customer Login (After Signup Completion)
1. Logout
2. Login with customer credentials
3. Verify redirect to `/customer/home` (not booking page)
4. All customer features should be accessible

## Customization

### Adding New Roles
1. Update the migration to add new role to ENUM
2. Create a new filter (e.g., `ManagerFilter.php`)
3. Register filter in `app/Config/Filters.php`
4. Create routes group with the new filter
5. Update Auth controller's `redirectByRole()` method

### Changing Default Credentials
Edit the migration file before running it:
```php
// In app/Database/Migrations/2026-02-10-000001_CreateUsersTable.php
$this->db->table('users')->insertBatch([
    [
        'email' => 'youradmin@example.com',
        'password' => password_hash('yourpassword', PASSWORD_DEFAULT),
        // ...
    ]
]);
```

### Email Verification
To implement email verification:
1. Set `is_verified` to 0 for new signups
2. Send verification email with token
3. Create verification route and method
4. Update filters to check `is_verified` status

## Troubleshooting

### "Please log in to access this page"
- Session not set or expired
- Clear browser cookies and login again
- Check that CodeIgniter sessions are configured correctly

### "You do not have permission to access this page"
- User role doesn't match the required role for the route
- Check session data: `print_r(session()->get())`
- Verify user role in database

### Customer stuck on booking page
- `signup_completed` is still 0
- Ensure booking submission calls `updateSignupStatus()`
- Check if booking was saved successfully

### Migration fails
- Check database connection in `app/Config/Database.php`
- Ensure MySQL service is running
- Check for existing `users` table (drop it if needed)
- Run: `php spark migrate:rollback` then `php spark migrate`

## Additional Notes

- Old `process_login.php` file is no longer used and can be deleted
- All authentication now goes through the CodeIgniter framework
- Sessions are managed by CodeIgniter's session library
- CSRF protection can be enabled in `app/Config/Filters.php` if needed
- Remember to update `.env` file with proper database credentials

## Contact & Support

For issues or questions about the authentication system, refer to:
- CodeIgniter 4 Documentation: https://codeigniter.com/user_guide/
- Session Library: https://codeigniter.com/user_guide/libraries/sessions.html
- Security: https://codeigniter.com/user_guide/concepts/security.html
