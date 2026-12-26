<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminConsoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_non_admin_customers_cannot_access_admin_console(): void
    {
        $customer = User::where('email', 'aria.mehta@example.com')->firstOrFail();

        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_access_all_modules_create_webp_products_manage_orders_and_export_csv(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@luxe-atelier.test')->firstOrFail();

        foreach ([
            '/admin',
            '/admin/products',
            '/admin/categories',
            '/admin/inventory',
            '/admin/orders',
            '/admin/customers',
            '/admin/coupons',
            '/admin/banners',
            '/admin/currencies',
            '/admin/reports',
        ] as $adminPath) {
            $this->actingAs($admin)->get($adminPath)->assertOk();
        }

        // Create product with uploaded PNG -> converted to WebP
        $category = Category::firstOrFail();
        $fakeImage = UploadedFile::fake()->image('cashmere-coat.png', 900, 1200);

        $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Milanese Double-Cashmere Wrap Coat',
            'sku_prefix' => 'LX-TEST-901',
            'short_description' => 'Hand-finished pure cashmere wrap silhouette.',
            'description' => 'Tailored in our Milanese partner studio from 100% combed cashmere.',
            'base_price_inr' => 48500,
            'base_price_usd' => 610,
            'initial_size' => 'M',
            'initial_color_name' => 'Warm Camel',
            'initial_color_hex' => '#B89B78',
            'initial_stock' => 9,
            'is_active' => 1,
            'is_new_arrival' => 1,
            'images' => [$fakeImage],
        ])->assertRedirect();

        $created = Product::where('sku_prefix', 'LX-TEST-901')->with(['images', 'variants.inventory'])->firstOrFail();
        $this->assertCount(1, $created->images);
        $this->assertStringEndsWith('.webp', $created->images->first()->webp_path);
        Storage::disk('public')->assertExists($created->images->first()->webp_path);
        $this->assertSame(9, $created->totalStock());

        // Transition order status -> Out for delivery, then Cancelled (verifying stock restoration)
        $order = Order::with('items')->where('order_number', 'LUX-2026-000102')->firstOrFail();
        $orderVariantId = $order->items->first()->product_variant_id;
        $stockBeforeCancel = \App\Models\Inventory::where('product_variant_id', $orderVariantId)->value('quantity');

        $this->actingAs($admin)->patch(route('admin.orders.status', $order), [
            'status' => OrderStatus::OutForDelivery->value,
            'carrier_name' => 'DHL Express Luxury',
            'tracking_number' => 'DHL9920418274',
            'note' => 'Courier dispatched to Altamount Road.',
        ])->assertRedirect();

        $this->assertSame(OrderStatus::OutForDelivery, $order->fresh()->status);

        $this->actingAs($admin)->patch(route('admin.orders.status', $order), [
            'status' => OrderStatus::Cancelled->value,
            'note' => 'Client requested cancellation prior to delivery.',
        ])->assertRedirect();

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $stockAfterCancel = \App\Models\Inventory::where('product_variant_id', $orderVariantId)->value('quantity');
        $this->assertSame($stockBeforeCancel + 1, $stockAfterCancel);

        // Export CSV sales report
        $csvRes = $this->actingAs($admin)->get('/admin/reports/export');
        $csvRes->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('Content-Type'));
    }
}
