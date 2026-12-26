<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\CartService;
use App\Services\RazorpayService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function __construct(
        private readonly RazorpayService $razorpayService,
        private readonly CartService $cartService,
    ) {}

    public function verify(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $this->authorizeOrderAccess($order);

        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string', 'max:100'],
            'razorpay_payment_id' => ['required', 'string', 'max:100'],
            'razorpay_signature' => ['required', 'string', 'max:255'],
            'amount_minor' => ['nullable', 'integer', 'min:1'],
        ]);

        try {
            $result = $this->razorpayService->verifyAndCapture(
                $order,
                $validated['razorpay_order_id'],
                $validated['razorpay_payment_id'],
                $validated['razorpay_signature'],
                isset($validated['amount_minor']) ? (int) $validated['amount_minor'] : null
            );

            $this->cartService->clearCart();

            $confirmationUrl = route('checkout.confirmation', $order->order_number);

            if ($request->expectsJson()) {
                return response()->json([
                    'verified' => true,
                    'already_processed' => $result['already_processed'],
                    'redirect_url' => $confirmationUrl,
                    'message' => 'Payment verified and order confirmed.',
                ]);
            }

            return redirect()->to($confirmationUrl)
                ->with('success', 'Payment verified and order confirmed.');
        } catch (DomainException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'verified' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return redirect()->route('checkout.payment', $order->order_number)
                ->with('error', $e->getMessage());
        }
    }

    public function failed(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $this->authorizeOrderAccess($order);

        $validated = $request->validate([
            'razorpay_order_id' => ['nullable', 'string', 'max:100'],
            'reason' => ['nullable', 'string', 'max:255'],
            'cancelled' => ['nullable', 'boolean'],
        ]);

        $isCancelled = $request->boolean('cancelled', false);
        $reason = $validated['reason'] ?? ($isCancelled ? 'Customer cancelled Razorpay checkout window.' : 'Payment authorization declined.');

        $this->razorpayService->recordFailure(
            $order,
            $validated['razorpay_order_id'] ?? null,
            $reason,
            $isCancelled
        );

        if ($request->expectsJson()) {
            return response()->json([
                'recorded' => true,
                'message' => $isCancelled
                    ? 'Payment window closed. Your order remains reserved if you wish to retry.'
                    : 'Payment failed: '.$reason,
            ]);
        }

        return redirect()->route('checkout.payment', $order->order_number)
            ->with('error', $reason);
    }

    /**
     * Non-production test helper allowing portfolio evaluators without live Razorpay keys
     * to simulate a gateway-signed test authorization without ever exposing the HMAC secret
     * to browser JavaScript. Disabled strictly in production.
     */
    public function sandboxAuthorize(Request $request, Order $order): JsonResponse
    {
        abort_if(app()->isProduction() || ! $this->razorpayService->isSandboxSimulatorEnabled(), 404);
        $this->authorizeOrderAccess($order);

        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string', 'max:100'],
        ]);

        $payment = Payment::where('order_id', $order->id)
            ->where('razorpay_order_id', $validated['razorpay_order_id'])
            ->firstOrFail();

        $simulatedPaymentId = 'pay_sim_'.Str::upper(Str::random(14));
        $signature = $this->razorpayService->computeSignature(
            (string) $payment->razorpay_order_id,
            $simulatedPaymentId
        );

        return response()->json([
            'razorpay_order_id' => $payment->razorpay_order_id,
            'razorpay_payment_id' => $simulatedPaymentId,
            'razorpay_signature' => $signature,
            'amount_minor' => $payment->amount_minor,
        ]);
    }

    private function authorizeOrderAccess(Order $order): void
    {
        if (Auth::check()) {
            if ($order->user_id === Auth::id() || Auth::user()->isAdmin()) {
                return;
            }
        }

        $authorizedOrders = (array) session('luxe_authorized_orders', []);
        if (in_array($order->order_number, $authorizedOrders, true)) {
            return;
        }

        abort(403, 'You are not authorized to access this order.');
    }
}
