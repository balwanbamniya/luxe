<x-app-layout :title="'Secure Checkout | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-10"
         x-data="{
            sameAsShipping: {{ old('billing_same_as_shipping', '1') ? 'true' : 'false' }},
            fillSaved(addr) {
                if (!addr) return;
                document.getElementById('shipping_full_name').value = addr.full_name || '';
                document.getElementById('shipping_phone').value = addr.phone || '';
                document.getElementById('shipping_address_line_1').value = addr.address_line_1 || '';
                document.getElementById('shipping_address_line_2').value = addr.address_line_2 || '';
                document.getElementById('shipping_city').value = addr.city || '';
                document.getElementById('shipping_state').value = addr.state || '';
                document.getElementById('shipping_postal_code').value = addr.postal_code || '';
                document.getElementById('shipping_country_code').value = addr.country_code || 'IN';
            }
         }">

        <div class="pb-8 border-b border-luxe-border flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="eyebrow-luxe">Atelier Dispatch</p>
                <h1 class="mt-2 font-serif text-4xl font-light">Checkout</h1>
            </div>
            <p class="text-xs text-luxe-muted">
                Checkout currency locked to <strong class="text-luxe-ink">{{ $cartSummary['currency_code'] }} ({{ $cartSummary['currency_symbol'] }})</strong>
            </p>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="pt-10 grid grid-cols-1 lg:grid-cols-12 gap-12">
            @csrf
            <input type="hidden" name="locked_currency" value="{{ $cartSummary['currency_code'] }}">

            <!-- LEFT: Client, Shipping, Billing & Payment Options -->
            <div class="lg:col-span-7 space-y-10">

                <!-- 1. Customer Contact -->
                <section class="border border-luxe-border bg-white p-6 sm:p-8 space-y-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">1. Client Contact</h2>
                        @guest
                            <a href="{{ route('login') }}" class="text-xs underline text-luxe-muted hover:text-luxe-ink">Have an account? Sign in</a>
                        @endguest
                    </div>
                    <div>
                        <label for="customer_email" class="label-luxe">Email for Order & Tracking Confirmation</label>
                        <input id="customer_email"
                               type="email"
                               name="customer_email"
                               value="{{ old('customer_email', auth()->user()?->email) }}"
                               required
                               class="input-luxe">
                        @error('customer_email') <p class="mt-1 text-xs text-luxe-danger">{{ $message }}</p> @enderror
                    </div>
                </section>

                <!-- 2. Shipping Address -->
                <section class="border border-luxe-border bg-white p-6 sm:p-8 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">2. Shipping Address</h2>
                        @if ($savedAddresses->isNotEmpty())
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] text-luxe-muted">Saved:</span>
                                @foreach ($savedAddresses as $addr)
                                    <button type="button"
                                            @click='fillSaved(@json($addr))'
                                            class="px-2.5 py-1 text-[10px] uppercase tracking-wider border border-luxe-border hover:border-luxe-ink cursor-pointer">
                                        {{ $addr->label ?: $addr->city }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="shipping_full_name" class="label-luxe">Recipient Full Name</label>
                            <input id="shipping_full_name" type="text" name="shipping_full_name"
                                   value="{{ old('shipping_full_name', $defaultAddress?->full_name ?? auth()->user()?->name) }}"
                                   required class="input-luxe">
                            @error('shipping_full_name') <p class="mt-1 text-xs text-luxe-danger">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="shipping_phone" class="label-luxe">Telephone</label>
                            <input id="shipping_phone" type="tel" name="shipping_phone"
                                   value="{{ old('shipping_phone', $defaultAddress?->phone ?? auth()->user()?->phone) }}"
                                   required class="input-luxe">
                            @error('shipping_phone') <p class="mt-1 text-xs text-luxe-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="shipping_address_line_1" class="label-luxe">Street Address</label>
                        <input id="shipping_address_line_1" type="text" name="shipping_address_line_1"
                               value="{{ old('shipping_address_line_1', $defaultAddress?->address_line_1) }}"
                               required class="input-luxe">
                        @error('shipping_address_line_1') <p class="mt-1 text-xs text-luxe-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="shipping_address_line_2" class="label-luxe">Apartment, Suite, Residence (Optional)</label>
                        <input id="shipping_address_line_2" type="text" name="shipping_address_line_2"
                               value="{{ old('shipping_address_line_2', $defaultAddress?->address_line_2) }}"
                               class="input-luxe">
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="col-span-1">
                            <label for="shipping_city" class="label-luxe">City</label>
                            <input id="shipping_city" type="text" name="shipping_city"
                                   value="{{ old('shipping_city', $defaultAddress?->city) }}"
                                   required class="input-luxe">
                        </div>
                        <div class="col-span-1">
                            <label for="shipping_state" class="label-luxe">State / Province</label>
                            <input id="shipping_state" type="text" name="shipping_state"
                                   value="{{ old('shipping_state', $defaultAddress?->state) }}"
                                   required class="input-luxe">
                        </div>
                        <div class="col-span-1">
                            <label for="shipping_postal_code" class="label-luxe">Postal Code</label>
                            <input id="shipping_postal_code" type="text" name="shipping_postal_code"
                                   value="{{ old('shipping_postal_code', $defaultAddress?->postal_code) }}"
                                   required class="input-luxe">
                        </div>
                        <div class="col-span-1">
                            <label for="shipping_country_code" class="label-luxe">Country</label>
                            <select id="shipping_country_code" name="shipping_country_code" class="input-luxe">
                                @foreach (['IN' => 'India (IN)', 'US' => 'United States (US)', 'GB' => 'United Kingdom (GB)', 'FR' => 'France (FR)', 'IT' => 'Italy (IT)', 'AE' => 'UAE (AE)'] as $cCode => $cName)
                                    <option value="{{ $cCode }}" @selected(old('shipping_country_code', $defaultAddress?->country_code ?? 'IN') === $cCode)>{{ $cName }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @auth
                        <label class="inline-flex items-center gap-2.5 text-xs text-luxe-muted cursor-pointer pt-1">
                            <input type="checkbox" name="save_address" value="1" class="accent-luxe-ink">
                            <span>Save this address to my LUXE address book</span>
                        </label>
                    @endauth
                </section>

                <!-- 3. Billing Address -->
                <section class="border border-luxe-border bg-white p-6 sm:p-8 space-y-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">3. Billing Address</h2>
                        <label class="inline-flex items-center gap-2 text-xs cursor-pointer">
                            <input type="hidden" name="billing_same_as_shipping" :value="sameAsShipping ? 1 : 0">
                            <input type="checkbox" x-model="sameAsShipping" class="accent-luxe-ink">
                            <span>Same as shipping address</span>
                        </label>
                    </div>

                    <div x-show="!sameAsShipping" x-cloak class="space-y-4 pt-3 border-t border-luxe-border">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="label-luxe">Billing Full Name</label>
                                <input type="text" name="billing_full_name" value="{{ old('billing_full_name') }}" class="input-luxe">
                            </div>
                            <div>
                                <label class="label-luxe">Billing Telephone</label>
                                <input type="tel" name="billing_phone" value="{{ old('billing_phone') }}" class="input-luxe">
                            </div>
                        </div>
                        <div>
                            <label class="label-luxe">Billing Street Address</label>
                            <input type="text" name="billing_address_line_1" value="{{ old('billing_address_line_1') }}" class="input-luxe">
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div>
                                <label class="label-luxe">City</label>
                                <input type="text" name="billing_city" value="{{ old('billing_city') }}" class="input-luxe">
                            </div>
                            <div>
                                <label class="label-luxe">State</label>
                                <input type="text" name="billing_state" value="{{ old('billing_state') }}" class="input-luxe">
                            </div>
                            <div>
                                <label class="label-luxe">Postal Code</label>
                                <input type="text" name="billing_postal_code" value="{{ old('billing_postal_code') }}" class="input-luxe">
                            </div>
                            <div>
                                <label class="label-luxe">Country</label>
                                <select name="billing_country_code" class="input-luxe">
                                    <option value="IN">India</option>
                                    <option value="US">United States</option>
                                    <option value="GB">United Kingdom</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 4. Payment Method -->
                <section class="border border-luxe-border bg-white p-6 sm:p-8 space-y-4">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">4. Payment Method</h2>

                    <label class="flex items-start gap-3.5 p-4 border border-luxe-ink bg-luxe-bg/40 cursor-pointer">
                        <input type="radio" name="payment_method" value="razorpay" checked class="mt-1 accent-luxe-ink">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.14em]">Razorpay Secure Checkout (Test Mode)</p>
                            <p class="mt-1 text-xs text-luxe-muted">Pay with Credit/Debit Cards, UPI, NetBanking, or International Cards with server-side cryptographic signature verification.</p>
                        </div>
                    </label>

                    <label class="flex items-start gap-3.5 p-4 border border-luxe-border hover:border-luxe-ink transition-colors cursor-pointer">
                        <input type="radio" name="payment_method" value="cod" class="mt-1 accent-luxe-ink">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.14em]">Cash / Card on Delivery</p>
                            <p class="mt-1 text-xs text-luxe-muted">Settle payment upon white-glove courier arrival.</p>
                        </div>
                    </label>

                    <div class="pt-2">
                        <label for="notes" class="label-luxe">Atelier Gift Note or Delivery Instructions (Optional)</label>
                        <textarea id="notes" name="notes" rows="2" placeholder="Optional complimentary gift card message or concierge instructions..." class="input-luxe text-xs">{{ old('notes') }}</textarea>
                    </div>
                </section>
            </div>

            <!-- RIGHT: Locked Order Summary -->
            <aside class="lg:col-span-5">
                <div class="lg:sticky lg:top-28 border border-luxe-border bg-white p-6 sm:p-8 space-y-6">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.22em]">Order Summary</h2>

                    <ul class="divide-y divide-luxe-border max-h-96 overflow-y-auto">
                        @foreach ($cartSummary['items'] as $item)
                            <li class="py-3.5 first:pt-0 flex gap-4">
                                <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-16 h-22 object-cover bg-luxe-surface shrink-0">
                                <div class="flex-1 text-xs">
                                    <p class="font-medium text-luxe-ink">{{ $item['name'] }}</p>
                                    <p class="mt-0.5 text-luxe-muted">{{ $item['color_name'] }} · Size {{ $item['size'] }} · Qty {{ $item['quantity'] }}</p>
                                </div>
                                <span class="text-xs font-medium tabular-nums">{{ $item['line_total_formatted'] }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="space-y-3 text-xs border-t border-luxe-border pt-5">
                        <div class="flex justify-between">
                            <dt class="text-luxe-muted">Subtotal</dt>
                            <dd class="tabular-nums">{{ $cartSummary['subtotal_formatted'] }}</dd>
                        </div>
                        @if ($cartSummary['discount_total'] > 0)
                            <div class="flex justify-between text-luxe-success">
                                <dt>Privilege ({{ $cartSummary['coupon_code'] }})</dt>
                                <dd class="tabular-nums">−{{ $cartSummary['discount_formatted'] }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <dt class="text-luxe-muted">Express Shipping</dt>
                            <dd class="tabular-nums">{{ $cartSummary['shipping_formatted'] }}</dd>
                        </div>
                        <div class="pt-4 border-t border-luxe-border flex justify-between text-base font-medium">
                            <dt>Total Payable ({{ $cartSummary['currency_code'] }})</dt>
                            <dd class="tabular-nums">{{ $cartSummary['grand_total_formatted'] }}</dd>
                        </div>
                    </dl>

                    <button type="submit" class="btn-luxe w-full py-4">
                        Place Order & Continue to Payment
                    </button>
                </div>
            </aside>
        </form>
    </div>
</x-app-layout>
