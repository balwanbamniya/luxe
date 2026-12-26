@props(['product', 'currencyService', 'wishlistedIds' => []])

@php
    $pricing = $currencyService->resolveProductDisplayPricing($product);
    $isSaved = in_array($product->id, $wishlistedIds, true);
    $colors = $product->relationLoaded('variants')
        ? $product->variants->unique('color_name')->take(4)
        : collect();
@endphp

<article class="group relative flex flex-col">
    <!-- 3:4 Editorial Portrait Image Container -->
    <div class="relative aspect-[3/4] w-full overflow-hidden bg-luxe-surface">
        <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full">
            <img src="{{ $product->primary_image_url }}"
                 alt="{{ $product->name }}"
                 width="840"
                 height="1120"
                 loading="lazy"
                 decoding="async"
                 class="h-full w-full object-cover object-center transition-all duration-700 ease-out group-hover:scale-[1.03] {{ $product->hover_image_url ? 'group-hover:opacity-0' : '' }}">

            @if ($product->hover_image_url)
                <img src="{{ $product->hover_image_url }}"
                     alt="{{ $product->name }} alternate view"
                     width="840"
                     height="1120"
                     loading="lazy"
                     decoding="async"
                     class="absolute inset-0 h-full w-full object-cover object-center opacity-0 transition-all duration-700 ease-out group-hover:opacity-100 group-hover:scale-[1.03]">
            @endif
        </a>

        <!-- Editorial Micro Badges -->
        <div class="absolute top-3 left-3 flex flex-col gap-1.5 pointer-events-none">
            @if ($pricing['is_on_sale'])
                <span class="bg-luxe-ink text-luxe-bg px-2.5 py-1 text-[9px] font-medium uppercase tracking-[0.2em]">
                    Archive Reduction
                </span>
            @elseif ($product->is_new_arrival)
                <span class="bg-white/90 backdrop-blur-xs text-luxe-ink px-2.5 py-1 text-[9px] font-medium uppercase tracking-[0.2em]">
                    New Season
                </span>
            @endif
        </div>

        <!-- Wishlist Bookmark Button -->
        <div x-data="wishlistToggle({{ $product->id }}, {{ $isSaved ? 'true' : 'false' }})"
             class="absolute top-3 right-3">
            <button type="button"
                    @click.prevent="toggle()"
                    class="w-8 h-8 flex items-center justify-center bg-white/85 backdrop-blur-xs text-luxe-ink hover:bg-white transition-colors cursor-pointer"
                    :aria-label="saved ? 'Remove from wishlist' : 'Save to wishlist'">
                <svg class="w-4 h-4 transition-transform duration-200"
                     :class="saved ? 'fill-luxe-ink scale-110' : 'fill-none'"
                     stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M12 20.5s-7.5-4.6-7.5-10.3A4.2 4.2 0 0112 7.3a4.2 4.2 0 017.5 2.9c0 5.7-7.5 10.3-7.5 10.3z"/>
                </svg>
            </button>
        </div>

        <!-- Subtle Hover Discover Strip -->
        <div class="absolute inset-x-0 bottom-0 translate-y-full opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100 bg-white/95 backdrop-blur-xs border-t border-luxe-border px-4 py-2.5 flex items-center justify-between">
            <span class="text-[10px] uppercase tracking-[0.18em] text-luxe-muted">
                {{ $product->totalStock() > 0 ? 'Available' : 'Sold Out' }}
            </span>
            <a href="{{ route('product.show', $product->slug) }}"
               class="text-[10px] font-medium uppercase tracking-[0.2em] text-luxe-ink hover:underline">
                Select Size →
            </a>
        </div>
    </div>

    <!-- Product Typography Meta -->
    <div class="pt-4 flex-1 flex flex-col justify-between">
        <div>
            @if ($product->relationLoaded('category') && $product->category)
                <p class="text-[10px] uppercase tracking-[0.2em] text-luxe-muted mb-1">
                    {{ $product->category->name }}
                </p>
            @endif
            <h3 class="text-sm font-normal text-luxe-ink leading-snug group-hover:underline underline-offset-4">
                <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
            </h3>
        </div>

        <div class="mt-2 flex items-center justify-between gap-2">
            <div class="flex items-baseline gap-2 text-xs tabular-nums">
                <span class="font-medium text-luxe-ink">{{ $pricing['effective_formatted'] }}</span>
                @if ($pricing['is_on_sale'])
                    <span class="text-luxe-muted line-through">{{ $pricing['base_formatted'] }}</span>
                @endif
            </div>

            @if ($colors->isNotEmpty())
                <div class="flex items-center gap-1.5" aria-label="Available colours">
                    @foreach ($colors as $cVariant)
                        <span class="w-2.5 h-2.5 rounded-full border border-stone-400/70"
                              style="background-color: {{ $cVariant->color_hex }}"
                              title="{{ $cVariant->color_name }}"></span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</article>
