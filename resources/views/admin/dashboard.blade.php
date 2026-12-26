<x-admin-layout title="Analytics Overview" heading="Executive Analytics">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="border border-luxe-border bg-white p-6">
            <p class="eyebrow-luxe">Normalized Revenue (INR)</p>
            <p class="mt-2 font-serif text-3xl tabular-nums">₹{{ number_format($metrics['combined_revenue_inr'], 2) }}</p>
            <p class="mt-2 text-[11px] text-luxe-muted tabular-nums">
                Native: ₹{{ number_format($metrics['inr_revenue'], 2) }} + ${{ number_format($metrics['usd_revenue'], 2) }}
            </p>
        </div>

        <div class="border border-luxe-border bg-white p-6">
            <p class="eyebrow-luxe">Total Orders</p>
            <p class="mt-2 font-serif text-3xl tabular-nums">{{ $metrics['total_orders'] }}</p>
            <p class="mt-2 text-[11px] text-luxe-muted tabular-nums">
                {{ $metrics['settled_orders_count'] }} settled · Avg ₹{{ number_format($metrics['avg_order_value_inr'], 0) }}
            </p>
        </div>

        <div class="border border-luxe-border bg-white p-6">
            <p class="eyebrow-luxe">Registered Clients</p>
            <p class="mt-2 font-serif text-3xl tabular-nums">{{ $metrics['total_customers'] }}</p>
            <a href="{{ route('admin.customers.index') }}" class="mt-2 inline-block text-[11px] uppercase tracking-wider underline">Client Directory →</a>
        </div>

        <div class="border border-luxe-border bg-white p-6">
            <p class="eyebrow-luxe">Active Catalogue</p>
            <p class="mt-2 font-serif text-3xl tabular-nums">{{ $metrics['active_products'] }} Pieces</p>
            <a href="{{ route('admin.products.create') }}" class="mt-2 inline-block text-[11px] uppercase tracking-wider underline">+ New Garment</a>
        </div>
    </div>

    <!-- 14-Day Revenue Trend + Low Stock Alerts -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <section class="xl:col-span-7 border border-luxe-border bg-white p-6 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="eyebrow-luxe">14-Day Performance</p>
                    <h2 class="mt-1 font-serif text-2xl">Daily Revenue Velocity</h2>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="text-[11px] uppercase tracking-[0.16em] underline">Full Report →</a>
            </div>

            @php
                $maxDayRev = max(1, collect($metrics['daily_series'])->max('revenue_inr'));
            @endphp

            <div class="h-48 flex items-end gap-2 pt-6 border-b border-luxe-border">
                @foreach ($metrics['daily_series'] as $point)
                    @php
                        $heightPct = $point['revenue_inr'] > 0
                            ? max(8, (int) round(($point['revenue_inr'] / $maxDayRev) * 100))
                            : 2;
                    @endphp
                    <div class="flex-1 flex flex-col items-center justify-end h-full group relative">
                        <div class="w-full transition-all duration-300 {{ $point['revenue_inr'] > 0 ? 'bg-luxe-ink group-hover:bg-luxe-accent' : 'bg-stone-200' }}"
                             style="height: {{ $heightPct }}%"
                             title="{{ $point['label'] }}: ₹{{ number_format($point['revenue_inr'], 0) }} ({{ $point['orders'] }} orders)"></div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between text-[10px] text-luxe-muted uppercase tracking-wider tabular-nums">
                <span>{{ $metrics['daily_series'][0]['label'] ?? '' }}</span>
                <span>{{ $metrics['daily_series'][7]['label'] ?? '' }}</span>
                <span>{{ end($metrics['daily_series'])['label'] ?? '' }}</span>
            </div>
        </section>

        <!-- Low Stock Alerts -->
        <section class="xl:col-span-5 border border-luxe-border bg-white p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="eyebrow-luxe">Stock Watch</p>
                    <h2 class="mt-1 font-serif text-2xl">Low Inventory Alerts</h2>
                </div>
                <a href="{{ route('admin.inventory.index', ['filter' => 'low']) }}" class="text-[11px] uppercase tracking-[0.16em] underline">Manage All</a>
            </div>

            @if ($metrics['low_stock_items']->isEmpty())
                <p class="text-xs text-luxe-muted py-8">All active SKUs are comfortably stocked above threshold.</p>
            @else
                <div class="divide-y divide-luxe-border text-xs">
                    @foreach ($metrics['low_stock_items'] as $inv)
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-medium truncate">{{ $inv->variant?->product?->name ?? 'Archived Garment' }}</p>
                                <p class="text-[11px] text-luxe-muted font-mono">{{ $inv->variant?->sku }} · {{ $inv->variant?->color_name }} ({{ $inv->variant?->size }})</p>
                            </div>
                            <span class="px-2.5 py-0.5 text-[10px] font-semibold tabular-nums border {{ $inv->availableQuantity() === 0 ? 'bg-rose-50 text-rose-900 border-rose-300' : 'bg-amber-50 text-amber-900 border-amber-300' }}">
                                {{ $inv->availableQuantity() }} left
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    <!-- Recent Orders + Top Selling Garments -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <section class="xl:col-span-8 border border-luxe-border bg-white p-6 space-y-4 overflow-x-auto">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-[11px] uppercase tracking-wider underline">All Orders →</a>
            </div>

            <table class="w-full text-left text-xs">
                <thead class="border-b border-luxe-border text-[10px] uppercase tracking-[0.18em] text-luxe-muted">
                    <tr>
                        <th class="py-2.5">Order</th>
                        <th class="py-2.5">Client</th>
                        <th class="py-2.5">Status</th>
                        <th class="py-2.5">Payment</th>
                        <th class="py-2.5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-luxe-border">
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td class="py-3 font-mono font-medium">
                                <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a>
                            </td>
                            <td class="py-3">{{ $order->customer_name }}</td>
                            <td class="py-3">
                                <span class="px-2 py-0.5 text-[10px] uppercase border {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
                            </td>
                            <td class="py-3 uppercase text-[10px]">{{ $order->payment_status->label() }}</td>
                            <td class="py-3 text-right font-medium tabular-nums">{{ $order->formatAmount($order->grand_total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="xl:col-span-4 border border-luxe-border bg-white p-6 space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Top Performing Pieces</h2>
            <div class="divide-y divide-luxe-border text-xs">
                @forelse ($metrics['top_products'] as $top)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <span class="truncate font-medium">{{ $top->product_name }}</span>
                        <span class="text-luxe-muted tabular-nums shrink-0">{{ $top->units_sold }} sold</span>
                    </div>
                @empty
                    <p class="text-xs text-luxe-muted py-4">No sales recorded yet.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-admin-layout>
