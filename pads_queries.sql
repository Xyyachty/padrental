-- ========================================
-- PADS DATABASE - QUICK SQL REFERENCE
-- Vista Living Rental Management System
-- ========================================

-- Database: rental_db
-- Table: pads

-- ========================================
-- VIEW QUERIES
-- ========================================

-- View all pads
SELECT * FROM pads ORDER BY pad_code ASC;

-- View available pads
SELECT pad_code, pad_name, monthly_rent, capacity, status 
FROM pads 
WHERE status = 'available';

-- View occupied pads
SELECT pad_code, pad_name, monthly_rent, capacity, status 
FROM pads 
WHERE status = 'occupied';

-- Get pad statistics
SELECT 
    COUNT(*) as total_pads,
    SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available,
    SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) as occupied,
    SUM(CASE WHEN status = 'maintenance' THEN 1 ELSE 0 END) as maintenance
FROM pads;

-- ========================================
-- UPDATE PAD STATUS
-- ========================================

-- Mark pad as occupied
UPDATE pads SET status = 'occupied', updated_at = NOW() WHERE pad_code = 'A1';

-- Mark pad as available
UPDATE pads SET status = 'available', updated_at = NOW() WHERE pad_code = 'A1';

-- Mark pad as maintenance
UPDATE pads SET status = 'maintenance', updated_at = NOW() WHERE pad_code = 'A1';

-- ========================================
-- UPDATE PAD DETAILS
-- ========================================

-- Update monthly rent
UPDATE pads SET monthly_rent = 2800.00, updated_at = NOW() WHERE pad_code = 'A1';

-- Update description
UPDATE pads 
SET description = 'Newly renovated luxury pad with modern amenities', 
    updated_at = NOW() 
WHERE pad_code = 'A1';

-- Update image URL
UPDATE pads 
SET image_url = 'https://example.com/new-image.jpg', 
    updated_at = NOW() 
WHERE pad_code = 'A1';

-- Update location
UPDATE pads 
SET location = 'Vista Living Tower A', 
    updated_at = NOW() 
WHERE pad_code = 'A1';

-- ========================================
-- SEARCH QUERIES
-- ========================================

-- Search by rent range
SELECT pad_code, pad_name, monthly_rent, capacity 
FROM pads 
WHERE monthly_rent BETWEEN 2000 AND 3000 
AND status = 'available'
ORDER BY monthly_rent ASC;

-- Find cheapest available pad
SELECT pad_code, pad_name, monthly_rent 
FROM pads 
WHERE status = 'available' 
ORDER BY monthly_rent ASC 
LIMIT 1;

-- Find most expensive available pad
SELECT pad_code, pad_name, monthly_rent 
FROM pads 
WHERE status = 'available' 
ORDER BY monthly_rent DESC 
LIMIT 1;

-- ========================================
-- ADD NEW PAD
-- ========================================

INSERT INTO pads (
    pad_code, 
    pad_name, 
    description, 
    location, 
    monthly_rent, 
    capacity, 
    image_url, 
    status, 
    created_at, 
    updated_at
) VALUES (
    'F1', 
    'Pad F1', 
    'Luxury penthouse suite', 
    'Vista Living Residences', 
    5000.00, 
    'Good for 5-6', 
    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&h=600&fit=crop', 
    'available', 
    NOW(), 
    NOW()
);

-- ========================================
-- REPORTS & ANALYTICS
-- ========================================

-- Pads with bookings count
SELECT 
    p.pad_code, 
    p.pad_name, 
    p.status,
    COUNT(b.id) as total_bookings
FROM pads p
LEFT JOIN bookings b ON p.pad_code = b.pad_id
GROUP BY p.id
ORDER BY total_bookings DESC;

-- Pads with active tenants
SELECT 
    p.pad_code, 
    p.pad_name, 
    p.monthly_rent,
    b.tenant_name,
    b.tenant_email,
    b.rent_start_date,
    b.rent_end_date
FROM pads p
INNER JOIN bookings b ON p.pad_code = b.pad_id
WHERE b.status = 'approved';

-- Revenue by pad
SELECT 
    p.pad_code, 
    p.pad_name, 
    p.monthly_rent,
    COUNT(b.id) as total_bookings,
    SUM(b.amount_paid) as total_revenue
FROM pads p
LEFT JOIN bookings b ON p.pad_code = b.pad_id
WHERE b.status IN ('approved', 'completed')
GROUP BY p.id
ORDER BY total_revenue DESC;

-- Pads with pending visits
SELECT 
    p.pad_code, 
    p.pad_name, 
    COUNT(v.id) as pending_visits
FROM pads p
LEFT JOIN visits v ON p.pad_code = v.pad_id
WHERE v.status = 'pending'
GROUP BY p.id
HAVING pending_visits > 0;

-- ========================================
-- MAINTENANCE
-- ========================================

-- Delete a pad (use with caution!)
DELETE FROM pads WHERE pad_code = 'F1';

-- Reset all pads to available
UPDATE pads SET status = 'available', updated_at = NOW();

-- Backup pads data
SELECT * FROM pads INTO OUTFILE 'C:/backup/pads_backup.csv'
FIELDS TERMINATED BY ',' 
ENCLOSED BY '"'
LINES TERMINATED BY '\n';
