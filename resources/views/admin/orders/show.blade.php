<x-admin-layout :title="'Order ' . $order->order_number" :heading="'Order ' . $order->order_number">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left: Items & Payment Ledger -->
        <div class="lg:col-span-8 space-y-6">
            <div class="border border-luxe-border bg-white p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-luxe-border pb-4">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Line Items ({{ $order->items->sum('quantity') }})</h2>
                    <span class="text-xs text-luxe-muted">Currency: <strong>{{ $order->currency_code }}</strong> (FX Snapshot: {{ $order->exchange_rate_snapshot }})</span>
                </div>

                <div class="divide-y divide-luxe-border text-xs">
                    @foreach ($order->items as $item)
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $item->image_url }}" alt="" class="w-12 h-16 object-cover bg-luxe-surface">
                                <div>
                                    <p class="font-medium">{{ $item->product_name }}</p>
                                    <p class="text-luxe-muted">{{ $item->color_name }} · Size {{ $item->size }} · Qty {{ $item->quantity }}</p>
                                    <p class="font-mono text-[10px] text-luxe-muted">{{ $item->sku }}</p>
                                </div>
                            </div>
                            <span class="font-medium tabular-nums">{{ $order->formatAmount($item->line_total) }}</span>
                        </div>
                    @endforeach
                </div>

                <dl class="pt-4 border-t border-luxe-border space-y-2 text-xs max-w-xs ml-auto">
                    <div class="flex justify-between"><dt class="text-luxe-muted">Subtotal</dt><dd class="tabular-nums">{{ $order->formatAmount($order->subtotal) }}</dd></div>
                    @if ($order->discount_total > 0)
                        <div class="flex justify-between text-luxe-success"><dt>Privilege ({{ $order->coupon_code }})</dt><dd class="tabular-nums">−{{ $order->formatAmount($order->discount_total) }}</dd></div>
                    @endif
                    <div class="flex justify-between"><dt class="text-luxe-muted">Shipping</dt><dd class="tabular-nums">{{ $order->formatAmount($order->shipping_total) }}</dd></div>
                    <div class="flex justify-between pt-2 border-t border-luxe-border font-semibold text-sm"><dt>Grand Total</dt><dd class="tabular-nums">{{ $order->formatAmount($order->grand_total) }}</dd></div>
                </dl>
            </div>

            <!-- Payment Audit Ledger -->
            <div class="border border-luxe-border bg-white p-6 space-y-4">
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Payment & Gateway Audit</h2>
                <div class="divide-y divide-luxe-border text-xs">
                    @forelse ($order->payments as $pay)
                        <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-medium uppercase">{{ $pay->gateway }} · <span class="font-mono">{{ $pay->status }}</span></p>
                                <p class="text-[11px] font-mono text-luxe-muted">
                                    Order ID: {{ $pay->razorpay_order_id ?? 'N/A' }} · Payment ID: {{ $pay->razorpay_payment_id ?? 'Pending' }}
                                </p>
                                @if ($pay->failure_reason)
                                    <p class="text-[11px] text-luxe-danger mt-0.5">Reason: {{ $pay->failure_reason }}</p>
                                @endif
                            </div>
                            <span class="tabular-nums font-medium">{{ $order->formatAmount($pay->amount) }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-luxe-muted">No gateway payment attempts recorded.</p>
                    @endforelse
                </div>
            </div>

            <!-- Timeline -->
            <x-status-timeline :order="$order" />
        </div>

        <!-- Right: Status Transition & Client Details -->
        <div class="lg:col-span-4 space-y-6">
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="border border-luxe-border bg-white p-6 space-y-4">
                @csrf
                @method('PATCH')
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Update Fulfillment Status</h2>

                <div>
                    <label class="label-luxe">Order Status</label>
                    <select name="status" class="input-luxe text-xs">
                        @foreach (\App\Enums\OrderStatus::cases() as $st)
                            <option value="{{ $st->value }}" @selected($order->status === $st)>{{ $st->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="label-luxe">Payment Status</label>
                    <select name="payment_status" class="input-luxe text-xs">
                        @foreach (\App\Enums\PaymentStatus::cases() as $pst)
                            <option value="{{ $pst->value }}" @selected($order->payment_status === $pst)>{{ $pst->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="label-luxe">Courier / Carrier Name</label>
                    <input type="text" name="carrier_name" value="{{ old('carrier_name', $order->carrier_name) }}" placeholder="DHL Express / BlueDart Air" class="input-luxe text-xs">
                </div>

                <div>
                    <label class="label-luxe">Tracking Number</label>
                    <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="AWB / Tracking ID" class="input-luxe text-xs font-mono">
                </div>

                <div>
                    <label class="label-luxe">Dispatch Log Note</label>
                    <input type="text" name="note" placeholder="Visible on client tracking timeline..." class="input-luxe text-xs">
                </div>

                <button type="submit" class="btn-luxe w-full">Commit Status Update</button>
            </form>

            <div class="border border-luxe-border bg-white p-6 space-y-3 text-xs">
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Shipping Destination</h2>
                @php $ship = $order->shipping_address_snapshot; @endphp
                <p class="font-medium">{{ $ship['full_name'] ?? '' }}</p>
                <p class="text-luxe-muted">{{ $ship['address_line_1'] ?? '' }}{{ !empty($ship['address_line_2']) ? ', '.$ship['address_line_2'] : '' }}</p>
                <p class="text-luxe-muted">{{ $ship['city'] ?? '' }}, {{ $ship['state'] ?? '' }} {{ $ship['postal_code'] ?? '' }} ({{ $ship['country_code'] ?? '' }})</p>
                <p class="text-luxe-muted">{{ $order->customer_email }} · {{ $ship['phone'] ?? '' }}</p>
            </div>
        </div>
    </div>
</x-admin-layout>
