<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\ShippingMethodSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ShippingMethodSeeder::class,
            PermissionSeeder::class,
        ]);

        // Create or update admin user
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@dapurani.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'),
                'is_admin' => true,
                'role' => \App\Models\User::ROLE_ADMIN
            ]
        );

        // Create or update pemilik user
        \App\Models\User::updateOrCreate(
            ['email' => 'pemilik@dapurani.com'],
            [
                'name' => 'Pemilik',
                'password' => bcrypt('pemilik123'),
                'is_admin' => false,
                'role' => \App\Models\User::ROLE_PEMILIK
            ]
        );

        // Create or update regular user
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'is_admin' => false,
                'role' => \App\Models\User::ROLE_USER
            ]
        );
    }
}
