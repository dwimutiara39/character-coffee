<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Order;
use App\Models\ProductRecipe;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function deductStockForOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order->loadMissing('items');

            foreach ($order->items as $item) {
                $recipes = ProductRecipe::where('product_id', $item->product_id)->get();

                foreach ($recipes as $recipe) {
                    $deductAmount = (float) $recipe->quantity_required * (int) $item->quantity;

                    Ingredient::where('id', $recipe->ingredient_id)
                        ->decrement('current_stock', $deductAmount);
                }
            }
        });
    }
}
