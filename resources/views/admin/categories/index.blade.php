<x-admin-layout title="Categories" heading="Collection Categories">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Categories List -->
        <div class="lg:col-span-7 border border-luxe-border bg-white overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-luxe-border bg-luxe-surface/60 text-[10px] uppercase tracking-[0.18em] text-luxe-muted">
                    <tr>
                        <th class="px-5 py-3.5">Collection</th>
                        <th class="px-5 py-3.5">Slug</th>
                        <th class="px-5 py-3.5">Pieces</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-luxe-border">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="px-5 py-3.5 font-medium">{{ $category->name }}</td>
                            <td class="px-5 py-3.5 font-mono text-luxe-muted">{{ $category->slug }}</td>
                            <td class="px-5 py-3.5 tabular-nums">{{ $category->products_count }}</td>
                            <td class="px-5 py-3.5">{{ $category->is_active ? 'Active' : 'Hidden' }}</td>
                            <td class="px-5 py-3.5 text-right space-x-3">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="underline font-medium">Edit</a>
                                @if ($category->products_count === 0)
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-luxe-danger underline cursor-pointer">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Create Category -->
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-5 border border-luxe-border bg-white p-6 space-y-4 self-start">
            @csrf
            <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">New Collection</h2>
            <div>
                <label class="label-luxe">Collection Name</label>
                <input type="text" name="name" required class="input-luxe">
            </div>
            <div>
                <label class="label-luxe">Slug (Optional)</label>
                <input type="text" name="slug" class="input-luxe">
            </div>
            <div>
                <label class="label-luxe">Description</label>
                <textarea name="description" rows="3" class="input-luxe"></textarea>
            </div>
            <div>
                <label class="label-luxe">Cover Image (WebP Optimized)</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="input-luxe text-xs">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label-luxe">Sort Order</label>
                    <input type="number" name="sort_order" value="5" min="0" class="input-luxe">
                </div>
                <div class="flex flex-col justify-end space-y-2 text-xs">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" checked class="accent-luxe-ink"> Active</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" checked class="accent-luxe-ink"> Featured</label>
                </div>
            </div>
            <button type="submit" class="btn-luxe w-full">Create Collection</button>
        </form>
    </div>
</x-admin-layout>
