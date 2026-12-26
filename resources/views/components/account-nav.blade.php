<aside class="lg:col-span-3 space-y-6">
    <div class="border border-luxe-border bg-white p-6 space-y-4">
        <div>
            <p class="text-[10px] uppercase tracking-[0.2em] text-luxe-muted">Client Account</p>
            <p class="mt-1 font-serif text-2xl font-normal">{{ auth()->user()->name }}</p>
            <p class="text-xs text-luxe-muted truncate">{{ auth()->user()->email }}</p>
        </div>

        <nav class="pt-4 border-t border-luxe-border flex flex-col space-y-2.5 text-xs uppercase tracking-[0.16em]">
            <a href="{{ route('account.dashboard') }}"
               class="py-1 {{ request()->routeIs('account.dashboard') ? 'font-semibold text-luxe-ink underline underline-offset-4' : 'text-luxe-muted hover:text-luxe-ink' }}">
                Overview
            </a>
            <a href="{{ route('account.orders') }}"
               class="py-1 {{ request()->routeIs('account.orders*') ? 'font-semibold text-luxe-ink underline underline-offset-4' : 'text-luxe-muted hover:text-luxe-ink' }}">
                Orders & Tracking
            </a>
            <a href="{{ route('account.wishlist') }}"
               class="py-1 {{ request()->routeIs('account.wishlist') ? 'font-semibold text-luxe-ink underline underline-offset-4' : 'text-luxe-muted hover:text-luxe-ink' }}">
                Saved Wishlist
            </a>
            <a href="{{ route('account.addresses') }}"
               class="py-1 {{ request()->routeIs('account.addresses*') ? 'font-semibold text-luxe-ink underline underline-offset-4' : 'text-luxe-muted hover:text-luxe-ink' }}">
                Saved Addresses
            </a>
            <a href="{{ route('account.profile') }}"
               class="py-1 {{ request()->routeIs('account.profile*') ? 'font-semibold text-luxe-ink underline underline-offset-4' : 'text-luxe-muted hover:text-luxe-ink' }}">
                Profile & Security
            </a>

            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="py-1 text-luxe-accent font-semibold hover:underline">
                    Atelier Admin Panel →
                </a>
            @endif

            <form action="{{ route('logout') }}" method="POST" class="pt-3 border-t border-luxe-border">
                @csrf
                <button type="submit" class="text-xs uppercase tracking-[0.16em] text-luxe-muted hover:text-luxe-danger cursor-pointer">
                    Sign Out
                </button>
            </form>
        </nav>
    </div>
</aside>
