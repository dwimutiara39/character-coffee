<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'unit', 'current_stock', 'min_stock_alert'])]
class Ingredient extends Model
{
    protected function casts(): array
    {
        return [
            'current_stock' => 'decimal:2',
            'min_stock_alert' => 'decimal:2',
        ];
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(ProductRecipe::class);
    }

    public function isLowStock(): bool
    {
        return (float) $this->current_stock <= (float) $this->min_stock_alert;
    }
}
