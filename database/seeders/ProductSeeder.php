<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produit;
use App\Models\Category;
use App\Models\Image;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Get categories
        $menCategory = Category::where('nom', 'Men\'s Clothing')->first();
        $womenCategory = Category::where('nom', 'Women\'s Clothing')->first();
        $traditionalCategory = Category::where('nom', 'Traditional Wear')->first();
        
        // Men's Clothing Products
        $menProducts = [
            [
                'nom_produit' => 'Classic White Shirt',
                'prix' => 2500.00,
                'description' => 'Classic white cotton shirt perfect for formal occasions. Breathable fabric with comfortable fit.',
                'nb_rest' => 50,
                'categorie_id' => $menCategory->id ?? 1,
            ],
            [
                'nom_produit' => 'Slim Fit Jeans',
                'prix' => 3500.00,
                'description' => 'Premium quality slim fit jeans with stretch comfort. Available in various sizes.',
                'nb_rest' => 40,
                'categorie_id' => $menCategory->id ?? 1,
            ],
            [
                'nom_produit' => 'Casual Polo Shirt',
                'prix' => 1800.00,
                'description' => 'Comfortable cotton polo shirt for everyday wear. Multiple colors available.',
                'nb_rest' => 60,
                'categorie_id' => $menCategory->id ?? 1,
            ],
            [
                'nom_produit' => 'Winter Jacket',
                'prix' => 6500.00,
                'description' => 'Warm winter jacket with water-resistant exterior. Perfect for cold weather.',
                'nb_rest' => 25,
                'categorie_id' => $menCategory->id ?? 1,
            ],
        ];
        
        // Women's Clothing Products
        $womenProducts = [
            [
                'nom_produit' => 'Floral Summer Dress',
                'prix' => 3200.00,
                'description' => 'Beautiful floral print dress perfect for summer days. Light and breathable fabric.',
                'nb_rest' => 35,
                'categorie_id' => $womenCategory->id ?? 2,
            ],
            [
                'nom_produit' => 'Elegant Evening Gown',
                'prix' => 8900.00,
                'description' => 'Stunning evening gown for special occasions. Premium quality fabric with elegant design.',
                'nb_rest' => 15,
                'categorie_id' => $womenCategory->id ?? 2,
            ],
            [
                'nom_produit' => 'Casual T-Shirt',
                'prix' => 1200.00,
                'description' => 'Comfortable cotton t-shirt for daily wear. Available in multiple colors.',
                'nb_rest' => 75,
                'categorie_id' => $womenCategory->id ?? 2,
            ],
            [
                'nom_produit' => 'Denim Jacket',
                'prix' => 4800.00,
                'description' => 'Stylish denim jacket that goes with everything. Classic design.',
                'nb_rest' => 30,
                'categorie_id' => $womenCategory->id ?? 2,
            ],
        ];
        
        // Traditional Wear Products
        $traditionalProducts = [
            [
                'nom_produit' => 'Traditional Karakou',
                'prix' => 12500.00,
                'description' => 'Beautiful traditional Karakou for special occasions. Handcrafted with fine materials.',
                'nb_rest' => 10,
                'categorie_id' => $traditionalCategory->id ?? 4,
            ],
            [
                'nom_produit' => 'Men\'s Djellaba',
                'prix' => 5500.00,
                'description' => 'Comfortable traditional Djellaba made from high-quality wool.',
                'nb_rest' => 20,
                'categorie_id' => $traditionalCategory->id ?? 4,
            ],
            [
                'nom_produit' => 'Women\'s Caftan',
                'prix' => 15900.00,
                'description' => 'Luxurious caftan with intricate embroidery. Perfect for weddings and celebrations.',
                'nb_rest' => 8,
                'categorie_id' => $traditionalCategory->id ?? 4,
            ],
        ];
        
        // Insert all products
        $allProducts = array_merge($menProducts, $womenProducts, $traditionalProducts);
        
        foreach ($allProducts as $productData) {
            Produit::create($productData);
        }
    }
}