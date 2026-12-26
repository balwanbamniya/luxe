<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index(): View
    {
        $addresses = Auth::user()->addresses()->get();

        return view('account.addresses', compact('addresses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAddress($request);
        $user = Auth::user();

        $isDefault = $request->boolean('is_default') || ! $user->addresses()->exists();
        if ($isDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create(array_merge($validated, [
            'is_default' => $isDefault,
        ]));

        return back()->with('success', 'Address saved to your address book.');
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        abort_unless($address->user_id === Auth::id(), 403);
        $validated = $this->validateAddress($request);

        if ($request->boolean('is_default')) {
            Auth::user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            $validated['is_default'] = true;
        }

        $address->update($validated);

        return back()->with('success', 'Address updated.');
    }

    public function makeDefault(Address $address): RedirectResponse
    {
        abort_unless($address->user_id === Auth::id(), 403);

        Auth::user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Default delivery address updated.');
    }

    public function destroy(Address $address): RedirectResponse
    {
        abort_unless($address->user_id === Auth::id(), 403);
        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            Auth::user()->addresses()->first()?->update(['is_default' => true]);
        }

        return back()->with('success', 'Address removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateAddress(Request $request): array
    {
        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:50'],
            'type' => ['nullable', 'string', 'in:shipping,billing'],
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line_1' => ['required', 'string', 'max:200'],
            'address_line_2' => ['nullable', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:24'],
            'country_code' => ['required', 'string', 'size:2'],
        ]);

        $validated['type'] = $validated['type'] ?? 'shipping';
        $validated['country_code'] = strtoupper($validated['country_code']);

        return $validated;
    }
}
