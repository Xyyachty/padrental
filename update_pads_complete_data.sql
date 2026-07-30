-- ========================================
-- UPDATE PADS WITH COMPLETE DETAILS
-- Vista Living Rental Management System
-- Matches the interface display with all pad details
-- ========================================

USE rental_db;

-- Make sure all columns exist in the pads table
-- If they don't exist, run this ALTER TABLE first:

-- ALTER TABLE pads
-- ADD COLUMN IF NOT EXISTS pad_size INT DEFAULT NULL COMMENT 'Size of the pad in square meters' AFTER capacity,
-- ADD COLUMN IF NOT EXISTS bathroom_size INT DEFAULT NULL COMMENT 'Size of the bathroom in square meters' AFTER pad_size,
-- ADD COLUMN IF NOT EXISTS bedroom_count INT DEFAULT 1 COMMENT 'Number of bedrooms (0 for studio)' AFTER bathroom_size,
-- ADD COLUMN IF NOT EXISTS suitable_for VARCHAR(100) DEFAULT NULL COMMENT 'Capacity description' AFTER bedroom_count,
-- ADD COLUMN IF NOT EXISTS floor_number INT DEFAULT NULL COMMENT 'Floor number' AFTER suitable_for,
-- ADD COLUMN IF NOT EXISTS has_balcony TINYINT(1) DEFAULT 0 COMMENT 'Has balcony (1=Yes, 0=No)' AFTER floor_number,
-- ADD COLUMN IF NOT EXISTS has_kitchen TINYINT(1) DEFAULT 1 COMMENT 'Has kitchen (1=Yes, 0=No)' AFTER has_balcony,
-- ADD COLUMN IF NOT EXISTS furnishing VARCHAR(50) DEFAULT 'Semi-Furnished' COMMENT 'Furnishing status' AFTER has_kitchen;

-- ========================================
-- UPDATE PAD A1 - Skyline Suite
-- ========================================
UPDATE pads SET 
    pad_name = 'A1 - Skyline Suite',
    location = 'Vista Living Residences',
    pad_size = 35,
    bathroom_size = 6,
    bedroom_count = 1,
    capacity = 'Couple, 2 Persons',
    suitable_for = 'Couple, 2 Persons',
    monthly_rent = 2500.00,
    floor_number = 5,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'A modern 35 sqm pad in the heart of the city with stunning skyline views. Features 1 bedroom, 6 sqm bathroom, full kitchen, and balcony. Fully furnished with quality furniture. Perfect for professionals. Premium location on the 5th floor.',
    image_url = 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&h=600&fit=crop',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Balcony, Full Kitchen, Refrigerator, Washing Machine Access, 24/7 Security, Covered Parking',
    updated_at = NOW()
WHERE pad_code = 'A1';

-- ========================================
-- UPDATE PAD A2 - Cozy Retreat
-- ========================================
UPDATE pads SET 
    pad_name = 'A2 - Cozy Retreat',
    location = 'Vista Living Residences',
    pad_size = 25,
    bathroom_size = 4,
    bedroom_count = 0,
    capacity = 'Single, 1-2 Persons',
    suitable_for = 'Single, 1-2 Persons',
    monthly_rent = 1800.00,
    floor_number = 3,
    has_balcony = 0,
    has_kitchen = 1,
    furnishing = 'Semi-Furnished',
    description = 'Cozy 25 sqm studio pad with 4 sqm bathroom and full kitchen. Semi-furnished offering a peaceful retreat with easy access to city amenities. Located on the 3rd floor.',
    image_url = 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Kitchenette, Refrigerator, 24/7 Security',
    updated_at = NOW()
WHERE pad_code = 'A2';

-- ========================================
-- UPDATE PAD B1 - Family Haven
-- ========================================
UPDATE pads SET 
    pad_name = 'B1 - Family Haven',
    location = 'Vista Living Residences',
    pad_size = 60,
    bathroom_size = 10,
    bedroom_count = 3,
    capacity = 'Family, 5-6 Persons',
    suitable_for = 'Family, 5-6 Persons',
    monthly_rent = 4200.00,
    floor_number = 8,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'Spacious 60 sqm pad ideal for larger families up to 6 persons. Features 3 bedrooms, 10 sqm bathroom with bathtub, full kitchen, and large balcony. Fully furnished with quality furniture designed for family comfort. Premium location on the 8th floor.',
    image_url = 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&h=600&fit=crop',
    amenities = 'Hot/Cold Shower, Bathtub, WiFi, Air Conditioning, Balcony, Full Kitchen, Refrigerator, Washing Machine Access, Storage Space, 24/7 Security, Covered Parking, Playground Access',
    updated_at = NOW()
WHERE pad_code = 'B1';

-- ========================================
-- UPDATE PAD B2 - Creative Hub
-- ========================================
UPDATE pads SET 
    pad_name = 'B2 - Creative Hub',
    location = 'Vista Living Residences',
    pad_size = 40,
    bathroom_size = 7,
    bedroom_count = 1,
    capacity = 'Couple, 2-3 Persons',
    suitable_for = 'Couple, 2-3 Persons',
    monthly_rent = 2200.00,
    floor_number = 6,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'Live in the creative hub. This 40 sqm pad with 1 bedroom and 7 sqm bathroom is surrounded by galleries, cafes, and unique boutiques. Includes full kitchen and balcony. Located on the 6th floor.',
    image_url = 'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Balcony, Full Kitchen, Refrigerator, Washing Machine Access, 24/7 Security',
    updated_at = NOW()
WHERE pad_code = 'B2';

-- ========================================
-- UPDATE PAD C1 - Urban Studio
-- ========================================
UPDATE pads SET 
    pad_name = 'C1 - Urban Studio',
    location = 'Vista Living Residences',
    pad_size = 20,
    bathroom_size = 3,
    bedroom_count = 0,
    capacity = 'Single, 1 Person',
    suitable_for = 'Single, 1 Person',
    monthly_rent = 1200.00,
    floor_number = 2,
    has_balcony = 0,
    has_kitchen = 0,
    furnishing = 'Basic',
    description = 'Efficient and stylish 20 sqm studio pad with 3 sqm bathroom, ideal for students or singles looking for a vibrant urban lifestyle. Basic furnishing. Located on the 2nd floor.',
    image_url = 'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?w=800&h=600&fit=crop',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, 24/7 Security',
    updated_at = NOW()
WHERE pad_code = 'C1';

-- ========================================
-- UPDATE PAD C2 - Scenic View
-- ========================================
UPDATE pads SET 
    pad_name = 'C2 - Scenic View',
    location = 'Vista Living Residences',
    pad_size = 55,
    bathroom_size = 9,
    bedroom_count = 2,
    capacity = 'Family, 3-4 Persons',
    suitable_for = 'Family, 3-4 Persons',
    monthly_rent = 3500.00,
    floor_number = 10,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'Wake up to beautiful views every morning. This spacious 55 sqm pad with 2 bedrooms and 9 sqm bathroom offers a serene environment with modern amenities. Includes full kitchen and balcony. Located on the 10th floor.',
    image_url = 'https://images.unsplash.com/photo-1554995207-c18c203602cb?w=800&h=600&fit=crop',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Balcony, Full Kitchen, Refrigerator, Washing Machine Access, 24/7 Security, Covered Parking',
    updated_at = NOW()
WHERE pad_code = 'C2';

-- ========================================
-- UPDATE PAD D1 - Smart Pad
-- ========================================
UPDATE pads SET 
    pad_name = 'D1 - Smart Pad',
    location = 'Vista Living Residences',
    pad_size = 40,
    bathroom_size = 8,
    bedroom_count = 2,
    capacity = 'Family, 4-5 Persons',
    suitable_for = 'Family, 4-5 Persons',
    monthly_rent = 3800.00,
    floor_number = 9,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'Spacious 40 sqm pad ideal for larger families up to 5 persons. Features 2 bedrooms, an 8 sqm bathroom with bathtub, full kitchen, and large balcony. Fully furnished with quality furniture designed for family comfort. Premium location on the 9th floor.',
    image_url = 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=800&h=600&fit=crop',
    amenities = 'Hot/Cold Shower, Bathtub, WiFi, Air Conditioning, Balcony, Full Kitchen, Refrigerator, Washing Machine Access, Storage Space, 24/7 Security, Covered Parking',
    updated_at = NOW()
WHERE pad_code = 'D1';

-- ========================================
-- UPDATE PAD D2 - Suburban Suite
-- ========================================
UPDATE pads SET 
    pad_name = 'D2 - Suburban Suite',
    location = 'Vista Living Residences',
    pad_size = 50,
    bathroom_size = 8,
    bedroom_count = 2,
    capacity = 'Family, 4 Persons',
    suitable_for = 'Family, 4 Persons',
    monthly_rent = 2800.00,
    floor_number = 7,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'Enjoy the best of both worlds with 50 sqm of space. Features 2 bedrooms, 8 sqm bathroom, full kitchen and balcony. Fully furnished. Great for families seeking more space. Located on the 7th floor.',
    image_url = 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?w=800&h=600&fit=crop',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Balcony, Full Kitchen, Refrigerator, Washing Machine Access, 24/7 Security, Covered Parking',
    updated_at = NOW()
WHERE pad_code = 'D2';

-- ========================================
-- UPDATE PAD E1 - Executive Loft
-- ========================================
UPDATE pads SET 
    pad_name = 'E1 - Executive Loft',
    location = 'Vista Living Residences',
    pad_size = 45,
    bathroom_size = 7,
    bedroom_count = 1,
    capacity = 'Professional, 3 Persons',
    suitable_for = 'Professional, 3 Persons',
    monthly_rent = 3200.00,
    floor_number = 11,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'A sophisticated 45 sqm pad for executives with 1 bedroom and 7 sqm bathroom, located just steps away from the city\'s main financial center. Includes full kitchen and balcony. Premium 11th floor location.',
    image_url = 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800&h=600&fit=crop',
    amenities = 'Premium Hot/Cold Shower, High-Speed WiFi, Inverter Air Conditioning, Balcony, Modern Kitchen, Refrigerator, Washing Machine Access, 24/7 Security, Covered Parking, Gym Access',
    updated_at = NOW()
WHERE pad_code = 'E1';

-- ========================================
-- UPDATE PAD E2 - Trendy Pad
-- ========================================
UPDATE pads SET 
    pad_name = 'E2 - Trendy Pad',
    location = 'Vista Living Residences',
    pad_size = 38,
    bathroom_size = 6,
    bedroom_count = 1,
    capacity = 'Couple, 2-3 Persons',
    suitable_for = 'Couple, 2-3 Persons',
    monthly_rent = 2600.00,
    floor_number = 4,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'A trendy 38 sqm pad with 1 bedroom and 6 sqm bathroom in a rapidly developing neighborhood, known for its cool bars, restaurants, and nightlife. Includes full kitchen and balcony. Located on the 4th floor.',
    image_url = 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Balcony, Full Kitchen, Refrigerator, Washing Machine Access, 24/7 Security',
    updated_at = NOW()
WHERE pad_code = 'E2';

-- ========================================
-- VERIFY UPDATES
-- ========================================
SELECT 
    pad_code,
    pad_name,
    location,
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

-- ========================================
-- SUMMARY
-- ========================================
SELECT 
    COUNT(*) as total_pads,
    AVG(monthly_rent) as avg_rent,
    MIN(monthly_rent) as min_rent,
    MAX(monthly_rent) as max_rent,
    SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_count,
    SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) as occupied_count
FROM pads;
