<?php

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Order Details')] class extends Component {
    public Order $order;

    public function mount(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $this->order = $order->load('items', 'payment', 'refunds');
    }

    /**
     * @return array<string, string>
     */
    public function getListeners(): array
    {
        return ["echo-private:orders.{$this->order->id},.order.updated" => 'refreshOrder'];
    }

    public function refreshOrder(): void
    {
        $this->order->refresh()->load('items', 'payment', 'refunds');
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8" wire:poll.15s.visible="refreshOrder">
    <a href="{{ route('orders.index') }}" wire:navigate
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
            <div class="flex gap-2">
                <x-shop.status-badge :status="$order->status" />
                <x-shop.status-badge :status="$order->payment_status" />
            </div>
        </div>

        <div class="mb-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-zinc-50 p-4 text-sm">
                <p class="mb-1 font-semibold text-zinc-700">Delivery Address</p>
                <p class="text-zinc-600">{{ $order->shipping_address }}</p>
                <p class="mt-2 text-zinc-600">{{ $order->customer_phone }}</p>
            </div>
            <div class="rounded-lg bg-zinc-50 p-4 text-sm">
                <p class="mb-1 font-semibold text-zinc-700">Contact</p>
                <p class="text-zinc-600">{{ $order->customer_name }}</p>
                <p class="text-zinc-600">{{ $order->customer_email }}</p>
            </div>
        </div>

        <x-shop.order-tracker :order="$order" class="mb-6" />

        <h2 class="mb-3 font-semibold text-zinc-800">Items</h2>
        <div class="divide-y divide-zinc-100 rounded-lg border border-zinc-100">
            @foreach ($order->items as $item)
                <div class="flex items-center gap-3 p-3 text-sm">
                    <span class="size-12 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                        @if ($item->product_image)
                            <img src="{{ $item->product_image }}" class="h-full w-full object-contain p-1" />
                        @endif
                    </span>
                    <span class="flex-1 text-zinc-700">{{ $item->product_name }} &times; {{ $item->quantity }}</span>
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

        @php($refunds = $order->refunds->filter->holdsMoney())
        @if ($refunds->isNotEmpty())
            <div class="mt-6 rounded-lg bg-purple-50 p-4 text-sm text-purple-900">
                <p class="mb-1 font-semibold">Refunds</p>
                @foreach ($refunds as $refund)
                    <p>
                        {{ $refund->currency }} {{ number_format((float) $refund->amount, 2) }}:
                        {{ $refund->status === \App\Models\Refund::STATUS_PROCESSED ? 'sent. It can take up to 10 business days to reach you.' : 'being processed.' }}
                    </p>
                @endforeach
            </div>
        @endif
    </div>
</div>
