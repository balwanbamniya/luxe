<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CurrencySetting extends Model
{
    protected $fillable = [
        'code',
        'name',
        'symbol',
        'exchange_rate_from_inr',
        'decimal_places',
        'shipping_flat_rate',
        'free_shipping_threshold',
        'is_default',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'exchange_rate_from_inr' => 'float',
            'decimal_places' => 'integer',
            'shipping_flat_rate' => 'float',
            'free_shipping_threshold' => 'float',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
