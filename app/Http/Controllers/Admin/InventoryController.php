<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Inventory::query()
            ->with(['variant.product.category'])
            ->orderByRaw('(quantity - reserved_quantity) ASC');

        if ($request->filled('q')) {
            $term = '%'.trim((string) $request->input('q')).'%';
            $query->whereHas('variant', function ($q) use ($term) {
                $q->where('sku', 'like', $term)
                    ->orWhere('color_name', 'like', $term)
                    ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', $term));
            });
        }

        if ($request->input('filter') === 'low') {
            $query->whereRaw('(quantity - reserved_quantity) <= low_stock_threshold');
        } elseif ($request->input('filter') === 'out') {
            $query->whereRaw('(quantity - reserved_quantity) <= 0');
        }

        $inventories = $query->paginate(20)->withQueryString();

        return view('admin.inventory.index', compact('inventories'));
    }

    public function update(Request $request, Inventory $inventory): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $inventory->update([
            'quantity' => (int) $validated['quantity'],
            'low_stock_threshold' => (int) $validated['low_stock_threshold'],
        ]);

        if ($inventory->variant && $request->has('is_active')) {
            $inventory->variant->update([
                'is_active' => $request->boolean('is_active'),
            ]);
        }

        return back()->with('success', "Inventory updated for SKU {$inventory->variant?->sku}.");
    }
}
