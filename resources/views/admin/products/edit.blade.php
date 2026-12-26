<x-admin-layout :title="'Edit ' . $product->name" :heading="'Edit Piece: ' . $product->name">
    <div class="space-y-10">
        <!-- Main Product Form -->
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf
            @method('PUT')

            <div class="lg:col-span-8 border border-luxe-border bg-white p-6 sm:p-8 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label-luxe">Product Title</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="input-luxe">
                    </div>
                    <div>
                        <label class="label-luxe">Collection Category</label>
                        <select name="category_id" required class="input-luxe">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label-luxe">SKU Prefix</label>
                        <input type="text" name="sku_prefix" value="{{ old('sku_prefix', $product->sku_prefix) }}" required class="input-luxe font-mono">
                    </div>
                    <div>
                        <label class="label-luxe">SEO URL Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" required class="input-luxe">
                    </div>
                </div>

                <div>
                    <label class="label-luxe">Short Editorial Summary</label>
                    <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="input-luxe">
                </div>

                <div>
                    <label class="label-luxe">Full Description</label>
                    <textarea name="description" rows="4" required class="input-luxe">{{ old('description', $product->description) }}</textarea>
                </div>

                <div>
                    <label class="label-luxe">Composition & Care</label>
                    <textarea name="fabric_and_care" rows="2" class="input-luxe">{{ old('fabric_and_care', $product->fabric_and_care) }}</textarea>
                </div>

                <div>
                    <label class="label-luxe">Upload Additional Images (Auto-converted to WebP)</label>
                    <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="input-luxe text-xs">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-luxe-border">
                    <div>
                        <label class="label-luxe">SEO Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}" class="input-luxe">
                    </div>
                    <div>
                        <label class="label-luxe">SEO Meta Description</label>
                        <input type="text" name="meta_description" value="{{ old('meta_description', $product->meta_description) }}" class="input-luxe">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="border border-luxe-border bg-white p-6 space-y-4">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Multi-Currency Pricing</h2>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="label-luxe">Base INR (₹)</label>
                            <input type="number" step="0.01" name="base_price_inr" value="{{ old('base_price_inr', $product->base_price_inr) }}" required class="input-luxe tabular-nums">
                        </div>
                        <div>
                            <label class="label-luxe">Sale INR (₹)</label>
                            <input type="number" step="0.01" name="sale_price_inr" value="{{ old('sale_price_inr', $product->sale_price_inr) }}" class="input-luxe tabular-nums">
                        </div>
                        <div>
                            <label class="label-luxe">Base USD ($)</label>
                            <input type="number" step="0.01" name="base_price_usd" value="{{ old('base_price_usd', $product->base_price_usd) }}" class="input-luxe tabular-nums">
                        </div>
                        <div>
                            <label class="label-luxe">Sale USD ($)</label>
                            <input type="number" step="0.01" name="sale_price_usd" value="{{ old('sale_price_usd', $product->sale_price_usd) }}" class="input-luxe tabular-nums">
                        </div>
                    </div>
                </div>

                <div class="border border-luxe-border bg-white p-6 space-y-3 text-xs">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.2em] mb-2">Merchandising</h2>
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="is_active" value="1" @checked($product->is_active) class="accent-luxe-ink"> <span>Published</span></label>
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="is_new_arrival" value="1" @checked($product->is_new_arrival) class="accent-luxe-ink"> <span>New Arrival</span></label>
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="is_featured" value="1" @checked($product->is_featured) class="accent-luxe-ink"> <span>Featured</span></label>
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="is_best_seller" value="1" @checked($product->is_best_seller) class="accent-luxe-ink"> <span>Best Seller</span></label>
                </div>

                <button type="submit" class="btn-luxe w-full py-3.5">Save Product Changes</button>
            </div>
        </form>

        <!-- Image Gallery Management -->
        <section class="border border-luxe-border bg-white p-6 sm:p-8 space-y-5">
            <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Editorial Gallery ({{ $product->images->count() }})</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach ($product->images as $img)
                    <div class="border border-luxe-border p-2 space-y-2 text-xs">
                        <div class="aspect-[3/4] bg-luxe-surface overflow-hidden">
                            <img src="{{ $img->url }}" alt="" class="w-full h-full object-cover">
                        </div>
                        <div class="flex items-center justify-between text-[10px] uppercase tracking-wider">
                            @if ($img->is_primary)
                                <span class="font-semibold text-luxe-success">Primary</span>
                            @else
                                <form action="{{ route('admin.products.images.primary', [$product, $img]) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="underline cursor-pointer">Set Primary</button>
                                </form>
                            @endif

                            <form action="{{ route('admin.products.images.destroy', [$product, $img]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-luxe-danger underline cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Variants & Stock Matrix -->
        <section class="border border-luxe-border bg-white p-6 sm:p-8 space-y-6">
            <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">SKU Variants & Stock Matrix</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-luxe-border text-[10px] uppercase tracking-wider text-luxe-muted">
                        <tr>
                            <th class="py-2.5">SKU</th>
                            <th class="py-2.5">Colour</th>
                            <th class="py-2.5">Size</th>
                            <th class="py-2.5">Stock Quantity</th>
                            <th class="py-2.5">Low Alert</th>
                            <th class="py-2.5 text-right">Update</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-luxe-border">
                        @foreach ($product->variants as $variant)
                            <tr>
                                <td class="py-3 font-mono">{{ $variant->sku }}</td>
                                <td class="py-3">
                                    <span class="inline-block w-3 h-3 rounded-full border border-stone-400 mr-1.5 align-middle" style="background-color: {{ $variant->color_hex }}"></span>
                                    {{ $variant->color_name }}
                                </td>
                                <td class="py-3">{{ $variant->size }}</td>
                                <td class="py-3" colspan="3">
                                    @if ($variant->inventory)
                                        <form action="{{ route('admin.inventory.update', $variant->inventory) }}" method="POST" class="flex items-center justify-end gap-3">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $variant->inventory->quantity }}" min="0" class="input-luxe w-24 py-1.5 text-xs tabular-nums">
                                            <input type="number" name="low_stock_threshold" value="{{ $variant->inventory->low_stock_threshold }}" min="0" class="input-luxe w-20 py-1.5 text-xs tabular-nums">
                                            <button type="submit" class="btn-luxe-outline py-1.5 px-3">Save</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Add New Variant -->
            <form action="{{ route('admin.products.variants.store', $product) }}" method="POST" class="pt-6 border-t border-luxe-border grid grid-cols-2 sm:grid-cols-6 gap-3 items-end">
                @csrf
                <div>
                    <label class="label-luxe">New SKU</label>
                    <input type="text" name="sku" placeholder="{{ $product->sku_prefix }}-BLK-XL" required class="input-luxe py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="label-luxe">Size</label>
                    <input type="text" name="size" placeholder="XL" required class="input-luxe py-2 text-xs">
                </div>
                <div>
                    <label class="label-luxe">Colour Name</label>
                    <input type="text" name="color_name" placeholder="Obsidian Black" required class="input-luxe py-2 text-xs">
                </div>
                <div>
                    <label class="label-luxe">Hex</label>
                    <input type="text" name="color_hex" value="#0F0F0E" required class="input-luxe py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="label-luxe">Stock</label>
                    <input type="number" name="quantity" value="10" min="0" required class="input-luxe py-2 text-xs tabular-nums">
                </div>
                <button type="submit" class="btn-luxe py-2.5 px-4">+ Add Variant</button>
            </form>
        </section>

        <!-- Archive Product -->
        <div class="flex justify-end">
            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Archive this product from the catalogue?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs uppercase tracking-[0.16em] text-luxe-danger underline cursor-pointer">
                    Archive Product
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>
