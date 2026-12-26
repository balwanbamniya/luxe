<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontAndSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_editorial_sections_and_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Architectural Quietude')
            ->assertSee('New Arrivals')
            ->assertSee('Featured Collections')
            ->assertSee('Best Sellers')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_shop_catalog_supports_category_search_price_size_and_sorting(): void
    {
        $this->get('/shop')->assertOk()->assertSee('All Collections');

        $this->get('/shop/womens-tailoring')
            ->assertOk()
            ->assertSee("Women's Tailoring")
            ->assertSee('Alabaster Double-Breasted Virgin Wool Blazer');

        $this->get('/shop?q=Cashmere')
            ->assertOk()
            ->assertSee('Heavy-Gauge Ribbed Pure Cashmere Crewneck');

        $this->get('/shop?min_price=30000&max_price=50000&sort=price_desc')
            ->assertOk()
            ->assertSee('Atelier Hand-Stitched Double-Faced Wool Coat');

        $this->get('/shop?size=One+Size&in_stock=1')
            ->assertOk()
            ->assertSee('Sculptural Calfskin Architectural Tote');
    }

    public function test_product_detail_renders_structured_json_ld_and_open_graph(): void
    {
        $product = Product::where('slug', 'alabaster-double-breasted-virgin-wool-blazer')->firstOrFail();

        $response = $this->get("/product/{$product->slug}");

        $response->assertOk()
            ->assertSee($product->name)
            ->assertSee('application/ld+json', false)
            ->assertSee('"@type":"Product"', false)
            ->assertSee('og:type', false);
    }

    public function test_sitemap_and_robots_endpoints_are_valid(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('alabaster-double-breasted-virgin-wool-blazer');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap:');
    }

    public function test_newsletter_subscription_persists_email(): void
    {
        $this->from('/')
            ->post('/newsletter/subscribe', ['email' => 'client.new@example.com'])
            ->assertRedirect('/');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'client.new@example.com',
            'is_active' => true,
        ]);
    }
}
