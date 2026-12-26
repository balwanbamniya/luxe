<x-app-layout :title="'Order Confirmed — ' . $order->order_number . ' | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-10 pt-14 space-y-10">
        <div class="border border-luxe-border bg-white p-8 sm:p-12 text-center space-y-4">
            <p class="eyebrow-luxe text-luxe-success">Atelier Confirmation</p>
            <h1 class="font-serif text-4xl sm:text-5xl font-light">Thank You, {{ $order->customer_name }}</h1>
            <p class="text-xs sm:text-sm text-luxe-muted max-w-lg mx-auto leading-relaxed">
                Your order <strong class="font-mono text-luxe-ink">{{ $order->order_number }}</strong> has been received. A confirmation dispatch note has been recorded for <span class="text-luxe-ink">{{ $order->customer_email }}</span>.
            </p>
            <div class="pt-4 flex flex-wrap justify-center gap-4">
                @auth
                    <a href="{{ route('account.orders.show', $order->order_number) }}" class="btn-luxe">
                        Track Your Order
                    </a>
                @endauth
                <a href="{{ route('shop.index') }}" class="btn-luxe-outline">
                    Continue Exploring
                </a>
            </div>
        </div>

        <!-- 7-Stage Visual Order Tracking Progress -->
        <x-status-timeline :order="$order" />

        <!-- Order Financial & Item Breakdown -->
        <div class="border border-luxe-border bg-white p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-luxe-border">
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Order Summary</h2>
                <div class="text-xs text-luxe-muted">
                    Payment: <span class="font-medium text-luxe-ink">{{ $order->payment_method->label() }}</span>
                    · <span class="uppercase text-[10px] px-2 py-0.5 border {{ $order->payment_status->badgeClasses() }}">{{ $order->payment_status->label() }}</span>
                </div>
            </div>

            <div class="divide-y divide-luxe-border">
                @foreach ($order->items as $item)
                    <div class="py-4 flex items-center justify-between gap-4 text-xs">
                        <div class="flex items-center gap-4">
                            <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-14 h-18 object-cover bg-luxe-surface">
                            <div>
                                <p class="font-medium text-luxe-ink">{{ $item->product_name }}</p>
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
                    <p class="text-[10px] uppercase tracking-[0.2em] text-luxe-muted mb-2">Delivery Destination</p>
                    @php $ship = $order->shipping_address_snapshot; @endphp
                    <p class="font-medium">{{ $ship['full_name'] ?? '' }}</p>
                    <p class="text-luxe-muted mt-0.5">{{ $ship['address_line_1'] ?? '' }}{{ !empty($ship['address_line_2']) ? ', '.$ship['address_line_2'] : '' }}</p>
                    <p class="text-luxe-muted">{{ $ship['city'] ?? '' }}, {{ $ship['state'] ?? '' }} {{ $ship['postal_code'] ?? '' }} ({{ $ship['country_code'] ?? '' }})</p>
                    <p class="text-luxe-muted mt-0.5">{{ $ship['phone'] ?? '' }}</p>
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
</x-app-layout>
