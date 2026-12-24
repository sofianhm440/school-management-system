<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryItem extends Model
{
    protected $fillable = [
        'item_code',
        'name',
        'category',
        'quantity',
        'unit',
        'condition',
        'location',
        'purchase_date',
        'purchase_price',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'purchase_date' => 'date',
            'purchase_price' => 'decimal:2',
        ];
    }

    public function transactions(): HasMany
    {
       return $this->hasMany(InventoryTransaction::class);
    }
}
