-- Notifications table for persistent user/admin/caretaker alerts
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(191) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
    recipient_role VARCHAR(50) NULL,
    recipient_email VARCHAR(191) NULL,
    recipient_user_id INT NULL,
    booking_id INT NULL,
    schedule_id INT NULL,
    pad_id VARCHAR(50) NULL,
    event_key VARCHAR(191) NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    UNIQUE KEY uq_notifications_event_key (event_key),
    INDEX idx_notifications_role_created (recipient_role, created_at),
    INDEX idx_notifications_email_created (recipient_email, created_at),
    INDEX idx_notifications_user_created (recipient_user_id, created_at),
    INDEX idx_notifications_booking (booking_id),
    INDEX idx_notifications_schedule (schedule_id),
    INDEX idx_notifications_pad (pad_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
