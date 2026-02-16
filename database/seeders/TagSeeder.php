<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'Pedas',
            'Manis',
            'Gurih',
            'Asam',
            'Renyah',
            'Lezat',
            'Cepat Saji',
            'Diet',
            'Vegetarian',
            'Vegan',
            'Halal',
            'Bebas Gluten',
            'Rendah Karbohidrat',
            'Tinggi Protein',
            'Mudah',
            'Murah',
            'Mewah',
            'Anak-Anak',
            'Pesta',
            'Ramadhan'
        ];

        foreach ($tags as $tag) {
            Tag::create([
                'name' => $tag,
                'slug' => Str::slug($tag)
            ]);
        }
    }
}
