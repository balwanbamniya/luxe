<x-admin-layout title="Create Product" heading="New Catalogue Piece">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        @csrf

        <div class="lg:col-span-8 border border-luxe-border bg-white p-6 sm:p-8 space-y-5">
            <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Garment Narrative & Specifications</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label-luxe">Product Title</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="input-luxe">
                </div>
                <div>
                    <label class="label-luxe">Collection Category</label>
                    <select name="category_id" required class="input-luxe">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label-luxe">SKU Prefix</label>
                    <input type="text" name="sku_prefix" value="{{ old('sku_prefix', 'LX-AW-501') }}" required class="input-luxe font-mono">
                </div>
                <div>
                    <label class="label-luxe">Custom URL Slug (Optional)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" placeholder="Auto-generated from title" class="input-luxe">
                </div>
            </div>

            <div>
                <label class="label-luxe">Short Editorial Summary</label>
                <input type="text" name="short_description" value="{{ old('short_description') }}" maxlength="320" class="input-luxe">
            </div>

            <div>
                <label class="label-luxe">Full Description & Silhouette Notes</label>
                <textarea name="description" rows="4" required class="input-luxe">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="label-luxe">Composition & Care</label>
                <textarea name="fabric_and_care" rows="2" class="input-luxe">{{ old('fabric_and_care') }}</textarea>
            </div>

            <div class="pt-4 border-t border-luxe-border">
                <label class="label-luxe">Product Photography (JPG, PNG, WebP — Auto-optimized to WebP)</label>
                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="input-luxe text-xs">
            </div>

            <div class="pt-4 border-t border-luxe-border grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="label-luxe">SEO Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title') }}" class="input-luxe">
                </div>
                <div>
                    <label class="label-luxe">SEO Meta Description</label>
                    <input type="text" name="meta_description" value="{{ old('meta_description') }}" class="input-luxe">
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <!-- Dual-Currency Pricing -->
            <div class="border border-luxe-border bg-white p-6 space-y-4">
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Multi-Currency Pricing</h2>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label-luxe">Base Price (INR ₹)</label>
                        <input type="number" step="0.01" name="base_price_inr" value="{{ old('base_price_inr') }}" required class="input-luxe tabular-nums">
                    </div>
                    <div>
                        <label class="label-luxe">Sale Price (INR ₹)</label>
                        <input type="number" step="0.01" name="sale_price_inr" value="{{ old('sale_price_inr') }}" class="input-luxe tabular-nums">
                    </div>
                    <div>
                        <label class="label-luxe">Explicit USD ($)</label>
                        <input type="number" step="0.01" name="base_price_usd" value="{{ old('base_price_usd') }}" placeholder="Auto FX" class="input-luxe tabular-nums">
                    </div>
                    <div>
                        <label class="label-luxe">Sale USD ($)</label>
                        <input type="number" step="0.01" name="sale_price_usd" value="{{ old('sale_price_usd') }}" class="input-luxe tabular-nums">
                    </div>
                </div>
            </div>

            <!-- Initial Variant & Stock -->
            <div class="border border-luxe-border bg-white p-6 space-y-4">
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Primary Variant & Stock</h2>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label-luxe">Size</label>
                        <input type="text" name="initial_size" value="{{ old('initial_size', 'M') }}" required class="input-luxe">
                    </div>
                    <div>
                        <label class="label-luxe">Initial Stock</label>
                        <input type="number" name="initial_stock" value="{{ old('initial_stock', 12) }}" min="0" required class="input-luxe tabular-nums">
                    </div>
                    <div>
                        <label class="label-luxe">Colour Name</label>
                        <input type="text" name="initial_color_name" value="{{ old('initial_color_name', 'Obsidian Black') }}" required class="input-luxe">
                    </div>
                    <div>
                        <label class="label-luxe">Swatch Hex</label>
                        <input type="text" name="initial_color_hex" value="{{ old('initial_color_hex', '#0F0F0E') }}" required class="input-luxe font-mono">
                    </div>
                </div>
            </div>

            <!-- Merchandising Flags -->
            <div class="border border-luxe-border bg-white p-6 space-y-3 text-xs">
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em] mb-2">Merchandising</h2>
                <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="is_active" value="1" checked class="accent-luxe-ink"> <span>Published on Storefront</span></label>
                <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="is_new_arrival" value="1" checked class="accent-luxe-ink"> <span>New Arrival Badge</span></label>
                <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="is_featured" value="1" class="accent-luxe-ink"> <span>Featured Piece</span></label>
                <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="is_best_seller" value="1" class="accent-luxe-ink"> <span>Best Seller Showcase</span></label>
            </div>

            <button type="submit" class="btn-luxe w-full py-4">Publish Product</button>
        </div>
    </form>
</x-admin-layout>
