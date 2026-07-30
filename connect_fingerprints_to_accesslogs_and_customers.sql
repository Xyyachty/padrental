-- Connect fingerprints to access_logs and customers tables
-- Safe to run multiple times.

SET @db_name = DATABASE();

-- ========================================================
-- 1) fingerprints.customer_id
-- ========================================================
SET @fingerprints_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLES
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'fingerprints'
);

SET @customers_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLES
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'customers'
);

SET @fingerprints_customer_id_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'fingerprints'
    AND COLUMN_NAME = 'customer_id'
);

SET @sql_add_fingerprints_customer_id := IF(
  @fingerprints_exists = 1 AND @fingerprints_customer_id_exists = 0,
  'ALTER TABLE `fingerprints` ADD COLUMN `customer_id` INT(11) UNSIGNED NULL AFTER `tenant_id`',
  'SELECT ''fingerprints.customer_id already exists or fingerprints table is missing'' AS message'
);
PREPARE stmt_add_fingerprints_customer_id FROM @sql_add_fingerprints_customer_id;
EXECUTE stmt_add_fingerprints_customer_id;
DEALLOCATE PREPARE stmt_add_fingerprints_customer_id;

SET @has_idx_fingerprints_customer_id := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'fingerprints'
    AND INDEX_NAME = 'idx_fingerprints_customer_id'
);

SET @sql_add_idx_fingerprints_customer_id := IF(
  @fingerprints_exists = 1 AND @has_idx_fingerprints_customer_id = 0,
  'ALTER TABLE `fingerprints` ADD INDEX `idx_fingerprints_customer_id` (`customer_id`)',
  'SELECT ''idx_fingerprints_customer_id already exists or fingerprints table is missing'' AS message'
);
PREPARE stmt_add_idx_fingerprints_customer_id FROM @sql_add_idx_fingerprints_customer_id;
EXECUTE stmt_add_idx_fingerprints_customer_id;
DEALLOCATE PREPARE stmt_add_idx_fingerprints_customer_id;

-- Backfill fingerprints.customer_id using bookings.user_id
UPDATE fingerprints f
JOIN bookings b ON b.id = f.tenant_id
SET f.customer_id = b.user_id
WHERE f.customer_id IS NULL
  AND b.user_id IS NOT NULL;

SET @has_fk_fingerprints_customer_id := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'fingerprints'
    AND CONSTRAINT_NAME = 'fk_fingerprints_customer_id'
    AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);

SET @sql_add_fk_fingerprints_customer_id := IF(
  @fingerprints_exists = 1 AND @customers_exists = 1 AND @has_fk_fingerprints_customer_id = 0,
  'ALTER TABLE `fingerprints` ADD CONSTRAINT `fk_fingerprints_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL ON UPDATE CASCADE',
  'SELECT ''fk_fingerprints_customer_id already exists or required tables are missing'' AS message'
);
PREPARE stmt_add_fk_fingerprints_customer_id FROM @sql_add_fk_fingerprints_customer_id;
EXECUTE stmt_add_fk_fingerprints_customer_id;
DEALLOCATE PREPARE stmt_add_fk_fingerprints_customer_id;

-- ========================================================
-- 2) access_logs.customer_id + access_logs.fingerprint_record_id
-- ========================================================
SET @access_logs_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLES
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'access_logs'
);

SET @access_logs_customer_id_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'access_logs'
    AND COLUMN_NAME = 'customer_id'
);

SET @sql_add_access_logs_customer_id := IF(
  @access_logs_exists = 1 AND @access_logs_customer_id_exists = 0,
  'ALTER TABLE `access_logs` ADD COLUMN `customer_id` INT(11) UNSIGNED NULL AFTER `tenant_id`',
  'SELECT ''access_logs.customer_id already exists or access_logs table is missing'' AS message'
);
PREPARE stmt_add_access_logs_customer_id FROM @sql_add_access_logs_customer_id;
EXECUTE stmt_add_access_logs_customer_id;
DEALLOCATE PREPARE stmt_add_access_logs_customer_id;

SET @access_logs_fingerprint_record_id_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'access_logs'
    AND COLUMN_NAME = 'fingerprint_record_id'
);

SET @sql_add_access_logs_fingerprint_record_id := IF(
  @access_logs_exists = 1 AND @access_logs_fingerprint_record_id_exists = 0,
  'ALTER TABLE `access_logs` ADD COLUMN `fingerprint_record_id` INT(11) NULL AFTER `pad_id`',
  'SELECT ''access_logs.fingerprint_record_id already exists or access_logs table is missing'' AS message'
);
PREPARE stmt_add_access_logs_fingerprint_record_id FROM @sql_add_access_logs_fingerprint_record_id;
EXECUTE stmt_add_access_logs_fingerprint_record_id;
DEALLOCATE PREPARE stmt_add_access_logs_fingerprint_record_id;

-- Ensure access_type supports fingerprint values
SET @sql_align_access_type := IF(
  @access_logs_exists = 1,
  'ALTER TABLE `access_logs` MODIFY COLUMN `access_type` ENUM(''keypad'',''card'',''app'',''fingerprint'') NOT NULL DEFAULT ''keypad''',
  'SELECT ''Skipping access_type enum update because access_logs table is missing'' AS message'
);
PREPARE stmt_align_access_type FROM @sql_align_access_type;
EXECUTE stmt_align_access_type;
DEALLOCATE PREPARE stmt_align_access_type;

SET @has_idx_access_logs_customer_id := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'access_logs'
    AND INDEX_NAME = 'idx_access_logs_customer_id'
);

SET @sql_add_idx_access_logs_customer_id := IF(
  @access_logs_exists = 1 AND @has_idx_access_logs_customer_id = 0,
  'ALTER TABLE `access_logs` ADD INDEX `idx_access_logs_customer_id` (`customer_id`)',
  'SELECT ''idx_access_logs_customer_id already exists or access_logs table is missing'' AS message'
);
PREPARE stmt_add_idx_access_logs_customer_id FROM @sql_add_idx_access_logs_customer_id;
EXECUTE stmt_add_idx_access_logs_customer_id;
DEALLOCATE PREPARE stmt_add_idx_access_logs_customer_id;

SET @has_idx_access_logs_fingerprint_record_id := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'access_logs'
    AND INDEX_NAME = 'idx_access_logs_fingerprint_record_id'
);

SET @sql_add_idx_access_logs_fingerprint_record_id := IF(
  @access_logs_exists = 1 AND @has_idx_access_logs_fingerprint_record_id = 0,
  'ALTER TABLE `access_logs` ADD INDEX `idx_access_logs_fingerprint_record_id` (`fingerprint_record_id`)',
  'SELECT ''idx_access_logs_fingerprint_record_id already exists or access_logs table is missing'' AS message'
);
PREPARE stmt_add_idx_access_logs_fingerprint_record_id FROM @sql_add_idx_access_logs_fingerprint_record_id;
EXECUTE stmt_add_idx_access_logs_fingerprint_record_id;
DEALLOCATE PREPARE stmt_add_idx_access_logs_fingerprint_record_id;

-- Backfill access_logs links
UPDATE access_logs a
JOIN fingerprints f ON f.tenant_id = a.tenant_id
SET a.fingerprint_record_id = f.id
WHERE a.fingerprint_record_id IS NULL
  AND a.access_type = 'fingerprint';

UPDATE access_logs a
JOIN bookings b ON b.id = a.tenant_id
SET a.customer_id = b.user_id
WHERE a.customer_id IS NULL
  AND b.user_id IS NOT NULL;

UPDATE access_logs a
JOIN fingerprints f ON f.id = a.fingerprint_record_id
SET a.customer_id = f.customer_id
WHERE a.customer_id IS NULL
  AND f.customer_id IS NOT NULL;

SET @has_fk_access_logs_customer_id := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'access_logs'
    AND CONSTRAINT_NAME = 'fk_access_logs_customer_id'
    AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);

SET @sql_add_fk_access_logs_customer_id := IF(
  @access_logs_exists = 1 AND @customers_exists = 1 AND @has_fk_access_logs_customer_id = 0,
  'ALTER TABLE `access_logs` ADD CONSTRAINT `fk_access_logs_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL ON UPDATE CASCADE',
  'SELECT ''fk_access_logs_customer_id already exists or required tables are missing'' AS message'
);
PREPARE stmt_add_fk_access_logs_customer_id FROM @sql_add_fk_access_logs_customer_id;
EXECUTE stmt_add_fk_access_logs_customer_id;
DEALLOCATE PREPARE stmt_add_fk_access_logs_customer_id;

SET @has_fk_access_logs_fingerprint_record := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'access_logs'
    AND CONSTRAINT_NAME = 'fk_access_logs_fingerprint_record'
    AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);

SET @sql_add_fk_access_logs_fingerprint_record := IF(
  @access_logs_exists = 1 AND @fingerprints_exists = 1 AND @has_fk_access_logs_fingerprint_record = 0,
  'ALTER TABLE `access_logs` ADD CONSTRAINT `fk_access_logs_fingerprint_record` FOREIGN KEY (`fingerprint_record_id`) REFERENCES `fingerprints`(`id`) ON DELETE SET NULL ON UPDATE CASCADE',
  'SELECT ''fk_access_logs_fingerprint_record already exists or required tables are missing'' AS message'
);
PREPARE stmt_add_fk_access_logs_fingerprint_record FROM @sql_add_fk_access_logs_fingerprint_record;
EXECUTE stmt_add_fk_access_logs_fingerprint_record;
DEALLOCATE PREPARE stmt_add_fk_access_logs_fingerprint_record;

SELECT 'Done: fingerprints now connected to access_logs and customers.' AS message;
