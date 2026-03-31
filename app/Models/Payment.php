<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id',
    'mollie_id',
    'status',
    'method',
    'amount',
    'paid_at',
    'meta',
])]

class Payment extends Model
{
    use HasUuids;

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'meta' => 'array',
    ];

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
