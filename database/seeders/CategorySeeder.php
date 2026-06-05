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
            ['nama_category' => 'High Grade (HG)'],
            ['nama_category' => 'Real Grade (RG)'],
            ['nama_category' => 'Master Grade (MG)'],
            ['nama_category' => 'Perfect Grade (PG)'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['nama_category' => $category['nama_category']],
                $category
            );
        }
    }
}
