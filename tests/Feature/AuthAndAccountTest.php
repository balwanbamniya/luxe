<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_cart_merges_into_user_cart_on_login(): void
    {
        $variant = Product::with('variants')->firstOrFail()->variants->firstOrFail();

        $this->postJson('/cart/items', [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertOk();

        $this->post('/login', [
            'email' => 'aria.mehta@example.com',
            'password' => 'LuxeClient@2026',
        ])->assertRedirect(route('account.dashboard'));

        $user = User::where('email', 'aria.mehta@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('carts', ['user_id' => $user->id]);

        $this->get('/cart')->assertOk()->assertSee('2 Pieces');
    }

    public function test_customer_registration_wishlist_addresses_and_order_tracking_isolation(): void
    {
        $this->post('/register', [
            'name' => 'Devika Rao',
            'email' => 'devika.rao@example.com',
            'phone' => '+91 98765 12345',
            'password' => 'SecurePass2026',
            'password_confirmation' => 'SecurePass2026',
        ])->assertRedirect(route('account.dashboard'));

        $devika = User::where('email', 'devika.rao@example.com')->firstOrFail();
        $product = Product::firstOrFail();

        // Toggle wishlist
        $this->actingAs($devika)->postJson("/wishlist/toggle/{$product->id}")
            ->assertOk()
            ->assertJson(['saved' => true, 'count' => 1]);

        $this->actingAs($devika)->get('/account/wishlist')
            ->assertOk()
            ->assertSee($product->name);

        // Save address
        $this->actingAs($devika)->post('/account/addresses', [
            'label' => 'Bengaluru Residence',
            'full_name' => 'Devika Rao',
            'phone' => '+91 98765 12345',
            'address_line_1' => '22 Lavelle Road',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'postal_code' => '560001',
            'country_code' => 'IN',
            'is_default' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('addresses', [
            'user_id' => $devika->id,
            'city' => 'Bengaluru',
        ]);

        // Tenant isolation: Devika MUST NOT access Aria's seeded order LUX-2026-000102
        $ariaOrder = Order::where('order_number', 'LUX-2026-000102')->firstOrFail();
        $this->actingAs($devika)
            ->get(route('account.orders.show', $ariaOrder->order_number))
            ->assertForbidden();

        // Aria CAN view her own 7-stage tracking timeline
        $aria = User::where('email', 'aria.mehta@example.com')->firstOrFail();
        $this->actingAs($aria)
            ->get(route('account.orders.show', $ariaOrder->order_number))
            ->assertOk()
            ->assertSee('DHL9920418274')
            ->assertSee('Shipped');
    }
}
