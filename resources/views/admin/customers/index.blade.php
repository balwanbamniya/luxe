<x-admin-layout title="Customers" heading="Client Directory">
    <form method="GET" action="{{ route('admin.customers.index') }}" class="flex items-center gap-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, email, telephone..." class="input-luxe w-72 py-2 text-xs">
        <button type="submit" class="btn-luxe-outline py-2 px-4">Search</button>
    </form>

    <div class="border border-luxe-border bg-white overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="border-b border-luxe-border bg-luxe-surface/60 text-[10px] uppercase tracking-[0.18em] text-luxe-muted">
                <tr>
                    <th class="px-5 py-3.5">Client</th>
                    <th class="px-5 py-3.5">Role</th>
                    <th class="px-5 py-3.5">Orders</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Joined</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-luxe-border">
                @foreach ($customers as $cust)
                    <tr>
                        <td class="px-5 py-3.5">
                            <p class="font-medium">{{ $cust->name }}</p>
                            <p class="text-[11px] text-luxe-muted">{{ $cust->email }}</p>
                        </td>
                        <td class="px-5 py-3.5 uppercase text-[10px] tracking-wider">{{ $cust->role?->name ?? 'Client' }}</td>
                        <td class="px-5 py-3.5 tabular-nums">{{ $cust->orders_count }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 text-[10px] uppercase border {{ $cust->is_active ? 'bg-emerald-50 text-emerald-900 border-emerald-300' : 'bg-rose-50 text-rose-900 border-rose-300' }}">
                                {{ $cust->is_active ? 'Active' : 'Suspended' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-luxe-muted tabular-nums">{{ $cust->created_at?->format('d M Y') }}</td>
                        <td class="px-5 py-3.5 text-right space-x-3">
                            <a href="{{ route('admin.customers.show', $cust) }}" class="underline font-medium">Inspect</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $customers->links() }}</div>
</x-admin-layout>
