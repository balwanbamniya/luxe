<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\RazorpayService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutAndRazorpayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_razorpay_checkout_verifies_hmac_prevents_duplicates_and_deducts_stock(): void
    {
        $user = User::where('email', 'aria.mehta@example.com')->firstOrFail();
        $product = Product::with('variants.inventory')
            ->where('slug', 'alabaster-double-breasted-virgin-wool-blazer')
            ->firstOrFail();
        $variant = $product->variants->firstOrFail();
        $initialStock = $variant->inventory->quantity;

        $this->actingAs($user)->postJson('/cart/items', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertOk();

        // 1. Submit checkout with Razorpay
        $checkoutRes = $this->actingAs($user)->post('/checkout', [
            'locked_currency' => 'INR',
            'customer_email' => $user->email,
            'shipping_full_name' => 'Aria Mehta',
            'shipping_phone' => '+91 98112 77320',
            'shipping_address_line_1' => '14B Carmichael Residences',
            'shipping_city' => 'Mumbai',
            'shipping_state' => 'Maharashtra',
            'shipping_postal_code' => '400026',
            'shipping_country_code' => 'IN',
            'billing_same_as_shipping' => 1,
            'payment_method' => 'razorpay',
        ]);

        $order = Order::latest('id')->firstOrFail();
        $checkoutRes->assertRedirect(route('checkout.payment', $order->order_number));
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(PaymentStatus::Pending, $order->payment_status);

        // Stock must NOT be deducted before payment verification
        $this->assertSame($initialStock, $variant->inventory->fresh()->quantity);

        // 2. Render payment page -> creates gateway payment record and never leaks secret key
        $paymentPage = $this->actingAs($user)->get(route('checkout.payment', $order->order_number));
        $paymentPage->assertOk();
        $paymentPage->assertDontSee((string) config('services.razorpay.key_secret'));

        $payment = Payment::where('order_id', $order->id)->latest()->firstOrFail();

        // 3. Reject tampered signature
        $this->actingAs($user)->postJson(route('checkout.razorpay.verify', $order->order_number), [
            'razorpay_order_id' => $payment->razorpay_order_id,
            'razorpay_payment_id' => 'pay_tampered_attempt',
            'razorpay_signature' => 'invalid_forged_signature_hex',
        ])->assertStatus(422);

        $this->assertSame(PaymentStatus::Pending, $order->fresh()->payment_status);
        $this->assertSame($initialStock, $variant->inventory->fresh()->quantity);

        // Re-initialize fresh 'created' payment record after tampered attempt failed the first
        $this->actingAs($user)->get(route('checkout.payment', $order->order_number))->assertOk();
        $payment = Payment::where('order_id', $order->id)->where('status', 'created')->latest()->firstOrFail();

        // 4. Reject mismatched reported amount
        $razorpayService = app(RazorpayService::class);
        $validPayId = 'pay_VerifiedTest991';
        $validSig = $razorpayService->computeSignature((string) $payment->razorpay_order_id, $validPayId);

        $this->actingAs($user)->postJson(route('checkout.razorpay.verify', $order->order_number), [
            'razorpay_order_id' => $payment->razorpay_order_id,
            'razorpay_payment_id' => $validPayId,
            'razorpay_signature' => $validSig,
            'amount_minor' => 100, // tampered amount
        ])->assertStatus(422);

        // 5. Verify valid HMAC-SHA256 signature & exact amount
        $verifyRes = $this->actingAs($user)->postJson(route('checkout.razorpay.verify', $order->order_number), [
            'razorpay_order_id' => $payment->razorpay_order_id,
            'razorpay_payment_id' => $validPayId,
            'razorpay_signature' => $validSig,
            'amount_minor' => $payment->amount_minor,
        ])->assertOk();

        $this->assertTrue($verifyRes->json('verified'));
        $order->refresh();
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertSame(OrderStatus::Confirmed, $order->status);
        $this->assertSame($initialStock - 1, $variant->inventory->fresh()->quantity);

        // 6. Idempotent replay protection: same payment_id does NOT deduct stock twice
        $replayRes = $this->actingAs($user)->postJson(route('checkout.razorpay.verify', $order->order_number), [
            'razorpay_order_id' => $payment->razorpay_order_id,
            'razorpay_payment_id' => $validPayId,
            'razorpay_signature' => $validSig,
        ])->assertOk();

        $this->assertTrue($replayRes->json('already_processed'));
        $this->assertSame($initialStock - 1, $variant->inventory->fresh()->quantity);

        // 7. Duplicate/second distinct payment ID on already-paid order is rejected
        $secondSig = $razorpayService->computeSignature((string) $payment->razorpay_order_id, 'pay_SecondCharge992');
        $this->actingAs($user)->postJson(route('checkout.razorpay.verify', $order->order_number), [
            'razorpay_order_id' => $payment->razorpay_order_id,
            'razorpay_payment_id' => 'pay_SecondCharge992',
            'razorpay_signature' => $secondSig,
        ])->assertStatus(422);
    }

    public function test_failed_and_cancelled_payments_are_recorded_safely(): void
    {
        $user = User::where('email', 'aria.mehta@example.com')->firstOrFail();
        $variant = Product::with('variants')->firstOrFail()->variants->firstOrFail();

        $this->actingAs($user)->postJson('/cart/items', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post('/checkout', [
            'locked_currency' => 'INR',
            'customer_email' => $user->email,
            'shipping_full_name' => 'Aria Mehta',
            'shipping_phone' => '+91 98112 77320',
            'shipping_address_line_1' => '14B Carmichael Residences',
            'shipping_city' => 'Mumbai',
            'shipping_state' => 'Maharashtra',
            'shipping_postal_code' => '400026',
            'shipping_country_code' => 'IN',
            'billing_same_as_shipping' => 1,
            'payment_method' => 'razorpay',
        ]);

        $order = Order::latest('id')->firstOrFail();
        $this->actingAs($user)->get(route('checkout.payment', $order->order_number))->assertOk();
        $payment = Payment::where('order_id', $order->id)->latest()->firstOrFail();

        $this->actingAs($user)->postJson(route('checkout.razorpay.failed', $order->order_number), [
            'razorpay_order_id' => $payment->razorpay_order_id,
            'reason' => '3DS authentication declined',
            'cancelled' => false,
        ])->assertOk();

        $this->assertSame('failed', $payment->fresh()->status);
        $this->assertSame(PaymentStatus::Failed, $order->fresh()->payment_status);
    }
}
