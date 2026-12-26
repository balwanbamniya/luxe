<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Computes executive dashboard KPIs, normalizing USD orders into INR via
     * each order's exchange_rate_snapshot for unified revenue reporting alongside
     * native per-currency totals.
     *
     * @return array<string, mixed>
     */
    public function dashboardMetrics(): array
    {
        $validOrdersQuery = Order::query()
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->where(function ($q) {
                $q->where('payment_status', PaymentStatus::Paid->value)
                    ->orWhere('payment_method', 'cod');
            });

        $inrRevenue = (float) (clone $validOrdersQuery)
            ->where('currency_code', 'INR')
            ->sum('grand_total');

        $usdOrders = (clone $validOrdersQuery)
            ->where('currency_code', 'USD')
            ->get(['grand_total', 'exchange_rate_snapshot']);

        $usdRevenue = (float) $usdOrders->sum('grand_total');
        $usdInInr = (float) $usdOrders->sum(function (Order $o) {
            $rate = $o->exchange_rate_snapshot > 0 ? (float) $o->exchange_rate_snapshot : 0.012;

            return (float) $o->grand_total / $rate;
        });

        $combinedRevenueInr = round($inrRevenue + $usdInInr, 2);
        $totalOrders = Order::count();
        $settledOrdersCount = (clone $validOrdersQuery)->count();
        $avgOrderValueInr = $settledOrdersCount > 0 ? round($combinedRevenueInr / $settledOrdersCount, 2) : 0.0;

        $totalCustomers = User::whereHas('role', fn ($q) => $q->where('slug', Role::CUSTOMER))->count();
        $activeProducts = Product::where('is_active', true)->count();

        $lowStockItems = Inventory::with(['variant.product'])
            ->whereRaw('(quantity - reserved_quantity) <= low_stock_threshold')
            ->orderByRaw('(quantity - reserved_quantity) ASC')
            ->take(8)
            ->get();

        $statusBreakdown = Order::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        // 14-day revenue trend (normalized to INR)
        $startDay = now()->subDays(13)->startOfDay();
        $recentOrders = (clone $validOrdersQuery)
            ->where('placed_at', '>=', $startDay)
            ->get(['placed_at', 'grand_total', 'currency_code', 'exchange_rate_snapshot']);

        $dailySeries = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->format('d M');
            $dailySeries[$date] = ['label' => $label, 'revenue_inr' => 0.0, 'orders' => 0];
        }

        foreach ($recentOrders as $ord) {
            $key = ($ord->placed_at ?? now())->format('Y-m-d');
            if (! isset($dailySeries[$key])) {
                continue;
            }
            $rate = $ord->exchange_rate_snapshot > 0 ? (float) $ord->exchange_rate_snapshot : 0.012;
            $valInr = $ord->currency_code === 'USD'
                ? ((float) $ord->grand_total / $rate)
                : (float) $ord->grand_total;

            $dailySeries[$key]['revenue_inr'] = round($dailySeries[$key]['revenue_inr'] + $valInr, 2);
            $dailySeries[$key]['orders']++;
        }

        $topProducts = OrderItem::query()
            ->select('product_name', DB::raw('SUM(quantity) as units_sold'), DB::raw('SUM(line_total) as raw_total'))
            ->whereHas('order', fn ($q) => $q->where('status', '!=', OrderStatus::Cancelled->value))
            ->groupBy('product_name')
            ->orderByDesc('units_sold')
            ->take(5)
            ->get();

        return [
            'combined_revenue_inr' => $combinedRevenueInr,
            'inr_revenue' => round($inrRevenue, 2),
            'usd_revenue' => round($usdRevenue, 2),
            'total_orders' => $totalOrders,
            'settled_orders_count' => $settledOrdersCount,
            'avg_order_value_inr' => $avgOrderValueInr,
            'total_customers' => $totalCustomers,
            'active_products' => $activeProducts,
            'low_stock_items' => $lowStockItems,
            'status_breakdown' => $statusBreakdown,
            'daily_series' => array_values($dailySeries),
            'top_products' => $topProducts,
        ];
    }

    /**
     * @return array{orders: Collection<int, Order>, summary: array<string, mixed>, by_category: Collection<int, object>}
     */
    public function salesReport(Carbon $from, Carbon $to): array
    {
        $orders = Order::with('items.product.category')
            ->whereBetween('placed_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->orderByDesc('placed_at')
            ->get();

        $inrGross = 0.0;
        $usdGross = 0.0;
        $normalizedInr = 0.0;
        $unitsSold = 0;

        foreach ($orders as $order) {
            $unitsSold += (int) $order->items->sum('quantity');
            if ($order->currency_code === 'USD') {
                $usdGross += (float) $order->grand_total;
                $rate = $order->exchange_rate_snapshot > 0 ? (float) $order->exchange_rate_snapshot : 0.012;
                $normalizedInr += (float) $order->grand_total / $rate;
            } else {
                $inrGross += (float) $order->grand_total;
                $normalizedInr += (float) $order->grand_total;
            }
        }

        $byCategory = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->whereBetween('orders.placed_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->where('orders.status', '!=', OrderStatus::Cancelled->value)
            ->select(
                DB::raw("COALESCE(categories.name, 'Uncategorized') as category_name"),
                DB::raw('SUM(order_items.quantity) as total_units'),
                DB::raw('COUNT(DISTINCT orders.id) as order_count')
            )
            ->groupBy('category_name')
            ->orderByDesc('total_units')
            ->get();

        return [
            'orders' => $orders,
            'summary' => [
                'order_count' => $orders->count(),
                'units_sold' => $unitsSold,
                'inr_gross' => round($inrGross, 2),
                'usd_gross' => round($usdGross, 2),
                'normalized_inr' => round($normalizedInr, 2),
            ],
            'by_category' => $byCategory,
        ];
    }
}
