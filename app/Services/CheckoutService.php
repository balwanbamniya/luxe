<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    /**
     * Creates an Order from the current Cart inside a database transaction,
     * preserving the locked checkout currency and verifying live variant inventory.
     *
     * @param array<string, mixed> $payload
     */
    public function placeOrder(array $payload, ?User $user, string $expectedCurrency): Order
    {
        $cart = $this->cartService->currentCart(false);
        if (! $cart || $cart->items->isEmpty()) {
            throw new DomainException('Your shopping bag is empty.');
        }

        // Enforce checkout currency lock: never silently switch currency during checkout
        $lockedCurrency = strtoupper($cart->currency_code);
        if ($lockedCurrency !== strtoupper($expectedCurrency)) {
            throw new DomainException('Checkout currency mismatch detected. Please review your order totals.');
        }

        $summary = $this->cartService->buildSummary($cart, $lockedCurrency);
        if (empty($summary['items']) || $summary['grand_total'] <= 0) {
            throw new DomainException('Unable to compute valid order totals.');
        }

        $paymentMethod = PaymentMethod::from((string) $payload['payment_method']);

        $shippingSnapshot = [
            'full_name' => (string) $payload['shipping_full_name'],
            'phone' => (string) $payload['shipping_phone'],
            'address_line_1' => (string) $payload['shipping_address_line_1'],
            'address_line_2' => $payload['shipping_address_line_2'] ?? null,
            'city' => (string) $payload['shipping_city'],
            'state' => (string) $payload['shipping_state'],
            'postal_code' => (string) $payload['shipping_postal_code'],
            'country_code' => strtoupper((string) $payload['shipping_country_code']),
        ];

        $sameBilling = (bool) ($payload['billing_same_as_shipping'] ?? true);
        $billingSnapshot = $sameBilling ? $shippingSnapshot : [
            'full_name' => (string) $payload['billing_full_name'],
            'phone' => (string) $payload['billing_phone'],
            'address_line_1' => (string) $payload['billing_address_line_1'],
            'address_line_2' => $payload['billing_address_line_2'] ?? null,
            'city' => (string) $payload['billing_city'],
            'state' => (string) $payload['billing_state'],
            'postal_code' => (string) $payload['billing_postal_code'],
            'country_code' => strtoupper((string) $payload['billing_country_code']),
        ];

        return DB::transaction(function () use (
            $summary,
            $payload,
            $user,
            $lockedCurrency,
            $paymentMethod,
            $shippingSnapshot,
            $billingSnapshot,
            $cart
        ): Order {
            // Verify stock under row lock for every item
            $lockedInventories = [];
            foreach ($summary['items'] as $line) {
                $inventory = Inventory::where('product_variant_id', $line['variant_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $inventory || $inventory->availableQuantity() < $line['quantity']) {
                    throw new DomainException("Insufficient stock for {$line['name']} ({$line['color_name']} / {$line['size']}).");
                }
                $lockedInventories[$line['variant_id']] = $inventory;
            }

            if ($user && ! empty($payload['save_address'])) {
                $hasDefault = Address::where('user_id', $user->id)->where('is_default', true)->exists();
                Address::create(array_merge($shippingSnapshot, [
                    'user_id' => $user->id,
                    'type' => 'shipping',
                    'label' => 'Saved at Checkout',
                    'is_default' => ! $hasDefault,
                ]));
            }

            $isCod = $paymentMethod === PaymentMethod::Cod;

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user?->id,
                'coupon_id' => $summary['coupon_id'],
                'coupon_code' => $summary['coupon_code'],
                'status' => $isCod ? OrderStatus::Confirmed : OrderStatus::Pending,
                'payment_method' => $paymentMethod,
                'payment_status' => PaymentStatus::Pending,
                'currency_code' => $lockedCurrency,
                'exchange_rate_snapshot' => $summary['exchange_rate'],
                'subtotal' => $summary['subtotal'],
                'discount_total' => $summary['discount_total'],
                'shipping_total' => $summary['shipping_total'],
                'tax_total' => $summary['tax_total'],
                'grand_total' => $summary['grand_total'],
                'customer_name' => $shippingSnapshot['full_name'],
                'customer_email' => strtolower(trim((string) $payload['customer_email'])),
                'customer_phone' => $shippingSnapshot['phone'],
                'shipping_address_snapshot' => $shippingSnapshot,
                'billing_address_snapshot' => $billingSnapshot,
                'notes' => $payload['notes'] ?? null,
                'placed_at' => now(),
                'confirmed_at' => $isCod ? now() : null,
            ]);

            foreach ($summary['items'] as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product_id'],
                    'product_variant_id' => $line['variant_id'],
                    'product_name' => $line['name'],
                    'product_slug' => $line['slug'],
                    'image_path' => $line['image_path'],
                    'sku' => $line['sku'],
                    'size' => $line['size'],
                    'color_name' => $line['color_name'],
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'line_total' => $line['line_total'],
                ]);

                // For COD orders, deduct inventory immediately on confirmation;
                // for Razorpay orders, inventory is deducted upon cryptographic payment verification.
                if ($isCod) {
                    $lockedInventories[$line['variant_id']]->decrement('quantity', $line['quantity']);
                }
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => OrderStatus::Pending,
                'note' => 'Order placed via LUXE checkout.',
                'changed_by' => $user?->id,
            ]);

            if ($isCod) {
                if ($summary['coupon_id']) {
                    Coupon::whereKey($summary['coupon_id'])->increment('used_count');
                }

                Payment::create([
                    'order_id' => $order->id,
                    'gateway' => 'cod',
                    'idempotency_key' => 'cod_'.$order->id.'_'.Str::uuid()->toString(),
                    'currency_code' => $lockedCurrency,
                    'amount' => $order->grand_total,
                    'amount_minor' => (int) round((float) $order->grand_total * 100),
                    'status' => 'pending_collection',
                ]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => OrderStatus::Confirmed,
                    'note' => 'Order confirmed for Cash on Delivery fulfillment.',
                    'changed_by' => $user?->id,
                ]);

                $this->cartService->clearCart($cart);
            }

            return $order;
        });
    }

    private function generateOrderNumber(): string
    {
        do {
            $candidate = 'LUX-'.date('Y').'-'.str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        } while (Order::where('order_number', $candidate)->exists());

        return $candidate;
    }
}
