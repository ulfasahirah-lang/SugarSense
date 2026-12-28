<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,    // Buat akun admin
            CategorySeeder::class, // Harus jalan DULU agar category_id tersedia
            SnackSeeder::class,    // 200 snack data
        ]);
    }
}
