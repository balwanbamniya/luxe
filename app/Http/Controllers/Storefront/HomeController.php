<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Cache::remember('luxe.home_banners.v1', 900, fn () => Banner::visible()->get());

        $heroBanner = $banners->firstWhere('placement', 'hero');
        $promoBanner = $banners->firstWhere('placement', 'promo_banner');
        $storyBanner = $banners->firstWhere('placement', 'editorial_split');

        $newArrivals = Product::query()
            ->active()
            ->where('is_new_arrival', true)
            ->with(['category', 'images', 'variants.inventory'])
            ->latest()
            ->take(4)
            ->get();

        if ($newArrivals->count() < 4) {
            $newArrivals = Product::query()
                ->active()
                ->with(['category', 'images', 'variants.inventory'])
                ->latest()
                ->take(4)
                ->get();
        }

        $bestSellers = Product::query()
            ->active()
            ->where('is_best_seller', true)
            ->with(['category', 'images', 'variants.inventory'])
            ->take(4)
            ->get();

        $featuredCategories = Category::query()
            ->active()
            ->featured()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $wishlistedIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->all()
            : [];

        return view('storefront.home', compact(
            'heroBanner',
            'promoBanner',
            'storyBanner',
            'newArrivals',
            'bestSellers',
            'featuredCategories',
            'wishlistedIds'
        ));
    }
}
