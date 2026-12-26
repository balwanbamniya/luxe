<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | LUXE Console</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-luxe-bg text-luxe-ink flex flex-col lg:flex-row" x-data="{ sidebarOpen: false }">

    <!-- Obsidian Editorial Admin Sidebar -->
    <aside class="lg:w-64 bg-luxe-ink text-luxe-bg shrink-0 flex flex-col justify-between border-r border-stone-800">
        <div>
            <div class="h-20 px-6 flex items-center justify-between border-b border-stone-800">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="font-serif text-2xl tracking-[0.28em] uppercase text-white">
                        LUXE
                    </a>
                    <p class="text-[9px] uppercase tracking-[0.22em] text-stone-400">Atelier Console</p>
                </div>
                <button type="button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-stone-300 text-xs uppercase tracking-wider">
                    Menu
                </button>
            </div>

            @php
                $adminNav = [
                    ['label' => 'Analytics Overview', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
                    ['label' => 'Products', 'route' => 'admin.products.index', 'match' => 'admin.products.*'],
                    ['label' => 'Categories', 'route' => 'admin.categories.index', 'match' => 'admin.categories.*'],
                    ['label' => 'Inventory Ledger', 'route' => 'admin.inventory.index', 'match' => 'admin.inventory.*'],
                    ['label' => 'Orders & Dispatch', 'route' => 'admin.orders.index', 'match' => 'admin.orders.*'],
                    ['label' => 'Customers', 'route' => 'admin.customers.index', 'match' => 'admin.customers.*'],
                    ['label' => 'Coupons & Privileges', 'route' => 'admin.coupons.index', 'match' => 'admin.coupons.*'],
                    ['label' => 'Homepage Banners', 'route' => 'admin.banners.index', 'match' => 'admin.banners.*'],
                    ['label' => 'Currencies & Rates', 'route' => 'admin.currencies.index', 'match' => 'admin.currencies.*'],
                    ['label' => 'Sales Reports', 'route' => 'admin.reports.index', 'match' => 'admin.reports.*'],
                ];
            @endphp

            <nav :class="sidebarOpen ? 'block' : 'hidden lg:block'" class="p-4 space-y-1">
                @foreach ($adminNav as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="block px-4 py-2.5 text-[11px] uppercase tracking-[0.16em] transition-colors {{ $active ? 'bg-white text-luxe-ink font-semibold' : 'text-stone-400 hover:text-white hover:bg-stone-900' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="hidden lg:block p-6 border-t border-stone-800 space-y-3 text-xs">
            <p class="text-stone-400 truncate">{{ auth()->user()->name }}</p>
            <div class="flex items-center justify-between text-[10px] uppercase tracking-[0.18em]">
                <a href="{{ route('home') }}" class="text-stone-300 hover:text-white underline underline-offset-4">View Boutique ↗</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-stone-400 hover:text-rose-300 cursor-pointer">Sign Out</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Workspace Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-20 bg-white border-b border-luxe-border px-6 lg:px-10 flex items-center justify-between">
            <h1 class="font-serif text-2xl sm:text-3xl font-normal">{{ $heading ?? $title }}</h1>
            <div class="flex items-center gap-4 text-xs">
                <a href="{{ route('home') }}" class="lg:hidden underline text-[11px] uppercase tracking-wider">Storefront ↗</a>
                <span class="hidden sm:inline-block px-3 py-1 bg-luxe-surface text-[10px] uppercase tracking-[0.18em] text-luxe-muted">
                    {{ now()->format('d M Y') }}
                </span>
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-10 space-y-6">
            @if (session('success'))
                <div class="border border-luxe-success/30 bg-emerald-950/5 px-5 py-3.5 text-xs text-luxe-success">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="border border-luxe-danger/30 bg-rose-950/5 px-5 py-3.5 text-xs text-luxe-danger">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="border border-luxe-danger/40 bg-rose-950/5 px-5 py-3.5 text-xs text-luxe-danger space-y-1">
                    @foreach ($errors->all() as $err)
                        <p>• {{ $err }}</p>
                    @endforeach
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
