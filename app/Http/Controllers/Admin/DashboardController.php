<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\AnalyticsService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analyticsService,
    ) {}

    public function index(): View
    {
        $metrics = $this->analyticsService->dashboardMetrics();
        $recentOrders = Order::with('user')
            ->latest('placed_at')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('metrics', 'recentOrders'));
    }
}
