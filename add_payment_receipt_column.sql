-- Add payment_receipt column to rental_schedules table
-- This column stores the filename of the payment receipt/screenshot uploaded by customers

ALTER TABLE `rental_schedules` 
ADD COLUMN `payment_receipt` VARCHAR(255) NULL DEFAULT NULL AFTER `payment_reference`;

-- Update status enum to include 'pending_verification' status
ALTER TABLE `rental_schedules` 
MODIFY COLUMN `status` ENUM('pending', 'paid', 'overdue', 'pending_verification') DEFAULT 'pending';
