<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


#[Fillable([
    'user_id',
    'label',
    'street',
    'house_number',
    'city',
    'postcode',
    'country',
    'is_default',
])]

class Address extends Model
{
    use HasUuids;


    /**
     * Get attributes that should be cast.
     * 
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    /**
     * Get the user that owns the address.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFullAddressAttribute(): string
    {
        return "{$this->street} {$this->house_number}, {$this->postcode} {$this->city}, {$this->country}";
    }
}
