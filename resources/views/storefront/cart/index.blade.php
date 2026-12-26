<x-app-layout :title="'Shopping Bag | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-12">
        <div class="pb-8 border-b border-luxe-border flex items-end justify-between">
            <div>
                <p class="eyebrow-luxe">Your Selection</p>
                <h1 class="mt-2 font-serif text-4xl sm:text-5xl font-light">Shopping Bag</h1>
            </div>
            <p class="text-xs uppercase tracking-[0.18em] text-luxe-muted tabular-nums">
                {{ $cartSummary['item_count'] }} {{ $cartSummary['item_count'] === 1 ? 'Piece' : 'Pieces' }} · {{ $cartSummary['currency_code'] }}
            </p>
        </div>

        @if (empty($cartSummary['items']))
            <div class="py-24 text-center space-y-6">
                <p class="font-serif text-3xl font-light italic text-luxe-muted">Your shopping bag is currently empty.</p>
                <a href="{{ route('shop.index') }}" class="btn-luxe">
                    Explore Collection
                </a>
            </div>
        @else
            <div class="pt-10 grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Line Items -->
                <div class="lg:col-span-8 divide-y divide-luxe-border border-b border-luxe-border">
                    @foreach ($cartSummary['items'] as $item)
                        <div class="py-6 first:pt-0 flex flex-col sm:flex-row gap-6">
                            <a href="{{ $item['url'] }}" class="w-28 aspect-[3/4] bg-luxe-surface shrink-0 overflow-hidden block">
                                <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                            </a>

                            <div class="flex-1 flex flex-col justify-between">
                                <div class="flex justify-between items-start gap-4">
                                    <div>
                                        <h2 class="text-base font-normal hover:underline">
                                            <a href="{{ $item['url'] }}">{{ $item['name'] }}</a>
                                        </h2>
                                        <p class="mt-1 text-xs text-luxe-muted">
                                            Colour: {{ $item['color_name'] }} · Size: {{ $item['size'] }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] font-mono text-luxe-muted">SKU: {{ $item['sku'] }}</p>
                                    </div>
                                    <p class="text-sm font-medium tabular-nums">{{ $item['line_total_formatted'] }}</p>
                                </div>

                                <div class="mt-4 flex items-center justify-between">
                                    <form action="{{ route('cart.items.update', $item['id']) }}" method="POST" class="inline-flex items-center border border-luxe-border bg-white">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" class="w-8 h-8 text-xs hover:bg-luxe-surface cursor-pointer">−</button>
                                        <span class="w-10 text-center text-xs tabular-nums">{{ $item['quantity'] }}</span>
                                        <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="w-8 h-8 text-xs hover:bg-luxe-surface cursor-pointer">+</button>
                                    </form>

                                    <form action="{{ route('cart.items.destroy', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs uppercase tracking-[0.16em] text-luxe-muted hover:text-luxe-danger underline underline-offset-4 cursor-pointer">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Bag Summary -->
                <aside class="lg:col-span-4">
                    <div class="border border-luxe-border bg-white p-6 sm:p-8 space-y-6">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.22em]">Order Summary</h2>

                        <!-- Coupon -->
                        @if ($cartSummary['coupon_code'])
                            <div class="flex items-center justify-between bg-luxe-surface px-4 py-3 text-xs">
                                <span>Code <strong>{{ $cartSummary['coupon_code'] }}</strong> applied</span>
                                <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="uppercase text-[10px] tracking-wider underline cursor-pointer">Remove</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="text"
                                       name="code"
                                       placeholder="Privilege code (LUXE10)"
                                       class="input-luxe py-2.5 text-xs uppercase tracking-wider">
                                <button type="submit" class="btn-luxe-outline px-4 py-2.5">Apply</button>
                            </form>
                        @endif

                        <dl class="space-y-3 text-xs border-t border-luxe-border pt-5">
                            <div class="flex justify-between">
                                <dt class="text-luxe-muted">Subtotal</dt>
                                <dd class="tabular-nums font-medium">{{ $cartSummary['subtotal_formatted'] }}</dd>
                            </div>
                            @if ($cartSummary['discount_total'] > 0)
                                <div class="flex justify-between text-luxe-success">
                                    <dt>Privilege Reduction ({{ $cartSummary['coupon_code'] }})</dt>
                                    <dd class="tabular-nums">−{{ $cartSummary['discount_formatted'] }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <dt class="text-luxe-muted">Express Shipping</dt>
                                <dd class="tabular-nums">{{ $cartSummary['shipping_formatted'] }}</dd>
                            </div>
                            <div class="pt-4 border-t border-luxe-border flex justify-between text-base font-medium">
                                <dt>Grand Total ({{ $cartSummary['currency_code'] }})</dt>
                                <dd class="tabular-nums">{{ $cartSummary['grand_total_formatted'] }}</dd>
                            </div>
                        </dl>

                        <a href="{{ route('checkout.index') }}" class="btn-luxe w-full py-4">
                            Proceed to Checkout
                        </a>

                        <p class="text-[11px] text-luxe-muted text-center">
                            Secured by Razorpay · 30-Day Complimentary Returns
                        </p>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</x-app-layout>
