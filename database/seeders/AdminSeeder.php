<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'role_id' => 1, // ID 1 = Admin (dari RoleSeeder)
            'name' => 'Admin Recipedia',
            'email' => 'admin@recipedia.com',
            'password' => Hash::make('admin123'), // Ganti password ini!
            'avatar' => null,
            'bio' => 'Administrator utama Recipedia',
            'is_active' => true,
        ]);

        // Opsional: Buat admin kedua
        User::create([
            'role_id' => 1,
            'name' => 'Super Admin',
            'email' => 'super@recipedia.com',
            'password' => Hash::make('super123'),
            'avatar' => null,
            'bio' => 'Super Administrator',
            'is_active' => true,
        ]);
    }
}
