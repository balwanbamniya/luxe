@php
    $pageHeading = isset($activeCategory)
        ? $activeCategory->name
        : match (request('filter')) {
            'new' => 'New Arrivals',
            'bestsellers' => 'Best Sellers',
            'sale' => 'Archive Reductions',
            default => (request('q') ? 'Search: “' . e(request('q')) . '”' : 'All Collections'),
        };

    $pageSubtitle = isset($activeCategory)
        ? $activeCategory->description
        : 'Architectural tailoring, double-faced outerwear, pure Mongolian cashmere, and full-grain Italian calfskin.';

    $seoTitle = isset($activeCategory)
        ? ($activeCategory->meta_title ?: $activeCategory->name . ' | LUXE')
        : $pageHeading . ' | LUXE Luxury Ready-to-Wear';

    $currencySymbol = $currencyService->activeSymbol();
@endphp

<x-app-layout
    :title="$seoTitle"
    :description="isset($activeCategory) ? ($activeCategory->meta_description ?: $pageSubtitle) : $pageSubtitle"
    :canonical="isset($activeCategory) ? route('shop.category', $activeCategory->slug) : route('shop.index')">

    @push('jsonld')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_values(array_filter([
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => route('home'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Shop',
                'item' => route('shop.index'),
            ],
            isset($activeCategory) ? [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $activeCategory->name,
                'item' => route('shop.category', $activeCategory->slug),
            ] : null,
        ])),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @endpush

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-10" x-data="{ mobileFiltersOpen: false }">
        <!-- Breadcrumbs -->
        <nav aria-label="Breadcrumb" class="text-[11px] uppercase tracking-[0.18em] text-luxe-muted flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-luxe-ink">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-luxe-ink">Shop</a>
            @if (isset($activeCategory))
                <span>/</span>
                <span class="text-luxe-ink">{{ $activeCategory->name }}</span>
            @endif
        </nav>

        <!-- Editorial Header -->
        <div class="py-10 border-b border-luxe-border flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-2xl">
                <h1 class="font-serif text-4xl sm:text-5xl font-light">{{ $pageHeading }}</h1>
                @if ($pageSubtitle)
                    <p class="mt-3 text-sm text-luxe-muted leading-relaxed">{{ $pageSubtitle }}</p>
                @endif
            </div>
            <p class="text-xs uppercase tracking-[0.18em] text-luxe-muted tabular-nums">
                {{ $products->total() }} {{ $products->total() === 1 ? 'Piece' : 'Pieces' }}
            </p>
        </div>

        <!-- Toolbar: Mobile Filter Toggle + Active Chips + Sort -->
        <div class="py-5 border-b border-luxe-border flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button"
                        @click="mobileFiltersOpen = !mobileFiltersOpen"
                        class="lg:hidden inline-flex items-center gap-2 border border-luxe-ink px-4 py-2 text-[11px] uppercase tracking-[0.18em] cursor-pointer">
                    Filters
                </button>

                @if (request()->anyFilled(['q', 'min_price', 'max_price', 'size', 'filter', 'in_stock']))
                    <a href="{{ isset($activeCategory) ? route('shop.category', $activeCategory->slug) : route('shop.index') }}"
                       class="text-[11px] uppercase tracking-[0.16em] text-luxe-muted hover:text-luxe-ink underline underline-offset-4">
                        Clear All Filters ✕
                    </a>
                @endif
            </div>

            <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-3">
                @foreach (request()->except(['sort', 'page']) as $key => $val)
                    @if (!is_array($val))
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endif
                @endforeach
                <label for="sort-select" class="text-[11px] uppercase tracking-[0.18em] text-luxe-muted">Sort By</label>
                <select id="sort-select"
                        name="sort"
                        onchange="this.form.submit()"
                        class="border border-luxe-border bg-white px-3.5 py-2 text-xs uppercase tracking-[0.14em] focus:border-luxe-ink focus:outline-none">
                    <option value="featured" @selected(request('sort', 'featured') === 'featured')>Featured</option>
                    <option value="newest" @selected(request('sort') === 'newest')>Newest Arrivals</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                </select>
            </form>
        </div>

        <!-- Main Layout: Sidebar Filters + Product Grid -->
        <div class="pt-10 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Left Sidebar Filters -->
            <aside :class="mobileFiltersOpen ? 'block' : 'hidden lg:block'"
                   class="lg:col-span-3 space-y-8 border-b lg:border-b-0 pb-8 lg:pb-0 border-luxe-border">

                <!-- Collections -->
                <div>
                    <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] mb-4">Collections</h2>
                    <ul class="space-y-2.5 text-xs">
                        <li>
                            <a href="{{ route('shop.index', request()->only(['sort'])) }}"
                               class="flex items-center justify-between py-0.5 {{ !isset($activeCategory) && !request('filter') ? 'font-semibold text-luxe-ink underline underline-offset-4' : 'text-luxe-muted hover:text-luxe-ink' }}">
                                <span>All Collections</span>
                            </a>
                        </li>
                        @foreach ($categories as $cat)
                            <li>
                                <a href="{{ route('shop.category', $cat->slug) }}"
                                   class="flex items-center justify-between py-0.5 {{ (isset($activeCategory) && $activeCategory->id === $cat->id) ? 'font-semibold text-luxe-ink underline underline-offset-4' : 'text-luxe-muted hover:text-luxe-ink' }}">
                                    <span>{{ $cat->name }}</span>
                                    <span class="tabular-nums text-[11px]">{{ $cat->products_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Curated Edits -->
                <div class="pt-6 border-t border-luxe-border">
                    <h2 class="text-[11px] font-semibold uppercase tracking-[0.2em] mb-4">Curated Edits</h2>
                    <ul class="space-y-2 text-xs">
                        @foreach (['new' => 'New Season', 'bestsellers' => 'Best Sellers', 'sale' => 'Archive Reductions'] as $fKey => $fLabel)
                            <li>
                                <a href="{{ route('shop.index', array_merge(request()->except('page'), ['filter' => request('filter') === $fKey ? null : $fKey])) }}"
                                   class="{{ request('filter') === $fKey ? 'font-semibold text-luxe-ink underline underline-offset-4' : 'text-luxe-muted hover:text-luxe-ink' }}">
                                    {{ $fLabel }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Price & Size Filter Form -->
                <form method="GET" action="{{ url()->current() }}" class="space-y-6 pt-6 border-t border-luxe-border">
                    @if (request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    @if (request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif
                    @if (request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    <!-- Search within collection -->
                    <div>
                        <label for="shop-q" class="text-[11px] font-semibold uppercase tracking-[0.2em] block mb-3">Keyword</label>
                        <input id="shop-q"
                               type="text"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Wool, silk, blazer..."
                               class="input-luxe py-2 text-xs">
                    </div>

                    <!-- Price Filter in Active Currency -->
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] mb-3">
                            Price ({{ $currencyService->activeCode() }} {{ $currencySymbol }})
                        </p>
                        <div class="grid grid-cols-2 gap-2.5">
                            <input type="number"
                                   name="min_price"
                                   min="0"
                                   step="any"
                                   value="{{ request('min_price') }}"
                                   placeholder="Min {{ $currencySymbol }}"
                                   class="input-luxe py-2 text-xs tabular-nums">
                            <input type="number"
                                   name="max_price"
                                   min="0"
                                   step="any"
                                   value="{{ request('max_price') }}"
                                   placeholder="Max {{ $currencySymbol }}"
                                   class="input-luxe py-2 text-xs tabular-nums">
                        </div>
                    </div>

                    <!-- Size Filter -->
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] mb-3">Size</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach (['XS', 'S', 'M', 'L', 'XL', 'One Size'] as $sizeOption)
                                <label class="cursor-pointer">
                                    <input type="radio"
                                           name="size"
                                           value="{{ $sizeOption }}"
                                           class="peer sr-only"
                                           @checked(request('size') === $sizeOption)>
                                    <span class="inline-block px-3 py-1.5 text-[11px] border border-luxe-border bg-white peer-checked:bg-luxe-ink peer-checked:text-luxe-bg peer-checked:border-luxe-ink transition-colors">
                                        {{ $sizeOption }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Availability -->
                    <label class="flex items-center gap-2.5 text-xs cursor-pointer">
                        <input type="checkbox"
                               name="in_stock"
                               value="1"
                               @checked(request()->boolean('in_stock'))
                               class="accent-luxe-ink w-4 h-4">
                        <span>In-stock pieces only</span>
                    </label>

                    <button type="submit" class="btn-luxe w-full py-3">
                        Apply Filters
                    </button>
                </form>
            </aside>

            <!-- Product Grid -->
            <div class="lg:col-span-9">
                @if ($products->isEmpty())
                    <div class="border border-luxe-border bg-white py-20 px-6 text-center space-y-5">
                        <p class="font-serif text-3xl font-light italic text-luxe-muted">No pieces match your current selection.</p>
                        <p class="text-xs text-luxe-muted">Try adjusting your price range, size filter, or search terms.</p>
                        <a href="{{ route('shop.index') }}" class="btn-luxe-outline">
                            Reset Catalogue View
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-12">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" :currencyService="$currencyService" :wishlistedIds="$wishlistedIds" />
                        @endforeach
                    </div>

                    @if ($products->hasPages())
                        <div class="mt-16 pt-8 border-t border-luxe-border">
                            {{ $products->withQueryString()->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
