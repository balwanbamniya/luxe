<x-admin-layout title="Products" heading="Product Catalogue">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name or SKU..." class="input-luxe w-64 py-2 text-xs">
            <select name="category_id" class="input-luxe w-52 py-2 text-xs">
                <option value="">All Collections</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((int) request('category_id') === $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-luxe-outline py-2 px-4">Filter</button>
        </form>

        <a href="{{ route('admin.products.create') }}" class="btn-luxe py-2.5">
            + Create Product
        </a>
    </div>

    <div class="border border-luxe-border bg-white overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="border-b border-luxe-border bg-luxe-surface/60 text-[10px] uppercase tracking-[0.18em] text-luxe-muted">
                <tr>
                    <th class="px-5 py-3.5">Garment</th>
                    <th class="px-5 py-3.5">Collection</th>
                    <th class="px-5 py-3.5">Price (INR / USD)</th>
                    <th class="px-5 py-3.5">Variants & Stock</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-luxe-border">
                @foreach ($products as $product)
                    <tr>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-11 h-14 object-cover bg-luxe-surface shrink-0">
                                <div>
                                    <p class="font-medium text-luxe-ink">{{ $product->name }}</p>
                                    <p class="text-[11px] font-mono text-luxe-muted">{{ $product->sku_prefix }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-luxe-muted">{{ $product->category?->name }}</td>
                        <td class="px-5 py-3.5 tabular-nums">
                            <div>₹{{ number_format($product->effectivePriceInr(), 2) }}</div>
                            @if ($product->base_price_usd)
                                <div class="text-[11px] text-luxe-muted">${{ number_format((float) ($product->sale_price_usd ?? $product->base_price_usd), 2) }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 tabular-nums">
                            {{ $product->variants->count() }} SKUs · <strong>{{ $product->totalStock() }}</strong> units
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 text-[10px] uppercase border {{ $product->is_active ? 'bg-emerald-50 text-emerald-900 border-emerald-300' : 'bg-stone-100 text-stone-600 border-stone-300' }}">
                                {{ $product->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-3">
                            <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="text-luxe-muted hover:text-luxe-ink underline">View</a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="font-medium underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $products->links() }}</div>
</x-admin-layout>
