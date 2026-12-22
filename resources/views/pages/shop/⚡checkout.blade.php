<?php

use App\Actions\CompletePaidOrder;
use App\Actions\ConfirmOrderPayment;
use App\Exceptions\PaystackException;
use App\Models\Order;
use App\Services\Cart;
use App\Services\PaystackService;
use App\Support\Shipping;
use Flux\Flux;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Checkout')] class extends Component {
    private const MAX_POLL_ATTEMPTS = 60;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public string $city = '';

    /**
     * Delivery zone key from config('shop.shipping.zones'). Deliberately has no
     * default so nobody gets Nairobi's free delivery without choosing it.
     */
    public string $deliveryZone = '';

    public string $notes = '';

    public ?int $pendingOrderId = null;

    public bool $processing = false;

    public string $statusMessage = '';

    public int $pollAttempts = 0;

    public function mount(): void
    {
        if (auth()->check()) {
            $this->name = auth()->user()->name;
            $this->email = auth()->user()->email;
        }
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:120'],
            'deliveryZone' => ['required', 'string', Rule::in(array_keys(Shipping::zones()))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function messages(): array
    {
        return ['deliveryZone.required' => 'Please choose your delivery area.'];
    }

    public function shippingFee(float $subtotal): ?float
    {
        return Shipping::feeFor($subtotal, $this->deliveryZone);
    }

    public function placeOrder(Cart $cart, PaystackService $paystack, CompletePaidOrder $completeOrder): void
    {
        $items = $cart->items();

        if ($items->isEmpty()) {
            $this->addError('cart', 'Your cart is empty.');

            return;
        }

        if (!$paystack->isConfigured()) {
            $this->addError('cart', 'Payments are not yet configured for this store. Please contact the store owner.');

            return;
        }

        $validated = $this->validate();

        // Checkout charges the products only. The delivery fee is recorded on
        // the order but paid on delivery, so it is not part of the total.
        $subtotal = (float) $items->sum('subtotal');
        $shipping = (float) $this->shippingFee($subtotal);
        $total = $subtotal;

        $order = Order::create([
            'order_number' => 'ORD-' . now()->format('ymd') . strtoupper(Str::random(6)),
            'user_id' => auth()->id(),
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_gateway' => 'paystack',
            'currency' => 'KES',
            'subtotal' => $subtotal,
            'shipping_fee' => $shipping,
            'total' => $total,
            'customer_name' => $validated['name'],
            'customer_email' => $validated['email'],
            'customer_phone' => $validated['phone'],
            'shipping_address' => $validated['address'] . ', ' . $validated['city'] . ' (' . Shipping::zones()[$validated['deliveryZone']]['label'] . ')',
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($items as $item) {
            $order->items()->create([
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'product_image' => $item['product']->displayImageUrl(320),
                'unit_price' => $item['product']->price,
                'quantity' => $item['quantity'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        $reference = 'PSK-' . $order->order_number;
        $order->update(['payment_reference' => $reference]);

        try {
            $data = $paystack->chargeMobileMoney(email: $validated['email'], amount: $total, reference: $reference, phone: $validated['phone'], currency: 'KES');
        } catch (\Throwable $e) {
            Log::error('Paystack mobile money charge failed', [
                'order_number' => $order->order_number,
                'phone' => $validated['phone'],
                'message' => $e->getMessage(),
            ]);

            // Only discard the order if Paystack definitely refused the charge.
            // Otherwise the customer may still be charged, so keep checking.
            if (! $e instanceof PaystackException || ! $e->rejected) {
                $this->pendingOrderId = $order->id;
                $this->processing = true;
                $this->pollAttempts = 0;
                $this->statusMessage = 'We are confirming your payment request. If a prompt appears on your phone, enter your M-Pesa PIN. Please do not pay again yet.';

                return;
            }

            $order->delete();

            $message = 'Unable to start payment. Please check your phone number and try again.';

            if (config('app.debug')) {
                $message .= ' (' . $e->getMessage() . ')';
            }

            $this->addError('cart', $message);

            return;
        }

        $status = $data['status'] ?? null;

        // A reported success is confirmed with Paystack by the first status check.
        if (in_array($status, ['failed', 'abandoned', 'reversed'], true)) {
            $completeOrder->markFailed($order, $data);
            $reason = $data['gateway_response'] ?? ($data['message'] ?? null);
            Flux::toast(variant: 'danger', text: $reason ? "Payment failed: {$reason}" : 'Payment could not be started. Please check your phone number and try again.');

            return;
        }

        $this->pendingOrderId = $order->id;
        $this->processing = true;
        $this->pollAttempts = 0;
        $this->statusMessage = $data['display_text'] ?? 'A payment prompt has been sent to your phone. Enter your M-Pesa PIN to complete the order.';
    }

    public function checkPaymentStatus(ConfirmOrderPayment $confirm): void
    {
        if (!$this->pendingOrderId) {
            return;
        }

        $order = Order::find($this->pendingOrderId);

        if (!$order) {
            $this->processing = false;

            return;
        }

        if ($order->payment_status === 'paid') {
            session()->forget('cart');
            $this->dispatch('cart-updated');
            $this->redirect(route('order.success', $order->order_number), navigate: true);

            return;
        }

        $this->pollAttempts++;

        try {
            $data = $confirm($order);
        } catch (\Throwable $e) {
            return;
        }

        $status = $data['status'] ?? null;

        if ($status === 'success') {
            if ($order->isPaid()) {
                session()->forget('cart');
                $this->dispatch('cart-updated');
                $this->redirect(route('order.success', $order->order_number), navigate: true);
            } else {
                $this->processing = false;
                $this->pendingOrderId = null;
                $this->addError('cart', 'We could not confirm the full payment for this order. Please contact us before trying again.');
            }

            return;
        }

        if (in_array($status, ['failed', 'abandoned', 'reversed'], true)) {
            $this->processing = false;
            $this->pendingOrderId = null;
            $reason = $data['gateway_response'] ?? ($data['message'] ?? null);
            Flux::toast(variant: 'danger', text: $reason ? "Payment failed: {$reason}" : 'Payment was not completed. Please try again.');

            return;
        }

        if ($this->pollAttempts >= self::MAX_POLL_ATTEMPTS) {
            $this->statusMessage = 'Still waiting for confirmation from your phone. You can keep waiting, or check "My Orders" later for the result.';
        }
    }

    public function cancelProcessing(ConfirmOrderPayment $confirm): void
    {
        $order = $this->pendingOrderId ? Order::find($this->pendingOrderId) : null;

        if ($order) {
            try {
                $confirm($order);
            } catch (\Throwable $e) {
                Log::warning('Could not check the payment being cancelled', ['order_number' => $order->order_number, 'message' => $e->getMessage()]);
            }

            if ($order->isPaid()) {
                session()->forget('cart');
                $this->dispatch('cart-updated');
                $this->redirect(route('order.success', $order->order_number), navigate: true);

                return;
            }

            $order->update(['status' => 'cancelled', 'payment_status' => 'failed']);
        }

        $this->reset('pendingOrderId', 'processing', 'statusMessage', 'pollAttempts');
    }

    public function with(Cart $cart): array
    {
        $items = $cart->items();
        $subtotal = (float) $items->sum('subtotal');
        $shipping = $this->shippingFee($subtotal);

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal,
            'zones' => Shipping::zones(),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="mb-6 text-2xl font-bold text-zinc-900">Checkout</h1>

    @if ($processing)
        <div class="mx-auto max-w-lg rounded-xl border border-zinc-200 bg-white p-8 text-center"
            wire:poll.3s="checkPaymentStatus">
            <div class="mx-auto mb-5 flex size-16 items-center justify-center rounded-full bg-teal-50">
                <svg class="size-8 animate-spin text-teal-600" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
            </div>

            <h2 class="mb-2 text-lg font-bold text-zinc-900">Check your phone to complete payment</h2>
            <p class="mb-1 text-sm text-zinc-600">{{ $statusMessage }}</p>
            <p class="text-xs text-zinc-400">We'll take you to your order confirmation automatically once payment is
                received.</p>

            <button wire:click="cancelProcessing" class="mt-6 text-sm font-medium text-zinc-500 hover:text-red-600">
                Cancel and try again
            </button>
        </div>
    @elseif ($items->isEmpty())
        <div class="rounded-xl border border-dashed border-zinc-300 bg-white py-16 text-center">
            <p class="mb-4 text-zinc-500">Your cart is empty.</p>
            <a href="{{ route('shop.index') }}" wire:navigate class="text-teal-700 hover:underline">Go shopping</a>
        </div>
    @else
        @error('cart')
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $message }}
            </div>
        @enderror

        <form wire:submit="placeOrder" class="grid gap-8 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <h2 class="mb-4 text-lg font-bold text-zinc-900">Contact &amp; Delivery Details</h2>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <flux:input wire:model="name" label="Full Name" required />
                        <flux:input wire:model="email" type="email" label="Email Address" required />
                        <flux:input wire:model="phone" label="M-Pesa Phone Number" placeholder="07xx xxx xxx"
                            required />
                        <flux:input wire:model="city" label="Town / City" required />
                    </div>

                    <fieldset class="mt-4">
                        <legend class="mb-2 text-sm font-medium text-zinc-800">Delivery Area</legend>
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach ($zones as $zoneKey => $zone)
                                <label wire:key="zone-{{ $zoneKey }}"
                                    class="flex cursor-pointer items-start gap-3 rounded-lg border p-3 text-sm {{ $deliveryZone === $zoneKey ? 'border-teal-600 bg-teal-50' : 'border-zinc-300' }}">
                                    <input type="radio" wire:model.live="deliveryZone" value="{{ $zoneKey }}"
                                        class="mt-0.5 text-teal-600 focus:ring-teal-600" />
                                    <span>
                                        <span class="block font-medium text-zinc-900">{{ $zone['label'] }}</span>
                                        <span class="block text-zinc-500">
                                            KES {{ number_format($zone['fee'], 0) }}, paid on delivery
                                        </span>
                                        @if ($zone['free_over_threshold'])
                                            <span class="block text-xs text-teal-700">Free on orders of KES {{ number_format(Shipping::freeThreshold(), 0) }}+</span>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('deliveryZone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 flex items-start gap-1.5 text-xs text-zinc-500">
                            <flux:icon.truck class="size-4 shrink-0" />
                            {{ Shipping::onlineOnlyNotice() }}
                        </p>
                    </fieldset>

                    <div class="mt-4">
                        <flux:textarea wire:model="address" label="Delivery Address" rows="3" required />
                    </div>

                    <div class="mt-4">
                        <flux:textarea wire:model="notes" label="Order Notes (optional)" rows="2" />
                    </div>
                </div>

                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <h2 class="mb-3 text-lg font-bold text-zinc-900">Items in your order</h2>
                    <div class="divide-y divide-zinc-100">
                        @foreach ($items as $item)
                            <div class="flex items-center gap-3 py-2 text-sm">
                                <span
                                    class="size-10 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                                    @if ($item['product']->displayImageUrl())
                                        <img src="{{ $item['product']->displayImageUrl(320) }}" loading="lazy"
                                            class="h-full w-full object-contain" />
                                    @endif
                                </span>
                                <span class="flex-1 text-zinc-700">{{ $item['product']->name }} &times;
                                    {{ $item['quantity'] }}</span>
                                <span class="font-medium text-zinc-900">KES
                                    {{ number_format($item['subtotal'], 0) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="h-fit rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-4 text-lg font-bold text-zinc-900">Order Total</h2>

                <div class="mb-4 space-y-2 text-sm">
                    <div class="flex justify-between text-zinc-600">
                        <span>Products</span>
                        <span>KES {{ number_format($subtotal, 0) }}</span>
                    </div>
                </div>

                <div class="mb-4 flex justify-between border-t border-zinc-200 pt-3 text-base font-bold text-zinc-900">
                    <span>Total to pay now</span>
                    <span>KES {{ number_format($total, 0) }}</span>
                </div>

                <div class="mb-5 rounded-lg bg-zinc-50 p-3 text-sm">
                    <div class="flex justify-between text-zinc-700">
                        <span class="flex items-center gap-1.5"><flux:icon.truck class="size-4" /> Delivery fee</span>
                        <span class="font-medium">
                            @if ($shipping === null)
                                Choose delivery area
                            @else
                                {{ $shipping > 0 ? 'KES ' . number_format($shipping, 0) : 'Free' }}
                            @endif
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-zinc-500">Not included above. Paid on delivery.</p>
                    @if ($deliveryZone === 'nairobi' && $shipping > 0)
                        <p class="mt-1 text-xs text-teal-700">
                            Add KES {{ number_format(Shipping::freeThreshold() - $subtotal, 0) }} more for free delivery within Nairobi.
                        </p>
                    @endif
                </div>

                <button type="submit" wire:loading.attr="disabled" wire:target="placeOrder"
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-teal-600 px-5 py-3 font-semibold text-white hover:bg-teal-700 disabled:opacity-60">
                    <flux:icon.device-phone-mobile class="size-5" />
                    <span wire:loading.remove wire:target="placeOrder">Pay with M-Pesa</span>
                    <span wire:loading wire:target="placeOrder">Sending payment prompt...</span>
                </button>

                <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-zinc-400">
                    <flux:icon.shield-check class="size-4" />
                    Payments are secured by Paystack
                </p>
                <p class="mt-2 text-center text-xs text-zinc-500">
                    By placing your order you agree to our <a href="{{ route('terms') }}" wire:navigate class="text-teal-700 hover:underline">Terms</a>,
                    <a href="{{ route('returns') }}" wire:navigate class="text-teal-700 hover:underline">Returns policy</a> and
                    <a href="{{ route('privacy') }}" wire:navigate class="text-teal-700 hover:underline">Privacy Policy</a>.
                </p>
            </div>
        </form>
    @endif
</div>
