-- Create Access Logs Table for Door Access System
-- Run this in phpMyAdmin or MySQL

CREATE TABLE IF NOT EXISTS `access_logs` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` varchar(20) DEFAULT NULL,
  `customer_id` int(11) UNSIGNED DEFAULT NULL,
  `tenant_name` varchar(255) DEFAULT NULL,
  `pad_id` varchar(20) DEFAULT NULL,
  `fingerprint_record_id` int(11) DEFAULT NULL,
  `pin` varchar(10) DEFAULT NULL,
  `status` enum('granted','denied') NOT NULL DEFAULT 'granted',
  `access_type` enum('keypad','card','app','fingerprint') NOT NULL DEFAULT 'keypad',
  `access_date` date NOT NULL,
  `access_time` time NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tenant_id` (`tenant_id`),
  KEY `idx_access_logs_customer_id` (`customer_id`),
  KEY `pad_id` (`pad_id`),
  KEY `idx_access_logs_fingerprint_record_id` (`fingerprint_record_id`),
  KEY `access_date` (`access_date`),
  KEY `status` (`status`),
  CONSTRAINT `fk_access_logs_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_access_logs_fingerprint_record` FOREIGN KEY (`fingerprint_record_id`) REFERENCES `fingerprints` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
