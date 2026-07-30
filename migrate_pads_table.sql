-- ========================================
-- SAFE PADS TABLE UPDATE MIGRATION
-- Vista Living Rental Management System
-- This script safely adds missing columns without losing existing data
-- Matches the current database structure shown in phpMyAdmin
-- ========================================

USE rental_db;

-- ========================================
-- 1. Ensure the pads table exists
-- ========================================

CREATE TABLE IF NOT EXISTS `pads` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `pad_code` VARCHAR(50) NOT NULL,
  `pad_name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_pad_code` (`pad_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ========================================
-- 1a. Modify pad_code if it's VARCHAR(20)
-- ========================================

SET @query = IF(
    (SELECT CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'pad_code') = 20,
    'ALTER TABLE pads MODIFY COLUMN pad_code VARCHAR(50) NOT NULL COMMENT "Unique identifier (e.g., A1, A2, B1)"',
    'SELECT "Column pad_code already correct size"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ========================================
-- 2. Add columns if they don't exist
-- ========================================

-- Description
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'description') = 0,
    'ALTER TABLE pads ADD COLUMN description TEXT DEFAULT NULL COMMENT "Detailed description of the pad"',
    'SELECT "Column description already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Location
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'location') = 0,
    'ALTER TABLE pads ADD COLUMN location VARCHAR(255) DEFAULT "Vista Living Residences" COMMENT "Physical location/address"',
    'SELECT "Column location already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Monthly Rent
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'monthly_rent') = 0,
    'ALTER TABLE pads ADD COLUMN monthly_rent DECIMAL(10,2) NOT NULL DEFAULT 0.00 COMMENT "Monthly rental rate in PHP"',
    'SELECT "Column monthly_rent already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Pad Size
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'pad_size') = 0,
    'ALTER TABLE pads ADD COLUMN pad_size INT(11) DEFAULT NULL COMMENT "Total pad size in square meters"',
    'SELECT "Column pad_size already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Bathroom Size
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'bathroom_size') = 0,
    'ALTER TABLE pads ADD COLUMN bathroom_size INT(11) DEFAULT NULL COMMENT "Bathroom size in square meters"',
    'SELECT "Column bathroom_size already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Bedroom Count
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'bedroom_count') = 0,
    'ALTER TABLE pads ADD COLUMN bedroom_count INT(11) DEFAULT 0 COMMENT "Number of bedrooms (0 for studio)"',
    'SELECT "Column bedroom_count already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Floor Number
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'floor_number') = 0,
    'ALTER TABLE pads ADD COLUMN floor_number INT(11) DEFAULT NULL COMMENT "Floor number in the building"',
    'SELECT "Column floor_number already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Capacity
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'capacity') = 0,
    'ALTER TABLE pads ADD COLUMN capacity VARCHAR(100) DEFAULT NULL COMMENT "Maximum occupancy"',
    'SELECT "Column capacity already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Suitable For
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'suitable_for') = 0,
    'ALTER TABLE pads ADD COLUMN suitable_for VARCHAR(100) DEFAULT NULL COMMENT "Target occupants"',
    'SELECT "Column suitable_for already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Furnishing
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'furnishing') = 0,
    'ALTER TABLE pads ADD COLUMN furnishing VARCHAR(50) DEFAULT "Semi-Furnished" COMMENT "Furnishing type"',
    'SELECT "Column furnishing already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Has Balcony
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'has_balcony') = 0,
    'ALTER TABLE pads ADD COLUMN has_balcony TINYINT(1) DEFAULT 0 COMMENT "1 = Has balcony, 0 = No balcony"',
    'SELECT "Column has_balcony already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Has Kitchen
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'has_kitchen') = 0,
    'ALTER TABLE pads ADD COLUMN has_kitchen TINYINT(1) DEFAULT 1 COMMENT "1 = Has kitchen, 0 = No kitchen"',
    'SELECT "Column has_kitchen already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Amenities
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'amenities') = 0,
    'ALTER TABLE pads ADD COLUMN amenities TEXT DEFAULT NULL COMMENT "Additional amenities"',
    'SELECT "Column amenities already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Image URL
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'image_url') = 0,
    'ALTER TABLE pads ADD COLUMN image_url TEXT DEFAULT NULL COMMENT "URL or path to pad image"',
    'SELECT "Column image_url already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Status
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'status') = 0,
    'ALTER TABLE pads ADD COLUMN status VARCHAR(20) DEFAULT "available" COMMENT "Current pad status: available, occupied, maintenance"',
    'SELECT "Column status already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Update status column if it's ENUM to VARCHAR
SET @query = IF(
    (SELECT DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'status') = 'enum',
    'ALTER TABLE pads MODIFY COLUMN status VARCHAR(20) DEFAULT "available" COMMENT "Current pad status: available, occupied, maintenance"',
    'SELECT "Column status already VARCHAR"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Created At
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'created_at') = 0,
    'ALTER TABLE pads ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT "Record creation timestamp"',
    'SELECT "Column created_at already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Updated At
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND column_name = 'updated_at') = 0,
    'ALTER TABLE pads ADD COLUMN updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT "Last update timestamp"',
    'SELECT "Column updated_at already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ========================================
-- 3. Add indexes if they don't exist
-- ========================================

-- Index on status
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND index_name = 'idx_status') = 0,
    'ALTER TABLE pads ADD INDEX idx_status (status)',
    'SELECT "Index idx_status already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Index on monthly_rent
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND index_name = 'idx_monthly_rent') = 0,
    'ALTER TABLE pads ADD INDEX idx_monthly_rent (monthly_rent)',
    'SELECT "Index idx_monthly_rent already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Index on bedroom_count
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND index_name = 'idx_bedroom_count') = 0,
    'ALTER TABLE pads ADD INDEX idx_bedroom_count (bedroom_count)',
    'SELECT "Index idx_bedroom_count already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Index on floor_number
SET @query = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
     WHERE table_schema = DATABASE() 
     AND table_name = 'pads' 
     AND index_name = 'idx_floor_number') = 0,
    'ALTER TABLE pads ADD INDEX idx_floor_number (floor_number)',
    'SELECT "Index idx_floor_number already exists"'
);
PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ========================================
-- 4. Verification
-- ========================================

-- Show table structure
DESCRIBE pads;

-- Count records
SELECT COUNT(*) AS total_pads FROM pads;

-- Summary by status
SELECT 
    status, 
    COUNT(*) AS count,
    MIN(monthly_rent) AS min_rent,
    MAX(monthly_rent) AS max_rent,
    AVG(monthly_rent) AS avg_rent
FROM pads 
GROUP BY status;

-- Display success message
SELECT 'Pads table migration completed successfully!' AS result;
