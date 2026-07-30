-- Add Foreign Key Constraints to All Tables
-- This ensures data integrity and proper relationships between tables

-- ============================================
-- 1. BOOKINGS TABLE - Add Foreign Keys
-- ============================================

-- Add foreign key to customers table
ALTER TABLE `bookings`
ADD CONSTRAINT `fk_bookings_customer`
FOREIGN KEY (`user_id`) REFERENCES `customers`(`id`)
ON DELETE SET NULL
ON UPDATE CASCADE;

-- Note: pad_id should reference pads table if it exists
-- Uncomment if pads table has proper structure:
-- ALTER TABLE `bookings`
-- ADD CONSTRAINT `fk_bookings_pad`
-- FOREIGN KEY (`pad_id`) REFERENCES `pads`(`id`)
-- ON DELETE RESTRICT
-- ON UPDATE CASCADE;

-- ============================================
-- 2. VISITS TABLE - Add Foreign Keys
-- ============================================

-- Check if visits table has user_id column
ALTER TABLE `visits`
ADD COLUMN IF NOT EXISTS `user_id` INT(11) UNSIGNED NULL COMMENT 'Link to customers table' AFTER `visitor_email`;

-- Add foreign key to customers table
ALTER TABLE `visits`
ADD CONSTRAINT `fk_visits_customer`
FOREIGN KEY (`user_id`) REFERENCES `customers`(`id`)
ON DELETE SET NULL
ON UPDATE CASCADE;

-- ============================================
-- 3. ACCESS_LOGS TABLE - Add Foreign Keys
-- ============================================

-- Modify tenant_id to be integer to match customers.id
-- First, need to update data type
ALTER TABLE `access_logs`
MODIFY COLUMN `tenant_id` INT(11) UNSIGNED NULL;

-- Add foreign key to customers table
ALTER TABLE `access_logs`
ADD CONSTRAINT `fk_access_logs_customer`
FOREIGN KEY (`tenant_id`) REFERENCES `customers`(`id`)
ON DELETE SET NULL
ON UPDATE CASCADE;

-- ============================================
-- Display Results
-- ============================================

SELECT 'Foreign key constraints added successfully!' AS message;

-- Show all foreign keys in the database
SELECT 
    TABLE_NAME,
    CONSTRAINT_NAME,
    REFERENCED_TABLE_NAME
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'rental_db'
AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME;
