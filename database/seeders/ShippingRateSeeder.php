<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShippingRate; 

class ShippingRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rates = [
            [
                'name' => 'Express (Dalam Kota)',
                'code' => 'EXP_LOCAL',
                'cost' => 30000,
                'estimation' => '1 Hari (Sameday)',
            ],
            [
                'name' => 'Reguler (Dalam Kota)',
                'code' => 'REG_LOCAL',
                'cost' => 10000,
                'estimation' => '2-3 Hari',
            ],
            [
                'name' => 'Ekspres Luar Kota',
                'code' => 'EXP_OUT',
                'cost' => 80000,
                'estimation' => '1-2 Hari',
            ],
            [
                'name' => 'Reguler Luar Kota',
                'code' => 'REG_OUT',
                'cost' => 50000,
                'estimation' => '4-5 Hari',
            ],
        ];

        foreach ($rates as $rate) {
            ShippingRate::create($rate);
        }
    }
}