<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\RazorpayService;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
        private readonly RazorpayService $razorpayService,
    ) {}

    public function index(): View|RedirectResponse
    {
        $cart = $this->cartService->currentCart(false);
        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your shopping bag is empty.');
        }

        // Lock cart summary to cart's snapshotted currency during checkout
        $cartSummary = $this->cartService->buildSummary($cart, $cart->currency_code);
        $savedAddresses = Auth::check() ? Auth::user()->addresses()->get() : collect();
        $defaultAddress = $savedAddresses->firstWhere('is_default', true) ?? $savedAddresses->first();

        return view('storefront.checkout.index', compact(
            'cartSummary',
            'savedAddresses',
            'defaultAddress'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locked_currency' => ['required', 'string', 'in:INR,USD'],
            'customer_email' => ['required', 'email:rfc', 'max:160'],
            'shipping_full_name' => ['required', 'string', 'max:120'],
            'shipping_phone' => ['required', 'string', 'max:30'],
            'shipping_address_line_1' => ['required', 'string', 'max:200'],
            'shipping_address_line_2' => ['nullable', 'string', 'max:200'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_state' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'max:24'],
            'shipping_country_code' => ['required', 'string', 'size:2'],
            'billing_same_as_shipping' => ['nullable', 'boolean'],
            'billing_full_name' => ['required_if:billing_same_as_shipping,0', 'nullable', 'string', 'max:120'],
            'billing_phone' => ['required_if:billing_same_as_shipping,0', 'nullable', 'string', 'max:30'],
            'billing_address_line_1' => ['required_if:billing_same_as_shipping,0', 'nullable', 'string', 'max:200'],
            'billing_address_line_2' => ['nullable', 'string', 'max:200'],
            'billing_city' => ['required_if:billing_same_as_shipping,0', 'nullable', 'string', 'max:100'],
            'billing_state' => ['required_if:billing_same_as_shipping,0', 'nullable', 'string', 'max:100'],
            'billing_postal_code' => ['required_if:billing_same_as_shipping,0', 'nullable', 'string', 'max:24'],
            'billing_country_code' => ['required_if:billing_same_as_shipping,0', 'nullable', 'string', 'size:2'],
            'payment_method' => ['required', 'string', 'in:razorpay,cod'],
            'save_address' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['billing_same_as_shipping'] = $request->boolean('billing_same_as_shipping', true);
        $validated['save_address'] = $request->boolean('save_address', false);

        try {
            $order = $this->checkoutService->placeOrder(
                $validated,
                Auth::user(),
                $validated['locked_currency']
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Grant session access token for guest or current client checkout steps
        $authorizedOrders = (array) session('luxe_authorized_orders', []);
        $authorizedOrders[] = $order->order_number;
        session(['luxe_authorized_orders' => array_values(array_unique($authorizedOrders))]);

        if ($order->payment_method === PaymentMethod::Cod) {
            return redirect()->route('checkout.confirmation', $order->order_number)
                ->with('success', 'Your order has been confirmed.');
        }

        return redirect()->route('checkout.payment', $order->order_number);
    }

    public function payment(Order $order): View|RedirectResponse
    {
        $this->authorizeOrderAccess($order);

        if ($order->payment_status === PaymentStatus::Paid) {
            return redirect()->route('checkout.confirmation', $order->order_number);
        }

        try {
            $payment = $this->razorpayService->createGatewayOrder($order);
        } catch (DomainException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        $order->load('items');

        return view('storefront.checkout.payment', [
            'order' => $order,
            'payment' => $payment,
            'razorpayKeyId' => $this->razorpayService->publicKeyId(),
            'isSandboxSimulator' => $this->razorpayService->isSandboxSimulatorEnabled(),
        ]);
    }

    public function confirmation(Order $order): View
    {
        $this->authorizeOrderAccess($order);
        $order->load(['items', 'statusHistories', 'latestPayment']);

        return view('storefront.checkout.confirmation', compact('order'));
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
