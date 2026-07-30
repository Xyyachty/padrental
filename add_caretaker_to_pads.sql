-- Add caretaker_id column to pads table
-- This allows assigning caretakers to specific pads

-- Optional: uncomment and set your DB name if needed.
-- USE rental_db;

-- First create caretakers table if it doesn't exist
CREATE TABLE IF NOT EXISTS `caretakers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `status` enum('active','disabled') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`),
  KEY `idx_status` (`status`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ensure caretaker primary key type matches FK target type.
ALTER TABLE `caretakers`
  MODIFY COLUMN `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT;

-- Ensure pads table exists before trying to alter it.
SET @pads_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLES
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'pads'
);

-- Add caretaker_id column to pads table if missing
SET @has_caretaker_id := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'pads'
    AND COLUMN_NAME = 'caretaker_id'
);

SET @sql_add_column := IF(
  @pads_exists = 1 AND @has_caretaker_id = 0,
  'ALTER TABLE `pads` ADD COLUMN `caretaker_id` INT(11) NULL AFTER `status`',
  IF(@pads_exists = 0,
     'SELECT ''pads table not found. Create pads table first.'' AS message',
     'SELECT ''pads.caretaker_id already exists'' AS message')
);

PREPARE stmt_add_column FROM @sql_add_column;
EXECUTE stmt_add_column;
DEALLOCATE PREPARE stmt_add_column;

-- Align column type with caretakers.id (unsigned int) to avoid FK error 150
SET @sql_align_caretaker_type := IF(
  @pads_exists = 1,
  'ALTER TABLE `pads` MODIFY COLUMN `caretaker_id` INT(11) UNSIGNED NULL',
  'SELECT ''Skipping caretaker_id type alignment because pads table is missing.'' AS message'
);

PREPARE stmt_align_type FROM @sql_align_caretaker_type;
EXECUTE stmt_align_type;
DEALLOCATE PREPARE stmt_align_type;

-- Clean orphan caretaker references before adding FK
SET @sql_clean_orphans := IF(
  @pads_exists = 1,
  'UPDATE `pads` p LEFT JOIN `caretakers` c ON c.id = p.caretaker_id SET p.caretaker_id = NULL WHERE p.caretaker_id IS NOT NULL AND c.id IS NULL',
  'SELECT ''Skipping orphan cleanup because pads table is missing.'' AS message'
);

PREPARE stmt_clean_orphans FROM @sql_clean_orphans;
EXECUTE stmt_clean_orphans;
DEALLOCATE PREPARE stmt_clean_orphans;

-- Add index for caretaker_id if missing
SET @has_caretaker_idx := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'pads'
    AND INDEX_NAME = 'idx_caretaker_id'
);

SET @sql_add_index := IF(
  @pads_exists = 1 AND @has_caretaker_idx = 0,
  'ALTER TABLE `pads` ADD INDEX `idx_caretaker_id` (`caretaker_id`)',
  IF(@pads_exists = 0,
     'SELECT ''Skipping index creation because pads table is missing.'' AS message',
     'SELECT ''Index idx_caretaker_id already exists'' AS message')
);

PREPARE stmt_add_index FROM @sql_add_index;
EXECUTE stmt_add_index;
DEALLOCATE PREPARE stmt_add_index;

-- Add foreign key relation pads.caretaker_id -> caretakers.id if missing
SET @has_caretaker_fk := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'pads'
    AND COLUMN_NAME = 'caretaker_id'
    AND REFERENCED_TABLE_NAME = 'caretakers'
    AND REFERENCED_COLUMN_NAME = 'id'
);

SET @sql_add_fk := IF(
  @pads_exists = 1 AND @has_caretaker_fk = 0,
  'ALTER TABLE `pads` ADD CONSTRAINT `fk_pads_caretaker` FOREIGN KEY (`caretaker_id`) REFERENCES `caretakers`(`id`) ON DELETE SET NULL ON UPDATE CASCADE',
  IF(@pads_exists = 0,
     'SELECT ''Skipping FK creation because pads table is missing.'' AS message',
     'SELECT ''Foreign key for pads.caretaker_id already exists'' AS message')
);

PREPARE stmt_add_fk FROM @sql_add_fk;
EXECUTE stmt_add_fk;
DEALLOCATE PREPARE stmt_add_fk;

-- Final status
SELECT 'Caretaker-to-pad database relation is ready.' AS message;
