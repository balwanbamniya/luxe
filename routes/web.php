<?php

declare(strict_types=1);

use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CurrencyController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\NewsletterController;
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\SeoController;
use App\Http\Controllers\Storefront\ShopController;
use Illuminate\Support\Facades\Route;

// Storefront & Editorial Catalog
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{category:slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('product.show');
Route::post('/product/{product:slug}/reviews', [ProductController::class, 'storeReview'])
    ->middleware(['auth', 'throttle:10,1'])
    ->name('product.reviews.store');

// Multi-Currency & Newsletter
Route::post('/currency/switch', [CurrencyController::class, 'switch'])->name('currency.switch');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:10,1')
    ->name('newsletter.subscribe');

// Shopping Bag (RESTful + AJAX JSON)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/items', [CartController::class, 'store'])->name('cart.items.store');
Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])->name('cart.items.update');
Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy'])->name('cart.items.destroy');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])
    ->middleware('throttle:15,1')
    ->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

// SEO Feeds
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Temporary named placeholders replaced in Phase 5 & Phase 6
Route::get('/login', fn () => redirect()->route('home'))->name('login');
Route::get('/checkout', fn () => redirect()->route('cart.index'))->name('checkout.index');
Route::get('/account', fn () => redirect()->route('login'))->name('account.dashboard');
Route::get('/account/orders', fn () => redirect()->route('login'))->name('account.orders');
Route::get('/account/addresses', fn () => redirect()->route('login'))->name('account.addresses');
Route::get('/account/wishlist', fn () => redirect()->route('login'))->name('account.wishlist');
Route::get('/admin', fn () => redirect()->route('login'))->name('admin.dashboard');
