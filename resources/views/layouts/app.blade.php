<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $metaTitle = $title ?? config('luxe.brand.name') . ' — ' . config('luxe.brand.tagline');
        $metaDescription = $description ?? 'LUXE is an editorial luxury fashion house offering minimalist tailoring, double-faced wool outerwear, pure cashmere knitwear, and Italian calfskin accessories.';
        $canonicalUrl = $canonical ?? url()->current();
        $ogImageUrl = $ogImage ?? asset('images/editorial/hero-campaign.webp');
        $ogTypeValue = $ogType ?? 'website';
    @endphp

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta name="robots" content="{{ $robots ?? 'index, follow' }}">

    <!-- Open Graph / Social Editorial Metadata -->
    <meta property="og:site_name" content="LUXE">
    <meta property="og:type" content="{{ $ogTypeValue }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">

    @stack('meta')

    <!-- Editorial Typography: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        window.__LUXE_CART__ = @json($sharedCartPayload ?? null);
    </script>

    @stack('jsonld')
</head>
<body class="min-h-screen flex flex-col bg-luxe-bg text-luxe-ink selection:bg-luxe-ink selection:text-luxe-bg"
      x-data="{ searchOpen: false, mobileMenuOpen: false }">

    <!-- Top Utility / Announcement Bar -->
    <div class="bg-luxe-ink text-luxe-bg text-[10px] sm:text-[11px] tracking-[0.2em] uppercase py-2.5 px-4 text-center">
        <span>Complimentary Express Delivery Above {{ ($activeCurrencyCode ?? 'INR') === 'USD' ? '$250' : '₹15,000' }} · Private Privilege Code: <strong class="font-semibold text-stone-200">LUXE10</strong></span>
    </div>

    <x-header />

    <x-search-overlay />

    <!-- Flash Notifications -->
    @if (session('success') || session('error') || $errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-10 pt-5">
            @if (session('success'))
                <div class="border border-luxe-success/30 bg-emerald-950/5 px-5 py-3.5 text-xs tracking-wide text-luxe-success flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="border border-luxe-danger/30 bg-rose-950/5 px-5 py-3.5 text-xs tracking-wide text-luxe-danger flex items-center justify-between">
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Editorial Content -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />

    <x-cart-drawer />

    <!-- Floating Toast Notifications (Bottom-left so right-side Bag Drawer CTAs remain unobstructed) -->
    <div class="fixed bottom-6 left-6 z-50 flex flex-col gap-2.5 pointer-events-none" x-cloak>
        <template x-for="toast in $store.toast.items" :key="toast.id">
            <div class="pointer-events-auto min-w-[280px] max-w-sm px-5 py-3.5 text-xs tracking-[0.08em] shadow-xl border transition-all duration-300"
                 :class="toast.type === 'error' ? 'bg-rose-950 text-rose-50 border-rose-800' : 'bg-luxe-ink text-luxe-bg border-stone-800'">
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    @stack('scripts')
</body>
</html>
