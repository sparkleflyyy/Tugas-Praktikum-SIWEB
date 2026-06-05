<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cari Category dan Brand di database
        $rg = Category::where('nama_category', 'like', '%Real Grade%')->first();
        $hg = Category::where('nama_category', 'like', '%High Grade%')->first();
        $bandai = Brand::where('nama_brand', 'like', '%Bandai%')->first();

        // Dapatkan ID atau fallback ke default
        $rgId = $rg ? $rg->id : 2;
        $hgId = $hg ? $hg->id : 1;
        $bandaiId = $bandai ? $bandai->brand_id : 1;

        $products = [
            [
                'category_id' => $rgId,
                'brand_id' => $bandaiId,
                'name' => 'RG Sinanju 1/144',
                'description' => 'Real Grade skala 1/144 dengan detail luar biasa. Mobile Suit Neo Zeon yang legendaris.',
                'price' => 550000,
                'image' => 'assets/RG SINANJU.jpg',
                'stock' => 10,
            ],
            [
                'category_id' => $hgId,
                'brand_id' => $bandaiId,
                'name' => 'HG Strike Freedom 1/144',
                'description' => 'High Grade skala 1/144 dari seri Gundam SEED Destiny. Dilengkapi efek wing yang memukau.',
                'price' => 280000,
                'image' => 'assets/HG-strikefreedom.jpg',
                'stock' => 7,
            ],
            [
                'category_id' => $hgId,
                'brand_id' => $bandaiId,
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
