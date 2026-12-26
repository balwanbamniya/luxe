<x-admin-layout :title="'Edit ' . $category->name" :heading="'Edit Collection: ' . $category->name">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="max-w-2xl border border-luxe-border bg-white p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="label-luxe">Collection Name</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="input-luxe">
            </div>
            <div>
                <label class="label-luxe">URL Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" required class="input-luxe">
            </div>
        </div>

        <div>
            <label class="label-luxe">Description</label>
            <textarea name="description" rows="3" class="input-luxe">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="label-luxe">SEO Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}" class="input-luxe">
            </div>
            <div>
                <label class="label-luxe">SEO Meta Description</label>
                <input type="text" name="meta_description" value="{{ old('meta_description', $category->meta_description) }}" class="input-luxe">
            </div>
        </div>

        <div>
            <label class="label-luxe">Replace Cover Image</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="input-luxe text-xs">
        </div>

        <div class="flex items-center gap-6 text-xs">
            <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked($category->is_active) class="accent-luxe-ink"> Active</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked($category->is_featured) class="accent-luxe-ink"> Featured on Homepage</label>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-luxe">Save Collection</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-luxe-outline">Cancel</a>
        </div>
    </form>
</x-admin-layout>
