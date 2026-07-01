<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Regular Delivery',
                'code' => 'regular',
                'cost' => 15000,
                'description' => 'Pengiriman regular 3-5 hari kerja',
                'is_active' => true
            ],
            [
                'name' => 'Express Delivery',
                'code' => 'express',
                'cost' => 30000,
                'description' => 'Pengiriman express 1-2 hari kerja',
                'is_active' => true
            ],
            [
                'name' => 'Same Day Delivery',
                'code' => 'same_day',
                'cost' => 50000,
                'description' => 'Pengiriman di hari yang sama (untuk pemesanan sebelum jam 12 siang)',
                'is_active' => true
            ]
        ];

        foreach ($methods as $method) {
            ShippingMethod::create($method);
        }
    }
}
