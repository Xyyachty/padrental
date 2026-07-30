-- Create table for tracking monthly rent changes per pad
-- This version avoids FK errno 150 by aligning with the actual pads.id type.

USE `rental_db`;

CREATE TABLE IF NOT EXISTS `pad_price_history` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `pad_id` INT(11) NOT NULL,
    `pad_code` VARCHAR(50) DEFAULT NULL,
    `old_price` DECIMAL(10,2) NOT NULL,
    `new_price` DECIMAL(10,2) NOT NULL,
    `changed_by_user_id` INT(11) DEFAULT NULL,
    `changed_by_name` VARCHAR(150) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pad_price_history_pad_id` (`pad_id`),
    KEY `idx_pad_price_history_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Foreign keys require InnoDB on both tables.
ALTER TABLE `pads` ENGINE=InnoDB;
ALTER TABLE `pad_price_history` ENGINE=InnoDB;

-- Match pad_price_history.pad_id datatype exactly with pads.id (e.g., int(11) unsigned).
SET @pad_id_col_type = (
    SELECT COLUMN_TYPE
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'pads'
      AND COLUMN_NAME = 'id'
    LIMIT 1
);

SET @sql = CONCAT('ALTER TABLE `pad_price_history` MODIFY COLUMN `pad_id` ', @pad_id_col_type, ' NOT NULL');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Recreate FK safely in case it partially existed.
SET @fk_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'pad_price_history'
      AND CONSTRAINT_NAME = 'fk_pad_price_history_pad'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);

SET @drop_fk_sql = IF(
    @fk_exists > 0,
    'ALTER TABLE `pad_price_history` DROP FOREIGN KEY `fk_pad_price_history_pad`',
    'SELECT 1'
);
PREPARE stmt2 FROM @drop_fk_sql;
EXECUTE stmt2;
DEALLOCATE PREPARE stmt2;

ALTER TABLE `pad_price_history`
    ADD CONSTRAINT `fk_pad_price_history_pad`
    FOREIGN KEY (`pad_id`) REFERENCES `pads` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE;
