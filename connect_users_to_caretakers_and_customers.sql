-- Connect customers and caretakers to users table via user_id
-- Safe to run multiple times.

SET @db_name = DATABASE();

-- Ensure customers.user_id exists and type is aligned
SET @customers_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLES
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'customers'
);

SET @customer_user_id_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'customers'
    AND COLUMN_NAME = 'user_id'
);

SET @sql_add_customer_user_id := IF(
  @customers_exists = 1 AND @customer_user_id_exists = 0,
  'ALTER TABLE `customers` ADD COLUMN `user_id` INT(11) UNSIGNED NULL AFTER `id`',
  'SELECT ''customers.user_id already exists or customers table is missing'' AS message'
);
PREPARE stmt_add_customer_user_id FROM @sql_add_customer_user_id;
EXECUTE stmt_add_customer_user_id;
DEALLOCATE PREPARE stmt_add_customer_user_id;

SET @sql_align_customer_user_id := IF(
  @customers_exists = 1,
  'ALTER TABLE `customers` MODIFY COLUMN `user_id` INT(11) UNSIGNED NULL',
  'SELECT ''Skipping customers user_id type alignment.'' AS message'
);
PREPARE stmt_align_customer_user_id FROM @sql_align_customer_user_id;
EXECUTE stmt_align_customer_user_id;
DEALLOCATE PREPARE stmt_align_customer_user_id;

-- Ensure caretakers.user_id exists and type is aligned
SET @caretakers_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLES
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'caretakers'
);

SET @caretaker_user_id_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'caretakers'
    AND COLUMN_NAME = 'user_id'
);

SET @sql_add_caretaker_user_id := IF(
  @caretakers_exists = 1 AND @caretaker_user_id_exists = 0,
  'ALTER TABLE `caretakers` ADD COLUMN `user_id` INT(11) UNSIGNED NULL AFTER `id`',
  'SELECT ''caretakers.user_id already exists or caretakers table is missing'' AS message'
);
PREPARE stmt_add_caretaker_user_id FROM @sql_add_caretaker_user_id;
EXECUTE stmt_add_caretaker_user_id;
DEALLOCATE PREPARE stmt_add_caretaker_user_id;

SET @sql_align_caretaker_user_id := IF(
  @caretakers_exists = 1,
  'ALTER TABLE `caretakers` MODIFY COLUMN `user_id` INT(11) UNSIGNED NULL',
  'SELECT ''Skipping caretakers user_id type alignment.'' AS message'
);
PREPARE stmt_align_caretaker_user_id FROM @sql_align_caretaker_user_id;
EXECUTE stmt_align_caretaker_user_id;
DEALLOCATE PREPARE stmt_align_caretaker_user_id;

-- Backfill links using existing users by email and role
UPDATE customers c
JOIN users u ON u.email = c.email
SET c.user_id = u.id
WHERE c.user_id IS NULL
  AND u.role = 'customer';

UPDATE caretakers c
JOIN users u ON u.email = c.email
SET c.user_id = u.id
WHERE c.user_id IS NULL
  AND u.role = 'staff';

-- Create missing users from customers
INSERT INTO users (
  email,
  password,
  first_name,
  last_name,
  contact_number,
  role,
  is_verified,
  signup_completed,
  created_at,
  updated_at
)
SELECT
  c.email,
  c.password,
  c.first_name,
  c.last_name,
  c.contact_number,
  'customer' AS role,
  c.is_verified,
  c.signup_completed,
  COALESCE(c.created_at, NOW()) AS created_at,
  COALESCE(c.updated_at, NOW()) AS updated_at
FROM customers c
LEFT JOIN users u ON u.email = c.email
WHERE c.user_id IS NULL
  AND u.id IS NULL;

-- Create missing users from caretakers
INSERT INTO users (
  email,
  password,
  first_name,
  last_name,
  contact_number,
  role,
  is_verified,
  signup_completed,
  created_at,
  updated_at
)
SELECT
  c.email,
  c.password,
  c.first_name,
  c.last_name,
  c.contact_number,
  'staff' AS role,
  1 AS is_verified,
  1 AS signup_completed,
  COALESCE(c.created_at, NOW()) AS created_at,
  COALESCE(c.updated_at, NOW()) AS updated_at
FROM caretakers c
LEFT JOIN users u ON u.email = c.email
WHERE c.user_id IS NULL
  AND u.id IS NULL;

-- Link any remaining rows by email
UPDATE customers c
JOIN users u ON u.email = c.email
SET c.user_id = u.id
WHERE c.user_id IS NULL;

UPDATE caretakers c
JOIN users u ON u.email = c.email
SET c.user_id = u.id
WHERE c.user_id IS NULL;

-- Add unique indexes
SET @has_uq_customers_user_id := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'customers'
    AND INDEX_NAME = 'uq_customers_user_id'
);

SET @sql_add_uq_customers_user_id := IF(
  @customers_exists = 1 AND @has_uq_customers_user_id = 0,
  'ALTER TABLE `customers` ADD UNIQUE KEY `uq_customers_user_id` (`user_id`)',
  'SELECT ''uq_customers_user_id already exists or customers table is missing'' AS message'
);
PREPARE stmt_add_uq_customers_user_id FROM @sql_add_uq_customers_user_id;
EXECUTE stmt_add_uq_customers_user_id;
DEALLOCATE PREPARE stmt_add_uq_customers_user_id;

SET @has_uq_caretakers_user_id := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'caretakers'
    AND INDEX_NAME = 'uq_caretakers_user_id'
);

SET @sql_add_uq_caretakers_user_id := IF(
  @caretakers_exists = 1 AND @has_uq_caretakers_user_id = 0,
  'ALTER TABLE `caretakers` ADD UNIQUE KEY `uq_caretakers_user_id` (`user_id`)',
  'SELECT ''uq_caretakers_user_id already exists or caretakers table is missing'' AS message'
);
PREPARE stmt_add_uq_caretakers_user_id FROM @sql_add_uq_caretakers_user_id;
EXECUTE stmt_add_uq_caretakers_user_id;
DEALLOCATE PREPARE stmt_add_uq_caretakers_user_id;

-- Add foreign keys
SET @has_fk_customers_user_id := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'customers'
    AND CONSTRAINT_NAME = 'fk_customers_user_id'
    AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);

SET @sql_add_fk_customers_user_id := IF(
  @customers_exists = 1 AND @has_fk_customers_user_id = 0,
  'ALTER TABLE `customers` ADD CONSTRAINT `fk_customers_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE',
  'SELECT ''fk_customers_user_id already exists or customers table is missing'' AS message'
);
PREPARE stmt_add_fk_customers_user_id FROM @sql_add_fk_customers_user_id;
EXECUTE stmt_add_fk_customers_user_id;
DEALLOCATE PREPARE stmt_add_fk_customers_user_id;

SET @has_fk_caretakers_user_id := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'caretakers'
    AND CONSTRAINT_NAME = 'fk_caretakers_user_id'
    AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);

SET @sql_add_fk_caretakers_user_id := IF(
  @caretakers_exists = 1 AND @has_fk_caretakers_user_id = 0,
  'ALTER TABLE `caretakers` ADD CONSTRAINT `fk_caretakers_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE',
  'SELECT ''fk_caretakers_user_id already exists or caretakers table is missing'' AS message'
);
PREPARE stmt_add_fk_caretakers_user_id FROM @sql_add_fk_caretakers_user_id;
EXECUTE stmt_add_fk_caretakers_user_id;
DEALLOCATE PREPARE stmt_add_fk_caretakers_user_id;

SELECT 'Done: users table is now linked to customers and caretakers.' AS message;
