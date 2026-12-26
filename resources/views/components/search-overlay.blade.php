<div x-show="searchOpen"
     x-cloak
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 -translate-y-2"
     x-transition:enter-end="opacity-100 translate-y-0"
     @keydown.escape.window="searchOpen = false"
     class="border-b border-luxe-border bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
        <form action="{{ route('shop.index') }}" method="GET" class="relative flex items-center border-b border-luxe-ink pb-3">
            <svg class="w-5 h-5 text-luxe-muted mr-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7"/>
                <path stroke-linecap="square" d="M20 20l-3.5-3.5"/>
            </svg>
            <input type="search"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Search tailoring, cashmere, mulberry silk, calfskin..."
                   class="w-full bg-transparent text-base sm:text-lg font-serif italic placeholder:text-luxe-muted/70 focus:outline-none">
            <button type="submit" class="text-[11px] uppercase tracking-[0.2em] font-medium px-4 py-1.5 hover:text-luxe-muted cursor-pointer">
                Search
            </button>
            <button type="button" @click="searchOpen = false" class="p-1.5 text-luxe-muted hover:text-luxe-ink cursor-pointer" aria-label="Close search">
                ✕
            </button>
        </form>
        <div class="mt-4 flex flex-wrap items-center gap-3 text-[11px] tracking-[0.14em] uppercase text-luxe-muted">
            <span>Curated Searches:</span>
            <a href="{{ route('shop.index', ['q' => 'cashmere']) }}" class="text-luxe-ink hover:underline underline-offset-4">Cashmere</a>
            <span>·</span>
            <a href="{{ route('shop.index', ['q' => 'blazer']) }}" class="text-luxe-ink hover:underline underline-offset-4">Wool Blazer</a>
            <span>·</span>
            <a href="{{ route('shop.index', ['q' => 'silk']) }}" class="text-luxe-ink hover:underline underline-offset-4">Mulberry Silk</a>
            <span>·</span>
            <a href="{{ route('shop.index', ['q' => 'calfskin']) }}" class="text-luxe-ink hover:underline underline-offset-4">Calfskin Tote</a>
        </div>
    </div>
</div>
