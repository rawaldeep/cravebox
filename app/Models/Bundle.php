<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'description',
    'price',
    'compare_price',
    'is_active',
    'is_featured',
    'meta',
])]

class Bundle extends Model
{
    use HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active'   => 'boolean',
            'is_featured' => 'boolean',
            'price'       => 'decimal:2',
            'compare_price' => 'decimal:2',
            'meta'        => 'array',
        ];
    }

    /**
    * Get the bundle items for the bundle.
    */
    public function items(): HasMany
    {
        return $this->hasMany(BundleItem::class);
    }

    /**
     * Check if the bundle is in stock.
     *
     * A bundle is considered in stock if all of its items are in stock.
     */
    public function isInStock(): bool
    {
        return $this->items()->every(
            fn($item) => $item->product->stock_qty >= $item->quantity
        );
    }

    /**
     * Decrement the stock of the bundle items.
     *
     * This should be called when an order is placed for the bundle.
     */
    public function decrementStock(): void
    {
        $this->items->each(
            fn($item) => $item->product->decrementStock($item->quantity)
        );
    }
}
