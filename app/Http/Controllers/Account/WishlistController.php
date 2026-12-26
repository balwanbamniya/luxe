<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index(): View
    {
        $wishlistItems = Wishlist::query()
            ->where('user_id', Auth::id())
            ->with(['product.category', 'product.images', 'product.variants.inventory'])
            ->latest()
            ->get();

        $products = $wishlistItems->pluck('product')->filter();
        $wishlistedIds = $products->pluck('id')->all();

        return view('account.wishlist', compact('products', 'wishlistedIds'));
    }

    public function toggle(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        if (! Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'saved' => false,
                    'redirect' => route('login'),
                    'message' => 'Please sign in to save pieces to your wishlist.',
                ]);
            }

            return redirect()->route('login');
        }

        $userId = (int) Auth::id();
        $existing = Wishlist::where('user_id', $userId)->where('product_id', $product->id)->first();

        if ($existing) {
            $existing->delete();
            $saved = false;
            $message = 'Removed from your saved wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $product->id,
            ]);
            $saved = true;
            $message = 'Saved to your wishlist.';
        }

        $count = Wishlist::where('user_id', $userId)->count();

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => $saved,
                'count' => $count,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
