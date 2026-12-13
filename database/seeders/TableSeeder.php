<?php

namespace Database\Seeders;

use App\Models\CafeTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $tableNumber = 'Meja ' . str_pad((string) $i, 2, '0', STR_PAD_LEFT);

            CafeTable::firstOrCreate(
                ['table_number' => $tableNumber],
                [
                    'qr_code_token' => Str::random(16),
                    'status' => $i <= 2 ? 'occupied' : 'available',
                ]
            );
        }
    }
}
