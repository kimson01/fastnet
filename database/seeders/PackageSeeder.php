<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        Package::create([
            'name' => '1 Hour Basic',
            'price' => 10,
            'speed' => '1Mbps',
            'duration_hours' => 1,
            'mikrotik_profile' => 'Basic-1M',
        ]);

        Package::create([
            'name' => '24 Hours Premium',
            'price' => 50,
            'speed' => '5Mbps',
            'duration_hours' => 24,
            'mikrotik_profile' => 'Premium-5M',
        ]);
    }
}