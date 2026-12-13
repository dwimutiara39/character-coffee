<?php

namespace Database\Seeders;

use App\Models\CafeTable;
use App\Models\Modifier;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::exists()) {
            return;
        }

        $orderService = app(OrderService::class);
        $cashier = User::where('role', 'cashier')->first();
        $table1 = CafeTable::where('table_number', 'Meja 01')->first();
        $table2 = CafeTable::where('table_number', 'Meja 02')->first();

        $latte = Product::where('name', 'Character Signature Latte')->first();
        $americano = Product::where('name', 'Americano')->first();
        $croissant = Product::where('name', 'Butter Croissant')->first();

        $ice = Modifier::where('name', 'Ice')->first();
        $lessSugar = Modifier::where('name', 'Less Sugar')->first();
        $oatMilk = Modifier::where('name', 'Oat Milk')->first();

        if (! $latte || ! $americano) {
            return;
        }

        $samples = [
            [
                'table_id' => $table1?->id,
                'cashier_id' => $cashier?->id,
                'customer_name' => 'Andi',
                'order_type' => 'dine_in',
                'status' => 'pending',
                'items' => [
                    [
                        'product_id' => $latte->id,
                        'quantity' => 2,
                        'notes' => 'Es sedikit saja',
                        'modifier_ids' => array_filter([$ice?->id, $lessSugar?->id, $oatMilk?->id]),
                    ],
                ],
            ],
            [
                'table_id' => $table2?->id,
                'cashier_id' => $cashier?->id,
                'customer_name' => 'Budi',
                'order_type' => 'dine_in',
                'status' => 'preparing',
                'items' => [
                    [
                        'product_id' => $americano->id,
                        'quantity' => 1,
                        'modifier_ids' => array_filter([$ice?->id]),
                    ],
                    ...($croissant ? [['product_id' => $croissant->id, 'quantity' => 1]] : []),
                ],
            ],
            [
                'table_id' => null,
                'cashier_id' => $cashier?->id,
                'customer_name' => 'Citra',
                'order_type' => 'takeaway',
                'status' => 'completed',
                'items' => [
                    [
                        'product_id' => $latte->id,
                        'quantity' => 1,
                        'modifier_ids' => array_filter([$lessSugar?->id]),
                    ],
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $orderService->createOrder($sample);
        }
    }
}
