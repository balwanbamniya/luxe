<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CouponType;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\ProductVariant;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function __construct(
        private readonly CurrencyService $currencyService,
    ) {}

    public function currentCart(bool $createIfMissing = false): ?Cart
    {
        $user = Auth::user();
        $sessionId = session()->getId();
        $activeCurrency = $this->currencyService->activeCode();

        $query = Cart::query()->with([
            'coupon',
            'items.product.images',
            'items.product.category',
            'items.variant.inventory',
        ]);

        if ($user) {
            $cart = (clone $query)->where('user_id', $user->id)->first();
        } else {
            $guestCartId = (int) session('luxe_guest_cart_id', 0);
            $cart = null;
            if ($guestCartId > 0) {
                $cart = (clone $query)->whereNull('user_id')->whereKey($guestCartId)->first();
            }
            if (! $cart && $sessionId !== '') {
                $cart = (clone $query)->whereNull('user_id')->where('session_id', $sessionId)->first();
            }
        }

        if (! $cart && $createIfMissing) {
            $cart = Cart::create([
                'user_id' => $user?->id,
                'session_id' => $sessionId,
                'currency_code' => $activeCurrency,
            ]);
            $cart->load(['coupon', 'items.product.images', 'items.product.category', 'items.variant.inventory']);
        }

        if ($cart && ! $user) {
            session(['luxe_guest_cart_id' => $cart->id]);
        }

        if ($cart && $cart->currency_code !== $activeCurrency && ! request()->routeIs('checkout.*')) {
            $cart->update(['currency_code' => $activeCurrency]);
        }

        return $cart;
    }

    public function syncCartCurrency(string $currencyCode): void
    {
        $cart = $this->currentCart(false);
        if ($cart && $cart->currency_code !== $currencyCode) {
            $cart->update(['currency_code' => $currencyCode]);
        }
    }

    public function mergeGuestCartOnLogin(string $previousSessionId, User $user, ?int $guestCartId = null): void
    {
        $guestCart = null;

        if ($guestCartId && $guestCartId > 0) {
            $guestCart = Cart::with('items.variant.inventory')
                ->whereNull('user_id')
                ->whereKey($guestCartId)
                ->first();
        }

        if (! $guestCart && $previousSessionId !== '') {
            $guestCart = Cart::with('items.variant.inventory')
                ->whereNull('user_id')
                ->where('session_id', $previousSessionId)
                ->first();
        }

        if (! $guestCart || $guestCart->items->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($guestCart, $user) {
            $userCart = Cart::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'session_id' => session()->getId(),
                    'currency_code' => $this->currencyService->activeCode(),
                    'coupon_id' => $guestCart->coupon_id,
                ]
            );

            if (! $userCart->coupon_id && $guestCart->coupon_id) {
                $userCart->update(['coupon_id' => $guestCart->coupon_id]);
            }

            foreach ($guestCart->items as $guestItem) {
                $maxStock = $guestItem->variant?->availableStock() ?? 0;
                if ($maxStock < 1) {
                    continue;
                }

                $existing = CartItem::where('cart_id', $userCart->id)
                    ->where('product_variant_id', $guestItem->product_variant_id)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'quantity' => min($maxStock, $existing->quantity + $guestItem->quantity),
                    ]);
                } else {
                    CartItem::create([
                        'cart_id' => $userCart->id,
                        'product_id' => $guestItem->product_id,
                        'product_variant_id' => $guestItem->product_variant_id,
                        'quantity' => min($maxStock, $guestItem->quantity),
                    ]);
                }
            }

            $guestCart->delete();
        });
    }

    public function addItem(int $variantId, int $quantity = 1): Cart
    {
        if ($quantity < 1) {
            throw new DomainException('Quantity must be at least 1.');
        }

        $variant = ProductVariant::with(['product', 'inventory'])->find($variantId);

        if (! $variant || ! $variant->is_active || ! $variant->product || ! $variant->product->is_active) {
            throw new DomainException('This garment selection is currently unavailable.');
        }

        $available = $variant->availableStock();
        if ($available < 1) {
            throw new DomainException('Selected size and colour is out of stock.');
        }

        $cart = $this->currentCart(true);

        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_variant_id', $variant->id)
            ->first();

        $desiredQty = ($existing?->quantity ?? 0) + $quantity;

        if ($desiredQty > $available) {
            throw new DomainException("Only {$available} piece(s) remain in stock for {$variant->color_name} ({$variant->size}).");
        }

        if ($existing) {
            $existing->update(['quantity' => $desiredQty]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $variant->product_id,
                'product_variant_id' => $variant->id,
                'quantity' => $desiredQty,
            ]);
        }

        return $cart->fresh(['coupon', 'items.product.images', 'items.product.category', 'items.variant.inventory']);
    }

    public function updateItemQuantity(int $cartItemId, int $quantity): Cart
    {
        $cart = $this->currentCart(false);
        if (! $cart) {
            throw new DomainException('Shopping bag not found.');
        }

        $item = CartItem::with('variant.inventory')
            ->where('cart_id', $cart->id)
            ->where('id', $cartItemId)
            ->first();

        if (! $item) {
            throw new DomainException('Item not found in your shopping bag.');
        }

        if ($quantity < 1) {
            $item->delete();
        } else {
            $available = $item->variant?->availableStock() ?? 0;
            if ($quantity > $available) {
                throw new DomainException("Only {$available} piece(s) available in stock.");
            }
            $item->update(['quantity' => $quantity]);
        }

        return $cart->fresh(['coupon', 'items.product.images', 'items.product.category', 'items.variant.inventory']);
    }

    public function removeItem(int $cartItemId): Cart
    {
        $cart = $this->currentCart(false);
        if (! $cart) {
            throw new DomainException('Shopping bag not found.');
        }

        CartItem::where('cart_id', $cart->id)->where('id', $cartItemId)->delete();

        return $cart->fresh(['coupon', 'items.product.images', 'items.product.category', 'items.variant.inventory']);
    }

    public function applyCoupon(string $code): Cart
    {
        $cart = $this->currentCart(false);
        if (! $cart || $cart->items->isEmpty()) {
            throw new DomainException('Add items to your shopping bag before applying a privilege code.');
        }

        $normalized = strtoupper(trim($code));
        $coupon = Coupon::where('code', $normalized)->first();

        if (! $coupon || ! $coupon->isCurrentlyValid()) {
            throw new DomainException('This privilege code is invalid or has expired.');
        }

        $summary = $this->buildSummary($cart);
        $currency = $summary['currency_code'];
        $minOrder = $currency === 'USD'
            ? ((float) $coupon->min_order_usd > 0 ? (float) $coupon->min_order_usd : $this->currencyService->convertFromInr((float) $coupon->min_order_inr, 'USD'))
            : (float) $coupon->min_order_inr;

        if ($summary['subtotal'] < $minOrder) {
            $minFormatted = $this->currencyService->format($minOrder, $currency);
            throw new DomainException("Code {$coupon->code} requires a minimum order of {$minFormatted}.");
        }

        $cart->update(['coupon_id' => $coupon->id]);

        return $cart->fresh(['coupon', 'items.product.images', 'items.product.category', 'items.variant.inventory']);
    }

    public function removeCoupon(): Cart
    {
        $cart = $this->currentCart(false);
        if (! $cart) {
            throw new DomainException('Shopping bag not found.');
        }

        $cart->update(['coupon_id' => null]);

        return $cart->fresh(['coupon', 'items.product.images', 'items.product.category', 'items.variant.inventory']);
    }

    public function clearCart(?Cart $cart = null): void
    {
        $target = $cart ?? $this->currentCart(false);
        if ($target) {
            $target->items()->delete();
            $target->update(['coupon_id' => null]);
        }
    }

    public function calculateCouponDiscount(Coupon $coupon, float $subtotal, string $currencyCode): float
    {
        if (! $coupon->isCurrentlyValid() || $subtotal <= 0) {
            return 0.0;
        }

        $minOrder = $currencyCode === 'USD'
            ? ((float) $coupon->min_order_usd > 0 ? (float) $coupon->min_order_usd : $this->currencyService->convertFromInr((float) $coupon->min_order_inr, 'USD'))
            : (float) $coupon->min_order_inr;

        if ($subtotal < $minOrder) {
            return 0.0;
        }

        if ($coupon->type === CouponType::Percentage) {
            $discount = round($subtotal * ((float) $coupon->value / 100), 2);
        } else {
            $discount = $currencyCode === 'USD'
                ? ($coupon->value_usd !== null ? (float) $coupon->value_usd : $this->currencyService->convertFromInr((float) $coupon->value, 'USD'))
                : (float) $coupon->value;
        }

        $maxCap = $currencyCode === 'USD'
            ? ($coupon->max_discount_usd !== null
                ? (float) $coupon->max_discount_usd
                : ($coupon->max_discount_inr !== null ? $this->currencyService->convertFromInr((float) $coupon->max_discount_inr, 'USD') : null))
            : ($coupon->max_discount_inr !== null ? (float) $coupon->max_discount_inr : null);

        if ($maxCap !== null && $maxCap > 0) {
            $discount = min($discount, $maxCap);
        }

        return round(min($discount, $subtotal), 2);
    }

    /**
     * @return array<string, mixed>
     */
    public function buildSummary(?Cart $cart = null, ?string $lockedCurrency = null): array
    {
        $cart = $cart ?? $this->currentCart(false);
        $currencyCode = $lockedCurrency
            ?? ($cart && request()->routeIs('checkout.*') ? $cart->currency_code : $this->currencyService->activeCode());
        $setting = $this->currencyService->activeSetting($currencyCode);

        $itemsPayload = [];
        $subtotal = 0.0;
        $itemCount = 0;

        if ($cart) {
            foreach ($cart->items as $item) {
                if (! $item->product || ! $item->variant) {
                    continue;
                }

                $pricing = $this->currencyService->resolveVariantPricing($item->product, $item->variant, $currencyCode);
                $unitPrice = $pricing['effective'];
                $lineTotal = round($unitPrice * $item->quantity, 2);

                $subtotal += $lineTotal;
                $itemCount += $item->quantity;

                $itemsPayload[] = [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->product_variant_id,
                    'name' => $item->product->name,
                    'slug' => $item->product->slug,
                    'url' => route('product.show', $item->product->slug),
                    'image_url' => $item->product->primary_image_url,
                    'image_path' => $item->product->images->first()?->image_path,
                    'sku' => $item->variant->sku,
                    'size' => $item->variant->size,
                    'color_name' => $item->variant->color_name,
                    'quantity' => $item->quantity,
                    'available_stock' => $item->variant->availableStock(),
                    'unit_price' => $unitPrice,
                    'unit_price_formatted' => $this->currencyService->format($unitPrice, $currencyCode),
                    'line_total' => $lineTotal,
                    'line_total_formatted' => $this->currencyService->format($lineTotal, $currencyCode),
                ];
            }
        }

        $subtotal = round($subtotal, 2);
        $discountTotal = 0.0;
        $couponCode = null;

        if ($cart?->coupon && $subtotal > 0) {
            $discountTotal = $this->calculateCouponDiscount($cart->coupon, $subtotal, $currencyCode);
            if ($discountTotal > 0) {
                $couponCode = $cart->coupon->code;
            }
        }

        $netAfterDiscount = max(0.0, round($subtotal - $discountTotal, 2));
        $freeThreshold = (float) $setting->free_shipping_threshold;
        $shippingFlat = (float) $setting->shipping_flat_rate;

        $shippingTotal = ($itemCount === 0 || ($freeThreshold > 0 && $netAfterDiscount >= $freeThreshold))
            ? 0.0
            : $shippingFlat;

        $grandTotal = round($netAfterDiscount + $shippingTotal, 2);

        $progress = $freeThreshold > 0
            ? (int) min(100, round(($netAfterDiscount / $freeThreshold) * 100))
            : 100;
        $remaining = max(0.0, round($freeThreshold - $netAfterDiscount, 2));

        return [
            'cart_id' => $cart?->id,
            'items' => $itemsPayload,
            'item_count' => $itemCount,
            'currency_code' => $currencyCode,
            'currency_symbol' => $setting->symbol,
            'exchange_rate' => (float) $setting->exchange_rate_from_inr,
            'subtotal' => $subtotal,
            'discount_total' => $discountTotal,
            'shipping_total' => $shippingTotal,
            'tax_total' => 0.0,
            'grand_total' => $grandTotal,
            'coupon_id' => $couponCode ? $cart?->coupon_id : null,
            'coupon_code' => $couponCode,
            'subtotal_formatted' => $this->currencyService->format($subtotal, $currencyCode),
            'discount_formatted' => $this->currencyService->format($discountTotal, $currencyCode),
            'shipping_formatted' => $shippingTotal <= 0 && $itemCount > 0
                ? 'Complimentary'
                : $this->currencyService->format($shippingTotal, $currencyCode),
            'grand_total_formatted' => $this->currencyService->format($grandTotal, $currencyCode),
            'free_shipping_progress' => $progress,
            'free_shipping_remaining_formatted' => $this->currencyService->format($remaining, $currencyCode),
        ];
    }
}
