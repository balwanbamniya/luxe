@php
    $isCheckoutLocked = request()->routeIs('checkout.*');
    $currentCurrency = $activeCurrencyCode ?? 'INR';
    $navCategories = $sharedNavCategories ?? collect();
    $wishlistCount = $sharedWishlistCount ?? 0;
@endphp

<header class="sticky top-0 z-40 bg-luxe-bg/95 backdrop-blur-md border-b border-luxe-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
        <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-4 h-20">
            <!-- Left Navigation -->
            <div class="flex items-center gap-5">
                <button type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="lg:hidden p-1.5 -ml-1.5 text-luxe-ink"
                        aria-label="Open navigation menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="square" d="M3 7h18M3 12h18M3 17h12"/>
                    </svg>
                </button>

                @php
                    $shortNavLabels = [
                        'womens-tailoring' => 'Women',
                        'mens-minimal' => 'Men',
                        'outerwear-knitwear' => 'Outerwear',
                        'leather-accessories' => 'Accessories',
                    ];
                @endphp

                <nav class="hidden lg:flex items-center gap-5 xl:gap-7 text-[11px] font-medium uppercase tracking-[0.17em] whitespace-nowrap">
                    <a href="{{ route('shop.index') }}"
                       class="hover:text-luxe-muted transition-colors {{ request()->fullUrlIs(route('shop.index')) ? 'underline underline-offset-8' : '' }}">
                        Shop All
                    </a>
                    <a href="{{ route('shop.index', ['filter' => 'new']) }}"
                       class="hover:text-luxe-muted transition-colors {{ request('filter') === 'new' ? 'underline underline-offset-8' : '' }}">
                        New In
                    </a>
                    @foreach ($navCategories->take(3) as $navCat)
                        <a href="{{ route('shop.category', $navCat->slug) }}"
                           class="hover:text-luxe-muted transition-colors {{ request()->is('shop/' . $navCat->slug) ? 'underline underline-offset-8' : '' }}">
                            {{ $shortNavLabels[$navCat->slug] ?? \Illuminate\Support\Str::before($navCat->name, ' ') }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- Center Brand Wordmark -->
            <div class="text-center">
                <a href="{{ route('home') }}" class="inline-block font-serif text-3xl sm:text-4xl font-light tracking-[0.32em] uppercase text-luxe-ink pl-[0.32em]">
                    LUXE
                </a>
            </div>

            <!-- Right Utility Controls -->
            <div class="flex items-center justify-end gap-4 sm:gap-6">
                <!-- Currency Switcher (Locked during Checkout) -->
                @if ($isCheckoutLocked)
                    <span class="hidden sm:inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.16em] text-luxe-muted border border-luxe-border px-2.5 py-1"
                          title="Currency is locked during checkout to guarantee total consistency">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <rect x="5" y="11" width="14" height="10" stroke-linecap="square"/>
                            <path d="M8 11V7a4 4 0 018 0v4"/>
                        </svg>
                        {{ $currentCurrency === 'USD' ? 'USD ($)' : 'INR (₹)' }}
                    </span>
                @else
                    <form action="{{ route('currency.switch') }}" method="POST" class="hidden sm:inline-flex items-center border border-luxe-border bg-white/70 shrink-0 whitespace-nowrap">
                        @csrf
                        <button type="submit" name="currency" value="INR"
                                class="px-2.5 py-1 text-[10px] font-medium tracking-[0.14em] uppercase transition-colors cursor-pointer whitespace-nowrap {{ $currentCurrency === 'INR' ? 'bg-luxe-ink text-luxe-bg' : 'text-luxe-muted hover:text-luxe-ink' }}">
                            INR ₹
                        </button>
                        <button type="submit" name="currency" value="USD"
                                class="px-2.5 py-1 text-[10px] font-medium tracking-[0.14em] uppercase transition-colors cursor-pointer whitespace-nowrap {{ $currentCurrency === 'USD' ? 'bg-luxe-ink text-luxe-bg' : 'text-luxe-muted hover:text-luxe-ink' }}">
                            USD $
                        </button>
                    </form>
                @endif

                <!-- Search Trigger -->
                <button type="button"
                        @click="searchOpen = !searchOpen"
                        class="text-luxe-ink hover:text-luxe-muted transition-colors cursor-pointer"
                        aria-label="Search catalog">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="square" d="M20 20l-3.5-3.5"/>
                    </svg>
                </button>

                <!-- Wishlist -->
                <a href="{{ auth()->check() ? route('account.wishlist') : route('login') }}"
                   class="relative hidden sm:inline-flex text-luxe-ink hover:text-luxe-muted transition-colors"
                   aria-label="Saved wishlist">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path d="M12 20.5s-7.5-4.6-7.5-10.3A4.2 4.2 0 0112 7.3a4.2 4.2 0 017.5 2.9c0 5.7-7.5 10.3-7.5 10.3z"/>
                    </svg>
                    <span id="header-wishlist-count"
                          class="{{ $wishlistCount > 0 ? '' : 'hidden' }} -top-1.5 -right-2 absolute bg-luxe-ink text-luxe-bg text-[9px] w-4 h-4 flex items-center justify-center tabular-nums">
                        {{ $wishlistCount }}
                    </span>
                </a>

                <!-- Account / Admin Link -->
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="hidden md:inline-block text-[10px] font-semibold uppercase tracking-[0.18em] px-2.5 py-1 border border-luxe-ink text-luxe-ink hover:bg-luxe-ink hover:text-luxe-bg transition-colors">
                            Atelier Admin
                        </a>
                    @endif
                    <a href="{{ route('account.dashboard') }}"
                       class="text-luxe-ink hover:text-luxe-muted transition-colors"
                       aria-label="Client account">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="3.8"/>
                            <path stroke-linecap="square" d="M5 20c0-3.6 3.1-6 7-6s7 2.4 7 6"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline-block text-[11px] font-medium uppercase tracking-[0.18em] hover:text-luxe-muted transition-colors whitespace-nowrap">
                        Sign In
                    </a>
                @endauth

                <!-- Shopping Bag Drawer Trigger -->
                <button type="button"
                        @click="$store.bag.toggle(true)"
                        class="inline-flex items-center gap-2 text-[11px] font-medium uppercase tracking-[0.18em] hover:text-luxe-muted transition-colors cursor-pointer"
                        aria-label="Open shopping bag">
                    <span class="hidden md:inline">Bag</span>
                    <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 bg-luxe-ink text-luxe-bg text-[10px] tabular-nums"
                          x-text="$store.bag.state.item_count || 0">0</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Responsive Drawer Navigation -->
    <div x-show="mobileMenuOpen"
         x-cloak
         x-transition.opacity
         class="lg:hidden border-t border-luxe-border bg-luxe-bg px-6 py-6 space-y-5">
        <nav class="flex flex-col space-y-3.5 text-xs uppercase tracking-[0.2em]">
            <a href="{{ route('shop.index') }}" class="py-1">Shop All Collections</a>
            <a href="{{ route('shop.index', ['filter' => 'new']) }}" class="py-1">New Arrivals</a>
            @foreach ($navCategories as $navCat)
                <a href="{{ route('shop.category', $navCat->slug) }}" class="py-1">{{ $navCat->name }}</a>
            @endforeach
            <hr class="border-luxe-border">
            @auth
                <a href="{{ route('account.dashboard') }}" class="py-1">My Account</a>
                <a href="{{ route('account.wishlist') }}" class="py-1">Saved Wishlist ({{ $wishlistCount }})</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="py-1 font-semibold">Atelier Admin Panel</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="py-1">Sign In / Register</a>
            @endauth
        </nav>

        @unless ($isCheckoutLocked)
            <form action="{{ route('currency.switch') }}" method="POST" class="pt-2 flex items-center gap-2">
                @csrf
                <span class="text-[10px] uppercase tracking-[0.18em] text-luxe-muted mr-2">Currency:</span>
                <button type="submit" name="currency" value="INR"
                        class="px-3 py-1.5 text-[10px] uppercase tracking-[0.16em] border {{ $currentCurrency === 'INR' ? 'bg-luxe-ink text-luxe-bg border-luxe-ink' : 'border-luxe-border' }}">
                    INR (₹)
                </button>
                <button type="submit" name="currency" value="USD"
                        class="px-3 py-1.5 text-[10px] uppercase tracking-[0.16em] border {{ $currentCurrency === 'USD' ? 'bg-luxe-ink text-luxe-bg border-luxe-ink' : 'border-luxe-border' }}">
                    USD ($)
                </button>
            </form>
        @endunless
    </div>
</header>
