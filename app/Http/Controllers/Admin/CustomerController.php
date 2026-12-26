<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()
            ->with('role')
            ->withCount('orders')
            ->latest();

        if ($request->filled('q')) {
            $term = '%'.trim((string) $request->input('q')).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term);
            });
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer): View
    {
        $customer->load(['role', 'addresses', 'orders.items', 'wishlists.product']);

        return view('admin.customers.show', compact('customer'));
    }

    public function toggleStatus(User $customer): RedirectResponse
    {
        if ($customer->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own administrator session.');
        }

        $customer->update(['is_active' => ! $customer->is_active]);

        return back()->with('success', $customer->is_active
            ? "Account activated for {$customer->name}."
            : "Account deactivated for {$customer->name}.");
    }
}
