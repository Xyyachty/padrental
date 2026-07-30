-- ============================================
-- STEP 1: Migrate Customer Data from users to customers table
-- ============================================

-- Insert customers from users table to customers table (if not yet migrated)
INSERT INTO `customers` (id, email, password, first_name, last_name, contact_number, is_verified, signup_completed, status, created_at, updated_at)
SELECT id, email, password, first_name, last_name, contact_number, is_verified, signup_completed, 
       'active' as status, created_at, updated_at
FROM `users`
WHERE role = 'customer'
AND NOT EXISTS (SELECT 1 FROM customers WHERE customers.email = users.email);

SELECT 'Step 1: Customer data migrated from users to customers table' AS status;

-- ============================================
-- STEP 2: Show current database state
-- ============================================

SELECT 'Current table counts:' AS info;
SELECT 'users' as table_name, COUNT(*) as count FROM users
UNION ALL
SELECT 'customers', COUNT(*) FROM customers
UNION ALL  
SELECT 'caretakers', COUNT(*) FROM caretakers
UNION ALL
SELECT 'bookings', COUNT(*) FROM bookings;

-- ============================================
-- STEP 3: Add Foreign Key Constraints
-- ============================================

-- BOOKINGS TABLE - Add foreign key to customers
ALTER TABLE `bookings`
ADD CONSTRAINT `fk_bookings_customer`
FOREIGN KEY (`user_id`) REFERENCES `customers`(`id`)
ON DELETE SET NULL
ON UPDATE CASCADE;

SELECT 'Step 2: Foreign key added to bookings table' AS status;

-- VISITS TABLE - Add user_id column and foreign key
ALTER TABLE `visits`
ADD COLUMN IF NOT EXISTS `user_id` INT(11) UNSIGNED NULL COMMENT 'Link to customers table' AFTER `visitor_email`;

ALTER TABLE `visits`
ADD CONSTRAINT `fk_visits_customer`
FOREIGN KEY (`user_id`) REFERENCES `customers`(`id`)
ON DELETE SET NULL
ON UPDATE CASCADE;

SELECT 'Step 3: Foreign key added to visits table' AS status;

-- ============================================
-- STEP 4: Display all Foreign Keys
-- ============================================

SELECT '=== ALL FOREIGN KEYS IN DATABASE ===' AS info;

SELECT 
    TABLE_NAME as 'Table',
    CONSTRAINT_NAME as 'Constraint Name',
    COLUMN_NAME as 'Column',
    REFERENCED_TABLE_NAME as 'References Table',
    REFERENCED_COLUMN_NAME as 'References Column'
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'rental_db'
AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME;

SELECT 'All foreign keys added successfully!' AS final_status;
