<x-app-layout :title="'Client Account Overview | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <x-account-nav />

            <div class="lg:col-span-9 space-y-10">
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="border border-luxe-border bg-white p-6">
                        <p class="eyebrow-luxe">Total Orders</p>
                        <p class="mt-2 font-serif text-3xl tabular-nums">{{ $user->orders()->count() }}</p>
                        <a href="{{ route('account.orders') }}" class="mt-3 inline-block text-[11px] uppercase tracking-[0.16em] underline">View History</a>
                    </div>
                    <div class="border border-luxe-border bg-white p-6">
                        <p class="eyebrow-luxe">Saved Wishlist</p>
                        <p class="mt-2 font-serif text-3xl tabular-nums">{{ $wishlistCount }}</p>
                        <a href="{{ route('account.wishlist') }}" class="mt-3 inline-block text-[11px] uppercase tracking-[0.16em] underline">Explore Saved</a>
                    </div>
                    <div class="border border-luxe-border bg-white p-6">
                        <p class="eyebrow-luxe">Primary Destination</p>
                        <p class="mt-2 text-xs font-medium">{{ $defaultAddress ? $defaultAddress->city . ', ' . $defaultAddress->country_code : 'No saved address' }}</p>
                        <a href="{{ route('account.addresses') }}" class="mt-3 inline-block text-[11px] uppercase tracking-[0.16em] underline">Manage Addresses</a>
                    </div>
                </div>

                <!-- Recent Orders -->
                <section class="border border-luxe-border bg-white p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Recent Orders & Parcel Tracking</h2>
                        <a href="{{ route('account.orders') }}" class="btn-luxe-ghost">All Orders →</a>
                    </div>

                    @if ($recentOrders->isEmpty())
                        <p class="text-xs text-luxe-muted py-6">You have not placed an order yet.</p>
                    @else
                        <div class="divide-y divide-luxe-border">
                            @foreach ($recentOrders as $order)
                                <div class="py-4 flex flex-wrap items-center justify-between gap-4 text-xs">
                                    <div>
                                        <a href="{{ route('account.orders.show', $order->order_number) }}" class="font-mono font-medium text-luxe-ink hover:underline">
                                            {{ $order->order_number }}
                                        </a>
                                        <p class="text-luxe-muted mt-0.5">
                                            {{ $order->placed_at?->format('d M Y') }} · {{ $order->items->sum('quantity') }} piece(s)
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-4">
                                        <span class="px-2.5 py-1 text-[10px] uppercase tracking-wider border {{ $order->status->badgeClasses() }}">
                                            {{ $order->status->label() }}
                                        </span>
                                        <span class="font-medium tabular-nums">{{ $order->formatAmount($order->grand_total) }}</span>
                                        <a href="{{ route('account.orders.show', $order->order_number) }}" class="underline uppercase tracking-wider text-[11px]">
                                            Track →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
