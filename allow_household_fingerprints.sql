-- Allow multiple active fingerprints per tenant for household members
-- Run this once on existing databases

SET @index_exists := (
  SELECT COUNT(*)
  FROM information_schema.statistics
  WHERE table_schema = DATABASE()
    AND table_name = 'fingerprints'
    AND index_name = 'unique_tenant'
);

SET @sql := IF(
  @index_exists > 0,
  'ALTER TABLE `fingerprints` DROP INDEX `unique_tenant`',
  'SELECT "Index unique_tenant already removed" AS message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Optional non-unique helper index for tenant lookups
SET @tenant_status_idx_exists := (
  SELECT COUNT(*)
  FROM information_schema.statistics
  WHERE table_schema = DATABASE()
    AND table_name = 'fingerprints'
    AND index_name = 'idx_tenant_status'
);

SET @sql2 := IF(
  @tenant_status_idx_exists = 0,
  'ALTER TABLE `fingerprints` ADD INDEX `idx_tenant_status` (`tenant_id`, `status`)',
  'SELECT "Index idx_tenant_status already exists" AS message'
);

PREPARE stmt2 FROM @sql2;
EXECUTE stmt2;
DEALLOCATE PREPARE stmt2;

SELECT 'Household fingerprint support migration completed.' AS message;
