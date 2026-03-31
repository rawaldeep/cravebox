<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id',
    'order_number',
    'status',
    'type',
    'subtotal',
    'shipping_cost',
    'total',
    'address_id',
    'carrier',
    'tracking_number',
    'notes',
    'meta',
])]

class Order extends Model
{
    use HasUuids;

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total' => 'decimal:2',
        'meta' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isB2B(): bool
    {
        return $this->type === 'b2b';
    }

    public static function generateOrderNumber(): string
    {
        $year = now()->format('Y');
        $latest = static::whereYear('created_at', $year)->count() + 1;
        return 'CB-' . $year . '-' . str_pad($latest, 5, '0', STR_PAD_LEFT);
    }
}
