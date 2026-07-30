-- Create rental_schedules table for monthly payment tracking
CREATE TABLE IF NOT EXISTS `rental_schedules` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) unsigned NOT NULL,
  `tenant_name` varchar(100) NOT NULL,
  `tenant_email` varchar(100) NOT NULL,
  `pad_id` varchar(10) NOT NULL,
  `month_number` int(11) NOT NULL COMMENT 'Month number (1, 2, 3...)',
  `due_date` date NOT NULL COMMENT 'Monthly payment due date',
  `amount` decimal(10,2) NOT NULL COMMENT 'Monthly rent amount',
  `status` enum('pending','paid','overdue','pending_verification','cancelled') NOT NULL DEFAULT 'pending',
  `payment_date` date DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_reference` varchar(100) DEFAULT NULL,
  `payment_receipt` varchar(255) DEFAULT NULL COMMENT 'Payment receipt filename',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `booking_id` (`booking_id`),
  KEY `status` (`status`),
  KEY `due_date` (`due_date`),
  CONSTRAINT `rental_schedules_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
