-- ============================================
-- PADS TABLE - SIMPLE & CLEAN
-- Vista Living Rental Management System
-- Only fields needed for table display
-- ============================================

USE rental_db;

-- Create pads table with only essential fields
CREATE TABLE IF NOT EXISTS `pads` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `pad_code` VARCHAR(50) NOT NULL,
  `pad_name` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `monthly_rent` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `capacity` VARCHAR(100) DEFAULT NULL,
  `pad_size` INT(11) DEFAULT NULL,
  `bathroom_size` INT(11) DEFAULT NULL,
  `bedroom_count` INT(11) DEFAULT 0,
  `image_url` TEXT DEFAULT NULL,
  `status` VARCHAR(20) DEFAULT 'available',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_pad_code` (`pad_code`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Done! Clean and simple - only what you see in the table.
