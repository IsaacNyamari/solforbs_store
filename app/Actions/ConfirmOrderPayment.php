<?php

namespace App\Actions;

use App\Exceptions\PaystackException;
use App\Models\Order;
use App\Services\PaystackService;

class ConfirmOrderPayment
{
    public function __construct(
        private PaystackService $paystack,
        private CompletePaidOrder $completeOrder,
    ) {}

    /**
     * Ask Paystack what really happened to the order's transaction and settle
     * the order accordingly. Nothing sent by the browser or a webhook body is
     * trusted. A transaction that is still in progress changes nothing.
     *
     * @return array<string, mixed> The verified transaction.
     *
     * @throws PaystackException
     */
    public function __invoke(Order $order): array
    {
        $data = $this->paystack->verifyTransaction((string) $order->payment_reference);

        if (isset($data['reference']) && $data['reference'] !== $order->payment_reference) {
            throw new PaystackException('Paystack returned a different transaction than the one requested.');
        }

        match ($data['status'] ?? null) {
            'success' => ($this->completeOrder)($order, $data),
            'failed', 'abandoned', 'reversed' => $this->completeOrder->markFailed($order, $data),
            default => null,
        };

        $order->refresh();

        return $data;
    }
}
