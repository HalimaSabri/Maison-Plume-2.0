<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        $supplier = Supplier::first();

        if (!$supplier) {
            $this->command->error('No supplier found. Please run UserSeeder first.');
            return;
        }

        $products = [
            [
                'name' => 'Blue White Bouquets',
                'description' => 'Elegant blue and white flower arrangement perfect for any occasion. Features premium roses and lilies.',
                'price' => 90.00,
                'promo_price' => 45.00,
                'stock' => 25,
                'sku' => 'BWB-001',
                'images' => ['blue-white-bouquet-1.jpg', 'blue-white-bouquet-2.jpg'],
                'weight' => 1.5,
                'color' => 'Blue',
                'size' => 'Standard',
                'is_featured' => true,
            ],
            [
                'name' => 'Royal Pink Bouquets',
                'description' => 'Stunning pink bouquet with premium roses and seasonal flowers. Perfect for anniversaries and special moments.',
                'price' => 75.00,
                'promo_price' => null,
                'stock' => 30,
                'sku' => 'RPB-002',
                'images' => ['royal-pink-bouquet-1.jpg'],
                'weight' => 1.2,
                'color' => 'Pink',
                'size' => 'Standard',
                'is_featured' => true,
            ],
            [
                'name' => 'Lavenders Bouquets',
                'description' => 'Fragrant lavender bouquet with purple flowers and greenery. Soothing and elegant.',
                'price' => 60.00,
                'promo_price' => 48.00,
                'stock' => 15,
                'sku' => 'LAV-003',
                'images' => ['lavender-bouquet-1.jpg'],
                'weight' => 1.0,
                'color' => 'Purple',
                'size' => 'Deluxe',
                'is_featured' => false,
            ],
            [
                'name' => 'Fresh Flower Basket',
                'description' => 'Beautiful mixed flower basket with seasonal blooms. Perfect for home decoration.',
                'price' => 85.00,
                'promo_price' => null,
                'stock' => 20,
                'sku' => 'FFB-004',
                'images' => ['flower-basket-1.jpg', 'flower-basket-2.jpg'],
                'weight' => 2.0,
                'color' => 'Mixed',
                'size' => 'Large',
                'is_featured' => true,
            ],
            [
                'name' => 'Red Rose Romance',
                'description' => 'Classic red roses arrangement symbolizing love and passion. Perfect for Valentine\'s Day.',
                'price' => 120.00,
                'promo_price' => 95.00,
                'stock' => 18,
                'sku' => 'RRR-005',
                'images' => ['red-rose-romance-1.jpg'],
                'weight' => 1.8,
                'color' => 'Red',
                'size' => 'Premium',
                'is_featured' => true,
            ],
            [
                'name' => 'Sunshine Yellow Tulips',
                'description' => 'Bright yellow tulips that bring sunshine to any room. Fresh and cheerful.',
                'price' => 55.00,
                'promo_price' => null,
                'stock' => 35,
                'sku' => 'SYT-006',
                'images' => ['yellow-tulips-1.jpg'],
                'weight' => 0.8,
                'color' => 'Yellow',
                'size' => 'Standard',
                'is_featured' => false,
            ],
            [
                'name' => 'White Orchid Elegance',
                'description' => 'Elegant white orchids in a modern pot. Sophisticated and long-lasting.',
                'price' => 150.00,
                'promo_price' => null,
                'stock' => 12,
                'sku' => 'WOE-007',
                'images' => ['white-orchid-1.jpg'],
                'weight' => 1.5,
                'color' => 'White',
                'size' => 'Premium',
                'is_featured' => true,
            ],
            [
                'name' => 'Daisy Field Mix',
                'description' => 'Charming daisy mix with colorful wildflowers. Perfect for casual occasions.',
                'price' => 45.00,
                'promo_price' => 35.00,
                'stock' => 40,
                'sku' => 'DFM-008',
                'images' => ['daisy-mix-1.jpg'],
                'weight' => 0.7,
                'color' => 'Mixed',
                'size' => 'Standard',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $productData) {
            // Assign random category
            $category = $categories->random();
            
            Product::create([
                ...$productData,
                'category_id' => $category->id,
                'supplier_id' => $supplier->id,
            ]);
        }
    }
}
