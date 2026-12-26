<x-app-layout :title="'Order History & Tracking | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <x-account-nav />

            <div class="lg:col-span-9 space-y-8">
                <div class="border-b border-luxe-border pb-6">
                    <p class="eyebrow-luxe">Archive & Dispatch</p>
                    <h1 class="mt-1 font-serif text-3xl sm:text-4xl font-light">Order History</h1>
                </div>

                @if ($orders->isEmpty())
                    <div class="border border-luxe-border bg-white p-12 text-center space-y-4">
                        <p class="font-serif text-2xl italic text-luxe-muted">You have no orders yet.</p>
                        <a href="{{ route('shop.index') }}" class="btn-luxe">Explore Collection</a>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($orders as $order)
                            <div class="border border-luxe-border bg-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1 text-xs">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('account.orders.show', $order->order_number) }}" class="font-mono text-sm font-medium hover:underline">
                                            {{ $order->order_number }}
                                        </a>
                                        <span class="px-2.5 py-0.5 text-[10px] uppercase tracking-wider border {{ $order->status->badgeClasses() }}">
                                            {{ $order->status->label() }}
                                        </span>
                                    </div>
                                    <p class="text-luxe-muted">
                                        Placed {{ $order->placed_at?->format('d M Y · H:i') }} · {{ $order->items_count }} item(s) · Payment: {{ $order->payment_status->label() }}
                                    </p>
                                    @if ($order->tracking_number)
                                        <p class="text-[11px] text-luxe-ink">
                                            Courier: {{ $order->carrier_name ?? 'Tracked Express' }} (<span class="font-mono">{{ $order->tracking_number }}</span>)
                                        </p>
                                    @endif
                                </div>

                                <div class="flex items-center gap-5">
                                    <span class="text-sm font-semibold tabular-nums">{{ $order->formatAmount($order->grand_total) }}</span>
                                    <a href="{{ route('account.orders.show', $order->order_number) }}" class="btn-luxe-outline px-5 py-2.5">
                                        View & Track
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div>{{ $orders->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
