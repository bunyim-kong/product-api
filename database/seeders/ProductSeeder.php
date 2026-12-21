<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Gentle Cleanser',
                'category' => 'Cleanser',
                'des' => 'Daily facial cleanser.',
                'price' => 12.00,
                'stock' => 20,
                'image' => 'images/cleanser.png'
            ],
            [
                'name' => 'Hydrating Serum',
                'category' => 'Serum',
                'des' => 'Lightweight hydrating serum.',
                'price' => 18.00,
                'stock' => 15,
                'image' => 'images/serum.png'
            ],
            [
                'name' => 'Daily Moisturizer',
                'category' => 'Moisturizer',
                'des' => 'Daily moisturizing cream.',
                'price' => 15.00,
                'stock' => 30,
                'image' => 'images/moisturizer.png'
            ],
            [
                'name' => 'Sunscreen SPF 50',
                'category' => 'Sunscreen',
                'des' => 'Daily sun protection.',
                'price' => 20.00,
                'stock' => 25,
                'image' => 'images/sunscreen.png'
            ],
            [
                'name' => 'Vitamin C Serum',
                'category' => 'Serum',
                'des' => 'Brightening daily facial serum.',
                'price' => 22.00,
                'stock' => 25,
                'image' => 'images/vitamin-c-serum.png'
            ],
            [
                'name' => 'Niacinamide Serum',
                'category' => 'Serum',
                'des' => 'Lightweight daily skincare serum.',
                'price' => 19.00,
                'stock' => 30,
                'image' => 'images/niacinamide-serum.png'
            ],
            [
                'name' => 'Soothing Toner',
                'category' => 'Toner',
                'des' => 'Refreshing and gentle facial toner.',
                'price' => 14.00,
                'stock' => 20,
                'image' => 'images/toner.png'
            ],
            [
                'name' => 'Facial Mist',
                'category' => 'Mist',
                'des' => 'Refreshing mist for everyday use.',
                'price' => 11.00,
                'stock' => 35,
                'image' => 'images/facial-mist.png'
            ],
            [
                'name' => 'Clay Mask',
                'category' => 'Mask',
                'des' => 'Gentle facial cleansing mask.',
                'price' => 16.00,
                'stock' => 18,
                'image' => 'images/clay-mask.png'
            ],
            [
                'name' => 'Eye Cream',
                'category' => 'Cream',
                'des' => 'Moisturizing cream for the eye area.',
                'price' => 24.00,
                'stock' => 15,
                'image' => 'images/eye-cream.png'
            ],
            [
                'name' => 'Lip Balm',
                'category' => 'Lip Care',
                'des' => 'Soft and moisturizing lip balm.',
                'price' => 6.00,
                'stock' => 40,
                'image' => 'images/lip-balm.png'
            ],
            [
                'name' => 'Cleansing Oil',
                'category' => 'Cleanser',
                'des' => 'Gentle oil-based facial cleanser.',
                'price' => 17.00,
                'stock' => 22,
                'image' => 'images/cleansing-oil.png'
            ]
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}