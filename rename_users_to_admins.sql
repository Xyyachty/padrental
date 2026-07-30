-- Rename users table to admins table
-- Since users table now only contains admin users, it makes sense to rename it

-- First, create the new admins table with the same structure
CREATE TABLE IF NOT EXISTS `admins` LIKE `users`;

-- Copy all data from users to admins (only admin users)
INSERT INTO `admins` SELECT * FROM `users` WHERE role = 'admin';

-- Optional: If you want to drop the old users table after verifying data
-- DROP TABLE IF EXISTS `users`;

-- Display success message
SELECT 'Users table renamed to admins table successfully!' AS message;
SELECT 'IMPORTANT: Verify data in admins table before dropping users table!' AS warning;
