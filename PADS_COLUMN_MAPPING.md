# Pads Table Column Mapping Guide
## Database Structure ↔ UI Display

This document maps the database columns in the `pads` table to how they appear in the Admin and Staff Pad Management interfaces.

---

## 📋 Complete Column Mapping

| Database Column | Data Type | UI Display Name | Notes |
|----------------|-----------|-----------------|-------|
| `id` | INT(11) | *Hidden* | Primary Key (auto-increment) |
| `pad_code` | VARCHAR(50) | Part of **Pad Name** | e.g., "A1", "B2", "C1" |
| `pad_name` | VARCHAR(100) | Part of **Pad Name** | Displayed as "{pad_code} - {pad_name}" |
| `description` | TEXT | *Not displayed in table* | Shown in View/Update modals |
| `location` | VARCHAR(255) | *Not displayed in table* | Default: "Vista Living Residences" |
| `monthly_rent` | DECIMAL(10,2) | **Rate (₱)** | Formatted as ₱X,XXX.XX |
| `capacity` | VARCHAR(100) | **Capacity** | e.g., "Family, 1-2 Persons", "Single, 1 Person" |
| `pad_size` | INT(11) | **Pad Size (sqm)** | Displayed with " sqm" suffix |
| `bathroom_size` | INT(11) | **Bathroom (sqm)** | Displayed with " sqm" suffix |
| `bedroom_count` | INT(11) | **Bedrooms** | 0 = Studio, 1+ = Number of bedrooms |
| `suitable_for` | VARCHAR(100) | *Not displayed in table* | e.g., "Couple, 2 Persons" |
| `floor_number` | INT(11) | *Not displayed in table* | Floor number in building |
| `has_balcony` | TINYINT(1) | *Not displayed in table* | 1 = Yes, 0 = No |
| `has_kitchen` | TINYINT(1) | *Not displayed in table* | 1 = Yes, 0 = No |
| `furnishing` | VARCHAR(50) | *Not displayed in table* | Fully/Semi/Unfurnished |
| `image_url` | TEXT | **Pad Image** | Displayed as thumbnail image |
| `status` | VARCHAR(20) | **Status** | "available" or "occupied" |
| `amenities` | TEXT | *Not displayed in table* | Comma-separated list |
| `created_at` | DATETIME | *Not displayed in table* | Record creation timestamp |
| `updated_at` | DATETIME | *Not displayed in table* | Last update timestamp |

---

## 🎯 Table Display Columns (In Order)

The Pad Management table shows these columns in this exact order:

1. **Pad Image** → `image_url`
2. **Pad Name** → `pad_code` + `pad_name` (formatted as "{pad_code} - {pad_name}")
3. **Pad Size (sqm)** → `pad_size`
4. **Bathroom (sqm)** → `bathroom_size`
5. **Bedrooms** → `bedroom_count` (0 displays as "Studio")
6. **Capacity** → `capacity`
7. **Rate (₱)** → `monthly_rent` (formatted with thousand separators)
8. **Status** → `status` (Available/Occupied badge)
9. **Actions** → Update & View buttons

---

## 💾 Sample Data Format

```sql
INSERT INTO pads VALUES (
    1,                                    -- id
    'A1',                                 -- pad_code
    'Skyline Retreat',                    -- pad_name
    'A modern 35 sqm pad...',            -- description
    'Vista Living Residences',            -- location
    12000.00,                             -- monthly_rent
    'content of 2 weeks',                 -- capacity
    30,                                   -- pad_size
    5,                                    -- bathroom_size
    0,                                    -- bedroom_count (Studio)
    'Single, 1 Person',                   -- suitable_for
    2,                                    -- floor_number
    0,                                    -- has_balcony
    0,                                    -- has_kitchen
    'Semi-Furnished',                     -- furnishing
    'https://images.unsplash.com/...',    -- image_url
    'available',                          -- status
    'Hot/Cold Shower, WiFi, Air Cond',   -- amenities
    '2026-02-10 18:36:26',               -- created_at
    '2026-04-22 02:13:59'                -- updated_at
);
```

---

## 🔄 Status Values

The `status` column uses lowercase string values:

- `"available"` → Displays as green "Available" badge
- `"occupied"` → Displays as red "Occupied" badge  
- `"maintenance"` → Displays as yellow "Maintenance" badge

**Important:** The database stores lowercase values ("available", "occupied"), but the UI displays them with proper capitalization ("Available", "Occupied").

---

## 🏢 Bedroom Count Display Logic

```javascript
// In the UI, bedroom_count is displayed as:
if (bedroom_count === 0 || bedroom_count === '0') {
    display = "Studio";
} else {
    display = bedroom_count;
}
```

Examples:
- `bedroom_count = 0` → Displays "Studio"
- `bedroom_count = 1` → Displays "1"
- `bedroom_count = 2` → Displays "2"

---

## 💰 Monthly Rent Formatting

Database: `12000.00` (DECIMAL)  
Display: `₱12,000.00` (formatted with peso sign and thousand separators)

```php
// PHP formatting example
$formatted_rent = '₱' . number_format($monthly_rent, 2);
```

---

## 🖼️ Image Handling

**Current Implementation:**
- Database stores full URL or relative path in `image_url` column
- Frontend displays as `<img src="<?= $image_url ?>" />`

**File Upload Implementation (To Do):**
- User uploads image via drag-and-drop interface
- Backend saves file to `/writable/uploads/pads/`
- Database stores relative path: `uploads/pads/pad-A1-12345.jpg`
- Frontend prepends base URL when displaying

---

## 📊 Usage in PHP/CodeIgniter

### Fetching Pads Data

```php
// In Controller
public function index()
{
    $padsModel = new \App\Models\PadsModel();
    $data['pads'] = $padsModel->findAll();
    
    return view('Admin/apartmentmanagement', $data);
}
```

### Display in View (Admin/Staff)

```php
<?php foreach ($pads as $pad): ?>
<tr>
    <!-- Pad Image -->
    <td>
        <img src="<?= esc($pad['image_url']) ?>" 
             alt="<?= esc($pad['pad_name']) ?>" 
             class="w-16 h-16 object-cover rounded">
    </td>
    
    <!-- Pad Name -->
    <td><?= esc($pad['pad_code']) ?> - <?= esc($pad['pad_name']) ?></td>
    
    <!-- Pad Size -->
    <td><?= esc($pad['pad_size']) ?> sqm</td>
    
    <!-- Bathroom -->
    <td><?= esc($pad['bathroom_size']) ?> sqm</td>
    
    <!-- Bedrooms -->
    <td><?= $pad['bedroom_count'] == 0 ? 'Studio' : esc($pad['bedroom_count']) ?></td>
    
    <!-- Capacity -->
    <td><?= esc($pad['capacity']) ?></td>
    
    <!-- Rate -->
    <td>₱<?= number_format($pad['monthly_rent'], 2) ?></td>
    
    <!-- Status -->
    <td>
        <span class="badge <?= $pad['status'] == 'available' ? 'badge-success' : 'badge-danger' ?>">
            <?= ucfirst($pad['status']) ?>
        </span>
    </td>
    
    <!-- Actions -->
    <td>
        <button onclick="updatePad(<?= $pad['id'] ?>)">Update</button>
        <button onclick="viewPad(<?= $pad['id'] ?>)">View</button>
    </td>
</tr>
<?php endforeach; ?>
```

---

## ✅ Column Requirements for Table Display

These columns are **REQUIRED** for the table to display correctly:

- ✅ `id` - Primary key for identifying records
- ✅ `pad_code` - Unique identifier  
- ✅ `pad_name` - Pad title/name
- ✅ `pad_size` - Displayed in table
- ✅ `bathroom_size` - Displayed in table
- ✅ `bedroom_count` - Displayed in table (0 = Studio)
- ✅ `capacity` - Displayed in table
- ✅ `monthly_rent` - Displayed as Rate
- ✅ `image_url` - Displayed as thumbnail
- ✅ `status` - Displayed as badge

These columns are **OPTIONAL** (used in modals/details only):

- 🔹 `description` - Full description
- 🔹 `location` - Building/address
- 🔹 `suitable_for` - Target occupants
- 🔹 `floor_number` - Floor level
- 🔹 `has_balcony` - Boolean feature
- 🔹 `has_kitchen` - Boolean feature
- 🔹 `furnishing` - Furnishing level
- 🔹 `amenities` - Additional features
- 🔹 `created_at` - Audit timestamp
- 🔹 `updated_at` - Audit timestamp

---

## 🚀 Next Steps

1. **Run Migration Script:**
   ```bash
   mysql -u root -p rental_db < migrate_pads_table.sql
   ```

2. **Verify Table Structure:**
   ```sql
   USE rental_db;
   DESCRIBE pads;
   ```

3. **Check Data:**
   ```sql
   SELECT id, pad_code, pad_name, monthly_rent, pad_size, 
          bathroom_size, bedroom_count, capacity, status 
   FROM pads;
   ```

4. **Test UI Display:**
   - Login as Admin → Go to Pad Management
   - Login as Staff → Go to Pads section
   - Verify all columns display correctly

---

## 📝 Notes

- **Status values:** Use lowercase in database ("available", "occupied"), display with capitalization in UI
- **Bedroom count:** 0 represents Studio apartments
- **Image URLs:** Currently using Unsplash, replace with local uploads later
- **Capacity format:** Free text field, typically "Type, X-Y Persons"
- **Monthly rent:** Stored as DECIMAL(10,2) for precision in financial calculations

---

## 🔧 Troubleshooting

**Issue:** Table columns not displaying correctly  
**Solution:** Verify database column names match exactly (case-sensitive in PHP)

**Issue:** Images not loading  
**Solution:** Check `image_url` paths are valid and accessible

**Issue:** Status not displaying as badge  
**Solution:** Verify status values are lowercase ("available", not "Available")

**Issue:** Studio apartments showing as "0" bedrooms  
**Solution:** Add conditional logic: `$pad['bedroom_count'] == 0 ? 'Studio' : $pad['bedroom_count']`

---

**Last Updated:** March 5, 2026  
**Database Version:** rental_db (current production schema)
