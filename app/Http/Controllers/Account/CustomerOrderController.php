<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    public function index(): View
    {
        $orders = Auth::user()
            ->orders()
            ->withCount('items')
            ->paginate(10);

        return view('account.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        $order->load(['items', 'statusHistories', 'payments']);

        return view('account.orders.show', compact('order'));
    }
}
