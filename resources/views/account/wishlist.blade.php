<x-app-layout :title="'Saved Wishlist | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <x-account-nav />

            <div class="lg:col-span-9 space-y-8">
                <div class="border-b border-luxe-border pb-6 flex items-end justify-between">
                    <div>
                        <p class="eyebrow-luxe">Curated Favourites</p>
                        <h1 class="mt-1 font-serif text-3xl sm:text-4xl font-light">Saved Wishlist</h1>
                    </div>
                    <span class="text-xs uppercase tracking-[0.18em] text-luxe-muted tabular-nums">{{ $products->count() }} Pieces</span>
                </div>

                @if ($products->isEmpty())
                    <div class="border border-luxe-border bg-white p-12 text-center space-y-4">
                        <p class="font-serif text-2xl italic text-luxe-muted">Your wishlist is currently empty.</p>
                        <a href="{{ route('shop.index') }}" class="btn-luxe">Discover New Arrivals</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-12">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" :currencyService="$currencyService" :wishlistedIds="$wishlistedIds" />
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
