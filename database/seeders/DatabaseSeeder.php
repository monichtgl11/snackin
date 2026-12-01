<?php

namespace Database\Seeders;

use App\Models\{Category, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Satu-satunya akun awal: admin. Tidak ada akun customer/seller demo.
        User::firstOrCreate(
            ['email' => 'admin@snackin.test'],
            [
                'name' => 'Admin Snackin',
                'password' => 'password',
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Kategori dasar untuk marketplace cemilan.
        Category::firstOrCreate(
            ['slug' => 'cemilan'],
            ['name' => 'Cemilan']
        );
    }
}
