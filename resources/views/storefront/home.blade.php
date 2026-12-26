<x-app-layout
    :title="'LUXE — Architectural Tailoring & Minimalist Luxury Fashion'"
    :description="'Explore LUXE: contemporary luxury ready-to-wear, double-faced wool coats, pure Mongolian cashmere knitwear, and Italian calfskin leather goods.'"
    :canonical="route('home')">

    @push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'LUXE Atelier',
        'url' => route('home'),
        'logo' => asset('images/editorial/hero-campaign.webp'),
        'description' => 'Minimalist luxury fashion house crafting enduring tailoring, outerwear, knitwear, and leather accessories.',
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @endpush

    <!-- 1. PREMIUM EDITORIAL HERO SECTION -->
    <section class="relative min-h-[78vh] lg:min-h-[86vh] flex items-end bg-luxe-ink overflow-hidden">
        <img src="{{ $heroBanner?->image_url ?? asset('images/editorial/hero-campaign.webp') }}"
             alt="{{ $heroBanner?->title ?? 'LUXE Autumn Winter Campaign' }}"
             width="1600"
             height="900"
             fetchpriority="high"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-85 scale-[1.01]">
        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-black/15"></div>

        <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-10 pb-16 sm:pb-24 pt-32">
            <div class="max-w-2xl text-luxe-bg space-y-6">
                <p class="text-[11px] font-medium uppercase tracking-[0.28em] text-stone-300">
                    {{ $heroBanner?->eyebrow ?? 'AUTUMN / WINTER COLLECTION' }}
                </p>
                <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl font-light leading-[1.04] tracking-tight text-white">
                    {{ $heroBanner?->title ?? 'Architectural Quietude' }}
                </h1>
                <p class="text-sm sm:text-base text-stone-200/90 font-light leading-relaxed max-w-xl">
                    {{ $heroBanner?->subtitle ?? 'Sculptural double-faced wool, fluid mulberry silk, and enduring silhouettes crafted for modern wardrobes.' }}
                </p>
                <div class="pt-3 flex flex-wrap items-center gap-4">
                    <a href="{{ $heroBanner?->cta_url ?? route('shop.index') }}"
                       class="inline-flex items-center justify-center bg-luxe-bg text-luxe-ink px-8 py-4 text-[11px] font-medium uppercase tracking-[0.22em] hover:bg-stone-200 transition-colors">
                        {{ $heroBanner?->cta_text ?? 'Explore Collection' }}
                    </a>
                    <a href="{{ route('shop.index', ['filter' => 'new']) }}"
                       class="inline-flex items-center justify-center border border-white/70 text-white px-8 py-4 text-[11px] font-medium uppercase tracking-[0.22em] hover:bg-white hover:text-luxe-ink transition-colors">
                        New Arrivals
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ATELIER SIGNATURES STRIP -->
    <section class="border-b border-luxe-border bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-6 grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
            <div>
                <p class="text-[10px] uppercase tracking-[0.2em] font-medium text-luxe-ink">Traceable Natural Fibres</p>
                <p class="mt-1 text-xs text-luxe-muted">RWS Virgin Wool & European Flax</p>
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-[0.2em] font-medium text-luxe-ink">Express Atelier Dispatch</p>
                <p class="mt-1 text-xs text-luxe-muted">Complimentary above {{ ($activeCurrencyCode ?? 'INR') === 'USD' ? '$250' : '₹15,000' }}</p>
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-[0.2em] font-medium text-luxe-ink">Dual-Currency Boutique</p>
                <p class="mt-1 text-xs text-luxe-muted">Seamless INR (₹) & USD ($) Checkout</p>
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-[0.2em] font-medium text-luxe-ink">30-Day Complimentary Returns</p>
                <p class="mt-1 text-xs text-luxe-muted">Doorstep white-glove collection</p>
            </div>
        </div>
    </section>

    <!-- 2. NEW ARRIVALS -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-20 lg:pt-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
            <div>
                <p class="eyebrow-luxe">First Edition</p>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl lg:text-5xl font-light">New Arrivals</h2>
            </div>
            <a href="{{ route('shop.index', ['filter' => 'new']) }}" class="btn-luxe-ghost">
                View All New In →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-12">
            @foreach ($newArrivals as $product)
                <x-product-card :product="$product" :currencyService="$currencyService" :wishlistedIds="$wishlistedIds" />
            @endforeach
        </div>
    </section>

    <!-- 3. FEATURED COLLECTIONS -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-24 lg:pt-28">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
            <div>
                <p class="eyebrow-luxe">Curated Wardrobes</p>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl lg:text-5xl font-light">Featured Collections</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="btn-luxe-ghost">
                Browse Full Catalogue →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($featuredCategories as $category)
                <a href="{{ route('shop.category', $category->slug) }}"
                   class="group relative aspect-[3/4] overflow-hidden bg-luxe-surface block">
                    <img src="{{ $category->image_url }}"
                         alt="{{ $category->name }}"
                         width="900"
                         height="1200"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                        <p class="text-[10px] uppercase tracking-[0.22em] text-stone-300">
                            {{ $category->products_count ?? '' }} {{ ($category->products_count ?? 0) === 1 ? 'Piece' : 'Pieces' }}
                        </p>
                        <h3 class="mt-1 font-serif text-2xl sm:text-3xl font-light">{{ $category->name }}</h3>
                        <span class="mt-3 inline-block text-[10px] uppercase tracking-[0.2em] border-b border-white/70 pb-0.5 group-hover:border-white">
                            Explore →
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- 4. PROMOTIONAL EDITORIAL BANNER -->
    @if ($promoBanner)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-24 lg:pt-28">
            <div class="relative overflow-hidden bg-luxe-ink min-h-[420px] flex items-center">
                <img src="{{ $promoBanner->image_url }}"
                     alt="{{ $promoBanner->title }}"
                     width="1600"
                     height="900"
                     loading="lazy"
                     decoding="async"
                     class="absolute inset-0 w-full h-full object-cover opacity-65">
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/45 to-transparent"></div>

                <div class="relative z-10 p-8 sm:p-14 lg:p-20 max-w-xl text-luxe-bg space-y-5">
                    @if ($promoBanner->eyebrow)
                        <p class="text-[10px] uppercase tracking-[0.26em] text-stone-300">{{ $promoBanner->eyebrow }}</p>
                    @endif
                    <h2 class="font-serif text-4xl sm:text-5xl font-light leading-tight text-white">
                        {{ $promoBanner->title }}
                    </h2>
                    @if ($promoBanner->subtitle)
                        <p class="text-xs sm:text-sm text-stone-200/90 leading-relaxed">
                            {{ $promoBanner->subtitle }}
                        </p>
                    @endif
                    @if ($promoBanner->cta_text)
                        <div class="pt-2">
                            <a href="{{ $promoBanner->cta_url ?? route('shop.index') }}"
                               class="inline-flex items-center bg-white text-luxe-ink px-7 py-3.5 text-[11px] font-medium uppercase tracking-[0.2em] hover:bg-stone-200 transition-colors">
                                {{ $promoBanner->cta_text }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <!-- 5. BEST SELLERS -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-24 lg:pt-28">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
            <div>
                <p class="eyebrow-luxe">Permanent Wardrobe Icons</p>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl lg:text-5xl font-light">Best Sellers</h2>
            </div>
            <a href="{{ route('shop.index', ['filter' => 'bestsellers']) }}" class="btn-luxe-ghost">
                Shop All Icons →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-12">
            @foreach ($bestSellers as $product)
                <x-product-card :product="$product" :currencyService="$currencyService" :wishlistedIds="$wishlistedIds" />
            @endforeach
        </div>
    </section>

    <!-- 6. BRAND STORY SECTION ("THE ATELIER") -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-24 lg:pt-32">
        <div class="grid grid-cols-1 lg:grid-cols-12 border border-luxe-border bg-white">
            <div class="lg:col-span-6 aspect-[4/3] lg:aspect-auto overflow-hidden bg-luxe-surface">
                <img src="{{ $storyBanner?->image_url ?? asset('images/editorial/atelier-story.webp') }}"
                     alt="The LUXE Tailoring Atelier"
                     width="1200"
                     height="900"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-full object-cover">
            </div>
            <div class="lg:col-span-6 p-8 sm:p-14 lg:p-16 flex flex-col justify-center space-y-6">
                <p class="eyebrow-luxe">{{ $storyBanner?->eyebrow ?? 'THE LUXE ATELIER' }}</p>
                <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-light leading-tight">
                    {{ $storyBanner?->title ?? 'Material Honesty & Longevity' }}
                </h2>
                <p class="text-sm text-luxe-muted leading-relaxed">
                    {{ $storyBanner?->subtitle ?? 'Every garment begins with traceable natural fibres—certified European flax, RWS virgin wool, and full-grain vegetable-tanned leather—pattern-cut for unhurried permanence.' }}
                </p>
                <div class="grid grid-cols-3 gap-6 pt-4 border-t border-luxe-border">
                    <div>
                        <p class="font-serif text-2xl sm:text-3xl font-normal">100%</p>
                        <p class="text-[10px] uppercase tracking-[0.16em] text-luxe-muted mt-1">Traceable Yarns</p>
                    </div>
                    <div>
                        <p class="font-serif text-2xl sm:text-3xl font-normal">Biella</p>
                        <p class="text-[10px] uppercase tracking-[0.16em] text-luxe-muted mt-1">Italian Mill Partners</p>
                    </div>
                    <div>
                        <p class="font-serif text-2xl sm:text-3xl font-normal">Zero</p>
                        <p class="text-[10px] uppercase tracking-[0.16em] text-luxe-muted mt-1">Synthetic Fillers</p>
                    </div>
                </div>
                <div class="pt-2">
                    <a href="{{ $storyBanner?->cta_url ?? route('shop.index') }}" class="btn-luxe-outline">
                        {{ $storyBanner?->cta_text ?? 'Explore The Philosophy' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. NEWSLETTER SUBSCRIPTION -->
    <section class="max-w-3xl mx-auto px-4 sm:px-6 text-center pt-24 lg:pt-28">
        <p class="eyebrow-luxe">Private Client Access</p>
        <h2 class="mt-3 font-serif text-3xl sm:text-5xl font-light">Join The LUXE Journal</h2>
        <p class="mt-4 text-sm text-luxe-muted leading-relaxed max-w-lg mx-auto">
            Subscribe for private seasonal previews, atelier notes, and complimentary 10% welcome privilege <strong class="text-luxe-ink font-medium">LUXE10</strong> on your first order.
        </p>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="mt-8 flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
            @csrf
            <input type="email"
                   name="email"
                   required
                   placeholder="Enter your email address"
                   class="input-luxe flex-1">
            <button type="submit" class="btn-luxe shrink-0">
                Subscribe
            </button>
        </form>
    </section>
</x-app-layout>
