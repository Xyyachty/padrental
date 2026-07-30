# Quick Reference: Pads Table Structure

## Summary
The `pads` table stores all information displayed in the Admin and Staff Pad Management tables.

---

## Essential Information

### Primary Key
```sql
id INT(11) PRIMARY KEY AUTO_INCREMENT
```

### Unique Identifier (Used as Pad Code)
```sql
pad_code VARCHAR(20) UNIQUE NOT NULL
```
**This is the main identifier shown in the Pad Management table**

---

## Columns Displayed in Pad Management Table

| # | Column Name | Type | Display As | Required | Example |
|---|------------|------|------------|----------|---------|
| 1 | `image_url` | TEXT | **Pad Image** | No | URL to image |
| 2 | `pad_code` | VARCHAR(20) | **Pad Name** (Code) | YES | "PAD-001" |
| 3 | `pad_name` | VARCHAR(100) | **Pad Name** (Subtitle) | YES | "Deluxe Studio" |
| 4 | `pad_size` | INT | **Pad Size** | No | 30 sqm |
| 5 | `bathroom_size` | INT | **Bathroom** | No | 8 sqm |
| 6 | `bedroom_count` | INT | **Bedrooms** | No | 1 (0=Studio) |
| 7 | `capacity` | VARCHAR(100) | **Capacity** | No | "2-3 persons" |
| 8 | `monthly_rent` | DECIMAL(10,2) | **Rate** | YES | 15000.00 |
| 9 | `status` | ENUM | **Status** | No | Available |

---

## Additional Columns (Update Modal Only)

| Column Name | Type | Purpose |
|------------|------|---------|
| `description` | TEXT | Full description |
| `location` | VARCHAR(255) | Address/Building |
| `floor_number` | INT | Floor level |
| `suitable_for` | VARCHAR(100) | Target tenants |
| `furnishing` | VARCHAR(50) | Furnished level |
| `has_balcony` | TINYINT(1) | 1=Yes, 0=No |
| `has_kitchen` | TINYINT(1) | 1=Yes, 0=No |
| `amenities` | TEXT | Extra features |
| `created_at` | DATETIME | Created date |
| `updated_at` | DATETIME | Updated date |

---

## Installation Steps

### Option 1: Fresh Installation (New Database)
```bash
mysql -u root -p rental_db < pads_table_schema.sql
```

### Option 2: Update Existing Table (Safe Migration)
```bash
mysql -u root -p rental_db < migrate_pads_table.sql
```

### Option 3: phpMyAdmin
1. Open phpMyAdmin
2. Select `rental_db` database
3. Go to **Import** tab
4. Choose `migrate_pads_table.sql` (safer for existing data)
5. Click **Go**

---

## Verify Installation

```sql
-- Check table structure
DESCRIBE pads;

-- View all columns
SHOW COLUMNS FROM pads;

-- Count pads
SELECT COUNT(*) FROM pads;

-- View sample data
SELECT pad_code, pad_name, monthly_rent, status FROM pads LIMIT 5;
```

---

## Important Notes

✅ **Primary Key**: `id` (auto-increment, internal use)
✅ **Unique Key**: `pad_code` (user-facing identifier)
✅ **Required Fields**: `pad_code`, `pad_name`, `monthly_rent`
✅ **Status Values**: "Available", "Occupied", "Maintenance"
✅ **Image Storage**: URLs (or file paths after upload implementation)

---

## Common Queries

### Get all available pads
```sql
SELECT * FROM pads WHERE status = 'Available';
```

### Get pads by price range
```sql
SELECT * FROM pads 
WHERE monthly_rent BETWEEN 10000 AND 20000
ORDER BY monthly_rent ASC;
```

### Update pad status
```sql
UPDATE pads 
SET status = 'Occupied' 
WHERE pad_code = 'PAD-001';
```

### Insert new pad
```sql
INSERT INTO pads (
    pad_code, pad_name, monthly_rent, 
    pad_size, bedroom_count, status
) VALUES (
    'PAD-004', 'New Studio', 12000.00,
    25, 0, 'Available'
);
```

---

## Files Created

1. **pads_table_schema.sql** - Complete fresh installation with sample data
2. **migrate_pads_table.sql** - Safe update for existing databases
3. **PADS_DATABASE_STRUCTURE.md** - Full documentation
4. **PADS_TABLE_QUICK_REFERENCE.md** - This file

---

## Need Help?

- Check the full documentation: `PADS_DATABASE_STRUCTURE.md`
- Review sample queries in the SQL files
- Test with sample data first before production use
