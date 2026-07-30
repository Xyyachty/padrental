# Database Update Instructions

## Overview
Ang database table `pads` gikinahanglan nga i-update para mao ang structure ug data nga nagpakita sa Admin ug Staff Pad Management interface.

## Required Columns sa Pads Table

Ang `pads` table kinahanglan nga adunay mosunod nga columns:

| Column Name | Data Type | Description |
|------------|-----------|-------------|
| `id` | INT AUTO_INCREMENT | Primary key |
| `pad_code` | VARCHAR(10) | Unique pad code (A1, A2, B1, etc.) |
| `pad_name` | VARCHAR(100) | Full pad name (e.g., "A1 - Skyline Suite") |
| `description` | TEXT | Detailed description sa pad |
| `location` | VARCHAR(255) | Location name (Vista Living Residences) |
| `monthly_rent` | DECIMAL(10,2) | Monthly rent amount |
| `capacity` | VARCHAR(100) | Capacity description (e.g., "Couple, 2 Persons") |
| `pad_size` | INT | Pad size in square meters |
| `bathroom_size` | INT | Bathroom size in square meters |
| `bedroom_count` | INT | Number of bedrooms (0 for studio) |
| `suitable_for` | VARCHAR(100) | Who the pad is suitable for |
| `floor_number` | INT | Floor number |
| `has_balcony` | TINYINT(1) | Has balcony (1=Yes, 0=No) |
| `has_kitchen` | TINYINT(1) | Has kitchen (1=Yes, 0=No) |
| `furnishing` | VARCHAR(50) | Furnishing status |
| `image_url` | TEXT | Image URL |
| `status` | ENUM | Status (available, occupied, maintenance) |
| `amenities` | TEXT | List of amenities |
| `created_at` | DATETIME | Creation timestamp |
| `updated_at` | DATETIME | Last update timestamp |

## How to Update the Database

### Step 1: Ensure Table Structure
Run ang SQL file para i-ensure nga ang table structure kay completo:

```bash
# Using MySQL command line:
mysql -u root -p rental_db < ensure_pads_table_structure.sql
```

Or open **phpMyAdmin**:
1. Go to http://localhost/phpmyadmin
2. Select `rental_db` database
3. Click "SQL" tab
4. Copy and paste ang contents sa `ensure_pads_table_structure.sql`
5. Click "Go"

### Step 2: Update Pad Data
Run ang SQL file para i-update ang complete data sa tanan nga pads:

```bash
# Using MySQL command line:
mysql -u root -p rental_db < update_pads_complete_data.sql
```

Or sa **phpMyAdmin**:
1. Go to http://localhost/phpmyadmin
2. Select `rental_db` database
3. Click "SQL" tab
4. Copy and paste ang contents sa `update_pads_complete_data.sql`
5. Click "Go"

### Alternative: Run via XAMPP Shell
1. Open XAMPP Control Panel
2. Click "Shell" button
3. Run the commands:
```bash
cd C:\xampp\htdocs\Rental
mysql -u root rental_db < ensure_pads_table_structure.sql
mysql -u root rental_db < update_pads_complete_data.sql
```

## What's Updated

### All 10 Pads now have complete details:

1. **A1 - Skyline Suite** - 35 sqm, 1 BR, ₱2,500/month
2. **A2 - Cozy Retreat** - 25 sqm, Studio, ₱1,800/month
3. **B1 - Family Haven** - 60 sqm, 3 BR, ₱4,200/month
4. **B2 - Creative Hub** - 40 sqm, 1 BR, ₱2,200/month
5. **C1 - Urban Studio** - 20 sqm, Studio, ₱1,200/month
6. **C2 - Scenic View** - 55 sqm, 2 BR, ₱3,500/month
7. **D1 - Smart Pad** - 40 sqm, 2 BR, ₱3,800/month
8. **D2 - Suburban Suite** - 50 sqm, 2 BR, ₱2,800/month
9. **E1 - Executive Loft** - 45 sqm, 1 BR, ₱3,200/month
10. **E2 - Trendy Pad** - 38 sqm, 1 BR, ₱2,600/month

## Verification

After running ang SQL files, verify ang data:

```sql
SELECT 
    pad_code,
    pad_name,
    pad_size,
    bathroom_size,
    bedroom_count,
    capacity,
    monthly_rent,
    floor_number,
    has_balcony,
    has_kitchen,
    furnishing,
    status
FROM pads
ORDER BY pad_code;
```

## Files Created

1. **ensure_pads_table_structure.sql** - Creates/updates table structure
2. **update_pads_complete_data.sql** - Updates all pad data
3. **DATABASE_UPDATE_INSTRUCTIONS.md** - This file

## Notes

- Ang database model (PadModel.php) na-update na with validation rules
- Ang interface (Admin ug Staff views) na-update na para ipakita ang tanan nga details
- Kung naa nay existing data sa table, ang UPDATE statements will preserve ang `status` column
- Make sure ang XAMPP MySQL service is running before running ang SQL files
