<?php

use App\Livewire\Concerns\ManagesOrderRefunds;
use App\Models\Order;
use App\Models\Refund;
use App\Services\PaystackService;
use App\Services\RefundService;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Order Details')] class extends Component {
    use ManagesOrderRefunds;

    public Order $order;

    public string $status = '';

    /** @var array<string, mixed>|null Latest live answer from Paystack. */
    public ?array $verification = null;

    /** @var array<int, array{id: int, name: string}> */
    public array $banks = [];

    public string $bankId = '';

    public string $accountNumber = '';

    public function mount(Order $order): void
    {
        abort_unless($order->isPaid(), 404);

        $this->order = $order->load('items.product', 'payment', 'user');
        $this->status = $order->status;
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
        $previous = $this->order->status;
        $this->order->refresh()->load('items.product', 'user');

        // Leave the dropdown alone unless the status really moved.
        if ($this->order->status !== $previous) {
            $this->status = $this->order->status;
        }
    }

    /**
     * Only orders paid through checkout can be moved through fulfilment.
     */
    public function updateStatus(): void
    {
        abort_unless($this->order->fresh()?->isPaid(), 404);

        $this->validate(['status' => ['required', Rule::in(Order::FULFILMENT_STATUSES)]]);

        $this->requestStatusChange($this->order->fresh(), $this->status);
        $this->order->refresh();
        $this->status = $this->order->status;
    }

    /**
     * Ask Paystack for the transaction behind this order and show its answer
     * beside what the store recorded.
     */
    public function verifyPayment(PaystackService $paystack): void
    {
        $this->authorizeAdmin();
        $payment = $this->order->payment()->first();
        $reference = $payment?->reference ?? $this->order->payment_reference;
        $this->verification = null;

        try {
            $data = $paystack->verifyTransaction((string) $reference);
        } catch (\RuntimeException $e) {
            Flux::toast(variant: 'danger', text: $e->getMessage());

            return;
        }

        $paidMinor = (int) ($data['amount'] ?? 0);
        $problems = array_values(array_filter([
            ($data['reference'] ?? null) === $reference ? null : 'The reference does not match.',
            ($data['status'] ?? null) === 'success' ? null : 'Paystack does not report this transaction as successful.',
            $paidMinor === (int) round((float) $this->order->total * 100) ? null : 'The amount differs from the order total.',
            strtoupper((string) ($data['currency'] ?? '')) === strtoupper($this->order->currency) ? null : 'The currency differs from the order currency.',
        ]));

        $this->verification = [
            'problems' => $problems,
            'checked_at' => now()->format('d M Y, h:i:s A'),
            'details' => [
                'Status' => $data['status'] ?? null,
                'Amount' => ($data['currency'] ?? '').' '.number_format($paidMinor / 100, 2),
                'Fees' => isset($data['fees']) ? ($data['currency'] ?? '').' '.number_format($data['fees'] / 100, 2) : null,
                'Reference' => $data['reference'] ?? null,
                'Transaction ID' => $data['id'] ?? null,
                'Receipt number' => $data['receipt_number'] ?? null,
                'Channel' => $data['channel'] ?? null,
                'Mobile number' => $data['authorization']['mobile_money_number'] ?? null,
                'Gateway response' => $data['gateway_response'] ?? null,
                'Paid at' => isset($data['paid_at']) ? \Illuminate\Support\Carbon::parse($data['paid_at'])->timezone(config('app.timezone'))->format('d M Y, h:i A') : null,
                'Customer email' => $data['customer']['email'] ?? null,
            ],
        ];

        $payment?->update(array_filter([
            'gateway_transaction_id' => $data['id'] ?? null,
            'channel' => $data['channel'] ?? null,
            'fees' => isset($data['fees']) ? $data['fees'] / 100 : null,
            'verified_at' => now(),
            'raw_response' => $data,
        ], fn ($value) => $value !== null));
    }

    public function refreshRefunds(RefundService $refunds): void
    {
        $this->authorizeAdmin();
        $this->runRefundAction(function () use ($refunds): string {
            $refunds->sync($this->order);

            return 'Refunds updated from Paystack.';
        });
    }

    public function resendRefund(int $refundId, RefundService $refunds): void
    {
        $this->authorizeAdmin();
        $refund = $this->order->refunds()->findOrFail($refundId);

        $this->runRefundAction(function () use ($refunds, $refund): string {
            abort_unless($this->order->fresh()->isRefundable(), 409, 'The order is no longer cancelled or returned.');

            return 'Refund is now '.$refunds->send($refund)->status.'.';
        });
    }

    public function loadBanks(PaystackService $paystack): void
    {
        $this->authorizeAdmin();
        $this->accountNumber = $this->accountNumber ?: (string) $this->order->customer_phone;

        $this->runRefundAction(function () use ($paystack): string {
            $this->banks = collect($paystack->listBanks($this->order->currency))
                ->map(fn (array $bank): array => ['id' => (int) $bank['id'], 'name' => (string) $bank['name']])
                ->values()
                ->all();

            return 'Choose where the money should go.';
        });
    }

    public function submitAccount(int $refundId, RefundService $refunds): void
    {
        $this->authorizeAdmin();
        $this->validate([
            'bankId' => ['required', Rule::in(array_column($this->banks, 'id'))],
            'accountNumber' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
        ]);
        $refund = $this->order->refunds()->findOrFail($refundId);

        $this->runRefundAction(function () use ($refunds, $refund): string {
            $refunds->retryWithAccount($refund, $this->accountNumber, $this->bankId);
            $this->reset('banks', 'bankId', 'accountNumber');

            return 'Account details sent to Paystack.';
        });
    }

    public function with(RefundService $refunds): array
    {
        return [
            ...$this->refundModalData(),
            'payment' => $this->order->payment()->first(),
            'refunds' => $this->order->refunds()->with('requester')->latest()->latest('id')->get(),
            'remaining' => $refunds->refundableMinorUnits($this->order) / 100,
        ];
    }

    /**
     * @param  Closure(): string  $action
     */
    private function runRefundAction(Closure $action): void
    {
        try {
            Flux::toast(variant: 'success', text: $action());
        } catch (\RuntimeException $e) {
            Flux::toast(variant: 'danger', text: $e->getMessage());
        }

        $this->order->refresh();
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8" wire:poll.15s.visible="refreshOrder">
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
            <div class="flex flex-wrap items-center gap-2">
                <x-shop.status-badge :status="$order->status" />
                <x-shop.status-badge :status="$order->payment_status" />
                @if ($remaining > 0 && ($order->isRefundable() || array_intersect(['cancelled', 'returned'], $order->nextStatuses())))
                    <flux:button variant="danger" size="sm" icon="banknotes" wire:click="openRefund({{ $order->id }})">
                        Refund
                    </flux:button>
                @endif
            </div>
        </div>

        <x-shop.order-tracker :order="$order" class="mb-6" />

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
                <flux:select wire:model="status" wire:key="status-{{ $order->status }}-{{ $selectNonce }}" label="Order Status">
                    @foreach ([$order->status, ...$order->nextStatuses()] as $statusOption)
                        <option value="{{ $statusOption }}">{{ \App\Models\Order::statusLabel($statusOption) }}</option>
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

        <div class="mt-6 rounded-lg bg-zinc-50 p-4 text-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="space-y-0.5 text-zinc-600">
                    <p class="mb-1 font-semibold text-zinc-700">Payment</p>
                    <p>Gateway: {{ ucfirst($payment?->gateway ?? (string) $order->payment_gateway) }}</p>
                    <p>Reference: {{ $payment?->reference ?? $order->payment_reference }}</p>
                    @if ($payment)
                        <p>Status: {{ ucfirst($payment->status) }}</p>
                        <p>Amount received: {{ $payment->currency }} {{ number_format((float) $payment->amount, 2) }}</p>
                        <p>Last confirmed with Paystack: {{ $payment->verified_at?->format('d M Y, h:i A') ?? 'never' }}</p>
                    @endif
                </div>
                <flux:button wire:click="verifyPayment" icon="shield-check">Verify with Paystack</flux:button>
            </div>

            @if ($verification)
                <div class="mt-4 rounded-lg border bg-white p-4 {{ $verification['problems'] ? 'border-red-300' : 'border-green-300' }}">
                    @if ($verification['problems'])
                        <p class="font-semibold text-red-700">Check this payment before acting on the order</p>
                        <ul class="mb-3 list-disc pl-5 text-red-700">
                            @foreach ($verification['problems'] as $problem)
                                <li>{{ $problem }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mb-3 font-semibold text-green-700">Paystack confirms this payment matches the order.</p>
                    @endif
                    <dl class="grid gap-x-6 gap-y-1 sm:grid-cols-2">
                        @foreach (array_filter($verification['details']) as $label => $value)
                            <div class="flex justify-between gap-3">
                                <dt class="text-zinc-500">{{ $label }}</dt>
                                <dd class="text-right break-all text-zinc-900">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <p class="mt-2 text-xs text-zinc-400">Checked {{ $verification['checked_at'] }}</p>
                </div>
            @endif
        </div>

        @if ($payment && ($order->isRefundable() || $refunds->isNotEmpty()))
            <div class="mt-6 rounded-lg border border-zinc-200 p-4 text-sm">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold text-zinc-700">Refunds</p>
                        <p class="text-zinc-500">
                            Still refundable: {{ $order->currency }} {{ number_format($remaining, 2) }}
                            of {{ number_format((float) $payment->amount, 2) }} paid
                        </p>
                    </div>
                    <flux:button size="sm" wire:click="refreshRefunds" icon="arrow-path">Refresh from Paystack</flux:button>
                </div>

                @foreach ($refunds as $refund)
                    <div wire:key="refund-{{ $refund->id }}" class="border-t border-zinc-100 py-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="font-medium text-zinc-900">
                                    {{ $refund->currency }} {{ number_format((float) $refund->amount, 2) }}
                                    @if ($refund->percentage !== null)
                                        <span class="text-zinc-500">({{ (float) $refund->percentage }}%)</span>
                                    @endif
                                </p>
                                <p class="text-xs text-zinc-500">
                                    {{ $refund->reference }} &middot; {{ $refund->created_at->format('d M Y, h:i A') }}
                                    @if ($refund->requester)
                                        &middot; by {{ $refund->requester->name }}
                                    @endif
                                </p>
                                <p class="text-xs text-zinc-500">{{ $refund->reason }}</p>
                                @if ($refund->failure_message)
                                    <p class="text-xs text-red-600">{{ $refund->failure_message }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <x-shop.status-badge :status="$refund->status" />
                                @if ($refund->status === Refund::STATUS_UNKNOWN && $order->isRefundable())
                                    <flux:button size="sm" wire:click="resendRefund({{ $refund->id }})">Resend</flux:button>
                                @elseif ($refund->status === Refund::STATUS_NEEDS_ATTENTION)
                                    <flux:button size="sm" wire:click="loadBanks">Add account details</flux:button>
                                @endif
                            </div>
                        </div>

                        @if ($refund->status === Refund::STATUS_NEEDS_ATTENTION && $banks)
                            <div class="mt-3 grid gap-3 sm:grid-cols-3 sm:items-end">
                                <flux:select wire:model="bankId" label="Bank / mobile money">
                                    <option value="">Choose...</option>
                                    @foreach ($banks as $bank)
                                        <option value="{{ $bank['id'] }}">{{ $bank['name'] }}</option>
                                    @endforeach
                                </flux:select>
                                <flux:input wire:model="accountNumber" label="Account / phone number" />
                                <x-confirm-modal name="send-account-{{ $refund->id }}" action="submitAccount({{ $refund->id }})"
                                    title="Send the refund to this account?" text="Check the number carefully." confirm="Send" variant="primary">
                                    <flux:button variant="primary">Send</flux:button>
                                </x-confirm-modal>
                            </div>
                        @endif
                    </div>
                @endforeach

            </div>
        @endif
    </div>

    <x-admin.refund-modal :order="$refundOrder" :amount="$refundAmount" :refundable="$refundable" :target="$targetStatus" />
</div>
