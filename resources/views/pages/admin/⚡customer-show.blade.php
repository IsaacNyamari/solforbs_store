<?php

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Customer Details')] class extends Component
{
    public User $customer;

    public function mount(User $customer): void
    {
        abort_if($customer->role !== 'customer', 404);

        $this->customer = $customer->load(['orders' => fn ($q) => $q->paid()->latest()]);
    }
};
?>

<div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
    <a href="{{ route('admin.customers.index') }}" wire:navigate class="mb-4 inline-flex items-center gap-1.5 text-sm text-teal-700 hover:underline">
        <flux:icon.chevron-left class="size-4" />
        Back to Customers
    </a>

    <div class="mb-6 rounded-xl border border-zinc-200 bg-white p-6">
        <h1 class="text-xl font-bold text-zinc-900">{{ $customer->name }}</h1>
        <p class="text-sm text-zinc-500">{{ $customer->email }}</p>
        <p class="mt-1 text-xs text-zinc-400">Joined {{ $customer->created_at->format('d M Y') }}</p>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white">
        <div class="border-b border-zinc-200 p-5">
            <h2 class="font-bold text-zinc-900">Order History</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                    <tr>
                        <th class="px-5 py-3">Order</th>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Payment</th>
                        <th class="px-5 py-3 text-right">Total</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($customer->orders as $order)
                        <tr class="hover:bg-zinc-50">
                            <td class="px-5 py-3 font-medium text-zinc-900">{{ $order->order_number }}</td>
                            <td class="px-5 py-3 text-zinc-500">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-3"><x-shop.status-badge :status="$order->status" /></td>
                            <td class="px-5 py-3"><x-shop.status-badge :status="$order->payment_status" /></td>
                            <td class="px-5 py-3 text-right font-medium text-zinc-900">KES {{ number_format((float) $order->total, 0) }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" wire:navigate class="font-medium text-teal-700 hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-zinc-400">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
