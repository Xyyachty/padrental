-- Clean up orphaned data and add foreign keys

-- ============================================
-- STEP 1: Clean up orphaned bookings data
-- ============================================

-- Set user_id to NULL for bookings that don't have matching customers
UPDATE `bookings` b
LEFT JOIN `customers` c ON b.user_id = c.id
SET b.user_id = NULL
WHERE b.user_id IS NOT NULL AND c.id IS NULL;

SELECT 'Orphaned booking data cleaned' AS status;

-- ============================================  
-- STEP 2: Add Foreign Key Constraints
-- ============================================

-- BOOKINGS --> CUSTOMERS
ALTER TABLE `bookings`
ADD CONSTRAINT `fk_bookings_customer`
FOREIGN KEY (`user_id`) REFERENCES `customers`(`id`)
ON DELETE SET NULL
ON UPDATE CASCADE;

SELECT 'Foreign key: bookings -> customers [ADDED]' AS status;

-- VISITS --> CUSTOMERS
ALTER TABLE `visits`
ADD COLUMN IF NOT EXISTS `user_id` INT(11) UNSIGNED NULL COMMENT 'Link to customers table' AFTER `visitor_email`;

ALTER TABLE `visits`
ADD CONSTRAINT `fk_visits_customer`
FOREIGN KEY (`user_id`) REFERENCES `customers`(`id`)
ON DELETE SET NULL
ON UPDATE CASCADE;

SELECT 'Foreign key: visits -> customers [ADDED]' AS status;

-- ============================================
-- STEP 3: Display Results
-- ============================================

SELECT '=== ALL PRIMARY KEYS ===' AS info;
SELECT 
    TABLE_NAME as 'Table',
    COLUMN_NAME as 'Primary Key',
    COLUMN_TYPE as 'Type'
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = 'rental_db'
AND COLUMN_KEY = 'PRI'
ORDER BY TABLE_NAME;

SELECT '===' AS separator;

SELECT '=== ALL FOREIGN KEYS ===' AS info;
SELECT 
    TABLE_NAME as 'Table',
    COLUMN_NAME as 'Column',
    CONCAT(REFERENCED_TABLE_NAME, '.', REFERENCED_COLUMN_NAME) as 'References'
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'rental_db'
AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME;

SELECT 'SUCCESS: Database relationships established!' AS final_message;
