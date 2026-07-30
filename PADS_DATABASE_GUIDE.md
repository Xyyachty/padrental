# Pads MySQL Database - Admin & Staff Management Guide

## Database Structure

The `pads` table has been created in the `rental_db` database with the following structure:

```sql
CREATE TABLE pads (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pad_code VARCHAR(10) UNIQUE NOT NULL,
    pad_name VARCHAR(100) NOT NULL,
    description TEXT,
    location VARCHAR(255) DEFAULT 'Vista Living Residences',
    monthly_rent DECIMAL(10,2) NOT NULL,
    capacity VARCHAR(50) NOT NULL,
    pad_size VARCHAR(50) DEFAULT NULL COMMENT 'Size of the pad in square meters',
    bathroom_size VARCHAR(50) DEFAULT NULL COMMENT 'Size of the bathroom in square meters',
    bedroom_count INT DEFAULT 1 COMMENT 'Number of bedrooms',
    suitable_for VARCHAR(100) DEFAULT 'Couple' COMMENT 'Who the pad is suitable for',
    floor_number INT DEFAULT NULL COMMENT 'Floor number',
    has_balcony TINYINT(1) DEFAULT 0 COMMENT 'Has balcony (1=Yes, 0=No)',
    has_kitchen TINYINT(1) DEFAULT 1 COMMENT 'Has kitchen (1=Yes, 0=No)',
    furnishing ENUM('Fully Furnished', 'Semi-Furnished', 'Unfurnished') DEFAULT 'Semi-Furnished',
    image_url TEXT,
    status ENUM('available', 'occupied', 'maintenance') DEFAULT 'available',
    amenities TEXT,
    created_at DATETIME,
    updated_at DATETIME
);
```

## New Detailed Fields

All pads now include comprehensive details:

- **pad_size**: Total floor area (e.g., "28 sqm", "35 sqm")
- **bathroom_size**: Bathroom floor area (e.g., "6 sqm", "7 sqm")
- **bedroom_count**: Number of bedrooms (1 or 2)
- **suitable_for**: Who the pad is ideal for (e.g., "Couple", "Small Family, 3-4 Persons")
- **floor_number**: Which floor the pad is located on
- **has_balcony**: Boolean indicating if pad has a balcony
- **has_kitchen**: Boolean indicating if pad has a kitchen
- **furnishing**: Level of furnishing (Fully Furnished, Semi-Furnished, Unfurnished)

For detailed usage and examples, see **PAD_DETAILS_GUIDE.md**

## Sample Data

10 pads have been automatically inserted:
- A1, A2, B1, B2, C1, C2, D1, D2, E1, E2

---

## SQL Queries for Admin & Staff

### 1. View All Pads
```sql
SELECT * FROM pads ORDER BY pad_code ASC;
```

### 2. View Available Pads Only
```sql
SELECT pad_code, pad_name, monthly_rent, capacity, status 
FROM pads 
WHERE status = 'available' 
ORDER BY monthly_rent ASC;
```

### 3. View Occupied Pads
```sql
SELECT pad_code, pad_name, monthly_rent, capacity, status 
FROM pads 
WHERE status = 'occupied' 
ORDER BY pad_code ASC;
```

### 4. Update Pad Status to Occupied
```sql
UPDATE pads 
SET status = 'occupied', updated_at = NOW() 
WHERE pad_code = 'A1';
```

### 5. Update Pad Status to Available
```sql
UPDATE pads 
SET status = 'available', updated_at = NOW() 
WHERE pad_code = 'A1';
```

### 6. Update Pad Status to Maintenance
```sql
UPDATE pads 
SET status = 'maintenance', updated_at = NOW() 
WHERE pad_code = 'B2';
```

### 7. Update Pad Monthly Rent
```sql
UPDATE pads 
SET monthly_rent = 2800.00, updated_at = NOW() 
WHERE pad_code = 'A1';
```

### 8. Update Pad Description
```sql
UPDATE pads 
SET description = 'Newly renovated modern pad with stunning views', 
    updated_at = NOW() 
WHERE pad_code = 'C1';
```

### 9. Add a New Pad
```sql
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
    'Brand new luxury pad with premium amenities', 
    'Vista Living Residences', 
    3800.00, 
    'Good for 3-4', 
    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&h=600&fit=crop', 
    'available', 
    NOW(), 
    NOW()
);
```

### 10. Delete a Pad
```sql
DELETE FROM pads WHERE pad_code = 'F1';
```

### 11. Get Pads Statistics
```sql
SELECT 
    COUNT(*) as total_pads,
    SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available,
    SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) as occupied,
    SUM(CASE WHEN status = 'maintenance' THEN 1 ELSE 0 END) as maintenance
FROM pads;
```

### 12. Search Pads by Rent Range
```sql
SELECT pad_code, pad_name, monthly_rent, capacity, status 
FROM pads 
WHERE monthly_rent BETWEEN 2000 AND 3000 
ORDER BY monthly_rent ASC;
```

### 13. Find Cheapest Available Pad
```sql
SELECT pad_code, pad_name, monthly_rent, capacity 
FROM pads 
WHERE status = 'available' 
ORDER BY monthly_rent ASC 
LIMIT 1;
```

### 14. Find Most Expensive Available Pad
```sql
SELECT pad_code, pad_name, monthly_rent, capacity 
FROM pads 
WHERE status = 'available' 
ORDER BY monthly_rent DESC 
LIMIT 1;
```

### 15. Get Pads with Bookings
```sql
SELECT 
    p.pad_code, 
    p.pad_name, 
    p.monthly_rent, 
    p.status,
    COUNT(b.id) as total_bookings
FROM pads p
LEFT JOIN bookings b ON p.pad_code = b.pad_id
GROUP BY p.id
ORDER BY total_bookings DESC;
```

### 16. Get Pads with Active Tenants
```sql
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
WHERE b.status = 'approved' 
ORDER BY p.pad_code ASC;
```

### 17. Get Revenue Summary by Pad
```sql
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
```

### 18. Get Pads with Pending Visit Requests
```sql
SELECT 
    p.pad_code, 
    p.pad_name, 
    COUNT(v.id) as pending_visits
FROM pads p
LEFT JOIN visits v ON p.pad_code = v.pad_id
WHERE v.status = 'pending'
GROUP BY p.id
HAVING pending_visits > 0
ORDER BY pending_visits DESC;
```

---

## Using PHP/CodeIgniter PadModel

The system includes a `PadModel` class for easy database operations:

### In Controllers:
```php
<?php
// Load the model
$padModel = new \App\Models\PadModel();

// Get all pads
$allPads = $padModel->findAll();

// Get available pads only
$availablePads = $padModel->getAvailablePads();

// Get a specific pad by code
$pad = $padModel->getByCode('A1');

// Update pad status
$padModel->updateStatus($padId, 'occupied');

// Get statistics
$stats = $padModel->getStatistics();
// Returns: ['total' => 10, 'available' => 8, 'occupied' => 2, 'maintenance' => 0]

// Search pads
$results = $padModel->searchPads('luxury');
?>
```

---

## Integration Points

### The pads table is now connected to:

1. **Bookings Table**: `bookings.pad_id` references `pads.pad_code`
2. **Visits Table**: `visits.pad_id` references `pads.pad_code`
3. **Users Table**: Through bookings and visits (via user_id)

### Admin & Staff can now:
- ✅ View all pads in the database
- ✅ Update pad status (available/occupied/maintenance)
- ✅ Update pad prices and details
- ✅ Add new pads
- ✅ View pad occupancy and revenue
- ✅ See which pads have pending bookings
- ✅ Track pad availability

---

## Quick phpMyAdmin Access

1. Open: http://localhost/phpmyadmin
2. Select database: `rental_db`
3. Select table: `pads`
4. Use the "SQL" tab to run any queries above

---

## Migration Status

Run this command to verify the pads table was created:
```bash
php spark migrate:status
```

You should see:
```
| App | 2026-02-11-000003 | CreatePadsTable | default | 2026-02-10 19:36:26 | 3 |
```
