<x-admin-layout title="Homepage Banners" heading="Editorial Campaign Banners">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 space-y-4">
            @foreach ($banners as $banner)
                <div class="border border-luxe-border bg-white p-5 space-y-4">
                    <div class="flex gap-4">
                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-32 h-20 object-cover bg-luxe-surface shrink-0">
                        <div class="flex-1 text-xs space-y-1">
                            <span class="px-2 py-0.5 bg-luxe-surface text-[10px] uppercase tracking-wider">{{ $banner->placement }}</span>
                            <h3 class="font-serif text-xl">{{ $banner->title }}</h3>
                            <p class="text-luxe-muted">{{ $banner->subtitle }}</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="pt-3 border-t border-luxe-border grid grid-cols-1 sm:grid-cols-3 gap-3 items-end text-xs">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="placement" value="{{ $banner->placement }}">
                        <div>
                            <label class="label-luxe">Headline</label>
                            <input type="text" name="title" value="{{ $banner->title }}" required class="input-luxe py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="label-luxe">CTA Link</label>
                            <input type="text" name="cta_url" value="{{ $banner->cta_url }}" class="input-luxe py-1.5 text-xs">
                        </div>
                        <div class="flex items-center justify-end gap-3">
                            <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" @checked($banner->is_active) class="accent-luxe-ink"> Active</label>
                            <input type="hidden" name="eyebrow" value="{{ $banner->eyebrow }}">
                            <input type="hidden" name="subtitle" value="{{ $banner->subtitle }}">
                            <input type="hidden" name="cta_text" value="{{ $banner->cta_text }}">
                            <button type="submit" class="btn-luxe-outline py-1.5 px-3">Save</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>

        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-5 border border-luxe-border bg-white p-6 space-y-4 self-start">
            @csrf
            <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Publish New Banner</h2>
            <div>
                <label class="label-luxe">Placement Slot</label>
                <select name="placement" class="input-luxe">
                    <option value="hero">Homepage Hero</option>
                    <option value="promo_banner">Mid-Page Promotional Banner</option>
                    <option value="editorial_split">Brand Story Editorial Split</option>
                </select>
            </div>
            <div>
                <label class="label-luxe">Eyebrow</label>
                <input type="text" name="eyebrow" placeholder="NEW CAMPAIGN" class="input-luxe">
            </div>
            <div>
                <label class="label-luxe">Headline</label>
                <input type="text" name="title" required class="input-luxe">
            </div>
            <div>
                <label class="label-luxe">Subtitle</label>
                <textarea name="subtitle" rows="2" class="input-luxe"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label-luxe">CTA Label</label>
                    <input type="text" name="cta_text" value="Explore Collection" class="input-luxe">
                </div>
                <div>
                    <label class="label-luxe">CTA URL</label>
                    <input type="text" name="cta_url" value="/shop" class="input-luxe">
                </div>
            </div>
            <div>
                <label class="label-luxe">Campaign Image (Auto WebP)</label>
                <input type="file" name="image" required accept="image/jpeg,image/png,image/webp" class="input-luxe text-xs">
            </div>
            <label class="inline-flex items-center gap-2 text-xs"><input type="checkbox" name="is_active" value="1" checked class="accent-luxe-ink"> Active Immediately</label>
            <button type="submit" class="btn-luxe w-full">Publish Banner</button>
        </form>
    </div>
</x-admin-layout>
