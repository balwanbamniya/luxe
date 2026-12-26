<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CurrencyService;
use Database\Seeders\CurrencyAndRoleSeeder;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurrencyServiceTest extends TestCase
{
    use RefreshDatabase;

    private CurrencyService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CurrencyAndRoleSeeder::class);
        $this->service = app(CurrencyService::class);
        $this->service->clearCache();
    }

    public function test_formats_inr_and_usd_accurately(): void
    {
        $this->assertSame('₹24,900.00', $this->service->format(24900, 'INR'));
        $this->assertSame('$310.50', $this->service->format(310.5, 'USD'));
    }

    public function test_explicit_usd_price_takes_precedence_over_exchange_rate_fallback(): void
    {
        $productWithExplicitUsd = new Product([
            'base_price_inr' => 20000,
            'sale_price_inr' => null,
            'base_price_usd' => 260,
            'sale_price_usd' => null,
        ]);

        $pricing = $this->service->resolveProductDisplayPricing($productWithExplicitUsd, 'USD');
        $this->assertSame(260.00, $pricing['effective']);
        $this->assertSame('$260.00', $pricing['effective_formatted']);

        $productWithoutExplicitUsd = new Product([
            'base_price_inr' => 10000,
            'sale_price_inr' => null,
            'base_price_usd' => null,
            'sale_price_usd' => null,
        ]);

        // 10000 * 0.012 = 120.00
        $fallbackPricing = $this->service->resolveProductDisplayPricing($productWithoutExplicitUsd, 'USD');
        $this->assertSame(120.00, $fallbackPricing['effective']);
    }

    public function test_variant_override_takes_precedence(): void
    {
        $product = new Product([
            'base_price_inr' => 15000,
            'base_price_usd' => 190,
        ]);

        $variant = new ProductVariant([
            'price_override_inr' => 16500,
            'price_override_usd' => 210,
        ]);

        $this->assertSame(16500.00, $this->service->resolveVariantPricing($product, $variant, 'INR')['effective']);
        $this->assertSame(210.00, $this->service->resolveVariantPricing($product, $variant, 'USD')['effective']);
    }

    public function test_blocks_currency_switch_during_checkout_lock(): void
    {
        $this->expectException(DomainException::class);
        $this->service->switchCurrency('USD', true);
    }
}
