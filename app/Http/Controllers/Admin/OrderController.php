<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()
            ->withCount('items')
            ->latest('placed_at');

        if ($request->filled('q')) {
            $term = '%'.trim((string) $request->input('q')).'%';
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', $term)
                    ->orWhere('customer_email', 'like', $term)
                    ->orWhere('customer_name', 'like', $term);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', (string) $request->input('payment_status'));
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'statusHistories.actor', 'payments', 'user']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'payment_status' => ['nullable', Rule::enum(PaymentStatus::class)],
            'carrier_name' => ['nullable', 'string', 'max:80'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $newStatus = OrderStatus::from($validated['status']);

        DB::transaction(function () use ($order, $newStatus, $validated) {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::with('items')->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $previousStatus = $lockedOrder->status;

            // Restore inventory if a stock-deducted order is being cancelled for the first time
            $wasStockDeducted = $previousStatus !== OrderStatus::Cancelled
                && ($lockedOrder->payment_status === PaymentStatus::Paid || $lockedOrder->payment_method === PaymentMethod::Cod);

            if ($newStatus === OrderStatus::Cancelled && $wasStockDeducted) {
                foreach ($lockedOrder->items as $item) {
                    if ($item->product_variant_id) {
                        Inventory::where('product_variant_id', $item->product_variant_id)
                            ->increment('quantity', $item->quantity);
                    }
                }
            }

            $updates = [
                'status' => $newStatus,
                'carrier_name' => $validated['carrier_name'] ?? $lockedOrder->carrier_name,
                'tracking_number' => $validated['tracking_number'] ?? $lockedOrder->tracking_number,
            ];

            if (! empty($validated['payment_status'])) {
                $updates['payment_status'] = PaymentStatus::from($validated['payment_status']);
            } elseif ($newStatus === OrderStatus::Cancelled && $lockedOrder->payment_status === PaymentStatus::Paid) {
                $updates['payment_status'] = PaymentStatus::Refunded;
            }

            if ($newStatus === OrderStatus::Confirmed && ! $lockedOrder->confirmed_at) {
                $updates['confirmed_at'] = now();
            }
            if ($newStatus === OrderStatus::Shipped && ! $lockedOrder->shipped_at) {
                $updates['shipped_at'] = now();
            }
            if ($newStatus === OrderStatus::Delivered && ! $lockedOrder->delivered_at) {
                $updates['delivered_at'] = now();
            }
            if ($newStatus === OrderStatus::Cancelled && ! $lockedOrder->cancelled_at) {
                $updates['cancelled_at'] = now();
            }

            $lockedOrder->update($updates);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'status' => $newStatus,
                'note' => $validated['note'] ?: "Status updated to {$newStatus->label()} by Atelier Console.",
                'changed_by' => Auth::id(),
            ]);
        });

        return back()->with('success', "Order {$order->order_number} updated to {$newStatus->label()}.");
    }
}
