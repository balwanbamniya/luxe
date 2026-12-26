<x-app-layout :title="'Order ' . $order->order_number . ' Tracking | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <x-account-nav />

            <div class="lg:col-span-9 space-y-8">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-luxe-border pb-6">
                    <div>
                        <a href="{{ route('account.orders') }}" class="text-[11px] uppercase tracking-[0.18em] text-luxe-muted hover:text-luxe-ink">← Back to Orders</a>
                        <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-light">Order {{ $order->order_number }}</h1>
                        <p class="mt-1 text-xs text-luxe-muted">Placed on {{ $order->placed_at?->format('d F Y, H:i') }} · Currency: {{ $order->currency_code }}</p>
                    </div>

                    @if ($order->payment_method === \App\Enums\PaymentMethod::Razorpay && $order->payment_status !== \App\Enums\PaymentStatus::Paid && $order->status !== \App\Enums\OrderStatus::Cancelled)
                        <a href="{{ route('checkout.payment', $order->order_number) }}" class="btn-luxe">
                            Complete Razorpay Payment
                        </a>
                    @endif
                </div>

                <!-- 7-Stage Order Progress Timeline -->
                <x-status-timeline :order="$order" />

                <!-- Ordered Garments -->
                <div class="border border-luxe-border bg-white p-6 sm:p-8 space-y-6">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Ordered Pieces</h2>

                    <div class="divide-y divide-luxe-border">
                        @foreach ($order->items as $item)
                            <div class="py-4 flex items-center justify-between gap-4 text-xs">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-16 h-20 object-cover bg-luxe-surface">
                                    <div>
                                        @if ($item->product_slug)
                                            <a href="{{ route('product.show', $item->product_slug) }}" class="font-medium text-sm hover:underline">{{ $item->product_name }}</a>
                                        @else
                                            <p class="font-medium text-sm">{{ $item->product_name }}</p>
                                        @endif
                                        <p class="text-luxe-muted mt-0.5">{{ $item->color_name }} · Size {{ $item->size }} · Qty {{ $item->quantity }}</p>
                                        <p class="font-mono text-[10px] text-luxe-muted">SKU: {{ $item->sku }}</p>
                                    </div>
                                </div>
                                <span class="font-medium tabular-nums">{{ $order->formatAmount($item->line_total) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-luxe-border text-xs">
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.2em] text-luxe-muted mb-2">Shipping Address</p>
                            @php $s = $order->shipping_address_snapshot; @endphp
                            <p class="font-medium">{{ $s['full_name'] ?? '' }}</p>
                            <p class="text-luxe-muted">{{ $s['address_line_1'] ?? '' }}{{ !empty($s['address_line_2']) ? ', '.$s['address_line_2'] : '' }}</p>
                            <p class="text-luxe-muted">{{ $s['city'] ?? '' }}, {{ $s['state'] ?? '' }} {{ $s['postal_code'] ?? '' }} ({{ $s['country_code'] ?? '' }})</p>
                            <p class="text-luxe-muted">{{ $s['phone'] ?? '' }}</p>
                        </div>

                        <dl class="space-y-2">
                            <div class="flex justify-between">
                                <dt class="text-luxe-muted">Subtotal</dt>
                                <dd class="tabular-nums">{{ $order->formatAmount($order->subtotal) }}</dd>
                            </div>
                            @if ($order->discount_total > 0)
                                <div class="flex justify-between text-luxe-success">
                                    <dt>Privilege ({{ $order->coupon_code }})</dt>
                                    <dd class="tabular-nums">−{{ $order->formatAmount($order->discount_total) }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <dt class="text-luxe-muted">Shipping</dt>
                                <dd class="tabular-nums">{{ $order->shipping_total <= 0 ? 'Complimentary' : $order->formatAmount($order->shipping_total) }}</dd>
                            </div>
                            <div class="pt-3 border-t border-luxe-border flex justify-between text-sm font-semibold">
                                <dt>Grand Total ({{ $order->currency_code }})</dt>
                                <dd class="tabular-nums">{{ $order->formatAmount($order->grand_total) }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
