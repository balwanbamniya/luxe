@php
    $displayPricing = $currencyService->resolveProductDisplayPricing($product);
    $avgRating = $product->approvedReviews->avg('rating');
    $reviewCount = $product->approvedReviews->count();

    $galleryJson = $product->images->map(fn ($img) => [
        'id' => $img->id,
        'url' => $img->url,
        'alt' => $img->alt_text ?: $product->name,
        'color_name' => $img->color_name,
    ])->values();

    $variantsJson = $product->activeVariants->map(function ($variant) use ($product, $currencyService) {
        $vPrice = $currencyService->resolveVariantPricing($product, $variant);
        return [
            'id' => $variant->id,
            'sku' => $variant->sku,
            'size' => $variant->size,
            'color_name' => $variant->color_name,
            'color_hex' => $variant->color_hex,
            'stock' => $variant->availableStock(),
            'low_stock' => $variant->inventory?->isLowStock() ?? false,
            'effective_price' => $vPrice['effective'],
            'effective_formatted' => $vPrice['effective_formatted'],
            'base_formatted' => $vPrice['base_formatted'],
            'is_on_sale' => $vPrice['is_on_sale'],
        ];
    })->values();

    $firstInStockVariant = $variantsJson->firstWhere('stock', '>', 0) ?? $variantsJson->first();
@endphp

<x-app-layout
    :title="$product->meta_title ?: ($product->name . ' | LUXE')"
    :description="$product->meta_description ?: ($product->short_description ?: \Illuminate\Support\Str::limit(strip_tags($product->description), 155))"
    :canonical="route('product.show', $product->slug)"
    :ogImage="$product->primary_image_url"
    :ogType="'product'">

    @push('meta')
        <meta property="product:price:amount" content="{{ number_format($displayPricing['effective'], 2, '.', '') }}">
        <meta property="product:price:currency" content="{{ $currencyService->activeCode() }}">
    @endpush

    @push('jsonld')
    <script type="application/ld+json">
    {!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'sku' => $product->sku_prefix,
        'description' => $product->short_description ?: strip_tags($product->description),
        'image' => $galleryJson->pluck('url')->all(),
        'brand' => [
            '@type' => 'Brand',
            'name' => 'LUXE',
        ],
        'category' => $product->category?->name,
        'offers' => [
            '@type' => 'Offer',
            'url' => route('product.show', $product->slug),
            'priceCurrency' => $currencyService->activeCode(),
            'price' => number_format($displayPricing['effective'], 2, '.', ''),
            'availability' => $product->totalStock() > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
        ],
        'aggregateRating' => $reviewCount > 0 ? [
            '@type' => 'AggregateRating',
            'ratingValue' => round((float) $avgRating, 1),
            'reviewCount' => $reviewCount,
        ] : null,
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @endpush

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-8"
         x-data="productDetail({
             images: @js($galleryJson),
             variants: @js($variantsJson),
             initialColor: @js($firstInStockVariant['color_name'] ?? ''),
             initialSize: @js($firstInStockVariant['size'] ?? '')
         })">

        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="text-[11px] uppercase tracking-[0.18em] text-luxe-muted flex flex-wrap items-center gap-2 mb-8">
            <a href="{{ route('home') }}" class="hover:text-luxe-ink">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-luxe-ink">Shop</a>
            @if ($product->category)
                <span>/</span>
                <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-luxe-ink">{{ $product->category->name }}</a>
            @endif
            <span>/</span>
            <span class="text-luxe-ink">{{ $product->name }}</span>
        </nav>

        <!-- Two-Column Editorial Product Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">

            <!-- LEFT: Multi-Image Gallery & Thumbnail Rail -->
            <div class="lg:col-span-7 flex flex-col-reverse sm:flex-row gap-4">
                <!-- Thumbnails -->
                <div class="flex sm:flex-col gap-3 overflow-x-auto sm:w-20 shrink-0">
                    <template x-for="(img, idx) in images" :key="img.id">
                        <button type="button"
                                @click="activeImageIndex = idx"
                                class="w-16 sm:w-20 aspect-[3/4] overflow-hidden border transition-all shrink-0 cursor-pointer"
                                :class="activeImageIndex === idx ? 'border-luxe-ink opacity-100' : 'border-transparent opacity-60 hover:opacity-90'">
                            <img :src="img.url" :alt="img.alt" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>

                <!-- Primary Editorial Frame -->
                <div class="relative flex-1 aspect-[3/4] bg-luxe-surface overflow-hidden group">
                    <template x-if="images.length > 0">
                        <img :src="images[activeImageIndex]?.url"
                             :alt="images[activeImageIndex]?.alt"
                             @click="lightboxOpen = true"
                             width="840"
                             height="1120"
                             class="w-full h-full object-cover cursor-zoom-in transition-transform duration-500">
                    </template>
                    <button type="button"
                            @click="lightboxOpen = true"
                            class="absolute bottom-4 right-4 bg-white/90 backdrop-blur-xs px-3 py-1.5 text-[10px] uppercase tracking-[0.18em] text-luxe-ink opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                        Zoom +
                    </button>
                </div>
            </div>

            <!-- RIGHT: Garment Details, Variant Matrix & Actions -->
            <div class="lg:col-span-5 lg:sticky lg:top-28 self-start space-y-6">
                <div>
                    <div class="flex items-center justify-between text-[11px] uppercase tracking-[0.2em] text-luxe-muted">
                        <span>{{ $product->category?->name }}</span>
                        <span class="font-mono text-[10px]" x-text="activeVariant ? activeVariant.sku : '{{ $product->sku_prefix }}'"></span>
                    </div>

                    <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-light leading-tight text-luxe-ink">
                        {{ $product->name }}
                    </h1>

                    @if ($reviewCount > 0)
                        <a href="#reviews-section" class="mt-2 inline-flex items-center gap-2 text-xs text-luxe-muted hover:text-luxe-ink">
                            <span class="tracking-widest text-luxe-ink">★★★★★</span>
                            <span>{{ number_format((float) $avgRating, 1) }} ({{ $reviewCount }} {{ $reviewCount === 1 ? 'review' : 'reviews' }})</span>
                        </a>
                    @endif

                    <!-- Dynamic Currency Price -->
                    <div class="mt-4 flex items-baseline gap-3 tabular-nums">
                        <span class="text-xl font-medium text-luxe-ink"
                              x-text="activeVariant ? activeVariant.effective_formatted : '{{ $displayPricing['effective_formatted'] }}'">
                            {{ $displayPricing['effective_formatted'] }}
                        </span>
                        <template x-if="activeVariant && activeVariant.is_on_sale">
                            <span class="text-sm text-luxe-muted line-through" x-text="activeVariant.base_formatted"></span>
                        </template>
                    </div>
                    <p class="mt-1 text-[11px] text-luxe-muted">Inclusive of all duties and taxes</p>
                </div>

                @if ($product->short_description)
                    <p class="text-sm text-luxe-muted leading-relaxed border-t border-luxe-border pt-5">
                        {{ $product->short_description }}
                    </p>
                @endif

                <!-- Colour Selection -->
                <div class="space-y-2.5 pt-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="uppercase tracking-[0.18em] text-[11px] text-luxe-muted">Colour</span>
                        <span class="font-medium text-luxe-ink" x-text="selectedColor"></span>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <template x-for="color in availableColors" :key="color.name">
                            <button type="button"
                                    @click="selectColor(color.name)"
                                    class="w-8 h-8 rounded-full p-0.5 border transition-all cursor-pointer"
                                    :class="selectedColor === color.name ? 'border-luxe-ink scale-110' : 'border-transparent hover:border-stone-400'"
                                    :title="color.name"
                                    :aria-label="'Select colour ' + color.name">
                                <span class="block w-full h-full rounded-full border border-stone-300/80"
                                      :style="`background-color: ${color.hex}`"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Size Selection -->
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="uppercase tracking-[0.18em] text-[11px] text-luxe-muted">Size</span>
                        <!-- Stock Availability Indicator -->
                        <template x-if="activeVariant">
                            <span class="text-[11px] tracking-wide"
                                  :class="activeVariant.stock > 5 ? 'text-luxe-success' : (activeVariant.stock > 0 ? 'text-amber-800 font-medium' : 'text-luxe-danger')">
                                <span x-show="activeVariant.stock > 5">● In Stock · Ready for Dispatch</span>
                                <span x-show="activeVariant.stock > 0 && activeVariant.stock <= 5" x-text="`● Low Stock · Only ${activeVariant.stock} Left`"></span>
                                <span x-show="activeVariant.stock < 1">● Currently Sold Out</span>
                            </span>
                        </template>
                    </div>

                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-2">
                        <template x-for="variant in sizesForColor" :key="variant.id">
                            <button type="button"
                                    @click="selectSize(variant.size)"
                                    class="py-2.5 px-2 text-xs border text-center transition-colors cursor-pointer relative"
                                    :class="{
                                        'bg-luxe-ink text-luxe-bg border-luxe-ink': selectedSize === variant.size,
                                        'bg-white text-luxe-ink border-luxe-border hover:border-luxe-ink': selectedSize !== variant.size && variant.stock > 0,
                                        'bg-stone-100 text-stone-400 border-luxe-border line-through': selectedSize !== variant.size && variant.stock < 1
                                    }">
                                <span x-text="variant.size"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Quantity + Add to Bag + Wishlist -->
                <div class="space-y-3 pt-2">
                    <div class="flex gap-3">
                        <!-- Quantity Selector -->
                        <div class="inline-flex items-center border border-luxe-border bg-white">
                            <button type="button"
                                    @click="quantity = Math.max(1, quantity - 1)"
                                    class="w-11 h-12 text-sm hover:bg-luxe-surface cursor-pointer"
                                    aria-label="Decrease quantity">−</button>
                            <span class="w-10 text-center text-xs font-medium tabular-nums" x-text="quantity"></span>
                            <button type="button"
                                    @click="quantity = Math.min(maxQty, quantity + 1)"
                                    class="w-11 h-12 text-sm hover:bg-luxe-surface cursor-pointer"
                                    aria-label="Increase quantity">+</button>
                        </div>

                        <!-- Add to Bag Primary CTA -->
                        <button type="button"
                                @click="addToBag()"
                                :disabled="!activeVariant || activeVariant.stock < 1 || $store.bag.loading"
                                class="btn-luxe flex-1 h-12">
                            <span x-show="activeVariant && activeVariant.stock > 0">Add to Shopping Bag</span>
                            <span x-show="!activeVariant || activeVariant.stock < 1">Out of Stock</span>
                        </button>
                    </div>

                    <!-- Save to Wishlist -->
                    <div x-data="wishlistToggle({{ $product->id }}, {{ $isWishlisted ? 'true' : 'false' }})">
                        <button type="button"
                                @click="toggle()"
                                class="btn-luxe-outline w-full py-3">
                            <svg class="w-4 h-4" :class="saved ? 'fill-current' : 'fill-none'" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path d="M12 20.5s-7.5-4.6-7.5-10.3A4.2 4.2 0 0112 7.3a4.2 4.2 0 017.5 2.9c0 5.7-7.5 10.3-7.5 10.3z"/>
                            </svg>
                            <span x-text="saved ? 'Saved in Wishlist' : 'Save to Wishlist'"></span>
                        </button>
                    </div>
                </div>

                <!-- Editorial Accordions: Details, Composition & Care, Shipping -->
                <div class="pt-4 divide-y divide-luxe-border border-t border-b border-luxe-border" x-data="{ openTab: 'details' }">
                    <div class="py-4">
                        <button type="button"
                                @click="openTab = openTab === 'details' ? '' : 'details'"
                                class="w-full flex items-center justify-between text-left text-[11px] font-medium uppercase tracking-[0.18em] cursor-pointer">
                            <span>Silhouette & Craftsmanship</span>
                            <span x-text="openTab === 'details' ? '−' : '+'"></span>
                        </button>
                        <div x-show="openTab === 'details'" class="mt-3 text-xs text-luxe-muted leading-relaxed">
                            {{ $product->description }}
                        </div>
                    </div>

                    @if ($product->fabric_and_care)
                        <div class="py-4">
                            <button type="button"
                                    @click="openTab = openTab === 'care' ? '' : 'care'"
                                    class="w-full flex items-center justify-between text-left text-[11px] font-medium uppercase tracking-[0.18em] cursor-pointer">
                                <span>Composition & Care</span>
                                <span x-text="openTab === 'care' ? '−' : '+'"></span>
                            </button>
                            <div x-show="openTab === 'care'" x-cloak class="mt-3 text-xs text-luxe-muted leading-relaxed">
                                {{ $product->fabric_and_care }}
                            </div>
                        </div>
                    @endif

                    <div class="py-4">
                        <button type="button"
                                @click="openTab = openTab === 'shipping' ? '' : 'shipping'"
                                class="w-full flex items-center justify-between text-left text-[11px] font-medium uppercase tracking-[0.18em] cursor-pointer">
                            <span>Delivery & Complimentary Returns</span>
                            <span x-text="openTab === 'shipping' ? '−' : '+'"></span>
                        </button>
                        <div x-show="openTab === 'shipping'" x-cloak class="mt-3 text-xs text-luxe-muted leading-relaxed space-y-1.5">
                            <p>Dispatched within 24 hours in signature plastic-free LUXE garment packaging.</p>
                            <p>Complimentary express shipping on orders above {{ $currencyService->activeCode() === 'USD' ? '$250' : '₹15,000' }}. 30-day complimentary returns.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightboxOpen"
             x-cloak
             @keydown.escape.window="lightboxOpen = false"
             class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4">
            <button type="button"
                    @click="lightboxOpen = false"
                    class="absolute top-6 right-6 text-white text-xs uppercase tracking-[0.2em] border border-white/40 px-4 py-2 cursor-pointer">
                Close ✕
            </button>
            <img :src="images[activeImageIndex]?.url"
                 :alt="images[activeImageIndex]?.alt"
                 class="max-h-[90vh] max-w-full object-contain">
        </div>

        <!-- CLIENT REVIEWS SECTION -->
        <section id="reviews-section" class="mt-24 pt-16 border-t border-luxe-border">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-4 space-y-4">
                    <p class="eyebrow-luxe">Client Impressions</p>
                    <h2 class="font-serif text-3xl font-light">Verified Reviews</h2>
                    @if ($reviewCount > 0)
                        <div class="flex items-baseline gap-3">
                            <span class="font-serif text-4xl">{{ number_format((float) $avgRating, 1) }}</span>
                            <span class="text-xs text-luxe-muted">/ 5.0 · Based on {{ $reviewCount }} {{ $reviewCount === 1 ? 'review' : 'reviews' }}</span>
                        </div>
                    @else
                        <p class="text-xs text-luxe-muted">Be the first client to share an impression of this piece.</p>
                    @endif

                    @auth
                        <form action="{{ route('product.reviews.store', $product->slug) }}" method="POST" class="pt-4 space-y-4 border-t border-luxe-border">
                            @csrf
                            <p class="text-[11px] font-medium uppercase tracking-[0.18em]">Write a Review</p>
                            <div>
                                <label class="label-luxe">Rating</label>
                                <select name="rating" class="input-luxe py-2 text-xs">
                                    <option value="5">5 — Exceptional</option>
                                    <option value="4">4 — Refined</option>
                                    <option value="3">3 — Satisfactory</option>
                                    <option value="2">2 — Below Expectation</option>
                                    <option value="1">1 — Poor</option>
                                </select>
                            </div>
                            <div>
                                <label class="label-luxe">Headline</label>
                                <input type="text" name="title" required maxlength="140" placeholder="Tailoring & fabric impression" class="input-luxe py-2 text-xs">
                            </div>
                            <div>
                                <label class="label-luxe">Review</label>
                                <textarea name="comment" rows="3" required maxlength="1000" placeholder="Share notes on fit, drape, and finish..." class="input-luxe text-xs"></textarea>
                            </div>
                            <button type="submit" class="btn-luxe-outline w-full py-2.5">Submit Review</button>
                        </form>
                    @endauth
                </div>

                <div class="lg:col-span-8 divide-y divide-luxe-border">
                    @forelse ($product->approvedReviews as $review)
                        <article class="py-6 first:pt-0 space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="text-xs tracking-widest">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                                    @if ($review->title)
                                        <h3 class="text-sm font-medium">{{ $review->title }}</h3>
                                    @endif
                                </div>
                                <time class="text-[11px] text-luxe-muted">{{ $review->created_at?->format('d M Y') }}</time>
                            </div>
                            <p class="text-xs text-luxe-muted leading-relaxed">{{ $review->comment }}</p>
                            <p class="text-[11px] text-luxe-ink">
                                {{ $review->user?->name ?? 'LUXE Client' }}
                                @if ($review->is_verified_purchase)
                                    <span class="ml-2 text-[10px] uppercase tracking-[0.16em] text-luxe-success">· Verified Purchase</span>
                                @endif
                            </p>
                        </article>
                    @empty
                        <p class="text-xs text-luxe-muted py-6">No published reviews for this piece yet.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- RELATED PIECES -->
        @if ($relatedProducts->isNotEmpty())
            <section class="mt-24 pt-16 border-t border-luxe-border">
                <div class="flex items-end justify-between mb-10">
                    <div>
                        <p class="eyebrow-luxe">Complete The Silhouette</p>
                        <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-light">Related Pieces</h2>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-12">
                    @foreach ($relatedProducts as $related)
                        <x-product-card :product="$related" :currencyService="$currencyService" :wishlistedIds="$wishlistedIds" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
