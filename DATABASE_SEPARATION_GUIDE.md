# Database Separation Summary

## New Database Architecture

The system now uses **three separate tables** for different user types:

### 1. **users** table - ADMINS ONLY
```sql
- id
- email
- password
- first_name
- last_name
- contact_number
- role (admin only)
- created_at
- updated_at
```

### 2. **caretakers** table - STAFF/CARETAKERS
```sql
- id
- email
- username (unique, optional)
- password
- first_name
- last_name
- contact_number
- status (active/disabled)
- created_at
- updated_at
```

### 3. **customers** table - CUSTOMERS (NEW!)
```sql
- id
- email
- password
- first_name
- last_name
- contact_number
- is_verified
- signup_completed
- status (active/disabled)
- created_at
- updated_at
```

## Benefits

✅ **Complete Separation** - Each user type has its own table  
✅ **Better Security** - Isolated authentication for each type  
✅ **Custom Fields** - Each table can have specific fields  
✅ **Easier Management** - No role conflicts or mixing  
✅ **Scalability** - Easy to add features per user type  

## How Login Works Now

The system checks all three tables in order:

1. **Check users table** → Admin found? Login as admin
2. **Check caretakers table** → Caretaker found? Login as staff
3. **Check customers table** → Customer found? Login as customer

**Login Credentials:**
- **Admins**: Email + Password
- **Caretakers**: Email/Username + Password
- **Customers**: Email + Password

## How Signup Works Now

When someone signs up:
- Creates account in **customers** table only
- Automatically set as 'customer' role
- Redirects to customer dashboard

## Database Migrations

Run these SQL files to create the tables:

```bash
# Create caretakers table
Get-Content create_caretakers_table.sql | C:\xampp\mysql\bin\mysql.exe -u root rental_db

# Create customers table
Get-Content create_customers_table.sql | C:\xampp\mysql\bin\mysql.exe -u root rental_db
```

## Updated Files

### Models
- ✅ `app/Models/CaretakerModel.php` - Handles caretaker operations
- ✅ `app/Models/CustomerModel.php` - Handles customer operations
- ⚠️ `app/Models/UserModel.php` - Now only for admins

### Controllers
- ✅ `app/Controllers/Auth.php` - Updated login/signup to check all tables
- ✅ `app/Controllers/Admin.php` - Uses CaretakerModel for staff management

### Database
- ✅ `caretakers` table created
- ✅ `customers` table created
- ℹ️ `users` table - now for admins only

## Testing

### 1. Test Customer Signup
```
1. Go to: http://localhost/Rental/signup
2. Fill in the form and submit
3. Should create account in customers table
4. Should auto-login and redirect to customer dashboard
```

### 2. Test Customer Login
```
1. Go to: http://localhost/Rental/login
2. Enter customer email/password
3. Should login successfully
4. Should redirect to customer dashboard
```

### 3. Test Caretaker Login
```
1. Create caretaker via admin panel
2. Go to: http://localhost/Rental/login
3. Enter caretaker email or username
4. Should login and redirect to staff dashboard
```

### 4. Verify Database
```sql
-- Check customers
SELECT * FROM customers;

-- Check caretakers
SELECT * FROM caretakers;

-- Check admins (users table should only have admins now)
SELECT * FROM users;
```

## Session Data

Each user type stores different session data:

**Admin:**
```php
'user_id', 'user_email', 'user_role' => 'admin', 'user_type' => 'admin'
```

**Caretaker:**
```php
'user_id', 'user_email', 'user_role' => 'staff', 'user_type' => 'caretaker'
```

**Customer:**
```php
'user_id', 'user_email', 'user_role' => 'customer', 'user_type' => 'customer', 'signup_completed'
```

## Important Notes

⚠️ **Existing Data**: If you have existing customers in the `users` table, you may need to migrate them to the `customers` table manually.

⚠️ **Booking References**: Make sure bookings and other related tables reference the correct customer IDs.

⚠️ **Session Key**: The system uses `user_type` session key to identify which table the user belongs to.

## Migration Script (Optional)

If you have existing customers in the users table, run this:

```sql
-- Migrate existing customers from users to customers table
INSERT INTO customers (email, password, first_name, last_name, contact_number, is_verified, signup_completed, status, created_at, updated_at)
SELECT email, password, first_name, last_name, contact_number, is_verified, signup_completed, 'active' as status, created_at, updated_at
FROM users
WHERE role = 'customer';

-- Optional: Remove customers from users table after verification
-- DELETE FROM users WHERE role = 'customer';
```

## Support

All three user types now work independently with their own tables:
- ✅ Admins → users table
- ✅ Caretakers → caretakers table  
- ✅ Customers → customers table

Perfect separation! 🎉
