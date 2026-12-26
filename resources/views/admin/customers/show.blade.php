<x-admin-layout :title="$customer->name" :heading="'Client Profile: ' . $customer->name">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-4 border border-luxe-border bg-white p-6 space-y-4 self-start text-xs">
            <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Account Summary</h2>
            <p><strong>Email:</strong> {{ $customer->email }}</p>
            <p><strong>Phone:</strong> {{ $customer->phone ?? 'Not provided' }}</p>
            <p><strong>Role:</strong> {{ $customer->role?->name ?? 'Customer' }}</p>
            <p><strong>Last Login:</strong> {{ $customer->last_login_at?->format('d M Y H:i') ?? 'Never' }}</p>

            @if ($customer->id !== auth()->id())
                <form action="{{ route('admin.customers.toggle', $customer) }}" method="POST" class="pt-3 border-t border-luxe-border">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-luxe-outline w-full py-2.5">
                        {{ $customer->is_active ? 'Suspend Account' : 'Reactivate Account' }}
                    </button>
                </form>
            @endif
        </div>

        <div class="lg:col-span-8 space-y-6">
            <section class="border border-luxe-border bg-white p-6 space-y-4">
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Order History ({{ $customer->orders->count() }})</h2>
                <div class="divide-y divide-luxe-border text-xs">
                    @forelse ($customer->orders as $ord)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <a href="{{ route('admin.orders.show', $ord) }}" class="font-mono font-medium underline">{{ $ord->order_number }}</a>
                                <span class="text-luxe-muted ml-2">{{ $ord->placed_at?->format('d M Y') }} · {{ $ord->status->label() }}</span>
                            </div>
                            <span class="font-semibold tabular-nums">{{ $ord->formatAmount($ord->grand_total) }}</span>
                        </div>
                    @empty
                        <p class="text-luxe-muted">No orders placed yet.</p>
                    @endforelse
                </div>
            </section>

            <section class="border border-luxe-border bg-white p-6 space-y-4">
                <h2 class="text-xs font-semibold uppercase tracking-[0.2em]">Saved Addresses ({{ $customer->addresses->count() }})</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    @forelse ($customer->addresses as $addr)
                        <div class="border border-luxe-border p-4">
                            <p class="font-medium">{{ $addr->full_name }} ({{ $addr->label ?: 'Address' }})</p>
                            <p class="text-luxe-muted mt-1">{{ $addr->address_line_1 }}, {{ $addr->city }}, {{ $addr->state }} {{ $addr->postal_code }} · {{ $addr->country_code }}</p>
                        </div>
                    @empty
                        <p class="text-luxe-muted">No saved addresses.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-admin-layout>
