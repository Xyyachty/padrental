-- Migration: Add username and status columns to users table
-- This migration adds support for caretaker management

-- Add username column if it doesn't exist
ALTER TABLE `users` 
ADD COLUMN IF NOT EXISTS `username` VARCHAR(100) NULL UNIQUE AFTER `email`,
ADD INDEX `idx_username` (`username`);

-- Add status column if it doesn't exist (for enabling/disabling accounts)
ALTER TABLE `users` 
ADD COLUMN IF NOT EXISTS `status` ENUM('active', 'disabled') NOT NULL DEFAULT 'active' AFTER `role`,
ADD INDEX `idx_status` (`status`);

-- Optional: Set default status for existing users
UPDATE `users` SET `status` = 'active' WHERE `status` IS NULL;

-- Display message
SELECT 'Migration completed: username and status columns added to users table' AS message;
