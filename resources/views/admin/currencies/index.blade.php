<x-admin-layout title="Currencies & Shipping" heading="Multi-Currency & Shipping Settings">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl">
        @foreach ($currencies as $currency)
            <form action="{{ route('admin.currencies.update', $currency) }}" method="POST" class="border border-luxe-border bg-white p-6 space-y-5">
                @csrf
                @method('PUT')

                <div class="flex items-center justify-between border-b border-luxe-border pb-4">
                    <div>
                        <h2 class="font-serif text-2xl">{{ $currency->name }} ({{ $currency->symbol }})</h2>
                        <p class="text-[11px] font-mono text-luxe-muted">ISO Code: {{ $currency->code }}</p>
                    </div>
                    @if ($currency->is_default)
                        <span class="px-2.5 py-1 bg-luxe-ink text-luxe-bg text-[10px] uppercase tracking-wider">Base Currency</span>
                    @endif
                </div>

                <div>
                    <label class="label-luxe">Exchange Rate from 1 INR</label>
                    <input type="number"
                           step="0.000001"
                           name="exchange_rate_from_inr"
                           value="{{ $currency->exchange_rate_from_inr }}"
                           @readonly($currency->code === 'INR')
                           class="input-luxe tabular-nums {{ $currency->code === 'INR' ? 'bg-luxe-surface' : '' }}">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label-luxe">Flat Shipping ({{ $currency->symbol }})</label>
                        <input type="number" step="0.01" name="shipping_flat_rate" value="{{ $currency->shipping_flat_rate }}" required class="input-luxe tabular-nums">
                    </div>
                    <div>
                        <label class="label-luxe">Free Threshold ({{ $currency->symbol }})</label>
                        <input type="number" step="0.01" name="free_shipping_threshold" value="{{ $currency->free_shipping_threshold }}" required class="input-luxe tabular-nums">
                    </div>
                </div>

                <button type="submit" class="btn-luxe w-full">Save {{ $currency->code }} Configuration</button>
            </form>
        @endforeach
    </div>
</x-admin-layout>
