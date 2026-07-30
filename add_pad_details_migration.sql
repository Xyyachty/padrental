    -- ========================================
-- ADD PAD DETAILS MIGRATION
-- Adds new fields for pad size, bathroom size, and detailed descriptions
-- ========================================

USE rental_db;

-- Add new columns to pads table
ALTER TABLE pads
ADD COLUMN pad_size VARCHAR(50) DEFAULT NULL COMMENT 'Size of the pad in square meters' AFTER capacity,
ADD COLUMN bathroom_size VARCHAR(50) DEFAULT NULL COMMENT 'Size of the bathroom in square meters' AFTER pad_size,
ADD COLUMN bedroom_count INT DEFAULT 1 COMMENT 'Number of bedrooms' AFTER bathroom_size,
ADD COLUMN suitable_for VARCHAR(100) DEFAULT 'Couple' COMMENT 'Who the pad is suitable for (Couple, Small Family, Large Family)' AFTER bedroom_count,
ADD COLUMN floor_number INT DEFAULT NULL COMMENT 'Floor number' AFTER suitable_for,
ADD COLUMN has_balcony TINYINT(1) DEFAULT 0 COMMENT 'Has balcony (1=Yes, 0=No)' AFTER floor_number,
ADD COLUMN has_kitchen TINYINT(1) DEFAULT 1 COMMENT 'Has kitchen (1=Yes, 0=No)' AFTER has_balcony,
ADD COLUMN furnishing ENUM('Fully Furnished', 'Semi-Furnished', 'Unfurnished') DEFAULT 'Semi-Furnished' COMMENT 'Furnishing status' AFTER has_kitchen;

-- Update existing pads with detailed information
-- Pad A1 - Luxury pad for couples
UPDATE pads SET 
    pad_size = '28 sqm',
    bathroom_size = '6 sqm',
    bedroom_count = 1,
    suitable_for = 'Couple, Young Professionals',
    floor_number = 3,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'Spacious 28 sqm fully furnished pad perfect for couples and young professionals. Features a modern 6 sqm bathroom with hot/cold shower, fully equipped kitchen, and a balcony with city views. Ideal for 1-2 persons who value comfort and style.',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Balcony, Full Kitchen, Refrigerator, Washing Machine Access, 24/7 Security, Covered Parking'
WHERE pad_code = 'A1';

-- Pad A2 - Budget-friendly for couples
UPDATE pads SET 
    pad_size = '22 sqm',
    bathroom_size = '4 sqm',
    bedroom_count = 1,
    suitable_for = 'Couple, Solo Living',
    floor_number = 3,
    has_balcony = 0,
    has_kitchen = 1,
    furnishing = 'Semi-Furnished',
    description = 'Cozy 22 sqm semi-furnished pad ideal for couples or solo tenants. Compact 4 sqm bathroom with modern fixtures. Perfect for those seeking affordable comfort in a convenient location. Great for 1-2 persons on a budget.',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Kitchenette, Refrigerator, 24/7 Security'
WHERE pad_code = 'A2';

-- Pad B1 - Family-sized
UPDATE pads SET 
    pad_size = '35 sqm',
    bathroom_size = '7 sqm',
    bedroom_count = 2,
    suitable_for = 'Small Family, 3-4 Persons',
    floor_number = 5,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'Spacious 35 sqm family pad with 2 bedrooms, perfect for small families up to 4 persons. Features a generous 7 sqm bathroom, full kitchen, and balcony. Fully furnished with quality furniture and appliances for comfortable family living.',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Balcony, Full Kitchen, Refrigerator, Washing Machine Access, Storage Space, 24/7 Security, Covered Parking, Playground Access'
WHERE pad_code = 'B1';

-- Pad B2 - Standard family pad
UPDATE pads SET 
    pad_size = '32 sqm',
    bathroom_size = '6 sqm',
    bedroom_count = 2,
    suitable_for = 'Small Family, 3-4 Persons',
    floor_number = 5,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Semi-Furnished',
    description = 'Comfortable 32 sqm two-bedroom pad suitable for small families. Features a well-maintained 6 sqm bathroom and functional kitchen. Semi-furnished with basic furniture, allowing you to customize your space. Good for 3-4 persons.',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Balcony, Kitchen, Refrigerator, 24/7 Security, Parking'
WHERE pad_code = 'B2';

-- Pad C1 - Premium couple/professional pad
UPDATE pads SET 
    pad_size = '30 sqm',
    bathroom_size = '7 sqm',
    bedroom_count = 1,
    suitable_for = 'Couple, Premium Living',
    floor_number = 7,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'Premium 30 sqm pad on the 7th floor with stunning views. Features a luxurious 7 sqm bathroom with modern fixtures, fully equipped kitchen, and spacious balcony. Fully furnished with high-end furniture and appliances. Perfect for couples seeking upscale living.',
    amenities = 'Premium Hot/Cold Shower, High-Speed WiFi, Inverter Air Conditioning, Large Balcony, Modern Kitchen, Double-door Refrigerator, Washing Machine Access, 24/7 Security, Covered Parking, Gym Access'
WHERE pad_code = 'C1';

-- Pad C2 - Mid-range couple pad
UPDATE pads SET 
    pad_size = '26 sqm',
    bathroom_size = '5 sqm',
    bedroom_count = 1,
    suitable_for = 'Couple, Young Professionals',
    floor_number = 7,
    has_balcony = 0,
    has_kitchen = 1,
    furnishing = 'Semi-Furnished',
    description = 'Well-maintained 26 sqm pad perfect for young professionals and couples. Features a clean 5 sqm bathroom and functional kitchen area. Semi-furnished with essential furniture. Great value for money for 1-2 persons.',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Kitchen, Refrigerator, 24/7 Security, Parking'
WHERE pad_code = 'C2';

-- Pad D1 - Large family pad
UPDATE pads SET 
    pad_size = '40 sqm',
    bathroom_size = '8 sqm',
    bedroom_count = 2,
    suitable_for = 'Family, 4-5 Persons',
    floor_number = 9,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'Spacious 40 sqm pad ideal for larger families up to 5 persons. Features 2 bedrooms, an 8 sqm bathroom with bathtub, full kitchen, and large balcony. Fully furnished with quality furniture designed for family comfort. Premium location on the 9th floor.',
    amenities = 'Bathtub, Hot/Cold Shower, High-Speed WiFi, Air Conditioning in All Rooms, Large Balcony, Full Kitchen, Large Refrigerator, Washing Machine Access, Ample Storage, 24/7 Security, 2 Parking Slots, Playground Access, Pool Access'
WHERE pad_code = 'D1';

-- Pad D2 - Affordable family pad
UPDATE pads SET 
    pad_size = '33 sqm',
    bathroom_size = '6 sqm',
    bedroom_count = 2,
    suitable_for = 'Small Family, 3-4 Persons',
    floor_number = 9,
    has_balcony = 0,
    has_kitchen = 1,
    furnishing = 'Semi-Furnished',
    description = 'Affordable 33 sqm two-bedroom pad perfect for budget-conscious families. Features a functional 6 sqm bathroom and kitchen area. Semi-furnished with basic necessities. Suitable for 3-4 persons seeking quality living at reasonable rates.',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Kitchen, Refrigerator, Storage Space, 24/7 Security, Parking'
WHERE pad_code = 'D2';

-- Pad E1 - Studio-type couple pad
UPDATE pads SET 
    pad_size = '25 sqm',
    bathroom_size = '5 sqm',
    bedroom_count = 1,
    suitable_for = 'Couple, Solo Living, Students',
    floor_number = 11,
    has_balcony = 1,
    has_kitchen = 1,
    furnishing = 'Fully Furnished',
    description = 'Modern 25 sqm studio-type pad on the top floor with excellent views. Features a neat 5 sqm bathroom, kitchenette, and balcony access. Fully furnished with modern, space-saving furniture. Perfect for couples, solo tenants, or students. Ideal for 1-2 persons.',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Balcony, Kitchenette, Refrigerator, Study Area, 24/7 Security, Parking'
WHERE pad_code = 'E1';

-- Pad E2 - Budget studio
UPDATE pads SET 
    pad_size = '20 sqm',
    bathroom_size = '4 sqm',
    bedroom_count = 1,
    suitable_for = 'Solo Living, Students, Couple',
    floor_number = 11,
    has_balcony = 0,
    has_kitchen = 1,
    furnishing = 'Semi-Furnished',
    description = 'Compact 20 sqm studio pad ideal for solo tenants and students. Features a functional 4 sqm bathroom and basic kitchenette. Semi-furnished with essential furniture. Best value for money option, perfect for 1-2 persons on a tight budget.',
    amenities = 'Hot/Cold Shower, WiFi, Air Conditioning, Kitchenette, Small Refrigerator, 24/7 Security'
WHERE pad_code = 'E2';

-- Verify the changes
SELECT pad_code, pad_name, pad_size, bathroom_size, bedroom_count, suitable_for, 
       floor_number, has_balcony, has_kitchen, furnishing, monthly_rent
FROM pads
ORDER BY pad_code ASC;

COMMIT;

-- ========================================
-- ROLLBACK SCRIPT (if needed)
-- ========================================
-- Uncomment and run if you need to remove these columns:
/*
ALTER TABLE pads
DROP COLUMN pad_size,
DROP COLUMN bathroom_size,
DROP COLUMN bedroom_count,
DROP COLUMN suitable_for,
DROP COLUMN floor_number,
DROP COLUMN has_balcony,
DROP COLUMN has_kitchen,
DROP COLUMN furnishing;
*/
