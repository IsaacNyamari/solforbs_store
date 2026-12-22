@props(['order', 'amount', 'refundable', 'target' => null])

<flux:modal name="order-refund" class="w-full max-w-lg">
    @if ($order)
        @php($verb = ['cancelled' => 'Cancel', 'returned' => 'Return'][$target] ?? null)
        <form wire:submit="confirmWithRefund" class="space-y-5">
            <div>
                <flux:heading size="lg">
                    {{ $verb ? $verb . ' order ' . $order->order_number . ' and refund?' : 'Refund order ' . $order->order_number }}
                </flux:heading>
                <flux:text class="mt-2">
                    {{ $order->customer_name }} can still be refunded up to
                    <strong>{{ $order->currency }} {{ number_format($refundable, 2) }}</strong>. The money goes back through Paystack.
                </flux:text>
            </div>

            @if ($target)
                <flux:select wire:model.live="targetStatus" label="Mark the order as">
                    @foreach (array_intersect(['cancelled', 'returned'], $order->nextStatuses() ?: [$order->status]) as $option)
                        <option value="{{ $option }}">{{ \App\Models\Order::statusLabel($option) }}</option>
                    @endforeach
                </flux:select>
            @endif

            <flux:input wire:model.live.debounce.300ms="refundPercentage" type="number" step="0.01" min="0.01" max="100"
                label="Percentage of the amount paid to refund" />
            <flux:input wire:model="refundReason" label="Reason (e.g. restocking, damage)" maxlength="180" />

            <div class="rounded-lg bg-zinc-50 p-3 text-center">
                <p class="text-xs text-zinc-500">Customer receives</p>
                <p class="text-2xl font-bold text-zinc-900">{{ $order->currency }} {{ number_format($amount, 2) }}</p>
                <p class="text-xs text-red-600">A refund cannot be undone.</p>
            </div>

            <div class="flex flex-wrap justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Keep as is</flux:button>
                </flux:modal.close>
                @if ($target)
                    <flux:button wire:click="confirmWithoutRefund" wire:loading.attr="disabled">
                        {{ $verb }} without refund
                    </flux:button>
                @endif
                <flux:button type="submit" variant="danger" wire:loading.attr="disabled" wire:target="confirmWithRefund">
                    Refund
                </flux:button>
            </div>
        </form>
    @endif
</flux:modal>
