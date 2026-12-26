<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use App\Services\CurrencyService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function __construct(
        private readonly CurrencyService $currencyService,
    ) {}

    public function index(Request $request): View
    {
        return $this->renderCatalog($request, null);
    }

    public function category(Request $request, Category $category): View
    {
        abort_unless($category->is_active, 404);

        return $this->renderCatalog($request, $category);
    }

    private function renderCatalog(Request $request, ?Category $activeCategory): View
    {
        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn (Builder $q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $query = Product::query()
            ->active()
            ->with(['category', 'images', 'variants.inventory']);

        if ($activeCategory) {
            $childIds = $activeCategory->children()->pluck('id')->all();
            $query->whereIn('category_id', array_merge([$activeCategory->id], $childIds));
        } elseif ($request->filled('category')) {
            $slug = (string) $request->string('category');
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $slug));
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function (Builder $q) use ($term) {
                $like = '%'.$term.'%';
                $q->where('name', 'like', $like)
                    ->orWhere('short_description', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('fabric_and_care', 'like', $like)
                    ->orWhere('sku_prefix', 'like', $like);
            });
        }

        match ($request->input('filter')) {
            'new' => $query->where('is_new_arrival', true),
            'bestsellers' => $query->where('is_best_seller', true),
            'sale' => $query->whereNotNull('sale_price_inr')->whereColumn('sale_price_inr', '<', 'base_price_inr'),
            default => null,
        };

        $activeCurrency = $this->currencyService->activeCode();

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $minInput = max(0.0, (float) $request->input('min_price'));
            if ($activeCurrency === 'USD') {
                $minInr = $this->currencyService->convertToInr($minInput, 'USD');
                $query->where(function (Builder $q) use ($minInput, $minInr) {
                    $q->whereRaw('COALESCE(sale_price_usd, base_price_usd) >= ?', [$minInput])
                        ->orWhere(function (Builder $q2) use ($minInr) {
                            $q2->whereNull('base_price_usd')
                                ->whereRaw('COALESCE(sale_price_inr, base_price_inr) >= ?', [$minInr]);
                        });
                });
            } else {
                $query->whereRaw('COALESCE(sale_price_inr, base_price_inr) >= ?', [$minInput]);
            }
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $maxInput = max(0.0, (float) $request->input('max_price'));
            if ($activeCurrency === 'USD') {
                $maxInr = $this->currencyService->convertToInr($maxInput, 'USD');
                $query->where(function (Builder $q) use ($maxInput, $maxInr) {
                    $q->whereRaw('COALESCE(sale_price_usd, base_price_usd) <= ?', [$maxInput])
                        ->orWhere(function (Builder $q2) use ($maxInr) {
                            $q2->whereNull('base_price_usd')
                                ->whereRaw('COALESCE(sale_price_inr, base_price_inr) <= ?', [$maxInr]);
                        });
                });
            } else {
                $query->whereRaw('COALESCE(sale_price_inr, base_price_inr) <= ?', [$maxInput]);
            }
        }

        if ($request->filled('size')) {
            $size = (string) $request->input('size');
            $query->whereHas('variants', function (Builder $q) use ($size) {
                $q->where('is_active', true)->where('size', $size);
            });
        }

        if ($request->boolean('in_stock')) {
            $query->whereHas('variants.inventory', function (Builder $q) {
                $q->whereRaw('quantity > reserved_quantity');
            });
        }

        match ($request->input('sort', 'featured')) {
            'newest' => $query->latest(),
            'price_asc' => $query->orderByRaw('COALESCE(sale_price_inr, base_price_inr) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price_inr, base_price_inr) DESC'),
            default => $query->orderByDesc('is_featured')->orderByDesc('is_new_arrival')->latest(),
        };

        $products = $query->paginate(12);

        $wishlistedIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->all()
            : [];

        return view('storefront.shop.index', compact(
            'categories',
            'activeCategory',
            'products',
            'wishlistedIds'
        ));
    }
}
