<x-admin-layout title="Orders & Dispatch" heading="Order Management">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Order #, client name or email..." class="input-luxe w-64 py-2 text-xs">
        <select name="status" class="input-luxe w-44 py-2 text-xs">
            <option value="">All Statuses</option>
            @foreach (\App\Enums\OrderStatus::cases() as $st)
                <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
        <select name="payment_status" class="input-luxe w-44 py-2 text-xs">
            <option value="">All Payments</option>
            @foreach (\App\Enums\PaymentStatus::cases() as $pst)
                <option value="{{ $pst->value }}" @selected(request('payment_status') === $pst->value)>{{ $pst->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-luxe-outline py-2 px-4">Filter</button>
    </form>

    <div class="border border-luxe-border bg-white overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="border-b border-luxe-border bg-luxe-surface/60 text-[10px] uppercase tracking-[0.18em] text-luxe-muted">
                <tr>
                    <th class="px-5 py-3.5">Order #</th>
                    <th class="px-5 py-3.5">Client</th>
                    <th class="px-5 py-3.5">Date</th>
                    <th class="px-5 py-3.5">Fulfillment</th>
                    <th class="px-5 py-3.5">Payment</th>
                    <th class="px-5 py-3.5 text-right">Total</th>
                    <th class="px-5 py-3.5 text-right">Manage</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-luxe-border">
                @foreach ($orders as $order)
                    <tr>
                        <td class="px-5 py-3.5 font-mono font-medium">{{ $order->order_number }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium">{{ $order->customer_name }}</p>
                            <p class="text-[11px] text-luxe-muted">{{ $order->customer_email }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-luxe-muted tabular-nums">{{ $order->placed_at?->format('d M Y · H:i') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 text-[10px] uppercase border {{ $order->status->badgeClasses() }}">{{ $order->status->label() }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 text-[10px] uppercase border {{ $order->payment_status->badgeClasses() }}">{{ $order->payment_status->label() }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-right font-semibold tabular-nums">{{ $order->formatAmount($order->grand_total) }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="underline font-medium">Inspect →</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $orders->links() }}</div>
</x-admin-layout>
