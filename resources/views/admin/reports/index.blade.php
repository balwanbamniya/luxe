<x-admin-layout title="Sales Reports" heading="Sales & Revenue Reports">
    <div class="flex flex-wrap items-end justify-between gap-4 border border-luxe-border bg-white p-6">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="label-luxe">From Date</label>
                <input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="input-luxe py-2 text-xs">
            </div>
            <div>
                <label class="label-luxe">To Date</label>
                <input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="input-luxe py-2 text-xs">
            </div>
            <button type="submit" class="btn-luxe py-2.5 px-6">Run Report</button>
        </form>

        <a href="{{ route('admin.reports.export', ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]) }}"
           class="btn-luxe-outline py-2.5 px-5">
            Download CSV Ledger ↓
        </a>
    </div>

    <!-- Summary KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
        <div class="border border-luxe-border bg-white p-5">
            <p class="eyebrow-luxe">Normalized Gross (INR)</p>
            <p class="mt-2 font-serif text-3xl tabular-nums">₹{{ number_format($report['summary']['normalized_inr'], 2) }}</p>
        </div>
        <div class="border border-luxe-border bg-white p-5">
            <p class="eyebrow-luxe">Native INR Sales</p>
            <p class="mt-2 font-serif text-3xl tabular-nums">₹{{ number_format($report['summary']['inr_gross'], 2) }}</p>
        </div>
        <div class="border border-luxe-border bg-white p-5">
            <p class="eyebrow-luxe">Native USD Sales</p>
            <p class="mt-2 font-serif text-3xl tabular-nums">${{ number_format($report['summary']['usd_gross'], 2) }}</p>
        </div>
        <div class="border border-luxe-border bg-white p-5">
            <p class="eyebrow-luxe">Orders / Units</p>
            <p class="mt-2 font-serif text-3xl tabular-nums">{{ $report['summary']['order_count'] }} / {{ $report['summary']['units_sold'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Category Volume -->
        <div class="lg:col-span-4 border border-luxe-border bg-white p-6 space-y-4">
            <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Volume by Collection</h2>
            <div class="divide-y divide-luxe-border text-xs">
                @forelse ($report['by_category'] as $row)
                    <div class="py-3 flex items-center justify-between">
                        <span class="font-medium">{{ $row->category_name }}</span>
                        <span class="tabular-nums text-luxe-muted">{{ $row->total_units }} units ({{ $row->order_count }} orders)</span>
                    </div>
                @empty
                    <p class="text-luxe-muted">No category data in selected range.</p>
                @endforelse
            </div>
        </div>

        <!-- Orders Ledger -->
        <div class="lg:col-span-8 border border-luxe-border bg-white p-6 space-y-4 overflow-x-auto">
            <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Order Transactions ({{ $report['orders']->count() }})</h2>
            <table class="w-full text-left text-xs">
                <thead class="border-b border-luxe-border text-[10px] uppercase tracking-wider text-luxe-muted">
                    <tr>
                        <th class="py-2">Order #</th>
                        <th class="py-2">Date</th>
                        <th class="py-2">Client</th>
                        <th class="py-2">Status</th>
                        <th class="py-2 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-luxe-border">
                    @foreach ($report['orders'] as $ord)
                        <tr>
                            <td class="py-2.5 font-mono"><a href="{{ route('admin.orders.show', $ord) }}" class="underline">{{ $ord->order_number }}</a></td>
                            <td class="py-2.5 text-luxe-muted tabular-nums">{{ $ord->placed_at?->format('d M Y') }}</td>
                            <td class="py-2.5">{{ $ord->customer_name }}</td>
                            <td class="py-2.5">{{ $ord->status->label() }}</td>
                            <td class="py-2.5 text-right font-medium tabular-nums">{{ $ord->formatAmount($ord->grand_total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
