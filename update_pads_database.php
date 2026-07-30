<?php
/**
 * Update Pads Database Script
 * This script will update the pads table structure and data
 * to match the interface display
 */

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'rental_db';

echo "==================================================\n";
echo "PADS DATABASE UPDATE SCRIPT\n";
echo "Vista Living Rental Management System\n";
echo "==================================================\n\n";

try {
    // Connect to database
    echo "Connecting to database...\n";
    $conn = new mysqli($host, $username, $password, $database);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    echo "✓ Connected to database successfully!\n\n";
    
    // Step 1: Ensure table structure
    echo "Step 1: Ensuring table structure...\n";
    
    // Check if columns exist and add if missing
    $columns_to_add = [
        'pad_size' => "INT DEFAULT NULL COMMENT 'Size in square meters' AFTER capacity",
        'bathroom_size' => "INT DEFAULT NULL COMMENT 'Bathroom size in square meters' AFTER pad_size",
        'bedroom_count' => "INT DEFAULT 1 COMMENT 'Number of bedrooms (0 for studio)' AFTER bathroom_size",
        'suitable_for' => "VARCHAR(100) DEFAULT NULL COMMENT 'Who the pad is suitable for' AFTER bedroom_count",
        'floor_number' => "INT DEFAULT NULL COMMENT 'Floor number' AFTER suitable_for",
        'has_balcony' => "TINYINT(1) DEFAULT 0 COMMENT '1=Yes, 0=No' AFTER floor_number",
        'has_kitchen' => "TINYINT(1) DEFAULT 1 COMMENT '1=Yes, 0=No' AFTER has_balcony",
        'furnishing' => "VARCHAR(50) DEFAULT 'Semi-Furnished' COMMENT 'Furnishing status' AFTER has_kitchen"
    ];
    
    foreach ($columns_to_add as $column => $definition) {
        // Check if column exists
        $result = $conn->query("SHOW COLUMNS FROM pads LIKE '$column'");
        
        if ($result->num_rows == 0) {
            // Column doesn't exist, add it
            $sql = "ALTER TABLE pads ADD COLUMN $column $definition";
            if ($conn->query($sql)) {
                echo "  ✓ Added column: $column\n";
            } else {
                echo "  ✗ Failed to add column $column: " . $conn->error . "\n";
            }
        } else {
            echo "  ○ Column already exists: $column\n";
        }
    }
    
    echo "\n";
    
    // Step 2: Update pad data
    echo "Step 2: Updating pad data...\n";
    
    $pads_data = [
        ['A1', 'A1 - Skyline Suite', 'Vista Living Residences', 35, 6, 1, 'Couple, 2 Persons', 2500.00, 5, 1, 1, 'Fully Furnished', 'A modern 35 sqm pad in the heart of the city with stunning skyline views. Features 1 bedroom, 6 sqm bathroom, full kitchen, and balcony. Fully furnished with quality furniture. Perfect for professionals. Premium location on the 5th floor.', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&h=600&fit=crop'],
        ['A2', 'A2 - Cozy Retreat', 'Vista Living Residences', 25, 4, 0, 'Single, 1-2 Persons', 1800.00, 3, 0, 1, 'Semi-Furnished', 'Cozy 25 sqm studio pad with 4 sqm bathroom and full kitchen. Semi-furnished offering a peaceful retreat with easy access to city amenities. Located on the 3rd floor.', 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop'],
        ['B1', 'B1 - Family Haven', 'Vista Living Residences', 60, 10, 3, 'Family, 5-6 Persons', 4200.00, 8, 1, 1, 'Fully Furnished', 'Spacious 60 sqm pad ideal for larger families up to 6 persons. Features 3 bedrooms, 10 sqm bathroom with bathtub, full kitchen, and large balcony. Fully furnished with quality furniture designed for family comfort. Premium location on the 8th floor.', 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&h=600&fit=crop'],
        ['B2', 'B2 - Creative Hub', 'Vista Living Residences', 40, 7, 1, 'Couple, 2-3 Persons', 2200.00, 6, 1, 1, 'Fully Furnished', 'Live in the creative hub. This 40 sqm pad with 1 bedroom and 7 sqm bathroom is surrounded by galleries, cafes, and unique boutiques. Includes full kitchen and balcony. Located on the 6th floor.', 'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop'],
        ['C1', 'C1 - Urban Studio', 'Vista Living Residences', 20, 3, 0, 'Single, 1 Person', 1200.00, 2, 0, 0, 'Basic', 'Efficient and stylish 20 sqm studio pad with 3 sqm bathroom, ideal for students or singles looking for a vibrant urban lifestyle. Basic furnishing. Located on the 2nd floor.', 'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?w=800&h=600&fit=crop'],
        ['C2', 'C2 - Scenic View', 'Vista Living Residences', 55, 9, 2, 'Family, 3-4 Persons', 3500.00, 10, 1, 1, 'Fully Furnished', 'Wake up to beautiful views every morning. This spacious 55 sqm pad with 2 bedrooms and 9 sqm bathroom offers a serene environment with modern amenities. Includes full kitchen and balcony. Located on the 10th floor.', 'https://images.unsplash.com/photo-1554995207-c18c203602cb?w=800&h=600&fit=crop'],
        ['D1', 'D1 - Smart Pad', 'Vista Living Residences', 40, 8, 2, 'Family, 4-5 Persons', 3800.00, 9, 1, 1, 'Fully Furnished', 'Spacious 40 sqm pad ideal for larger families up to 5 persons. Features 2 bedrooms, an 8 sqm bathroom with bathtub, full kitchen, and large balcony. Fully furnished with quality furniture designed for family comfort. Premium location on the 9th floor.', 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=800&h=600&fit=crop'],
        ['D2', 'D2 - Suburban Suite', 'Vista Living Residences', 50, 8, 2, 'Family, 4 Persons', 2800.00, 7, 1, 1, 'Fully Furnished', 'Enjoy the best of both worlds with 50 sqm of space. Features 2 bedrooms, 8 sqm bathroom, full kitchen and balcony. Fully furnished. Great for families seeking more space. Located on the 7th floor.', 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?w=800&h=600&fit=crop'],
        ['E1', 'E1 - Executive Loft', 'Vista Living Residences', 45, 7, 1, 'Professional, 3 Persons', 3200.00, 11, 1, 1, 'Fully Furnished', 'A sophisticated 45 sqm pad for executives with 1 bedroom and 7 sqm bathroom, located just steps away from the city\'s main financial center. Includes full kitchen and balcony. Premium 11th floor location.', 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800&h=600&fit=crop'],
        ['E2', 'E2 - Trendy Pad', 'Vista Living Residences', 38, 6, 1, 'Couple, 2-3 Persons', 2600.00, 4, 1, 1, 'Fully Furnished', 'A trendy 38 sqm pad with 1 bedroom and 6 sqm bathroom in a rapidly developing neighborhood, known for its cool bars, restaurants, and nightlife. Includes full kitchen and balcony. Located on the 4th floor.', 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop']
    ];
    
    $update_count = 0;
    foreach ($pads_data as $pad) {
        list($pad_code, $pad_name, $location, $pad_size, $bathroom_size, $bedroom_count, $capacity, $monthly_rent, $floor_number, $has_balcony, $has_kitchen, $furnishing, $description, $image_url) = $pad;
        
        $sql = "UPDATE pads SET 
            pad_name = ?,
            location = ?,
            pad_size = ?,
            bathroom_size = ?,
            bedroom_count = ?,
            capacity = ?,
            suitable_for = ?,
            monthly_rent = ?,
            floor_number = ?,
            has_balcony = ?,
            has_kitchen = ?,
            furnishing = ?,
            description = ?,
            image_url = ?,
            updated_at = NOW()
            WHERE pad_code = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssiiissdiiissss', 
            $pad_name, $location, $pad_size, $bathroom_size, $bedroom_count, 
            $capacity, $capacity, $monthly_rent, $floor_number, $has_balcony, 
            $has_kitchen, $furnishing, $description, $image_url, $pad_code
        );
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo "  ✓ Updated: $pad_code - $pad_name\n";
                $update_count++;
            } else {
                echo "  ○ No changes needed: $pad_code\n";
            }
        } else {
            echo "  ✗ Failed to update $pad_code: " . $stmt->error . "\n";
        }
        
        $stmt->close();
    }
    
    echo "\n";
    echo "==================================================\n";
    echo "UPDATE COMPLETE!\n";
    echo "==================================================\n";
    echo "Total pads updated: $update_count\n";
    echo "\n";
    
    // Display summary
    echo "Pad Summary:\n";
    $result = $conn->query("SELECT pad_code, pad_name, pad_size, bedroom_count, monthly_rent, status FROM pads ORDER BY pad_code");
    
    if ($result->num_rows > 0) {
        echo str_pad("Code", 6) . str_pad("Name", 25) . str_pad("Size", 10) . str_pad("Bedrooms", 12) . str_pad("Rent", 12) . "Status\n";
        echo str_repeat("-", 75) . "\n";
        
        while($row = $result->fetch_assoc()) {
            $bedrooms = $row['bedroom_count'] == 0 ? 'Studio' : $row['bedroom_count'] . ' BR';
            echo str_pad($row['pad_code'], 6) . 
                 str_pad(substr($row['pad_name'], 0, 23), 25) . 
                 str_pad($row['pad_size'] . ' sqm', 10) . 
                 str_pad($bedrooms, 12) . 
                 str_pad('₱' . number_format($row['monthly_rent'], 2), 12) . 
                 $row['status'] . "\n";
        }
    }
    
    echo "\n";
    echo "You can now view the updated pads in theAdmin and Staff interfaces!\n";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
