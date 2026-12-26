<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'eyebrow',
        'cta_text',
        'cta_url',
        'image_path',
        'placement',
        'sort_order',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        $now = now();

        return $query
            ->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now))
            ->orderBy('sort_order');
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            return asset('images/editorial/hero-campaign.webp');
        }

        if (str_starts_with($this->image_path, 'http') || str_starts_with($this->image_path, 'images/') || str_starts_with($this->image_path, '/images/')) {
            return asset(ltrim($this->image_path, '/'));
        }

        return asset('storage/'.ltrim($this->image_path, '/'));
    }
}
