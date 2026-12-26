<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku_prefix',
        'short_description',
        'description',
        'fabric_and_care',
        'base_price_inr',
        'sale_price_inr',
        'base_price_usd',
        'sale_price_usd',
        'is_active',
        'is_featured',
        'is_new_arrival',
        'is_best_seller',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'base_price_inr' => 'float',
            'sale_price_inr' => 'float',
            'base_price_usd' => 'float',
            'sale_price_usd' => 'float',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_best_seller' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true);
    }

    public function inventories(): HasManyThrough
    {
        return $this->hasManyThrough(Inventory::class, ProductVariant::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isOnSale(): bool
    {
        return $this->sale_price_inr !== null && $this->sale_price_inr < $this->base_price_inr;
    }

    public function effectivePriceInr(): float
    {
        return $this->isOnSale() ? (float) $this->sale_price_inr : (float) $this->base_price_inr;
    }

    public function totalStock(): int
    {
        if ($this->relationLoaded('variants')) {
            return (int) $this->variants
                ->where('is_active', true)
                ->sum(fn (ProductVariant $variant) => $variant->inventory?->availableQuantity() ?? 0);
        }

        return (int) $this->inventories()->sum('quantity');
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $image = $this->relationLoaded('images')
            ? $this->images->first()
            : ($this->relationLoaded('primaryImage') ? $this->primaryImage : $this->primaryImage()->first());

        return $image ? $image->url : asset('images/editorial/collection-womens.webp');
    }

    public function getHoverImageUrlAttribute(): ?string
    {
        if ($this->relationLoaded('images') && $this->images->count() > 1) {
            return $this->images->values()->get(1)?->url;
        }

        return null;
    }
}
