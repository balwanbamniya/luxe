<x-app-layout :title="'Complete Razorpay Payment | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 pt-16 pb-12"
         x-data="{
            simulatorOpen: false,
            processing: false,
            statusMessage: '',
            errorMessage: '',

            async postJson(url, payload) {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json().catch(() => ({}));
                return { ok: res.ok, data };
            },

            openCheckout() {
                this.errorMessage = '';
                @if ($isSandboxSimulator)
                    this.simulatorOpen = true;
                @else
                    this.launchLiveRazorpay();
                @endif
            },

            launchLiveRazorpay() {
                if (typeof Razorpay === 'undefined') {
                    this.errorMessage = 'Razorpay Checkout SDK could not be loaded. Check your network connection.';
                    return;
                }
                const rzp = new Razorpay({
                    key: @js($razorpayKeyId),
                    amount: {{ (int) $payment->amount_minor }},
                    currency: @js($order->currency_code),
                    name: 'LUXE Atelier',
                    description: 'Order ' + @js($order->order_number),
                    order_id: @js($payment->razorpay_order_id),
                    prefill: {
                        name: @js($order->customer_name),
                        email: @js($order->customer_email),
                        contact: @js($order->customer_phone),
                    },
                    theme: { color: '#0F0F0E' },
                    handler: async (response) => {
                        this.processing = true;
                        const { ok, data } = await this.postJson(@js(route('checkout.razorpay.verify', $order->order_number)), {
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_signature: response.razorpay_signature,
                            amount_minor: {{ (int) $payment->amount_minor }},
                        });
                        this.processing = false;
                        if (ok && data.redirect_url) {
                            window.location.href = data.redirect_url;
                        } else {
                            this.errorMessage = data.message || 'Payment verification failed.';
                        }
                    },
                    modal: {
                        ondismiss: async () => {
                            const { data } = await this.postJson(@js(route('checkout.razorpay.failed', $order->order_number)), {
                                razorpay_order_id: @js($payment->razorpay_order_id),
                                cancelled: true,
                            });
                            this.statusMessage = data.message || 'Payment window closed.';
                        }
                    }
                });
                rzp.on('payment.failed', async (resp) => {
                    const reason = resp.error?.description || 'Card authorization failed.';
                    await this.postJson(@js(route('checkout.razorpay.failed', $order->order_number)), {
                        razorpay_order_id: @js($payment->razorpay_order_id),
                        reason: reason,
                        cancelled: false,
                    });
                    this.errorMessage = reason;
                });
                rzp.open();
            },

            async simulateSuccess() {
                this.processing = true;
                this.errorMessage = '';
                const authRes = await this.postJson(@js(route('checkout.razorpay.sandbox', $order->order_number)), {
                    razorpay_order_id: @js($payment->razorpay_order_id),
                });
                if (!authRes.ok) {
                    this.processing = false;
                    this.errorMessage = authRes.data.message || 'Sandbox authorization failed.';
                    return;
                }
                const verifyRes = await this.postJson(@js(route('checkout.razorpay.verify', $order->order_number)), authRes.data);
                this.processing = false;
                if (verifyRes.ok && verifyRes.data.redirect_url) {
                    window.location.href = verifyRes.data.redirect_url;
                } else {
                    this.errorMessage = verifyRes.data.message || 'Server signature verification rejected payment.';
                }
            },

            async simulateFailure(cancelled = false) {
                this.processing = true;
                const res = await this.postJson(@js(route('checkout.razorpay.failed', $order->order_number)), {
                    razorpay_order_id: @js($payment->razorpay_order_id),
                    reason: cancelled ? 'Client cancelled Razorpay test checkout.' : 'Simulated bank decline (Insufficient funds / 3DS failure).',
                    cancelled: cancelled,
                });
                this.processing = false;
                this.simulatorOpen = false;
                if (cancelled) {
                    this.statusMessage = res.data.message;
                } else {
                    this.errorMessage = res.data.message;
                }
            }
         }">

        @unless ($isSandboxSimulator)
            @push('scripts')
                <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
            @endpush
        @endunless

        <div class="border border-luxe-border bg-white p-8 sm:p-10 space-y-6">
            <div class="text-center border-b border-luxe-border pb-6">
                <p class="eyebrow-luxe">Razorpay Secure Gateway (Test Mode)</p>
                <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-light">Complete Your Payment</h1>
                <p class="mt-2 text-xs text-luxe-muted">Order Reference: <span class="font-mono text-luxe-ink">{{ $order->order_number }}</span></p>
            </div>

            <div x-show="errorMessage" x-cloak class="border border-rose-300 bg-rose-50 px-4 py-3 text-xs text-rose-900" x-text="errorMessage"></div>
            <div x-show="statusMessage" x-cloak class="border border-amber-300 bg-amber-50 px-4 py-3 text-xs text-amber-900" x-text="statusMessage"></div>

            <dl class="space-y-2.5 text-xs">
                <div class="flex justify-between">
                    <dt class="text-luxe-muted">Client</dt>
                    <dd class="font-medium">{{ $order->customer_name }} ({{ $order->customer_email }})</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-luxe-muted">Gateway Order ID</dt>
                    <dd class="font-mono">{{ $payment->razorpay_order_id }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-luxe-muted">Locked Currency</dt>
                    <dd class="font-medium">{{ $order->currency_code }}</dd>
                </div>
                <div class="pt-3 border-t border-luxe-border flex justify-between text-base font-medium">
                    <dt>Amount Payable</dt>
                    <dd class="tabular-nums">{{ $order->formatAmount($order->grand_total) }}</dd>
                </div>
            </dl>

            <button type="button"
                    @click="openCheckout()"
                    :disabled="processing"
                    class="btn-luxe w-full py-4">
                <span x-show="!processing">Pay {{ $order->formatAmount($order->grand_total) }} with Razorpay</span>
                <span x-show="processing" x-cloak>Verifying Cryptographic Signature...</span>
            </button>

            <p class="text-[11px] text-luxe-muted text-center">
                256-bit TLS · Server-side HMAC-SHA256 signature & amount verification
            </p>
        </div>

        @if ($isSandboxSimulator)
            <!-- Non-Production Razorpay Test Simulator Modal -->
            <div x-show="simulatorOpen"
                 x-cloak
                 class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
                <div class="w-full max-w-md bg-white border border-luxe-ink shadow-2xl overflow-hidden">
                    <div class="bg-luxe-ink text-luxe-bg px-6 py-5 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.2em] text-stone-400">Razorpay Test Mode</p>
                            <h2 class="font-serif text-2xl font-light">LUXE Atelier Checkout</h2>
                        </div>
                        <span class="text-sm font-medium tabular-nums">{{ $order->formatAmount($order->grand_total) }}</span>
                    </div>

                    <div class="p-6 space-y-5 text-xs">
                        <div class="bg-luxe-surface p-3.5 space-y-1">
                            <p class="font-medium text-luxe-ink">Test Payment Sandbox</p>
                            <p class="text-luxe-muted leading-relaxed">
                                Exercises the full server-side HMAC-SHA256 signature verification, amount validation, row-locking idempotency guard, and inventory deduction flow.
                            </p>
                        </div>

                        <div class="space-y-2.5">
                            <button type="button"
                                    @click="simulateSuccess()"
                                    :disabled="processing"
                                    class="btn-luxe w-full py-3.5">
                                Authorize Test Payment (Success)
                            </button>

                            <button type="button"
                                    @click="simulateFailure(false)"
                                    :disabled="processing"
                                    class="w-full py-3 border border-rose-800 text-rose-900 text-[11px] uppercase tracking-[0.18em] hover:bg-rose-50 transition-colors cursor-pointer">
                                Simulate Failed Card Authorization
                            </button>

                            <button type="button"
                                    @click="simulateFailure(true)"
                                    :disabled="processing"
                                    class="w-full py-2.5 text-[11px] uppercase tracking-[0.18em] text-luxe-muted hover:text-luxe-ink cursor-pointer">
                                Cancel & Close Window
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
