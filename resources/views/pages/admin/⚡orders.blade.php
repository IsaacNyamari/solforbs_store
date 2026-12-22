<?php

use App\Livewire\Concerns\ManagesOrderRefunds;
use App\Models\Order;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.admin')] #[Title('Orders')] class extends Component {
    use ManagesOrderRefunds;
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'status')]
    public string $status = 'all';

    public function updating($property): void
    {
        if (in_array($property, ['search', 'status'], true)) {
            $this->resetPage();
        }
    }

    /**
     * Only orders paid through checkout can be moved through fulfilment.
     */
    public function updateStatus(int $orderId, string $status): void
    {
        abort_unless(in_array($status, Order::FULFILMENT_STATUSES, true), 422);

        $this->requestStatusChange(Order::query()->paid()->findOrFail($orderId), $status);
    }

    /**
     * Re-renders when a new paid order arrives (live admin alerts).
     */
    #[On('order-paid')]
    public function refreshOnNewOrder(): void {}

    public function with(): array
    {
        return [
            ...$this->refundModalData(),
            'orders' => Order::query()
                ->paid()
                ->when(
                    $this->search !== '',
                    fn($q) => $q->where(
                        fn($qq) => $qq
                            ->where('order_number', 'like', '%' . $this->search . '%')
                            ->orWhere('customer_name', 'like', '%' . $this->search . '%')
                            ->orWhere('customer_email', 'like', '%' . $this->search . '%'),
                    ),
                )
                ->when($this->status !== 'all', fn($q) => $q->where('status', $this->status))
                ->latest()
                ->paginate(20),
            // "refunded" is only still listed so older orders can be found.
            'statuses' => [...Order::FULFILMENT_STATUSES, 'refunded'],
        ];
    }
    public function deleteOrder(Order $order)
    {
        if ($order->refunds()->exists()) {
            Flux::modals()->close();
            Flux::toast(variant: 'danger', text: "Order {$order->order_number} has refunds and is kept as a money record.");

            return;
        }

        $order->delete();
        Flux::modals()->close();
        Flux::toast(variant: 'success', text: "Order {$order->order_number} has been deleted successfully.");
    }
};
?>

<div class="mx-auto max-w-full px-4 py-8 sm:px-6 lg:px-8" wire:poll.30s.visible>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-zinc-900">Orders</h1>

        <div class="flex flex-wrap items-center gap-2">
            <livewire:export-menu dataset="orders" />
            <div class="relative">
                <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search order #, customer..."
                    class="rounded-lg border border-zinc-300 py-2 pr-8 pl-3 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
                <svg wire:loading wire:target="search"
                    class="absolute top-1/2 right-2.5 size-4 -translate-y-1/2 animate-spin text-teal-600"
                    viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
            </div>
            <select wire:model.live="status"
                class="rounded-lg border border-zinc-300 px-3 py-2 text-sm capitalize focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none">
                <option value="all">All Statuses</option>
                @foreach ($statuses as $statusOption)
                    <option value="{{ $statusOption }}">{{ \App\Models\Order::statusLabel($statusOption) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Order</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Payment</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($orders as $order)
                    <tr wire:key="admin-order-{{ $order->id }}" class="hover:bg-zinc-50">
                        <td class="px-4 py-3 font-medium text-zinc-900">{{ $order->order_number }}</td>
                        <td class="px-4 py-3 text-zinc-600">
                            {{ $order->customer_name }}
                            <div class="text-xs text-zinc-400">{{ $order->customer_email }}</div>
                        </td>
                        <td class="px-4 py-3 text-zinc-500">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3"><x-shop.status-badge :status="$order->payment_status" /></td>
                        <td class="px-4 py-3">
                            <select wire:key="status-{{ $order->id }}-{{ $order->status }}-{{ $selectNonce }}"
                                wire:change="updateStatus({{ $order->id }}, $event.target.value)"
                                class="rounded-md border border-zinc-300 py-1 pr-6 pl-2 text-xs capitalize focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none">
                                @foreach ([$order->status, ...$order->nextStatuses()] as $statusOption)
                                    <option value="{{ $statusOption }}" @selected($order->status === $statusOption)>
                                        {{ \App\Models\Order::statusLabel($statusOption) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-zinc-900">KES
                            {{ number_format((float) $order->total, 0) }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" wire:navigate
                                class="font-medium text-teal-700 hover:underline">View</a>
                        </td>
                        <td>
                            <flux:modal.trigger name="delete-order-{{ $order->id }}">
                                <flux:button variant="danger">Delete</flux:button>
                            </flux:modal.trigger>
                        </td>
                    </tr>

                    <flux:modal name="delete-order-{{ $order->id }}" class="min-w-[22rem]">
                        <div class="space-y-6">
                            <div>
                                <flux:heading size="lg">Delete order?</flux:heading>

                                <flux:text class="mt-2">
                                    You're about to delete this order.<br>
                                    This action cannot be reversed.
                                </flux:text>
                            </div>

                            <div class="flex gap-2">
                                <flux:spacer />

                                <flux:modal.close>
                                    <flux:button variant="ghost">Cancel</flux:button>
                                </flux:modal.close>

                                <flux:button type="submit" variant="danger"
                                    wire:click="deleteOrder({{ $order->id }})">Delete order</flux:button>
                            </div>
                        </div>
                    </flux:modal>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-zinc-400">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-admin.refund-modal :order="$refundOrder" :amount="$refundAmount" :refundable="$refundable" :target="$targetStatus" />

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
