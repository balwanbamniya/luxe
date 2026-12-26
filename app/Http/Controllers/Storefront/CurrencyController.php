<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\CurrencyService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function __construct(
        private readonly CurrencyService $currencyService,
        private readonly CartService $cartService,
    ) {}

    public function switch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'currency' => ['required', 'string', 'in:INR,USD'],
        ]);

        $refererPath = (string) parse_url((string) $request->headers->get('referer', ''), PHP_URL_PATH);
        $isCheckoutContext = str_starts_with($refererPath, '/checkout');

        try {
            $setting = $this->currencyService->switchCurrency($validated['currency'], $isCheckoutContext);
            $this->cartService->syncCartCurrency($setting->code);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back();
    }
}
