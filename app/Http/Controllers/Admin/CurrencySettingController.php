<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CurrencySetting;
use App\Services\CurrencyService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CurrencySettingController extends Controller
{
    public function __construct(
        private readonly CurrencyService $currencyService,
    ) {}

    public function index(): View
    {
        $currencies = CurrencySetting::orderByDesc('is_default')->get();

        return view('admin.currencies.index', compact('currencies'));
    }

    public function update(Request $request, CurrencySetting $currencySetting): RedirectResponse
    {
        $validated = $request->validate([
            'exchange_rate_from_inr' => ['required', 'numeric', 'min:0.000001', 'max:1000'],
            'shipping_flat_rate' => ['required', 'numeric', 'min:0'],
            'free_shipping_threshold' => ['required', 'numeric', 'min:0'],
        ]);

        $rate = $currencySetting->code === 'INR'
            ? 1.000000
            : (float) $validated['exchange_rate_from_inr'];

        $currencySetting->update([
            'exchange_rate_from_inr' => $rate,
            'shipping_flat_rate' => (float) $validated['shipping_flat_rate'],
            'free_shipping_threshold' => (float) $validated['free_shipping_threshold'],
        ]);

        $this->currencyService->clearCache();

        return back()->with('success', "{$currencySetting->code} rate and shipping rules updated.");
    }
}
