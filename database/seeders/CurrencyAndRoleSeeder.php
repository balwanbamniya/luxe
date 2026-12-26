<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Banner;
use App\Models\Coupon;
use App\Models\CurrencySetting;
use App\Models\NewsletterSubscriber;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CurrencyAndRoleSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::updateOrCreate(
            ['slug' => Role::ADMIN],
            ['name' => 'Administrator', 'description' => 'Full access to LUXE store operations and analytics.']
        );

        $customerRole = Role::updateOrCreate(
            ['slug' => Role::CUSTOMER],
            ['name' => 'Customer', 'description' => 'Registered LUXE client account.']
        );

        CurrencySetting::updateOrCreate(
            ['code' => 'INR'],
            [
                'name' => 'Indian Rupee',
                'symbol' => '₹',
                'exchange_rate_from_inr' => 1.000000,
                'decimal_places' => 2,
                'shipping_flat_rate' => 250.00,
                'free_shipping_threshold' => 15000.00,
                'is_default' => true,
                'is_active' => true,
            ]
        );

        CurrencySetting::updateOrCreate(
            ['code' => 'USD'],
            [
                'name' => 'US Dollar',
                'symbol' => '$',
                'exchange_rate_from_inr' => 0.012000,
                'decimal_places' => 2,
                'shipping_flat_rate' => 18.00,
                'free_shipping_threshold' => 250.00,
                'is_default' => false,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@luxe-atelier.test'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Elena Vance (Atelier Director)',
                'phone' => '+91 98201 44100',
                'password' => Hash::make('LuxeAdmin@2026'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $aria = User::updateOrCreate(
            ['email' => 'aria.mehta@example.com'],
            [
                'role_id' => $customerRole->id,
                'name' => 'Aria Mehta',
                'phone' => '+91 98112 77320',
                'password' => Hash::make('LuxeClient@2026'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $julien = User::updateOrCreate(
            ['email' => 'julien.laurent@example.com'],
            [
                'role_id' => $customerRole->id,
                'name' => 'Julien Laurent',
                'phone' => '+1 212 555 0194',
                'password' => Hash::make('LuxeClient@2026'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $aria->id, 'label' => 'Mumbai Residence'],
            [
                'type' => 'shipping',
                'full_name' => 'Aria Mehta',
                'phone' => '+91 98112 77320',
                'address_line_1' => '14B Carmichael Residences, Altamount Road',
                'address_line_2' => 'Cumballa Hill',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'postal_code' => '400026',
                'country_code' => 'IN',
                'is_default' => true,
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $julien->id, 'label' => 'SoHo Studio'],
            [
                'type' => 'shipping',
                'full_name' => 'Julien Laurent',
                'phone' => '+1 212 555 0194',
                'address_line_1' => '118 Mercer Street, Loft 4N',
                'address_line_2' => null,
                'city' => 'New York',
                'state' => 'NY',
                'postal_code' => '10012',
                'country_code' => 'US',
                'is_default' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'LUXE10'],
            [
                'description' => '10% private client privilege on orders above ₹8,000 / $100',
                'type' => 'percentage',
                'value' => 10.00,
                'value_usd' => null,
                'min_order_inr' => 8000.00,
                'min_order_usd' => 100.00,
                'max_discount_inr' => 5000.00,
                'max_discount_usd' => 65.00,
                'usage_limit' => 500,
                'used_count' => 14,
                'starts_at' => now()->subMonth(),
                'expires_at' => now()->addMonths(6),
                'is_active' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'ATELIER1500'],
            [
                'description' => 'Complimentary ₹1,500 / $20 reduction on orders above ₹15,000 / $200',
                'type' => 'fixed',
                'value' => 1500.00,
                'value_usd' => 20.00,
                'min_order_inr' => 15000.00,
                'min_order_usd' => 200.00,
                'max_discount_inr' => 1500.00,
                'max_discount_usd' => 20.00,
                'usage_limit' => 250,
                'used_count' => 6,
                'starts_at' => now()->subWeeks(2),
                'expires_at' => now()->addMonths(4),
                'is_active' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'PRIVATE20'],
            [
                'description' => '20% seasonal archive privilege on orders above ₹25,000 / $300',
                'type' => 'percentage',
                'value' => 20.00,
                'value_usd' => null,
                'min_order_inr' => 25000.00,
                'min_order_usd' => 300.00,
                'max_discount_inr' => 10000.00,
                'max_discount_usd' => 125.00,
                'usage_limit' => 100,
                'used_count' => 3,
                'starts_at' => now()->subDays(10),
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ]
        );

        Banner::updateOrCreate(
            ['placement' => 'hero', 'sort_order' => 1],
            [
                'eyebrow' => 'AUTUMN / WINTER COLLECTION',
                'title' => 'Architectural Quietude',
                'subtitle' => 'Sculptural double-faced wool, fluid mulberry silk, and enduring silhouettes crafted for modern wardrobes.',
                'cta_text' => 'Explore Collection',
                'cta_url' => '/shop',
                'image_path' => 'images/editorial/hero-campaign.webp',
                'is_active' => true,
            ]
        );

        Banner::updateOrCreate(
            ['placement' => 'promo_banner', 'sort_order' => 1],
            [
                'eyebrow' => 'THE BIELLA KNITWEAR EDIT',
                'title' => 'Pure Cashmere, Zero Excess',
                'subtitle' => 'Combed Inner Mongolian fibres spun in northern Italy. Complimentary express delivery on orders over ₹15,000 / $250.',
                'cta_text' => 'Shop Knitwear & Coats',
                'cta_url' => '/shop/outerwear-knitwear',
                'image_path' => 'images/editorial/promo-knitwear.webp',
                'is_active' => true,
            ]
        );

        Banner::updateOrCreate(
            ['placement' => 'editorial_split', 'sort_order' => 1],
            [
                'eyebrow' => 'THE LUXE ATELIER',
                'title' => 'Material Honesty & Longevity',
                'subtitle' => 'Every garment begins with traceable natural fibres—certified European flax, RWS virgin wool, and full-grain vegetable-tanned leather—pattern-cut for unhurried permanence.',
                'cta_text' => 'Discover New Arrivals',
                'cta_url' => '/shop?filter=new',
                'image_path' => 'images/editorial/atelier-story.webp',
                'is_active' => true,
            ]
        );

        NewsletterSubscriber::updateOrCreate(
            ['email' => 'aria.mehta@example.com'],
            ['is_active' => true, 'subscribed_at' => now()->subDays(12)]
        );
    }
}
