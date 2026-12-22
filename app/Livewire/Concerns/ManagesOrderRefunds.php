<?php

namespace App\Livewire\Concerns;

use App\Models\Order;
use App\Services\RefundService;
use Flux\Flux;
use Livewire\Attributes\Locked;
use RuntimeException;

/**
 * Status changes and refunds, shared by the admin order list and order page.
 * Cancelling or returning an order asks whether to refund it first.
 */
trait ManagesOrderRefunds
{
    #[Locked]
    public ?int $refundOrderId = null;

    /** The status being applied, or null when only refunding. */
    public ?string $targetStatus = null;

    public string $refundPercentage = '100';

    public string $refundReason = '';

    /** Re-creates status dropdowns so they show what is really saved. */
    public int $selectNonce = 0;

    protected function requestStatusChange(Order $order, string $status): void
    {
        $this->authorizeAdmin();
        $this->selectNonce++;

        if ($status === $order->status) {
            return;
        }

        if ($blocker = $order->statusChangeBlocker($status)) {
            Flux::toast(variant: 'danger', text: $blocker);

            return;
        }

        $refunds = app(RefundService::class);

        if (in_array($status, ['cancelled', 'returned'], true) && $refunds->refundableMinorUnits($order) > 0) {
            $this->showRefundModal($order, $status);

            return;
        }

        $this->applyStatus($order, $status);
    }

    public function openRefund(int $orderId): void
    {
        $this->authorizeAdmin();
        $order = Order::query()->paid()->findOrFail($orderId);

        // An order still being fulfilled has to be cancelled or returned first.
        $target = null;

        if (! $order->isRefundable()) {
            $target = array_values(array_intersect(['cancelled', 'returned'], $order->nextStatuses()))[0] ?? null;

            if ($target === null) {
                Flux::toast(variant: 'danger', text: 'This order cannot be refunded from its current status.');

                return;
            }
        }

        $this->showRefundModal($order, $target);
    }

    public function confirmWithRefund(RefundService $refunds): void
    {
        $this->authorizeAdmin();
        $this->validate([
            'refundPercentage' => ['required', 'numeric', 'gt:0', 'max:100', 'decimal:0,2'],
            'refundReason' => ['required', 'string', 'max:180'],
        ]);

        $order = Order::query()->paid()->findOrFail($this->refundOrderId);

        // Catch an impossible amount before the status is changed.
        if ($order->payment && $refunds->amountFor($order->payment, (float) $this->refundPercentage) > $refunds->refundableMinorUnits($order)) {
            $this->addError('refundPercentage', 'That is more than can still be refunded.');

            return;
        }

        if ($this->targetStatus !== null && ! $this->moveToTarget($order)) {
            return;
        }

        try {
            $refund = $refunds->refund($order->fresh(), (float) $this->refundPercentage, $this->refundReason, auth()->user());
            Flux::toast(variant: 'success', text: "Refund {$refund->reference} sent to Paystack.");
        } catch (RuntimeException $e) {
            $kept = $this->targetStatus === null ? '' : ' The order is '.$order->status.' but has NOT been refunded.';
            Flux::toast(variant: 'danger', text: $e->getMessage().$kept, duration: 15000);
        }

        $this->closeRefundModal();
    }

    public function confirmWithoutRefund(): void
    {
        $this->authorizeAdmin();
        $order = Order::query()->paid()->findOrFail($this->refundOrderId);

        if ($this->targetStatus !== null && $this->moveToTarget($order)) {
            Flux::toast(variant: 'success', text: "Order {$order->order_number} {$order->status} without a refund.");
            $this->closeRefundModal();
        }
    }

    /**
     * @return array{refundOrder: Order|null, refundAmount: float, refundable: float}
     */
    protected function refundModalData(): array
    {
        $order = $this->refundOrderId ? Order::query()->paid()->with('payment')->find($this->refundOrderId) : null;
        $refunds = app(RefundService::class);
        $percentage = is_numeric($this->refundPercentage) ? min(100, max(0, (float) $this->refundPercentage)) : 0;

        return [
            'refundOrder' => $order,
            'refundAmount' => $order?->payment ? $refunds->amountFor($order->payment, $percentage) / 100 : 0,
            'refundable' => $order ? $refunds->refundableMinorUnits($order) / 100 : 0,
        ];
    }

    protected function authorizeAdmin(): void
    {
        abort_unless((bool) auth()->user()?->isAdmin(), 403);
    }

    private function showRefundModal(Order $order, ?string $target): void
    {
        $this->resetValidation();
        $this->refundOrderId = $order->id;
        $this->targetStatus = $target;
        $this->refundReason = '';
        $key = $target ?? $order->status;
        $this->refundPercentage = (string) config("shop.returns.refund_percentage.{$key}", 100);

        Flux::modal('order-refund')->show();
    }

    private function closeRefundModal(): void
    {
        Flux::modal('order-refund')->close();
        $this->reset('refundOrderId', 'targetStatus', 'refundReason');
        $this->selectNonce++;
    }

    private function moveToTarget(Order $order): bool
    {
        if (! in_array($this->targetStatus, ['cancelled', 'returned'], true)) {
            return false;
        }

        if ($blocker = $order->statusChangeBlocker($this->targetStatus)) {
            Flux::toast(variant: 'danger', text: $blocker);

            return false;
        }

        $order->update(['status' => $this->targetStatus]);

        return true;
    }

    private function applyStatus(Order $order, string $status): void
    {
        $order->update(['status' => $status]);

        Flux::toast(variant: 'success', text: "Order {$order->order_number} marked as ".strtolower(Order::statusLabel($status)).'.');
    }
}
