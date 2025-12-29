<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Roses',
                'description' => 'Beautiful roses for every occasion',
                'is_active' => true,
            ],
            [
                'name' => 'Tulips',
                'description' => 'Elegant tulips in various colors',
                'is_active' => true,
            ],
            [
                'name' => 'Lilies',
                'description' => 'Fragrant lilies for special moments',
                'is_active' => true,
            ],
            [
                'name' => 'Orchids',
                'description' => 'Exotic orchids for sophisticated tastes',
                'is_active' => true,
            ],
            [
                'name' => 'Daisies',
                'description' => 'Cheerful daisies to brighten any day',
                'is_active' => true,
            ],
            [
                'name' => 'Sunflowers',
                'description' => 'Bright and cheerful sunflowers',
                'is_active' => true,
            ],
            [
                'name' => 'Bouquets',
                'description' => 'Mixed flower bouquets for all occasions',
                'is_active' => true,
            ],
            [
                'name' => 'Flower Baskets',
                'description' => 'Beautiful arrangements in baskets',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
