# Pads Database Structure

## Overview
This document describes the complete database structure for the `pads` table used in the Vista Living Rental Management System.

## Table: `pads`

### Primary Key
- **`id`** (INT, AUTO_INCREMENT) - Internal unique identifier

### Unique Key
- **`pad_code`** (VARCHAR(20), UNIQUE, NOT NULL) - User-friendly unique identifier
  - Example: "PAD-001", "PAD-002"
  - This is displayed as "Pad Name" in the table (first column after image)
  - Used for referencing pads throughout the system

---

## Column Mapping to Pad Management Display

### Columns Displayed in Admin & Staff Tables:

| Display Column | Database Column | Data Type | Description |
|---------------|-----------------|-----------|-------------|
| **Pad Image** | `image_url` | TEXT | URL or path to the pad image |
| **Pad Name** | `pad_code` + `pad_name` | VARCHAR | Code shown as main identifier, name as subtitle |
| **Pad Size** | `pad_size` | INT | Total area in square meters (sqm) |
| **Bathroom** | `bathroom_size` | INT | Bathroom area in square meters |
| **Bedrooms** | `bedroom_count` | INT | Number of bedrooms (0 = Studio) |
| **Capacity** | `capacity` | VARCHAR(100) | Max occupancy (e.g., "2-3 persons") |
| **Rate** | `monthly_rent` | DECIMAL(10,2) | Monthly rental rate in PHP (₱) |
| **Status** | `status` | ENUM | Available, Occupied, or Maintenance |

### Additional Columns (Used in Update Modal & Details View):

| Column Name | Data Type | Purpose |
|------------|-----------|---------|
| `description` | TEXT | Detailed pad description |
| `location` | VARCHAR(255) | Physical location/address |
| `floor_number` | INT | Building floor number |
| `suitable_for` | VARCHAR(100) | Target occupants (Students, Families, etc.) |
| `furnishing` | VARCHAR(50) | Fully Furnished, Semi-Furnished, Unfurnished |
| `has_balcony` | TINYINT(1) | 1 = Yes, 0 = No |
| `has_kitchen` | TINYINT(1) | 1 = Yes, 0 = No |
| `amenities` | TEXT | Additional features/amenities |
| `created_at` | DATETIME | Record creation timestamp |
| `updated_at` | DATETIME | Last modification timestamp |

---

## Database Indexes

For optimal performance, the following indexes are created:

1. **PRIMARY KEY** on `id` - Main table identifier
2. **UNIQUE KEY** on `pad_code` - Ensures no duplicate pad codes
3. **INDEX** on `status` - Fast filtering by availability
4. **INDEX** on `monthly_rent` - Quick price range queries
5. **INDEX** on `bedroom_count` - Filter by room count
6. **INDEX** on `floor_number` - Search by floor

---

## Field Validations

### Required Fields (NOT NULL):
- `pad_code` - Must be unique
- `pad_name` - Pad title
- `monthly_rent` - Rental rate

### Optional Fields (NULL allowed):
- All other fields have sensible defaults

### Status Values (ENUM):
- `Available` - Pad is ready for rent
- `Occupied` - Currently rented
- `Maintenance` - Under repair/maintenance

---

## Sample Data Structure

```json
{
  "id": 1,
  "pad_code": "PAD-001",
  "pad_name": "Deluxe Studio",
  "description": "Modern studio apartment with all amenities",
  "location": "Vista Living Residences, Building A",
  "monthly_rent": 15000.00,
  "pad_size": 30,
  "bathroom_size": 8,
  "bedroom_count": 0,
  "floor_number": 3,
  "capacity": "1-2 persons",
  "suitable_for": "Students, Young Professionals",
  "furnishing": "Fully Furnished",
  "has_balcony": 1,
  "has_kitchen": 1,
  "image_url": "https://example.com/pad001.jpg",
  "status": "Available",
  "created_at": "2026-03-05 10:00:00",
  "updated_at": "2026-03-05 10:00:00"
}
```

---

## Usage in PHP/CodeIgniter

### Model Query Example:
```php
// Get all available pads
$pads = $this->db->where('status', 'Available')
                 ->order_by('monthly_rent', 'ASC')
                 ->get('pads')
                 ->result_array();

// Get specific pad
$pad = $this->db->where('pad_code', 'PAD-001')
                ->get('pads')
                ->row_array();

// Update pad
$this->db->where('pad_code', 'PAD-001')
         ->update('pads', [
             'status' => 'Occupied',
             'updated_at' => date('Y-m-d H:i:s')
         ]);
```

---

## Installation Instructions

1. **Run the SQL file:**
   ```bash
   mysql -u root -p rental_db < pads_table_schema.sql
   ```

2. **Or import via phpMyAdmin:**
   - Open phpMyAdmin
   - Select `rental_db` database
   - Go to Import tab
   - Choose `pads_table_schema.sql`
   - Click "Go"

3. **Verify installation:**
   ```sql
   USE rental_db;
   DESCRIBE pads;
   SELECT COUNT(*) FROM pads;
   ```

---

## Notes

- **Image Uploads**: Currently using URLs. For file uploads, consider creating an `uploads/pads/` directory and storing relative paths.
- **Capacity vs Suitable For**: Both fields exist for flexibility. Use `capacity` for numbers, `suitable_for` for descriptions.
- **Status Management**: Consider adding triggers to automatically update status when bookings are created/ended.
- **Soft Deletes**: Consider adding `deleted_at` column if you want to keep historical data instead of hard deletes.

---

## Maintenance

### Regular Tasks:
1. **Backup database** regularly
2. **Update image URLs** if hosting changes
3. **Review occupancy status** periodically
4. **Archive old records** if needed

### Performance:
- Current indexes support fast queries up to 10,000+ records
- Consider partitioning by `status` for very large datasets
- Monitor `updated_at` for recent changes

---

## Related Tables

The `pads` table connects to:
- **bookings** - Through `pad_id` or `pad_code`
- **rentals** - Active rental agreements
- **tenants** - Via bookings/rentals
- **payments** - Rental payments tracking

Make sure foreign key relationships are properly set up for data integrity.
