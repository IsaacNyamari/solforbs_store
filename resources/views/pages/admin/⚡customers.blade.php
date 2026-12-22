<?php

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.admin')] #[Title('Customers')] class extends Component {
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function with(): array
    {
        return [
            'customers' => User::query()
                ->where('role', 'customer')
                ->withCount(['orders' => fn(Builder $q) => $q->where('payment_status', 'paid')])
                ->withSum(['orders as total_spent' => fn(Builder $q) => $q->where('payment_status', 'paid')], 'total')
                ->when($this->search !== '', fn($q) => $q->where(fn($qq) => $qq->where('name', 'like', '%' . $this->search . '%')->orWhere('email', 'like', '%' . $this->search . '%')))
                ->latest()
                ->paginate(20),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-zinc-900">Customers</h1>

        <div class="flex flex-wrap items-center gap-2">
            <livewire:export-menu dataset="customers" />

            <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search by name or email..."
                class="rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Joined</th>
                    <th class="px-4 py-3">Orders</th>
                    <th class="px-4 py-3 text-right">Total Spent</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($customers as $customer)
                    <tr wire:key="admin-customer-{{ $customer->id }}" class="hover:bg-zinc-50">
                        <td class="px-4 py-3">
                            <span class="font-medium text-zinc-800">{{ $customer->name }}</span>
                            <div class="text-xs text-zinc-400">{{ $customer->email }}</div>
                        </td>
                        <td class="px-4 py-3 text-zinc-500">{{ $customer->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-zinc-700">{{ $customer->orders_count }}</td>
                        <td class="px-4 py-3 text-right font-medium text-zinc-900">KES
                            {{ number_format((float) ($customer->total_spent ?? 0), 0) }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.customers.show', $customer) }}" wire:navigate
                                class="font-medium text-teal-700 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-zinc-400">No customers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $customers->links() }}
    </div>
</div>
