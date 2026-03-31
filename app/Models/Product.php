<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'sku',
    'name',
    'slug',
    'description',
    'category_id',
    'stock_qty',
    'is_active',
    'is_featured',
    'external_ref',
    'meta',
])]

class Product extends Model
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
            'meta'        => 'array',
        ];
    }

    /**
     * Get the category that the product belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the prices for the product.
     */
    public function prices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    /**
     * Get the bundle items for the product.
     */
    public function bundleItems(): HasMany
    {
        return $this->hasMany(BundleItem::class);
    }

    /**
    * Get the price for the product based on the user's account type.
    */
    public function getPriceFor(User $user): ?ProductPrice
    {
        if($user->isBusinessAccount() && $user->isApproved()) {
            $type = 'Wholesale';
        } else {
            $type = 'retail';
        }

        return $this->prices()
            ->where('priceList', fn($q) => $q->where('type', $type))
            ->first();
    }

    /**
     * Determine if the product is in stock.
     */
    public function isInStock(): bool
    {
        return $this->stock_qty > 0;
    }

    /**
    * Decrement the stock quantity by a given amount.
    */
    public function decrementStock(int $quantity): void
    {
        $this->decrement('stock_qty', $quantity);
    }
}
