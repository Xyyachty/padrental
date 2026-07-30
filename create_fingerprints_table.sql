-- Create separate fingerprints table
-- This table stores biometric fingerprint enrollments for tenants

CREATE TABLE IF NOT EXISTS `fingerprints` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenant_id` int(11) NOT NULL COMMENT 'Reference to booking ID',
  `customer_id` int(11) UNSIGNED DEFAULT NULL COMMENT 'Reference to customers.id',
  `tenant_name` varchar(255) NOT NULL,
  `pad_id` varchar(50) NOT NULL,
  `fingerprint_id` int(3) NOT NULL COMMENT 'Fingerprint sensor ID (1-127)',
  `status` enum('active','deleted') NOT NULL DEFAULT 'active',
  `enrolled_by` varchar(100) DEFAULT 'staff' COMMENT 'Who enrolled the fingerprint',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_fingerprint_id` (`fingerprint_id`, `status`),
  KEY `idx_tenant_id` (`tenant_id`),
  KEY `idx_fingerprints_customer_id` (`customer_id`),
  KEY `idx_pad_id` (`pad_id`),
  KEY `idx_fingerprint_id` (`fingerprint_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_fingerprints_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Stores biometric fingerprint enrollments';

-- Display success message
SELECT 'Fingerprints table created successfully!' AS message;

-- Show table structure
DESCRIBE fingerprints;
