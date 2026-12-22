<?php

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.shop')] #[Title('My Orders')] class extends Component {
    use WithPagination;

    public function with(): array
    {
        return [
            'orders' => Order::query()->where('user_id', auth()->id())->latest()->paginate(10),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="mb-6 text-2xl font-bold text-zinc-900">My Orders</h1>

    @if ($orders->isEmpty())
        <div class="rounded-xl border border-dashed border-zinc-300 bg-white py-16 text-center">
            <flux:icon.clipboard-document-list class="mx-auto mb-3 size-10 text-zinc-300" />
            <p class="mb-4 text-zinc-500">You haven't placed any orders yet.</p>
            <a href="{{ route('shop.index') }}" wire:navigate class="text-teal-700 hover:underline">Start shopping</a>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-zinc-200 bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Payment</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @foreach ($orders as $order)
                        <tr>
                            <td class="px-4 py-3 font-medium text-zinc-900">{{ $order->order_number }}</td>
                            <td class="px-4 py-3 text-zinc-500">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <x-shop.status-badge :status="$order->status" />
                            </td>
                            <td class="px-4 py-3">
                                <x-shop.status-badge :status="$order->payment_status" />
                            </td>
                            <td class="px-4 py-3 text-right font-medium text-zinc-900">KES
                                {{ number_format((float) $order->total, 0) }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('orders.show', $order) }}" wire:navigate
                                    class="font-medium text-teal-700 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
