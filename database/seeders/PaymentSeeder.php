<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        if (Payment::exists()) {
            return;
        }

        $orders = Order::all();
        foreach ($orders as $index => $order) {
            $isPaid = $order->status !== 'pending';
            $method = $index % 2 === 0 ? 'cash' : 'qris';

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $method,
                'amount_paid' => $order->total_amount,
                'payment_status' => $isPaid ? 'paid' : 'unpaid',
                'reference_number' => strtoupper($method) . '-' . strtoupper(Str::random(8)),
                'paid_at' => $isPaid ? now() : null,
            ]);
        }
    }
}
