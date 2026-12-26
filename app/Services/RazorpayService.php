<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class RazorpayService
{
    public function isLiveApiConfigured(): bool
    {
        $keyId = (string) config('services.razorpay.key_id', '');
        $keySecret = (string) config('services.razorpay.key_secret', '');

        return $keyId !== ''
            && $keySecret !== ''
            && str_starts_with($keyId, 'rzp_')
            && $keyId !== 'rzp_test_luxe_portfolio';
    }

    public function isSandboxSimulatorEnabled(): bool
    {
        return ! app()->isProduction()
            && (bool) config('services.razorpay.demo_fallback', false)
            && ! $this->isLiveApiConfigured();
    }

    public function publicKeyId(): string
    {
        $keyId = (string) config('services.razorpay.key_id', '');

        if ($keyId !== '') {
            return $keyId;
        }

        if ($this->isSandboxSimulatorEnabled()) {
            return 'rzp_test_sandbox_simulator';
        }

        throw new DomainException('Razorpay key ID is not configured.');
    }

    private function signingSecret(): string
    {
        $secret = (string) config('services.razorpay.key_secret', '');
        if ($secret !== '') {
            return $secret;
        }

        if (! app()->isProduction() && (bool) config('services.razorpay.demo_fallback', false)) {
            return (string) config('services.razorpay.demo_secret');
        }

        throw new DomainException('Razorpay secret key is not configured.');
    }

    public function computeSignature(string $razorpayOrderId, string $razorpayPaymentId): string
    {
        return hash_hmac('sha256', $razorpayOrderId.'|'.$razorpayPaymentId, $this->signingSecret());
    }

    public function createGatewayOrder(Order $order): Payment
    {
        if ($order->payment_status === PaymentStatus::Paid) {
            throw new DomainException('This order has already been paid.');
        }

        $existingPending = Payment::query()
            ->where('order_id', $order->id)
            ->where('gateway', 'razorpay')
            ->where('status', 'created')
            ->latest()
            ->first();

        $expectedMinor = (int) round((float) $order->grand_total * 100);

        if ($existingPending && (int) $existingPending->amount_minor === $expectedMinor && $existingPending->currency_code === $order->currency_code) {
            return $existingPending;
        }

        $gatewayResponse = [];

        if ($this->isLiveApiConfigured()) {
            $response = Http::withBasicAuth(
                (string) config('services.razorpay.key_id'),
                (string) config('services.razorpay.key_secret')
            )
                ->timeout(15)
                ->acceptJson()
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => $expectedMinor,
                    'currency' => $order->currency_code,
                    'receipt' => $order->order_number,
                    'notes' => [
                        'order_number' => $order->order_number,
                        'customer_email' => $order->customer_email,
                    ],
                ]);

            if (! $response->successful() || empty($response->json('id'))) {
                throw new DomainException('Unable to initialize payment order with Razorpay. Please try again.');
            }

            $razorpayOrderId = (string) $response->json('id');
            $gatewayResponse = $response->json();
        } elseif (! app()->isProduction() && (bool) config('services.razorpay.demo_fallback', false)) {
            $razorpayOrderId = 'order_sim_'.Str::upper(Str::random(14));
            $gatewayResponse = [
                'mode' => 'sandbox_simulator',
                'receipt' => $order->order_number,
                'amount' => $expectedMinor,
                'currency' => $order->currency_code,
            ];
        } else {
            throw new DomainException('Payment gateway credentials are not configured.');
        }

        return Payment::create([
            'order_id' => $order->id,
            'gateway' => 'razorpay',
            'razorpay_order_id' => $razorpayOrderId,
            'idempotency_key' => 'rzp_'.$order->id.'_'.Str::uuid()->toString(),
            'currency_code' => $order->currency_code,
            'amount' => $order->grand_total,
            'amount_minor' => $expectedMinor,
            'status' => 'created',
            'gateway_response' => $gatewayResponse,
        ]);
    }

    /**
     * Verifies HMAC-SHA256 signature, validates order amounts, guards against replay/duplicate
     * payment processing via row-level locks, deducts stock, and confirms the order.
     *
     * @return array{order: Order, already_processed: bool}
     */
    public function verifyAndCapture(
        Order $order,
        string $razorpayOrderId,
        string $razorpayPaymentId,
        string $razorpaySignature,
        ?int $reportedAmountMinor = null
    ): array {
        return DB::transaction(function () use (
            $order,
            $razorpayOrderId,
            $razorpayPaymentId,
            $razorpaySignature,
            $reportedAmountMinor
        ): array {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status === PaymentStatus::Paid) {
                $existingSame = Payment::where('order_id', $lockedOrder->id)
                    ->where('razorpay_payment_id', $razorpayPaymentId)
                    ->where('status', 'captured')
                    ->exists();

                if ($existingSame) {
                    return ['order' => $lockedOrder, 'already_processed' => true];
                }

                throw new DomainException('Order payment has already been settled.');
            }

            if (Payment::where('razorpay_payment_id', $razorpayPaymentId)->exists()) {
                throw new DomainException('Duplicate payment ID rejected.');
            }

            $payment = Payment::where('order_id', $lockedOrder->id)
                ->where('razorpay_order_id', $razorpayOrderId)
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                throw new DomainException('Matching payment order record was not found.');
            }

            $expectedMinor = (int) round((float) $lockedOrder->grand_total * 100);
            if ((int) $payment->amount_minor !== $expectedMinor) {
                throw new DomainException('Payment amount does not match the validated order total.');
            }

            if ($reportedAmountMinor !== null && $reportedAmountMinor !== $expectedMinor) {
                throw new DomainException('Reported payment amount mismatch.');
            }

            if ($payment->currency_code !== $lockedOrder->currency_code) {
                throw new DomainException('Payment currency mismatch.');
            }

            $expectedSignature = $this->computeSignature($razorpayOrderId, $razorpayPaymentId);
            if (! hash_equals($expectedSignature, $razorpaySignature)) {
                $payment->update([
                    'status' => 'failed',
                    'failure_reason' => 'Invalid HMAC-SHA256 payment signature.',
                ]);

                throw new DomainException('Payment signature verification failed.');
            }

            // If live keys are active, optionally fetch and cross-verify amount from Razorpay Payments API
            if ($this->isLiveApiConfigured()) {
                $paymentCheck = Http::withBasicAuth(
                    (string) config('services.razorpay.key_id'),
                    (string) config('services.razorpay.key_secret')
                )->timeout(12)->get("https://api.razorpay.com/v1/payments/{$razorpayPaymentId}");

                if ($paymentCheck->successful()) {
                    $gatewayAmount = (int) $paymentCheck->json('amount');
                    $gatewayCurrency = strtoupper((string) $paymentCheck->json('currency'));
                    if ($gatewayAmount !== $expectedMinor || $gatewayCurrency !== $lockedOrder->currency_code) {
                        throw new DomainException('Gateway payment amount or currency validation failed.');
                    }
                }
            }

            // Atomically lock and deduct inventory for every order item
            foreach ($lockedOrder->items as $orderItem) {
                if (! $orderItem->product_variant_id) {
                    continue;
                }

                $inventory = Inventory::where('product_variant_id', $orderItem->product_variant_id)
                    ->lockForUpdate()
                    ->first();

                if (! $inventory || $inventory->availableQuantity() < $orderItem->quantity) {
                    throw new DomainException("Insufficient stock remaining for {$orderItem->product_name} ({$orderItem->size}).");
                }

                $inventory->decrement('quantity', $orderItem->quantity);
            }

            if ($lockedOrder->coupon_id) {
                Coupon::whereKey($lockedOrder->coupon_id)->increment('used_count');
            }

            $payment->update([
                'razorpay_payment_id' => $razorpayPaymentId,
                'razorpay_signature' => $razorpaySignature,
                'status' => 'captured',
                'failure_reason' => null,
                'verified_at' => now(),
            ]);

            $lockedOrder->update([
                'payment_status' => PaymentStatus::Paid,
                'status' => OrderStatus::Confirmed,
                'confirmed_at' => now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'status' => OrderStatus::Confirmed,
                'note' => "Payment verified via Razorpay ({$razorpayPaymentId}).",
                'changed_by' => $lockedOrder->user_id,
            ]);

            return ['order' => $lockedOrder->fresh(['items', 'statusHistories', 'latestPayment']), 'already_processed' => false];
        });
    }

    public function recordFailure(Order $order, ?string $razorpayOrderId, string $reason, bool $cancelled = false): void
    {
        DB::transaction(function () use ($order, $razorpayOrderId, $reason, $cancelled) {
            $query = Payment::where('order_id', $order->id)->where('status', 'created');
            if ($razorpayOrderId) {
                $query->where('razorpay_order_id', $razorpayOrderId);
            }

            $payment = $query->latest()->first();
            if ($payment) {
                $payment->update([
                    'status' => $cancelled ? 'cancelled' : 'failed',
                    'failure_reason' => Str::limit($reason, 240),
                ]);
            }

            if ($order->payment_status !== PaymentStatus::Paid) {
                $order->update([
                    'payment_status' => $cancelled ? PaymentStatus::Pending : PaymentStatus::Failed,
                ]);
            }
        });
    }
}
