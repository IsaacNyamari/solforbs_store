<?php

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Order Confirmed')] class extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        $this->order = $order->load('items');
    }

    /**
     * The GA4 purchase event fires once per paid order per session, so
     * refreshing the confirmation page never double-counts revenue.
     */
    public function shouldTrackPurchase(): bool
    {
        if (! config('seo.google_analytics_id') || $this->order->payment_status !== 'paid') {
            return false;
        }

        $key = 'analytics_purchase_tracked.' . $this->order->id;

        if (session()->has($key)) {
            return false;
        }

        session()->put($key, true);

        return true;
    }
};
?>

<div class="mx-auto max-w-3xl px-4 py-12">
    @if ($this->shouldTrackPurchase())
        <script>
            window.gtag && gtag('event', 'purchase', @js([
                'transaction_id' => $order->order_number,
                'currency' => $order->currency,
                'value' => (float) $order->total,
                'shipping' => (float) $order->shipping_fee,
                'items' => $order->items->map(fn ($item) => ['item_id' => (string) ($item->product_id ?? $item->product_name), 'item_name' => $item->product_name, 'price' => (float) $item->unit_price, 'quantity' => $item->quantity])->values()->all(),
            ]));
        </script>
    @endif

    <div class="rounded-xl border border-zinc-200 bg-white p-8 text-center">
        @if ($order->payment_status === 'paid')
            <flux:icon.check-circle class="mx-auto mb-4 size-14 text-green-600" />
            <h1 class="text-2xl font-bold text-zinc-900">Thank you! Your order is confirmed.</h1>
            <p class="mt-2 text-zinc-500">We've received your payment and your order is being processed.</p>
        @else
            <flux:icon.clock class="mx-auto mb-4 size-14 text-amber-500" />
            <h1 class="text-2xl font-bold text-zinc-900">Order received</h1>
            <p class="mt-2 text-zinc-500">We are still confirming your payment for this order.</p>
        @endif

        <div class="mt-6 inline-block rounded-lg bg-zinc-50 px-6 py-3 text-left">
            <p class="text-xs text-zinc-500">Order Number</p>
            <p class="text-lg font-bold text-zinc-900">{{ $order->order_number }}</p>
        </div>
    </div>

    <div class="mt-6 rounded-xl border border-zinc-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-bold text-zinc-900">Order Summary</h2>

        <div class="divide-y divide-zinc-100">
            @foreach ($order->items as $item)
                <div class="flex items-center gap-3 py-3 text-sm">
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

        <div class="mt-4 space-y-1 border-t border-zinc-200 pt-4 text-sm">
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
            <div class="flex justify-between pt-2 text-base font-bold text-zinc-900">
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
    </div>

    <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
        <a href="{{ route('orders.index') }}" wire:navigate class="rounded-lg border border-zinc-300 px-5 py-2.5 text-center font-medium text-zinc-700 hover:bg-zinc-50">
            View My Orders
        </a>
        <a href="{{ route('shop.index') }}" wire:navigate class="rounded-lg bg-teal-600 px-5 py-2.5 text-center font-semibold text-white hover:bg-teal-700">
            Continue Shopping
        </a>
    </div>
</div>
