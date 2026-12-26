<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Services\ImageOptimizationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function __construct(
        private readonly ImageOptimizationService $imageService,
    ) {}

    public function index(Request $request): View
    {
        $query = Product::query()
            ->with(['category', 'images', 'variants.inventory'])
            ->latest();

        if ($request->filled('q')) {
            $term = '%'.trim((string) $request->input('q')).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('sku_prefix', 'like', $term)
                    ->orWhere('slug', 'like', $term);
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', (int) $request->input('category_id'));
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', 'unique:products,slug'],
            'sku_prefix' => ['required', 'string', 'max:40'],
            'short_description' => ['nullable', 'string', 'max:320'],
            'description' => ['required', 'string'],
            'fabric_and_care' => ['nullable', 'string'],
            'base_price_inr' => ['required', 'numeric', 'min:1'],
            'sale_price_inr' => ['nullable', 'numeric', 'min:1', 'lt:base_price_inr'],
            'base_price_usd' => ['nullable', 'numeric', 'min:1'],
            'sale_price_usd' => ['nullable', 'numeric', 'min:1'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'initial_size' => ['required', 'string', 'max:32'],
            'initial_color_name' => ['required', 'string', 'max:64'],
            'initial_color_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'initial_stock' => ['required', 'integer', 'min:0'],
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : $this->uniqueProductSlug($validated['name']);

        $product = DB::transaction(function () use ($request, $validated, $slug): Product {
            $product = Product::create([
                'category_id' => (int) $validated['category_id'],
                'name' => trim($validated['name']),
                'slug' => $slug,
                'sku_prefix' => strtoupper(trim($validated['sku_prefix'])),
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'],
                'fabric_and_care' => $validated['fabric_and_care'] ?? null,
                'base_price_inr' => $validated['base_price_inr'],
                'sale_price_inr' => $validated['sale_price_inr'] ?? null,
                'base_price_usd' => $validated['base_price_usd'] ?? null,
                'sale_price_usd' => $validated['sale_price_usd'] ?? null,
                'is_active' => $request->boolean('is_active', true),
                'is_featured' => $request->boolean('is_featured'),
                'is_new_arrival' => $request->boolean('is_new_arrival', true),
                'is_best_seller' => $request->boolean('is_best_seller'),
                'meta_title' => $validated['meta_title'] ?? null,
                'meta_description' => $validated['meta_description'] ?? null,
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $uploadedFile) {
                    $stored = $this->imageService->storeOptimizedWebp($uploadedFile, 'products');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $stored['image_path'],
                        'webp_path' => $stored['webp_path'],
                        'alt_text' => $product->name,
                        'color_name' => $validated['initial_color_name'],
                        'is_primary' => $index === 0,
                        'sort_order' => $index + 1,
                    ]);
                }
            }

            $colorCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $validated['initial_color_name']) ?: 'STD', 0, 3));
            $sizeCode = strtoupper(str_replace(' ', '', $validated['initial_size']));
            $baseSku = "{$product->sku_prefix}-{$colorCode}-{$sizeCode}";
            $sku = ProductVariant::where('sku', $baseSku)->exists()
                ? $baseSku.'-'.random_int(10, 99)
                : $baseSku;

            $variant = ProductVariant::create([
                'product_id' => $product->id,
                'sku' => $sku,
                'size' => $validated['initial_size'],
                'color_name' => $validated['initial_color_name'],
                'color_hex' => $validated['initial_color_hex'],
                'is_active' => true,
            ]);

            Inventory::create([
                'product_variant_id' => $variant->id,
                'quantity' => (int) $validated['initial_stock'],
                'reserved_quantity' => 0,
                'low_stock_threshold' => 5,
            ]);

            return $product;
        });

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Product created and images optimized to WebP.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants.inventory']);
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:200', Rule::unique('products', 'slug')->ignore($product->id)],
            'sku_prefix' => ['required', 'string', 'max:40'],
            'short_description' => ['nullable', 'string', 'max:320'],
            'description' => ['required', 'string'],
            'fabric_and_care' => ['nullable', 'string'],
            'base_price_inr' => ['required', 'numeric', 'min:1'],
            'sale_price_inr' => ['nullable', 'numeric', 'min:1', 'lt:base_price_inr'],
            'base_price_usd' => ['nullable', 'numeric', 'min:1'],
            'sale_price_usd' => ['nullable', 'numeric', 'min:1'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $product->update([
            'category_id' => (int) $validated['category_id'],
            'name' => trim($validated['name']),
            'slug' => Str::slug($validated['slug']),
            'sku_prefix' => strtoupper(trim($validated['sku_prefix'])),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'],
            'fabric_and_care' => $validated['fabric_and_care'] ?? null,
            'base_price_inr' => $validated['base_price_inr'],
            'sale_price_inr' => $validated['sale_price_inr'] ?? null,
            'base_price_usd' => $validated['base_price_usd'] ?? null,
            'sale_price_usd' => $validated['sale_price_usd'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'is_best_seller' => $request->boolean('is_best_seller'),
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
        ]);

        if ($request->hasFile('images')) {
            $hasPrimary = $product->images()->where('is_primary', true)->exists();
            $nextSort = (int) $product->images()->max('sort_order') + 1;

            foreach ($request->file('images') as $index => $uploadedFile) {
                $stored = $this->imageService->storeOptimizedWebp($uploadedFile, 'products');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $stored['image_path'],
                    'webp_path' => $stored['webp_path'],
                    'alt_text' => $product->name,
                    'is_primary' => ! $hasPrimary && $index === 0,
                    'sort_order' => $nextSort + $index,
                ]);
            }
        }

        return back()->with('success', 'Product updated.');
    }

    public function storeVariant(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:80', 'unique:product_variants,sku'],
            'size' => ['required', 'string', 'max:32'],
            'color_name' => ['required', 'string', 'max:64'],
            'color_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'price_override_inr' => ['nullable', 'numeric', 'min:1'],
            'price_override_usd' => ['nullable', 'numeric', 'min:1'],
            'quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($product, $validated) {
            $variant = ProductVariant::create([
                'product_id' => $product->id,
                'sku' => strtoupper(trim($validated['sku'])),
                'size' => trim($validated['size']),
                'color_name' => trim($validated['color_name']),
                'color_hex' => $validated['color_hex'],
                'price_override_inr' => $validated['price_override_inr'] ?? null,
                'price_override_usd' => $validated['price_override_usd'] ?? null,
                'is_active' => true,
            ]);

            Inventory::create([
                'product_variant_id' => $variant->id,
                'quantity' => (int) $validated['quantity'],
                'reserved_quantity' => 0,
                'low_stock_threshold' => (int) ($validated['low_stock_threshold'] ?? 5),
            ]);
        });

        return back()->with('success', 'New size/colour variant added.');
    }

    public function setPrimaryImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);
        $product->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Primary editorial image updated.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);
        $wasPrimary = $image->is_primary;
        $this->imageService->deleteIfStored($image->image_path);
        $image->delete();

        if ($wasPrimary) {
            $product->images()->first()?->update(['is_primary' => true]);
        }

        return back()->with('success', 'Image removed.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->update(['is_active' => false]);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product archived.');
    }

    private function uniqueProductSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;

        while (Product::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
