<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'sku',
        'size',
        'color_name',
        'color_hex',
        'price_override_inr',
        'price_override_usd',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_override_inr' => 'float',
            'price_override_usd' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }

    public function availableStock(): int
    {
        return $this->inventory?->availableQuantity() ?? 0;
    }

    public function isInStock(): bool
    {
        return $this->is_active && $this->availableStock() > 0;
    }
}
