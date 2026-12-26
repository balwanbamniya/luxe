<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CurrencySetting;
use App\Models\Product;
use App\Models\ProductVariant;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class CurrencyService
{
    public const SESSION_KEY = 'luxe_currency';
    private const CACHE_KEY = 'luxe.currency_settings.v1';

    /** @var Collection<string, CurrencySetting>|null */
    private ?Collection $loadedSettings = null;

    /**
     * @return Collection<string, CurrencySetting>
     */
    public function allSettings(): Collection
    {
        if ($this->loadedSettings !== null) {
            return $this->loadedSettings;
        }

        try {
            if (! Schema::hasTable('currency_settings')) {
                return $this->fallbackSettings();
            }

            /** @var Collection<string, CurrencySetting> $settings */
            $settings = Cache::remember(self::CACHE_KEY, 3600, function () {
                return CurrencySetting::query()
                    ->where('is_active', true)
                    ->get()
                    ->keyBy(fn (CurrencySetting $item) => strtoupper($item->code));
            });

            if ($settings->isEmpty()) {
                return $this->fallbackSettings();
            }

            return $this->loadedSettings = $settings;
        } catch (\Throwable) {
            return $this->fallbackSettings();
        }
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->loadedSettings = null;
    }

    public function activeCode(): string
    {
        $code = strtoupper((string) session(self::SESSION_KEY, config('luxe.currency.default', 'INR')));
        $settings = $this->allSettings();

        if ($settings->has($code)) {
            return $code;
        }

        return $settings->firstWhere('is_default', true)?->code ?? 'INR';
    }

    public function activeSetting(?string $code = null): CurrencySetting
    {
        $resolvedCode = strtoupper($code ?? $this->activeCode());
        $settings = $this->allSettings();

        return $settings->get($resolvedCode)
            ?? $settings->firstWhere('is_default', true)
            ?? $this->fallbackSettings()->get('INR');
    }

    public function activeSymbol(?string $code = null): string
    {
        return $this->activeSetting($code)->symbol;
    }

    public function switchCurrency(string $code, bool $isCheckoutLocked = false): CurrencySetting
    {
        if ($isCheckoutLocked) {
            throw new DomainException('Currency cannot be changed during active checkout.');
        }

        $normalized = strtoupper(trim($code));
        $settings = $this->allSettings();

        if (! $settings->has($normalized)) {
            throw new DomainException("Unsupported currency [{$normalized}].");
        }

        session([self::SESSION_KEY => $normalized]);

        return $settings->get($normalized);
    }

    public function convertFromInr(float $amountInr, ?string $targetCode = null): float
    {
        $setting = $this->activeSetting($targetCode);
        if ($setting->code === 'INR') {
            return round($amountInr, 2);
        }

        return round($amountInr * (float) $setting->exchange_rate_from_inr, 2);
    }

    public function convertToInr(float $amount, ?string $sourceCode = null): float
    {
        $setting = $this->activeSetting($sourceCode);
        if ($setting->code === 'INR' || $setting->exchange_rate_from_inr <= 0) {
            return round($amount, 2);
        }

        return round($amount / (float) $setting->exchange_rate_from_inr, 2);
    }

    public function format(float $amount, ?string $currencyCode = null): string
    {
        $setting = $this->activeSetting($currencyCode);
        $decimals = $setting->decimal_places ?? 2;

        return $setting->symbol.number_format($amount, $decimals, '.', ',');
    }

    /**
     * @return array{
     *   currency: string,
     *   symbol: string,
     *   base: float,
     *   effective: float,
     *   is_on_sale: bool,
     *   base_formatted: string,
     *   effective_formatted: string
     * }
     */
    public function resolveProductDisplayPricing(Product $product, ?string $currencyCode = null): array
    {
        $setting = $this->activeSetting($currencyCode);
        $code = $setting->code;

        if ($code === 'USD') {
            $base = $product->base_price_usd !== null
                ? (float) $product->base_price_usd
                : $this->convertFromInr((float) $product->base_price_inr, 'USD');

            $isOnSale = false;
            $effective = $base;

            if ($product->sale_price_usd !== null && $product->sale_price_usd < $base) {
                $effective = (float) $product->sale_price_usd;
                $isOnSale = true;
            } elseif ($product->sale_price_usd === null && $product->isOnSale()) {
                $convertedSale = $this->convertFromInr((float) $product->sale_price_inr, 'USD');
                if ($convertedSale < $base) {
                    $effective = $convertedSale;
                    $isOnSale = true;
                }
            }
        } else {
            $base = (float) $product->base_price_inr;
            $isOnSale = $product->isOnSale();
            $effective = $isOnSale ? (float) $product->sale_price_inr : $base;
        }

        return [
            'currency' => $code,
            'symbol' => $setting->symbol,
            'base' => round($base, 2),
            'effective' => round($effective, 2),
            'is_on_sale' => $isOnSale,
            'base_formatted' => $this->format($base, $code),
            'effective_formatted' => $this->format($effective, $code),
        ];
    }

    /**
     * @return array{
     *   currency: string,
     *   symbol: string,
     *   base: float,
     *   effective: float,
     *   is_on_sale: bool,
     *   base_formatted: string,
     *   effective_formatted: string
     * }
     */
    public function resolveVariantPricing(Product $product, ProductVariant $variant, ?string $currencyCode = null): array
    {
        $setting = $this->activeSetting($currencyCode);
        $code = $setting->code;

        if ($code === 'USD' && $variant->price_override_usd !== null) {
            $price = round((float) $variant->price_override_usd, 2);

            return [
                'currency' => $code,
                'symbol' => $setting->symbol,
                'base' => $price,
                'effective' => $price,
                'is_on_sale' => false,
                'base_formatted' => $this->format($price, $code),
                'effective_formatted' => $this->format($price, $code),
            ];
        }

        if ($variant->price_override_inr !== null) {
            $price = $code === 'USD'
                ? $this->convertFromInr((float) $variant->price_override_inr, 'USD')
                : round((float) $variant->price_override_inr, 2);

            return [
                'currency' => $code,
                'symbol' => $setting->symbol,
                'base' => $price,
                'effective' => $price,
                'is_on_sale' => false,
                'base_formatted' => $this->format($price, $code),
                'effective_formatted' => $this->format($price, $code),
            ];
        }

        return $this->resolveProductDisplayPricing($product, $code);
    }

    /**
     * @return Collection<string, CurrencySetting>
     */
    private function fallbackSettings(): Collection
    {
        $inr = new CurrencySetting([
            'code' => 'INR',
            'name' => 'Indian Rupee',
            'symbol' => '₹',
            'exchange_rate_from_inr' => 1.0,
            'decimal_places' => 2,
            'shipping_flat_rate' => 250.0,
            'free_shipping_threshold' => 15000.0,
            'is_default' => true,
            'is_active' => true,
        ]);

        $usd = new CurrencySetting([
            'code' => 'USD',
            'name' => 'US Dollar',
            'symbol' => '$',
            'exchange_rate_from_inr' => (float) config('luxe.currency.fallback_usd_rate', 0.012),
            'decimal_places' => 2,
            'shipping_flat_rate' => 18.0,
            'free_shipping_threshold' => 250.0,
            'is_default' => false,
            'is_active' => true,
        ]);

        return collect(['INR' => $inr, 'USD' => $usd]);
    }
}
