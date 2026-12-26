<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analyticsService,
    ) {}

    public function index(Request $request): View
    {
        [$from, $to] = $this->resolveWindow($request);
        $report = $this->analyticsService->salesReport($from, $to);

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'report' => $report,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        [$from, $to] = $this->resolveWindow($request);
        $report = $this->analyticsService->salesReport($from, $to);
        $filename = 'luxe-sales-report-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'Order Number',
                'Date Placed',
                'Customer Name',
                'Customer Email',
                'Status',
                'Payment Method',
                'Payment Status',
                'Currency',
                'Subtotal',
                'Discount',
                'Shipping',
                'Grand Total',
            ]);

            foreach ($report['orders'] as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->placed_at?->format('Y-m-d H:i:s'),
                    $order->customer_name,
                    $order->customer_email,
                    $order->status->value,
                    $order->payment_method->value,
                    $order->payment_status->value,
                    $order->currency_code,
                    number_format($order->subtotal, 2, '.', ''),
                    number_format($order->discount_total, 2, '.', ''),
                    number_format($order->shipping_total, 2, '.', ''),
                    number_format($order->grand_total, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolveWindow(Request $request): array
    {
        $from = $request->filled('from')
            ? Carbon::parse((string) $request->input('from'))
            : now()->subDays(30);

        $to = $request->filled('to')
            ? Carbon::parse((string) $request->input('to'))
            : now();

        if ($from->greaterThan($to)) {
            [$from, $to] = [$to, $from];
        }

        return [$from, $to];
    }
}
