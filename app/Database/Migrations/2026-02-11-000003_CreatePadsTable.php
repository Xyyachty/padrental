<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePadsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'pad_code' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'unique' => true,
                'comment' => 'Unique pad identifier (A1, A2, B1, etc.)',
            ],
            'pad_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'location' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'default' => 'Vista Living Residences',
            ],
            'monthly_rent' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'comment' => 'Monthly rent amount in pesos',
            ],
            'capacity' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'comment' => 'Good for X people',
            ],
            'image_url' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'URL or path to pad image',
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['available', 'occupied', 'maintenance'],
                'default' => 'available',
            ],
            'amenities' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'JSON array of amenities',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('pads');

        // Insert default pads data
        $data = [
            [
                'pad_code' => 'A1',
                'pad_name' => 'Pad A1',
                'description' => 'A modern pad in the heart of the city with stunning skyline views. Perfect for professionals.',
                'location' => 'Vista Living Residences',
                'monthly_rent' => 2500.00,
                'capacity' => 'Good for 2',
                'image_url' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&h=600&fit=crop',
                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'pad_code' => 'A2',
                'pad_name' => 'Pad A2',
                'description' => 'Cozy and quiet, this pad offers a peaceful retreat with easy access to city amenities.',
                'location' => 'Vista Living Residences',
                'monthly_rent' => 1800.00,
                'capacity' => 'Good for 1-2',
                'image_url' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop',
                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'pad_code' => 'B1',
                'pad_name' => 'Pad B1',
                'description' => 'Spacious and luxurious, this family-friendly pad is located in the most prestigious part of the city.',
                'location' => 'Vista Living Residences',
                'monthly_rent' => 4200.00,
                'capacity' => 'Good for 4-5',
                'image_url' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&h=600&fit=crop',
                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'pad_code' => 'B2',
                'pad_name' => 'Pad B2',
                'description' => 'Live in the creative hub of the city. This pad is surrounded by galleries, cafes, and unique boutiques.',
                'location' => 'Vista Living Residences',
                'monthly_rent' => 2200.00,
                'capacity' => 'Good for 2-3',
                'image_url' => 'https://images.unsplash.com/photo-1502672023488-70e25813eb80?w=800&h=600&fit=crop',
                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'pad_code' => 'C1',
                'pad_name' => 'Pad C1',
                'description' => 'Efficient and stylish studio pad, ideal for students or singles looking for a vibrant urban lifestyle.',
                'location' => 'Vista Living Residences',
                'monthly_rent' => 1200.00,
                'capacity' => 'Good for 1',
                'image_url' => 'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?w=800&h=600&fit=crop',
                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'pad_code' => 'C2',
                'pad_name' => 'Pad C2',
                'description' => 'Wake up to beautiful views every morning. This pad offers a serene environment with modern amenities.',
                'location' => 'Vista Living Residences',
                'monthly_rent' => 3500.00,
                'capacity' => 'Good for 3-4',
                'image_url' => 'https://images.unsplash.com/photo-1554995207-c18c203602cb?w=800&h=600&fit=crop',
                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'pad_code' => 'D1',
                'pad_name' => 'Pad D1',
                'description' => 'Perfect for professionals, this smart pad is located near major tech companies and innovation hubs.',
                'location' => 'Vista Living Residences',
                'monthly_rent' => 1900.00,
                'capacity' => 'Good for 1-2',
                'image_url' => 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=800&h=600&fit=crop',
                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'pad_code' => 'D2',
                'pad_name' => 'Pad D2',
                'description' => 'Enjoy the best of both worlds with a suburban feel and city convenience. Great for families seeking more space.',
                'location' => 'Vista Living Residences',
                'monthly_rent' => 2800.00,
                'capacity' => 'Good for 4',
                'image_url' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?w=800&h=600&fit=crop',
                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'pad_code' => 'E1',
                'pad_name' => 'Pad E1',
                'description' => 'A sophisticated pad for executives, located just steps away from the city\'s main financial center.',
                'location' => 'Vista Living Residences',
                'monthly_rent' => 3200.00,
                'capacity' => 'Good for 3',
                'image_url' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800&h=600&fit=crop',
                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'pad_code' => 'E2',
                'pad_name' => 'Pad E2',
                'description' => 'A trendy pad in a rapidly developing neighborhood, known for its cool bars, restaurants, and nightlife.',
                'location' => 'Vista Living Residences',
                'monthly_rent' => 2600.00,
                'capacity' => 'Good for 2-3',
                'image_url' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop',
                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('pads')->insertBatch($data);
    }

    public function down()
    {
        $this->forge->dropTable('pads');
    }
}
