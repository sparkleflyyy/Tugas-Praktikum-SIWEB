<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'RG Sinanju 1/144',
                'description' => 'Real Grade skala 1/144 dengan detail luar biasa. Mobile Suit Neo Zeon yang legendaris.',
                'price' => 550000,
                'image' => 'assets/RG SINANJU.jpg',
                'stock' => 10,
            ],
            [
                'name' => 'HG Strike Freedom 1/144',
                'description' => 'High Grade skala 1/144 dari seri Gundam SEED Destiny. Dilengkapi efek wing yang memukau.',
                'price' => 280000,
                'image' => 'assets/HG-strikefreedom.jpg',
                'stock' => 7,
            ],
            [
                'name' => 'HG Haze 1/144',
                'description' => 'High Grade skala 1/144 dengan desain unik. Sempurna untuk menambah koleksi Anda.',
                'price' => 350000,
                'image' => 'assets/HG haze.jpg',
                'stock' => 5,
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
