<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartCurrencyAndCouponTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_ajax_cart_lifecycle_enforces_stock_and_calculates_coupons_across_currencies(): void
    {
        $blazer = Product::with('variants.inventory')
            ->where('slug', 'alabaster-double-breasted-virgin-wool-blazer')
            ->firstOrFail();
        $variant = $blazer->variants->firstOrFail();
        $variant->inventory->update(['quantity' => 4]);

        // Exceeding stock fails cleanly with 422
        $this->postJson('/cart/items', [
            'product_variant_id' => $variant->id,
            'quantity' => 5,
        ])->assertStatus(422);

        // Adding 1 piece succeeds (INR 24,900 -> free shipping unlocked >= 15,000)
        $addRes = $this->postJson('/cart/items', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertOk();

        $this->assertSame(1, $addRes->json('cart.item_count'));
        $this->assertEquals(24900.0, $addRes->json('cart.subtotal'));
        $this->assertEquals(0.0, $addRes->json('cart.shipping_total'));

        $cartItemId = $addRes->json('cart.items.0.id');

        // Apply 10% coupon LUXE10 -> 2,490 discount -> 22,410 grand total
        $couponRes = $this->postJson('/cart/coupon', ['code' => 'luxe10'])->assertOk();
        $this->assertSame('LUXE10', $couponRes->json('cart.coupon_code'));
        $this->assertEquals(2490.0, $couponRes->json('cart.discount_total'));
        $this->assertEquals(22410.0, $couponRes->json('cart.grand_total'));

        // Switch storefront currency to USD -> explicit USD price $310 -> 10% off ($31) = $279 (>= $250 free shipping)
        $this->post('/currency/switch', ['currency' => 'USD'])->assertRedirect();

        $this->get('/cart')
            ->assertOk()
            ->assertSee('$310.00')
            ->assertSee('$279.00');

        // Attempting currency switch from checkout referer is rejected
        $this->withHeaders(['referer' => 'http://localhost:8080/checkout'])
            ->post('/currency/switch', ['currency' => 'INR']);
        $this->assertSame('USD', session('luxe_currency'));

        // Update quantity to 2
        $updateRes = $this->patchJson("/cart/items/{$cartItemId}", ['quantity' => 2])->assertOk();
        $this->assertSame(2, $updateRes->json('cart.item_count'));

        // Remove item
        $delRes = $this->deleteJson("/cart/items/{$cartItemId}")->assertOk();
        $this->assertSame(0, $delRes->json('cart.item_count'));
    }
}
