<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\ImageOptimizationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function __construct(
        private readonly ImageOptimizationService $imageService,
    ) {}

    public function index(): View
    {
        $banners = Banner::orderBy('placement')->orderBy('sort_order')->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'cta_text' => ['nullable', 'string', 'max:60'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'placement' => ['required', 'string', 'in:hero,promo_banner,editorial_split'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $stored = $this->imageService->storeOptimizedWebp($request->file('image'), 'banners', 1920);

        Banner::create([
            'title' => trim($validated['title']),
            'subtitle' => $validated['subtitle'] ?? null,
            'eyebrow' => $validated['eyebrow'] ?? null,
            'cta_text' => $validated['cta_text'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'placement' => $validated['placement'],
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'image_path' => $stored['image_path'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Editorial banner published.');
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'cta_text' => ['nullable', 'string', 'max:60'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'placement' => ['required', 'string', 'in:hero,promo_banner,editorial_split'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $banner->image_path;
        if ($request->hasFile('image')) {
            $this->imageService->deleteIfStored($imagePath);
            $imagePath = $this->imageService->storeOptimizedWebp($request->file('image'), 'banners', 1920)['image_path'];
        }

        $banner->update([
            'title' => trim($validated['title']),
            'subtitle' => $validated['subtitle'] ?? null,
            'eyebrow' => $validated['eyebrow'] ?? null,
            'cta_text' => $validated['cta_text'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'placement' => $validated['placement'],
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Banner updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->imageService->deleteIfStored($banner->image_path);
        $banner->delete();

        return back()->with('success', 'Banner removed.');
    }
}
