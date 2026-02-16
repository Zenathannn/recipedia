<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
            AdminSeeder::class,
            // UserSeeder::class, // Optional: untuk data dummy user
            // RecipeSeeder::class, // Optional: untuk data dummy resep
        ]);
    }
}
