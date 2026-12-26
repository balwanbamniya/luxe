<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    public function index(): View
    {
        $cartSummary = $this->cartService->buildSummary();

        return view('storefront.cart.index', compact('cartSummary'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        try {
            $cart = $this->cartService->addItem(
                (int) $validated['product_variant_id'],
                (int) ($validated['quantity'] ?? 1)
            );
            $summary = $this->cartService->buildSummary($cart);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Added to your shopping bag.',
                    'cart' => $summary,
                ]);
            }

            return redirect()->route('cart.index')->with('success', 'Added to your shopping bag.');
        } catch (DomainException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, int $cartItem): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        try {
            $cart = $this->cartService->updateItemQuantity($cartItem, (int) $validated['quantity']);
            $summary = $this->cartService->buildSummary($cart);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Shopping bag updated.',
                    'cart' => $summary,
                ]);
            }

            return back()->with('success', 'Shopping bag updated.');
        } catch (DomainException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, int $cartItem): JsonResponse|RedirectResponse
    {
        try {
            $cart = $this->cartService->removeItem($cartItem);
            $summary = $this->cartService->buildSummary($cart);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Piece removed from shopping bag.',
                    'cart' => $summary,
                ]);
            }

            return back()->with('success', 'Piece removed from shopping bag.');
        } catch (DomainException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    public function applyCoupon(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40'],
        ]);

        try {
            $cart = $this->cartService->applyCoupon($validated['code']);
            $summary = $this->cartService->buildSummary($cart);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => "Privilege code {$summary['coupon_code']} applied.",
                    'cart' => $summary,
                ]);
            }

            return back()->with('success', "Privilege code {$summary['coupon_code']} applied.");
        } catch (DomainException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    public function removeCoupon(Request $request): JsonResponse|RedirectResponse
    {
        $cart = $this->cartService->removeCoupon();
        $summary = $this->cartService->buildSummary($cart);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Privilege code removed.',
                'cart' => $summary,
            ]);
        }

        return back()->with('success', 'Privilege code removed.');
    }
}
