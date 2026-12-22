<?php

use App\Models\Order;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Order Details')] class extends Component {
    public Order $order;

    public string $status = '';

    public function mount(Order $order): void
    {
        abort_unless($order->isPaid(), 404);

        $this->order = $order->load('items.product', 'payment', 'user');
        $this->status = $order->status;
    }

    /**
     * Only orders paid through checkout can be moved through fulfilment.
     */
    public function updateStatus(): void
    {
        abort_unless($this->order->fresh()?->isPaid(), 404);

        $this->validate(['status' => ['required', Rule::in(Order::FULFILMENT_STATUSES)]]);

        $this->order->update(['status' => $this->status]);

        Flux::toast(variant: 'success', text: 'Order status updated.');
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <a href="{{ route('admin.orders.index') }}" wire:navigate
        class="mb-4 inline-flex items-center gap-1.5 text-sm text-teal-700 hover:underline">
        <flux:icon.chevron-left class="size-4" />
        Back to Orders
    </a>

    <div class="rounded-xl border border-zinc-200 bg-white p-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-zinc-900">Order {{ $order->order_number }}</h1>
                <p class="text-sm text-zinc-500">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
            </div>
            <x-shop.status-badge :status="$order->payment_status" />
        </div>

        <div class="mb-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-zinc-50 p-4 text-sm">
                <p class="mb-1 font-semibold text-zinc-700">Delivery Address</p>
                <p class="text-zinc-600">{{ $order->shipping_address }}</p>
                <p class="mt-2 text-zinc-600">{{ $order->customer_phone }}</p>
            </div>
            <div class="rounded-lg bg-zinc-50 p-4 text-sm">
                <p class="mb-1 font-semibold text-zinc-700">Customer</p>
                <p class="text-zinc-600">{{ $order->customer_name }}</p>
                <p class="text-zinc-600">{{ $order->customer_email }}</p>
                @if ($order->user)
                    <p class="mt-1 text-xs text-zinc-400">Registered customer</p>
                @else
                    <p class="mt-1 text-xs text-zinc-400">Guest checkout</p>
                @endif
            </div>
        </div>

        @if ($order->notes)
            <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                <p class="mb-1 font-semibold">Order Notes</p>
                {{ $order->notes }}
            </div>
        @endif

        <div class="mb-6 flex items-end gap-3 rounded-lg border border-zinc-200 p-4">
            <div class="flex-1">
                <flux:select wire:model="status" label="Order Status">
                    @foreach (\App\Models\Order::FULFILMENT_STATUSES as $statusOption)
                        <option value="{{ $statusOption }}">{{ ucfirst($statusOption) }}</option>
                    @endforeach
                </flux:select>
            </div>
            <button wire:click="updateStatus"
                class="rounded-lg bg-teal-600 px-5 py-2.5 font-semibold text-white hover:bg-teal-700">
                Update Status
            </button>
        </div>

        <h2 class="mb-3 font-semibold text-zinc-800">Items</h2>
        <div class="divide-y divide-zinc-100 rounded-lg border border-zinc-100">
            @foreach ($order->items as $item)
                <div class="flex items-center gap-3 p-3 text-sm">
                    <span class="size-12 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                        @if ($item->product_image)
                            <img src="{{ $item->product_image }}" class="h-full w-full object-contain p-1" />
                        @endif
                    </span>
                    <span class="flex-1 text-zinc-700">
                        {{ $item->product_name }} &times; {{ $item->quantity }}
                        @if ($item->product)
                            <a href="{{ route('admin.products.edit', $item->product) }}" wire:navigate
                                class="ml-2 text-xs text-teal-700 hover:underline">manage stock</a>
                        @endif
                    </span>
                    <span class="font-medium text-zinc-900">KES {{ number_format((float) $item->subtotal, 0) }}</span>
                </div>
            @endforeach
        </div>

        <div class="mt-4 ml-auto max-w-xs space-y-1 text-sm">
            <div class="flex justify-between text-zinc-600">
                <span>Subtotal</span>
                <span>KES {{ number_format((float) $order->subtotal, 0) }}</span>
            </div>
            @unless ($order->deliveryFeeDueOnDelivery())
                <div class="flex justify-between text-zinc-600">
                    <span>Delivery</span>
                    <span>{{ $order->deliveryFeeLabel() }}</span>
                </div>
            @endunless
            <div class="flex justify-between border-t border-zinc-200 pt-2 text-base font-bold text-zinc-900">
                <span>{{ $order->deliveryFeeDueOnDelivery() ? 'Total paid' : 'Total' }}</span>
                <span>KES {{ number_format((float) $order->total, 0) }}</span>
            </div>
            @if ($order->deliveryFeeDueOnDelivery())
                <div class="flex justify-between rounded-md bg-amber-50 px-2 py-1.5 text-amber-800">
                    <span>Delivery fee (paid on delivery)</span>
                    <span>{{ $order->currency }} {{ number_format((float) $order->shipping_fee, 0) }}</span>
                </div>
            @endif
        </div>

        @if ($order->payment)
            <div class="mt-6 rounded-lg bg-zinc-50 p-4 text-sm">
                <p class="mb-1 font-semibold text-zinc-700">Payment</p>
                <p class="text-zinc-600">Gateway: {{ ucfirst($order->payment->gateway) }}</p>
                <p class="text-zinc-600">Reference: {{ $order->payment->reference }}</p>
                <p class="text-zinc-600">Status: {{ ucfirst($order->payment->status) }}</p>
                @if (
                    $order->payment->status !== 'success' &&
                        ($reason =
                            $order->payment->raw_response['gateway_response'] ?? ($order->payment->raw_response['message'] ?? null)))
                    <p class="text-zinc-600">Reason: {{ $reason }}</p>
                @endif
            </div>
        @endif
    </div>
</div>
