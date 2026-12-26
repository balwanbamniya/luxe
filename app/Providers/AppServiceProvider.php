<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Address;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Policies\AddressPolicy;
use App\Policies\OrderPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());
        Paginator::useTailwind();

        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Address::class, AddressPolicy::class);

        $bustCatalogCaches = static function (): void {
            Cache::forget('luxe.nav_categories.v1');
            Cache::forget('luxe.home_banners.v1');
            Cache::forget('luxe.sitemap_xml.v1');
        };

        Product::saved($bustCatalogCaches);
        Product::deleted($bustCatalogCaches);
        Category::saved($bustCatalogCaches);
        Category::deleted($bustCatalogCaches);
        Banner::saved($bustCatalogCaches);
        Banner::deleted($bustCatalogCaches);
    }
}
