<x-admin-layout title="Inventory Ledger" heading="SKU Inventory Management">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.inventory.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search SKU, colour, or garment..." class="input-luxe w-64 py-2 text-xs">
            <select name="filter" class="input-luxe w-44 py-2 text-xs">
                <option value="">All Stock Levels</option>
                <option value="low" @selected(request('filter') === 'low')>Low Stock Only</option>
                <option value="out" @selected(request('filter') === 'out')>Sold Out Only</option>
            </select>
            <button type="submit" class="btn-luxe-outline py-2 px-4">Filter</button>
        </form>
    </div>

    <div class="border border-luxe-border bg-white overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="border-b border-luxe-border bg-luxe-surface/60 text-[10px] uppercase tracking-[0.18em] text-luxe-muted">
                <tr>
                    <th class="px-5 py-3.5">SKU</th>
                    <th class="px-5 py-3.5">Garment</th>
                    <th class="px-5 py-3.5">Variant</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Stock & Alert Threshold</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-luxe-border">
                @foreach ($inventories as $inv)
                    <tr>
                        <td class="px-5 py-3 font-mono font-medium">{{ $inv->variant?->sku }}</td>
                        <td class="px-5 py-3">{{ $inv->variant?->product?->name ?? 'Archived' }}</td>
                        <td class="px-5 py-3 text-luxe-muted">{{ $inv->variant?->color_name }} · {{ $inv->variant?->size }}</td>
                        <td class="px-5 py-3">
                            @if ($inv->availableQuantity() === 0)
                                <span class="px-2 py-0.5 text-[10px] uppercase border bg-rose-50 text-rose-900 border-rose-300">Sold Out</span>
                            @elseif ($inv->isLowStock())
                                <span class="px-2 py-0.5 text-[10px] uppercase border bg-amber-50 text-amber-900 border-amber-300">Low Stock</span>
                            @else
                                <span class="px-2 py-0.5 text-[10px] uppercase border bg-emerald-50 text-emerald-900 border-emerald-300">Healthy</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <form action="{{ route('admin.inventory.update', $inv) }}" method="POST" class="flex items-center justify-end gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $inv->quantity }}" min="0" class="input-luxe w-20 py-1.5 text-xs tabular-nums" title="On-hand quantity">
                                <input type="number" name="low_stock_threshold" value="{{ $inv->low_stock_threshold }}" min="0" class="input-luxe w-16 py-1.5 text-xs tabular-nums" title="Low stock alert threshold">
                                <button type="submit" class="btn-luxe-outline py-1.5 px-3">Update</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $inventories->links() }}</div>
</x-admin-layout>
