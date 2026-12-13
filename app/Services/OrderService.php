<?php

namespace App\Services;

use App\Models\Modifier;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    private const TAX_RATE = 0.10; // PPN/PB1 10%

    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $subtotal = 0;
            $preparedItems = [];

            foreach ($data['items'] as $itemData) {
                $product = Product::where('id', $itemData['product_id'])
                    ->where('is_available', true)
                    ->firstOrFail();

                $modifierIds = $itemData['modifier_ids'] ?? [];
                $modifiers = empty($modifierIds)
                    ? collect()
                    : Modifier::whereIn('id', $modifierIds)->where('is_available', true)->get();

                $modifierTotal = $modifiers->sum('additional_price');
                $unitPrice = (float) $product->base_price + (float) $modifierTotal;
                $quantity = (int) $itemData['quantity'];
                $itemSubtotal = $unitPrice * $quantity;
                $subtotal += $itemSubtotal;

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $itemSubtotal,
                    'notes' => $itemData['notes'] ?? null,
                    'modifiers' => $modifiers,
                ];
            }

            $discountAmount = (float) ($data['discount_amount'] ?? 0);
            $taxableAmount = max(0, $subtotal - $discountAmount);
            $taxAmount = round($taxableAmount * self::TAX_RATE, 2);
            $totalAmount = $taxableAmount + $taxAmount;

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'table_id' => $data['table_id'] ?? null,
                'cashier_id' => $data['cashier_id'] ?? null,
                'customer_name' => $data['customer_name'],
                'order_type' => $data['order_type'] ?? 'dine_in',
                'status' => $data['status'] ?? 'pending',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
            ]);

            foreach ($preparedItems as $item) {
                $orderItem = $order->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                    'notes' => $item['notes'],
                ]);

                foreach ($item['modifiers'] as $modifier) {
                    $orderItem->modifiers()->create([
                        'modifier_id' => $modifier->id,
                        'modifier_name_snapshot' => $modifier->name,
                        'price_snapshot' => $modifier->additional_price,
                    ]);
                }
            }

            return $order->load(['table', 'cashier', 'items.product', 'items.modifiers']);
        });
    }

    private function generateOrderNumber(): string
    {
        $prefix = 'ORD-' . now()->format('Ymd') . '-';
        $countToday = Order::whereDate('created_at', today())->count() + 1;

        return $prefix . str_pad((string) $countToday, 4, '0', STR_PAD_LEFT);
    }
}
