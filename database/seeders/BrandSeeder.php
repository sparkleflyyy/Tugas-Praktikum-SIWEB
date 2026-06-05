<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            ['nama_brand' => 'Bandai Namco'],
            ['nama_brand' => 'Kotobukiya'],
            ['nama_brand' => 'Takara Tomy'],
            ['nama_brand' => 'Hasegawa'],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['nama_brand' => $brand['nama_brand']],
                $brand
            );
        }
    }
}
