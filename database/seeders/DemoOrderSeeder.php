<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        $aria = User::where('email', 'aria.mehta@example.com')->first();
        $julien = User::where('email', 'julien.laurent@example.com')->first();

        if (! $aria || ! $julien) {
            return;
        }

        $ariaAddress = $aria->addresses()->first()?->toSnapshot() ?? [
            'full_name' => 'Aria Mehta',
            'phone' => '+91 98112 77320',
            'address_line_1' => '14B Carmichael Residences, Altamount Road',
            'address_line_2' => 'Cumballa Hill',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'postal_code' => '400026',
            'country_code' => 'IN',
        ];

        $blazer = Product::with(['variants', 'primaryImage'])->where('slug', 'alabaster-double-breasted-virgin-wool-blazer')->first();
        $trousers = Product::with(['variants', 'primaryImage'])->where('slug', 'high-waist-pleated-fluid-wool-trousers')->first();
        $coat = Product::with(['variants', 'primaryImage'])->where('slug', 'atelier-hand-stitched-double-faced-wool-coat')->first();
        $jacket = Product::with(['variants', 'primaryImage'])->where('slug', 'unstructured-charcoal-hopsack-wool-jacket')->first();

        if ($blazer && $trousers && ! Order::where('order_number', 'LUX-2026-000101')->exists()) {
            $subtotal = 24900 + 13500;
            $discount = 3840;
            $grandTotal = $subtotal - $discount;

            $order1 = Order::create([
                'order_number' => 'LUX-2026-000101',
                'user_id' => $aria->id,
                'coupon_code' => 'LUXE10',
                'status' => OrderStatus::Delivered,
                'payment_method' => PaymentMethod::Razorpay,
                'payment_status' => PaymentStatus::Paid,
                'currency_code' => 'INR',
                'exchange_rate_snapshot' => 1.000000,
                'subtotal' => $subtotal,
                'discount_total' => $discount,
                'shipping_total' => 0,
                'tax_total' => 0,
                'grand_total' => $grandTotal,
                'customer_name' => $aria->name,
                'customer_email' => $aria->email,
                'customer_phone' => $aria->phone ?? '+91 98112 77320',
                'shipping_address_snapshot' => $ariaAddress,
                'billing_address_snapshot' => $ariaAddress,
                'carrier_name' => 'BlueDart Premier Air',
                'tracking_number' => 'BDX884920114IN',
                'placed_at' => now()->subDays(9),
                'confirmed_at' => now()->subDays(9),
                'shipped_at' => now()->subDays(7),
                'delivered_at' => now()->subDays(5),
            ]);

            $v1 = $blazer->variants->first();
            $v2 = $trousers->variants->first();

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $blazer->id,
                'product_variant_id' => $v1?->id,
                'product_name' => $blazer->name,
                'product_slug' => $blazer->slug,
                'image_path' => $blazer->primaryImage?->image_path,
                'sku' => $v1?->sku ?? 'LX-WT-101-ALA-S',
                'size' => $v1?->size ?? 'S',
                'color_name' => $v1?->color_name ?? 'Alabaster Cream',
                'unit_price' => 24900,
                'quantity' => 1,
                'line_total' => 24900,
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $trousers->id,
                'product_variant_id' => $v2?->id,
                'product_name' => $trousers->name,
                'product_slug' => $trousers->slug,
                'image_path' => $trousers->primaryImage?->image_path,
                'sku' => $v2?->sku ?? 'LX-WT-102-WAR-S',
                'size' => $v2?->size ?? 'S',
                'color_name' => $v2?->color_name ?? 'Warm Taupe',
                'unit_price' => 13500,
                'quantity' => 1,
                'line_total' => 13500,
            ]);

            foreach ([
                [OrderStatus::Pending, 'Order placed via LUXE web boutique.', 9],
                [OrderStatus::Confirmed, 'Razorpay payment verified and order confirmed.', 9],
                [OrderStatus::Processing, 'Garments steamed and packed in signature garment cover.', 8],
                [OrderStatus::Shipped, 'Dispatched via BlueDart Premier Air (BDX884920114IN).', 7],
                [OrderStatus::OutForDelivery, 'Out for delivery with Mumbai South courier.', 5],
                [OrderStatus::Delivered, 'Delivered at Carmichael Residences.', 5],
            ] as [$st, $note, $daysAgo]) {
                $hist = OrderStatusHistory::create([
                    'order_id' => $order1->id,
                    'status' => $st,
                    'note' => $note,
                ]);
                $hist->timestamps = false;
                $hist->update(['created_at' => now()->subDays($daysAgo), 'updated_at' => now()->subDays($daysAgo)]);
            }

            Payment::create([
                'order_id' => $order1->id,
                'gateway' => 'razorpay',
                'razorpay_order_id' => 'order_DemoLuxe101Inr',
                'razorpay_payment_id' => 'pay_DemoLuxe101InrVerified',
                'idempotency_key' => 'seed-order-101',
                'currency_code' => 'INR',
                'amount' => $grandTotal,
                'amount_minor' => (int) ($grandTotal * 100),
                'status' => 'captured',
                'verified_at' => now()->subDays(9),
            ]);
        }

        if ($coat && ! Order::where('order_number', 'LUX-2026-000102')->exists()) {
            $order2 = Order::create([
                'order_number' => 'LUX-2026-000102',
                'user_id' => $aria->id,
                'status' => OrderStatus::Shipped,
                'payment_method' => PaymentMethod::Razorpay,
                'payment_status' => PaymentStatus::Paid,
                'currency_code' => 'INR',
                'exchange_rate_snapshot' => 1.000000,
                'subtotal' => 42900,
                'discount_total' => 0,
                'shipping_total' => 0,
                'tax_total' => 0,
                'grand_total' => 42900,
                'customer_name' => $aria->name,
                'customer_email' => $aria->email,
                'customer_phone' => $aria->phone ?? '+91 98112 77320',
                'shipping_address_snapshot' => $ariaAddress,
                'billing_address_snapshot' => $ariaAddress,
                'carrier_name' => 'DHL Express Luxury',
                'tracking_number' => 'DHL9920418274',
                'placed_at' => now()->subDays(2),
                'confirmed_at' => now()->subDays(2),
                'shipped_at' => now()->subDay(),
            ]);

            $vc = $coat->variants->first();
            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $coat->id,
                'product_variant_id' => $vc?->id,
                'product_name' => $coat->name,
                'product_slug' => $coat->slug,
                'image_path' => $coat->primaryImage?->image_path,
                'sku' => $vc?->sku ?? 'LX-OK-301-CAM-S',
                'size' => $vc?->size ?? 'S',
                'color_name' => $vc?->color_name ?? 'Camel Sand',
                'unit_price' => 42900,
                'quantity' => 1,
                'line_total' => 42900,
            ]);

            foreach ([
                [OrderStatus::Pending, 'Order received.', 2],
                [OrderStatus::Confirmed, 'Payment verified via Razorpay.', 2],
                [OrderStatus::Processing, 'Quality check completed at LUXE studio.', 1],
                [OrderStatus::Shipped, 'Handed to DHL Express Luxury (DHL9920418274).', 1],
            ] as [$st, $note, $daysAgo]) {
                $hist = OrderStatusHistory::create([
                    'order_id' => $order2->id,
                    'status' => $st,
                    'note' => $note,
                ]);
                $hist->timestamps = false;
                $hist->update(['created_at' => now()->subDays($daysAgo), 'updated_at' => now()->subDays($daysAgo)]);
            }

            Payment::create([
                'order_id' => $order2->id,
                'gateway' => 'razorpay',
                'razorpay_order_id' => 'order_DemoLuxe102Inr',
                'razorpay_payment_id' => 'pay_DemoLuxe102InrVerified',
                'idempotency_key' => 'seed-order-102',
                'currency_code' => 'INR',
                'amount' => 42900,
                'amount_minor' => 4290000,
                'status' => 'captured',
                'verified_at' => now()->subDays(2),
            ]);
        }

        if ($jacket && ! Order::where('order_number', 'LUX-2026-000103')->exists()) {
            $julienAddress = $julien->addresses()->first()?->toSnapshot() ?? [
                'full_name' => 'Julien Laurent',
                'phone' => '+1 212 555 0194',
                'address_line_1' => '118 Mercer Street, Loft 4N',
                'address_line_2' => null,
                'city' => 'New York',
                'state' => 'NY',
                'postal_code' => '10012',
                'country_code' => 'US',
            ];

            $order3 = Order::create([
                'order_number' => 'LUX-2026-000103',
                'user_id' => $julien->id,
                'status' => OrderStatus::Confirmed,
                'payment_method' => PaymentMethod::Razorpay,
                'payment_status' => PaymentStatus::Paid,
                'currency_code' => 'USD',
                'exchange_rate_snapshot' => 0.012000,
                'subtotal' => 330.00,
                'discount_total' => 0,
                'shipping_total' => 0,
                'tax_total' => 0,
                'grand_total' => 330.00,
                'customer_name' => $julien->name,
                'customer_email' => $julien->email,
                'customer_phone' => $julien->phone ?? '+1 212 555 0194',
                'shipping_address_snapshot' => $julienAddress,
                'billing_address_snapshot' => $julienAddress,
                'placed_at' => now()->subHours(6),
                'confirmed_at' => now()->subHours(6),
            ]);

            $vj = $jacket->variants->first();
            OrderItem::create([
                'order_id' => $order3->id,
                'product_id' => $jacket->id,
                'product_variant_id' => $vj?->id,
                'product_name' => $jacket->name,
                'product_slug' => $jacket->slug,
                'image_path' => $jacket->primaryImage?->image_path,
                'sku' => $vj?->sku ?? 'LX-MM-201-CHA-M',
                'size' => $vj?->size ?? 'M',
                'color_name' => $vj?->color_name ?? 'Charcoal Slate',
                'unit_price' => 330.00,
                'quantity' => 1,
                'line_total' => 330.00,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order3->id,
                'status' => OrderStatus::Confirmed,
                'note' => 'International USD order confirmed via Razorpay.',
            ]);

            Payment::create([
                'order_id' => $order3->id,
                'gateway' => 'razorpay',
                'razorpay_order_id' => 'order_DemoLuxe103Usd',
                'razorpay_payment_id' => 'pay_DemoLuxe103UsdVerified',
                'idempotency_key' => 'seed-order-103',
                'currency_code' => 'USD',
                'amount' => 330.00,
                'amount_minor' => 33000,
                'status' => 'captured',
                'verified_at' => now()->subHours(6),
            ]);
        }
    }
}
