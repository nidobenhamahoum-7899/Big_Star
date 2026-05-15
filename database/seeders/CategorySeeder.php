<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'nom' => 'Men\'s Clothing',
                'description' => 'Stylish and comfortable clothing for men including shirts, pants, jackets, and more.'
            ],
            [
                'nom' => 'Women\'s Clothing',
                'description' => 'Elegant and trendy fashion for women including dresses, tops, skirts, and outerwear.'
            ],
            [
                'nom' => 'Kids\' Clothing',
                'description' => 'Cute and durable clothing for children of all ages.'
            ],
            [
                'nom' => 'Traditional Wear',
                'description' => 'Beautiful traditional and cultural attire for special occasions.'
            ],
            [
                'nom' => 'Sportswear',
                'description' => 'Comfortable athletic wear for gym, running, and sports activities.'
            ],
            [
                'nom' => 'Accessories',
                'description' => 'Complete your look with our stylish accessories including bags, belts, and jewelry.'
            ],
            [
                'nom' => 'Footwear',
                'description' => 'Quality shoes for every occasion - casual, formal, and sports.'
            ],
            [
                'nom' => 'Summer Collection',
                'description' => 'Light and breathable clothing perfect for hot weather.'
            ],
            [
                'nom' => 'Winter Collection',
                'description' => 'Warm and cozy clothing to keep you comfortable in cold weather.'
            ],
            [
                'nom' => 'Formal Wear',
                'description' => 'Professional and elegant attire for work and formal events.'
            ],
            [
                'nom' => 'classic',
                'description' => 'Timeless and elegant clothing that never goes out of style.'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}