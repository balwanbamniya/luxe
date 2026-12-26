<x-app-layout :title="'Saved Addresses | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <x-account-nav />

            <div class="lg:col-span-9 space-y-10">
                <div class="flex items-end justify-between border-b border-luxe-border pb-6">
                    <div>
                        <p class="eyebrow-luxe">Delivery Book</p>
                        <h1 class="mt-1 font-serif text-3xl sm:text-4xl font-light">Saved Addresses</h1>
                    </div>
                </div>

                @if ($addresses->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($addresses as $address)
                            <div class="border border-luxe-border bg-white p-6 flex flex-col justify-between space-y-4">
                                <div class="text-xs space-y-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-[10px] uppercase tracking-[0.18em] font-semibold">{{ $address->label ?: 'Saved Address' }}</span>
                                        @if ($address->is_default)
                                            <span class="px-2 py-0.5 bg-luxe-ink text-luxe-bg text-[9px] uppercase tracking-[0.18em]">Default</span>
                                        @endif
                                    </div>
                                    <p class="font-medium text-sm">{{ $address->full_name }}</p>
                                    <p class="text-luxe-muted">{{ $address->address_line_1 }}{{ $address->address_line_2 ? ', '.$address->address_line_2 : '' }}</p>
                                    <p class="text-luxe-muted">{{ $address->city }}, {{ $address->state }} {{ $address->postal_code }} · {{ $address->country_code }}</p>
                                    <p class="text-luxe-muted">{{ $address->phone }}</p>
                                </div>

                                <div class="pt-3 border-t border-luxe-border flex items-center gap-4 text-[11px] uppercase tracking-[0.16em]">
                                    @unless ($address->is_default)
                                        <form action="{{ route('account.addresses.default', $address) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="underline cursor-pointer">Set Default</button>
                                        </form>
                                    @endunless
                                    <form action="{{ route('account.addresses.destroy', $address) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-luxe-muted hover:text-luxe-danger underline cursor-pointer">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Add New Address -->
                <form action="{{ route('account.addresses.store') }}" method="POST" class="border border-luxe-border bg-white p-6 sm:p-8 space-y-5">
                    @csrf
                    <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Add New Delivery Address</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="label-luxe">Address Label</label>
                            <input type="text" name="label" placeholder="Home, Residence, Studio" class="input-luxe">
                        </div>
                        <div>
                            <label class="label-luxe">Full Name</label>
                            <input type="text" name="full_name" value="{{ auth()->user()->name }}" required class="input-luxe">
                        </div>
                        <div>
                            <label class="label-luxe">Telephone</label>
                            <input type="tel" name="phone" value="{{ auth()->user()->phone }}" required class="input-luxe">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="label-luxe">Street Address</label>
                            <input type="text" name="address_line_1" required class="input-luxe">
                        </div>
                        <div>
                            <label class="label-luxe">Suite / Residence (Optional)</label>
                            <input type="text" name="address_line_2" class="input-luxe">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="label-luxe">City</label>
                            <input type="text" name="city" required class="input-luxe">
                        </div>
                        <div>
                            <label class="label-luxe">State</label>
                            <input type="text" name="state" required class="input-luxe">
                        </div>
                        <div>
                            <label class="label-luxe">Postal Code</label>
                            <input type="text" name="postal_code" required class="input-luxe">
                        </div>
                        <div>
                            <label class="label-luxe">Country</label>
                            <select name="country_code" class="input-luxe">
                                <option value="IN">India (IN)</option>
                                <option value="US">United States (US)</option>
                                <option value="GB">United Kingdom (GB)</option>
                                <option value="FR">France (FR)</option>
                                <option value="IT">Italy (IT)</option>
                            </select>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-luxe-muted cursor-pointer">
                        <input type="checkbox" name="is_default" value="1" class="accent-luxe-ink">
                        <span>Set as default shipping address</span>
                    </label>

                    <div>
                        <button type="submit" class="btn-luxe">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
