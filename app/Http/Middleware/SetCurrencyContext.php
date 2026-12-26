<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Category;
use App\Models\Wishlist;
use App\Services\CartService;
use App\Services\CurrencyService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetCurrencyContext
{
    public function __construct(
        private readonly CurrencyService $currencyService,
        private readonly CartService $cartService,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $activeCode = $this->currencyService->activeCode();

        $navCategories = collect();
        $wishlistCount = 0;
        $cartPayload = null;

        try {
            if (Schema::hasTable('categories')) {
                $navCategories = Cache::remember('luxe.nav_categories.v1', 1800, function () {
                    return Category::query()
                        ->active()
                        ->orderBy('sort_order')
                        ->get(['id', 'name', 'slug']);
                });
            }

            if (Auth::check()) {
                Auth::user()->loadMissing('role');
                if (Schema::hasTable('wishlists')) {
                    $wishlistCount = Wishlist::where('user_id', Auth::id())->count();
                }
            }

            if (Schema::hasTable('carts')) {
                $cartPayload = $this->cartService->buildSummary();
            }
        } catch (\Throwable) {
            // Graceful fallback before migrations run
        }

        View::share('currencyService', $this->currencyService);
        View::share('activeCurrencyCode', $activeCode);
        View::share('sharedNavCategories', $navCategories);
        View::share('sharedWishlistCount', $wishlistCount);
        View::share('sharedCartPayload', $cartPayload);

        return $next($request);
    }
}
