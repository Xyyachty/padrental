-- ========================================
-- ENSURE PADS TABLE STRUCTURE
-- Vista Living Rental Management System
-- Creates or updates the pads table with all required columns
-- ========================================

USE rental_db;

-- Check if pads table exists, if not create it
CREATE TABLE IF NOT EXISTS `pads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pad_code` varchar(10) NOT NULL,
  `pad_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT 'Vista Living Residences',
  `monthly_rent` decimal(10,2) NOT NULL,
  `capacity` varchar(100) DEFAULT NULL,
  `pad_size` int(11) DEFAULT NULL COMMENT 'Size in square meters',
  `bathroom_size` int(11) DEFAULT NULL COMMENT 'Bathroom size in square meters',
  `bedroom_count` int(11) DEFAULT 1 COMMENT 'Number of bedrooms (0 for studio)',
  `suitable_for` varchar(100) DEFAULT NULL COMMENT 'Who the pad is suitable for',
  `floor_number` int(11) DEFAULT NULL COMMENT 'Floor number',
  `has_balcony` tinyint(1) DEFAULT 0 COMMENT '1=Yes, 0=No',
  `has_kitchen` tinyint(1) DEFAULT 1 COMMENT '1=Yes, 0=No',
  `furnishing` varchar(50) DEFAULT 'Semi-Furnished' COMMENT 'Fully Furnished, Semi-Furnished, Basic, Unfurnished',
  `image_url` text DEFAULT NULL,
  `status` enum('available','occupied','maintenance') DEFAULT 'available',
  `amenities` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pad_code` (`pad_code`),
  KEY `status` (`status`),
  KEY `monthly_rent` (`monthly_rent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- If table already exists, add missing columns (if any)
-- These will only execute if the columns don't exist

-- Add pad_size if not exists
SET @dbname = DATABASE();
SET @tablename = 'pads';
SET @columnname = 'pad_size';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' INT DEFAULT NULL COMMENT ''Size in square meters'' AFTER capacity')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add bathroom_size if not exists
SET @columnname = 'bathroom_size';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' INT DEFAULT NULL COMMENT ''Bathroom size in square meters'' AFTER pad_size')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add bedroom_count if not exists
SET @columnname = 'bedroom_count';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' INT DEFAULT 1 COMMENT ''Number of bedrooms (0 for studio)'' AFTER bathroom_size')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add suitable_for if not exists
SET @columnname = 'suitable_for';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' VARCHAR(100) DEFAULT NULL COMMENT ''Who the pad is suitable for'' AFTER bedroom_count')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add floor_number if not exists
SET @columnname = 'floor_number';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' INT DEFAULT NULL COMMENT ''Floor number'' AFTER suitable_for')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add has_balcony if not exists
SET @columnname = 'has_balcony';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' TINYINT(1) DEFAULT 0 COMMENT ''1=Yes, 0=No'' AFTER floor_number')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add has_kitchen if not exists
SET @columnname = 'has_kitchen';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' TINYINT(1) DEFAULT 1 COMMENT ''1=Yes, 0=No'' AFTER has_balcony')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add furnishing if not exists
SET @columnname = 'furnishing';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' VARCHAR(50) DEFAULT ''Semi-Furnished'' COMMENT ''Furnishing status'' AFTER has_kitchen')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Verify table structure
SHOW COLUMNS FROM pads;

-- Show current data
SELECT pad_code, pad_name, pad_size, bathroom_size, bedroom_count, capacity, monthly_rent, floor_number 
FROM pads 
ORDER BY pad_code;

SHOW CREATE TABLE pads;
