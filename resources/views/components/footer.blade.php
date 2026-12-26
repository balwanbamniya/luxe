<footer class="bg-luxe-ink text-luxe-bg mt-24 border-t border-stone-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-16 lg:py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-16 border-b border-stone-800">
            <!-- Brand Philosophy -->
            <div class="lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-block font-serif text-3xl font-light tracking-[0.32em] uppercase text-luxe-bg">
                    LUXE
                </a>
                <p class="text-xs leading-relaxed text-stone-400 max-w-sm">
                    Architectural ready-to-wear and enduring leather goods crafted from traceable European flax, RWS virgin wool, and Grade-A Mongolian cashmere.
                </p>
                <p class="text-[10px] uppercase tracking-[0.22em] text-stone-500">
                    Milan · Mumbai · Paris
                </p>
            </div>

            <!-- Collections -->
            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-[11px] font-medium uppercase tracking-[0.22em] text-stone-300">Collections</h3>
                <ul class="space-y-2.5 text-xs text-stone-400">
                    <li><a href="{{ route('shop.index', ['filter' => 'new']) }}" class="hover:text-white transition-colors">New Arrivals</a></li>
                    <li><a href="{{ route('shop.category', 'womens-tailoring') }}" class="hover:text-white transition-colors">Women's Tailoring</a></li>
                    <li><a href="{{ route('shop.category', 'mens-minimal') }}" class="hover:text-white transition-colors">Men's Minimal</a></li>
                    <li><a href="{{ route('shop.category', 'outerwear-knitwear') }}" class="hover:text-white transition-colors">Outerwear & Knitwear</a></li>
                    <li><a href="{{ route('shop.category', 'leather-accessories') }}" class="hover:text-white transition-colors">Leather & Accessories</a></li>
                </ul>
            </div>

            <!-- Client Concierge -->
            <div class="lg:col-span-3 space-y-4">
                <h3 class="text-[11px] font-medium uppercase tracking-[0.22em] text-stone-300">Client Concierge</h3>
                <ul class="space-y-2.5 text-xs text-stone-400">
                    <li><a href="{{ auth()->check() ? route('account.orders') : route('login') }}" class="hover:text-white transition-colors">Order Tracking & History</a></li>
                    <li><a href="{{ auth()->check() ? route('account.addresses') : route('login') }}" class="hover:text-white transition-colors">Address Book</a></li>
                    <li><a href="{{ auth()->check() ? route('account.wishlist') : route('login') }}" class="hover:text-white transition-colors">Saved Wishlist</a></li>
                    <li><a href="{{ route('sitemap') }}" class="hover:text-white transition-colors">XML Sitemap</a></li>
                </ul>
            </div>

            <!-- Private Journal / Newsletter -->
            <div class="lg:col-span-3 space-y-4">
                <h3 class="text-[11px] font-medium uppercase tracking-[0.22em] text-stone-300">The Private Journal</h3>
                <p class="text-xs text-stone-400 leading-relaxed">
                    Receive seasonal lookbooks, private archive invitations, and 10% welcome privilege <span class="text-stone-200">LUXE10</span>.
                </p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex border-b border-stone-600 pb-2">
                    @csrf
                    <input type="email"
                           name="email"
                           required
                           placeholder="Email address"
                           class="w-full bg-transparent text-xs text-white placeholder:text-stone-500 focus:outline-none">
                    <button type="submit" class="text-[10px] uppercase tracking-[0.2em] text-stone-200 hover:text-white pl-3 cursor-pointer">
                        Join
                    </button>
                </form>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-stone-500">
            <p>© {{ date('Y') }} LUXE Atelier. All rights reserved.</p>
            <div class="flex items-center gap-6 tracking-[0.14em] uppercase text-[10px]">
                <span>INR (₹) / USD ($) Multi-Currency</span>
                <span>·</span>
                <span>Razorpay Verified Checkout</span>
            </div>
        </div>
    </div>
</footer>
