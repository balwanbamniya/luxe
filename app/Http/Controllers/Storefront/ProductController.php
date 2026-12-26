<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load([
            'category',
            'images',
            'activeVariants.inventory',
            'approvedReviews.user',
        ]);

        $relatedProducts = Product::query()
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['category', 'images', 'variants.inventory'])
            ->take(4)
            ->get();

        $wishlistedIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->all()
            : [];

        $isWishlisted = in_array($product->id, $wishlistedIds, true);

        return view('storefront.shop.show', compact(
            'product',
            'relatedProducts',
            'wishlistedIds',
            'isWishlisted'
        ));
    }

    public function storeReview(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'max:140'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $userId = (int) Auth::id();

        $verifiedOrder = Order::query()
            ->where('user_id', $userId)
            ->where('payment_status', PaymentStatus::Paid)
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->first();

        Review::updateOrCreate(
            [
                'product_id' => $product->id,
                'user_id' => $userId,
            ],
            [
                'order_id' => $verifiedOrder?->id,
                'rating' => (int) $validated['rating'],
                'title' => strip_tags($validated['title']),
                'comment' => strip_tags($validated['comment']),
                'is_verified_purchase' => $verifiedOrder !== null,
                'is_approved' => true,
            ]
        );

        return redirect()
            ->to(route('product.show', $product->slug).'#reviews-section')
            ->with('success', 'Thank you for sharing your review with the LUXE Atelier.');
    }
}
