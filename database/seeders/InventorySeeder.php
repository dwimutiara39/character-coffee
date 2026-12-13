<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductRecipe;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = [
            ['name' => 'Espresso Beans', 'unit' => 'gram', 'current_stock' => 5000, 'min_stock_alert' => 500],
            ['name' => 'Fresh Milk', 'unit' => 'ml', 'current_stock' => 10000, 'min_stock_alert' => 1000],
            ['name' => 'Oat Milk', 'unit' => 'ml', 'current_stock' => 3000, 'min_stock_alert' => 500],
            ['name' => 'Simple Syrup', 'unit' => 'ml', 'current_stock' => 2000, 'min_stock_alert' => 300],
            ['name' => 'Matcha Powder', 'unit' => 'gram', 'current_stock' => 1000, 'min_stock_alert' => 150],
            ['name' => 'Paper Cup', 'unit' => 'pcs', 'current_stock' => 250, 'min_stock_alert' => 50],
        ];

        $map = [];
        foreach ($ingredients as $item) {
            $ing = Ingredient::firstOrCreate(['name' => $item['name']], $item);
            $map[$item['name']] = $ing->id;
        }

        $latte = Product::where('name', 'Character Signature Latte')->first();
        if ($latte) {
            ProductRecipe::firstOrCreate(['product_id' => $latte->id, 'ingredient_id' => $map['Espresso Beans']], ['quantity_required' => 18]);
            ProductRecipe::firstOrCreate(['product_id' => $latte->id, 'ingredient_id' => $map['Fresh Milk']], ['quantity_required' => 150]);
            ProductRecipe::firstOrCreate(['product_id' => $latte->id, 'ingredient_id' => $map['Paper Cup']], ['quantity_required' => 1]);
        }

        $americano = Product::where('name', 'Americano')->first();
        if ($americano) {
            ProductRecipe::firstOrCreate(['product_id' => $americano->id, 'ingredient_id' => $map['Espresso Beans']], ['quantity_required' => 18]);
            ProductRecipe::firstOrCreate(['product_id' => $americano->id, 'ingredient_id' => $map['Paper Cup']], ['quantity_required' => 1]);
        }
    }
}
