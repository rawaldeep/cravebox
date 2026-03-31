<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'name',
    'carrier',
    'min_order_value',
    'cost',
    'is_free',
    'is_active',
    'sort_order',
])]

class ShippingRule extends Model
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
            'is_free'         => 'boolean',
            'is_active'       => 'boolean',
            'min_order_value' => 'decimal:2',
            'cost'            => 'decimal:2',
        ];
    }

    public function calculateFor(float $subtotal): self
    {
        return static::where('is_active', true)
            ->where('min_order_value', '<=', $subtotal)
            ->orderByDesc('min_order_value')
            ->firstorFail();
    }
}
