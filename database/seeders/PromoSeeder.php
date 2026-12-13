<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'code' => 'COFFEE10',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'valid_from' => now()->subDay(),
                'valid_until' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'HEMAT5K',
                'discount_type' => 'fixed',
                'discount_value' => 5000,
                'valid_from' => now()->subDay(),
                'valid_until' => now()->addMonths(1),
                'is_active' => true,
            ],
        ];

        foreach ($promos as $promo) {
            Promo::firstOrCreate(['code' => $promo['code']], $promo);
        }
    }
}
