<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\ProductRecipe;

class InventoryController extends Controller
{
    public function index()
    {
        return view('inventory.index', [
            'title' => 'Inventaris & Resep',
            'ingredients' => Ingredient::orderBy('name')->get(),
            'recipes' => ProductRecipe::with(['product', 'ingredient'])->get(),
        ]);
    }
}
