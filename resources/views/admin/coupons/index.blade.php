<x-admin-layout title="Coupons & Privileges" heading="Promotional Codes">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 border border-luxe-border bg-white overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-luxe-border bg-luxe-surface/60 text-[10px] uppercase tracking-[0.18em] text-luxe-muted">
                    <tr>
                        <th class="px-5 py-3.5">Code</th>
                        <th class="px-5 py-3.5">Value</th>
                        <th class="px-5 py-3.5">Minimum</th>
                        <th class="px-5 py-3.5">Usage</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-luxe-border">
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td class="px-5 py-3.5 font-mono font-semibold">{{ $coupon->code }}</td>
                            <td class="px-5 py-3.5 tabular-nums">
                                {{ $coupon->type->value === 'percentage' ? $coupon->value . '%' : '₹' . number_format($coupon->value, 0) }}
                            </td>
                            <td class="px-5 py-3.5 tabular-nums text-luxe-muted">
                                ₹{{ number_format($coupon->min_order_inr, 0) }} / ${{ number_format($coupon->min_order_usd, 0) }}
                            </td>
                            <td class="px-5 py-3.5 tabular-nums">{{ $coupon->used_count }}{{ $coupon->usage_limit ? ' / '.$coupon->usage_limit : '' }}</td>
                            <td class="px-5 py-3.5">{{ $coupon->is_active ? 'Active' : 'Disabled' }}</td>
                            <td class="px-5 py-3.5 text-right space-x-3">
                                <form action="{{ route('admin.coupons.toggle', $coupon) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="underline cursor-pointer">{{ $coupon->is_active ? 'Disable' : 'Enable' }}</button>
                                </form>
                                <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-luxe-danger underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form action="{{ route('admin.coupons.store') }}" method="POST" class="lg:col-span-5 border border-luxe-border bg-white p-6 space-y-4 self-start">
            @csrf
            <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Create Privilege Code</h2>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label-luxe">Code</label>
                    <input type="text" name="code" placeholder="WINTER15" required class="input-luxe uppercase font-mono">
                </div>
                <div>
                    <label class="label-luxe">Discount Type</label>
                    <select name="type" class="input-luxe">
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed Amount</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="label-luxe">Description</label>
                <input type="text" name="description" class="input-luxe">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label-luxe">Value (% or INR ₹)</label>
                    <input type="number" step="0.01" name="value" required class="input-luxe tabular-nums">
                </div>
                <div>
                    <label class="label-luxe">Fixed USD ($) (Optional)</label>
                    <input type="number" step="0.01" name="value_usd" class="input-luxe tabular-nums">
                </div>
                <div>
                    <label class="label-luxe">Min Order (INR ₹)</label>
                    <input type="number" step="0.01" name="min_order_inr" value="0" class="input-luxe tabular-nums">
                </div>
                <div>
                    <label class="label-luxe">Min Order (USD $)</label>
                    <input type="number" step="0.01" name="min_order_usd" value="0" class="input-luxe tabular-nums">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label-luxe">Usage Cap</label>
                    <input type="number" name="usage_limit" placeholder="Unlimited" class="input-luxe tabular-nums">
                </div>
                <div>
                    <label class="label-luxe">Expires At</label>
                    <input type="date" name="expires_at" class="input-luxe">
                </div>
            </div>
            <button type="submit" class="btn-luxe w-full">Create Coupon</button>
        </form>
    </div>
</x-admin-layout>
