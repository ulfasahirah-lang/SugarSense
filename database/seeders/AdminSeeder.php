<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
{
    $password = env('ADMIN_PASSWORD');

    if (empty($password)) {
        throw new \RuntimeException(
            'ADMIN_PASSWORD must be configured in .env'
        );
    }

    DB::table('users')->updateOrInsert(
        ['email' => 'admin@sugarsense.com'],
        [
            'name'       => 'Admin SugarSense',
            'email'      => 'admin@sugarsense.com',
            'password'   => Hash::make($password),
            'is_admin'   => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    $this->command->info('Admin seeded successfully!');
}
}
