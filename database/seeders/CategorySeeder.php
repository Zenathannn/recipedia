<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sarapan',
                'slug' => 'sarapan',
                'icon' => 'sun',
                'description' => 'Resep sarapan pagi yang lezat dan bergizi'
            ],
            [
                'name' => 'Makan Siang',
                'slug' => 'makan-siang',
                'icon' => 'utensils',
                'description' => 'Hidangan utama untuk makan siang'
            ],
            [
                'name' => 'Makan Malam',
                'slug' => 'makan-malam',
                'icon' => 'moon',
                'description' => 'Resep spesial untuk makan malam'
            ],
            [
                'name' => 'Cemilan',
                'slug' => 'cemilan',
                'icon' => 'cookie',
                'description' => 'Kudapan ringan untuk santai bersama'
            ],
            [
                'name' => 'Dessert',
                'slug' => 'dessert',
                'icon' => 'ice-cream',
                'description' => 'Hidangan penutup manis dan lezat'
            ],
            [
                'name' => 'Minuman',
                'slug' => 'minuman',
                'icon' => 'coffee',
                'description' => 'Berbagai minuman segar dan hangat'
            ],
            [
                'name' => 'Sehat',
                'slug' => 'sehat',
                'icon' => 'heart',
                'description' => 'Resep sehat untuk gaya hidup seimbang'
            ],
            [
                'name' => 'Tradisional',
                'slug' => 'tradisional',
                'icon' => 'home',
                'description' => 'Masakan tradisional Indonesia'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
