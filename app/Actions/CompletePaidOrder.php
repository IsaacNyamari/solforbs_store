<?php

namespace App\Actions;

use App\Events\OrderPaid;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CompletePaidOrder
{
    /**
     * Mark an order as paid, record the payment, and decrement stock — but
     * only when Paystack confirms a successful charge covering the full order
     * total in the order's currency. Returns whether the order is now paid.
     * Safe to call more than once for the same order (idempotent).
     *
     * @param  array<string, mixed>  $verifiedData
     */
    public function __invoke(Order $order, array $verifiedData): bool
    {
        if ($order->isPaid()) {
            return true;
        }

        if (! $this->coversOrder($order, $verifiedData)) {
            Log::warning('Paystack payment does not match order; order left unpaid.', [
                'order_number' => $order->order_number,
                'expected_amount' => $this->expectedMinorUnits($order),
                'paid_amount' => $verifiedData['amount'] ?? null,
                'currency' => $verifiedData['currency'] ?? null,
                'status' => $verifiedData['status'] ?? null,
            ]);

            $this->markFailed($order, $verifiedData);

            return false;
        }

        // The browser callback and the Paystack webhook can arrive together:
        // lock the order row so only one of them completes it (stock is
        // decremented and admins are notified exactly once).
        $completedNow = DB::transaction(function () use ($order, $verifiedData): bool {
            $locked = Order::query()->lockForUpdate()->find($order->id);

            if ($locked === null || $locked->isPaid()) {
                return false;
            }

            Payment::updateOrCreate(
                ['reference' => $order->payment_reference],
                [
                    'order_id' => $order->id,
                    'gateway' => 'paystack',
                    'amount' => ($verifiedData['amount'] ?? 0) / 100,
                    'currency' => $order->currency,
                    'status' => 'success',
                    'gateway_transaction_id' => $verifiedData['id'] ?? null,
                    'channel' => $verifiedData['channel'] ?? null,
                    'fees' => isset($verifiedData['fees']) ? $verifiedData['fees'] / 100 : null,
                    'verified_at' => now(),
                    'raw_response' => $verifiedData,
                ]
            );

            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'paid_at' => now(),
            ]);

            foreach ($order->items as $item) {
                $item->product?->decrement('stock_quantity', min($item->quantity, $item->product->stock_quantity));
            }

            return true;
        });

        $order->refresh();

        if ($completedNow) {
            OrderPaid::dispatch($order);
        }

        return $order->isPaid();
    }

    /**
     * @param  array<string, mixed>  $verifiedData
     */
    protected function coversOrder(Order $order, array $verifiedData): bool
    {
        $status = $verifiedData['status'] ?? 'success';
        $currency = strtoupper((string) ($verifiedData['currency'] ?? ''));
        $amount = (int) round((float) ($verifiedData['amount'] ?? 0));

        return $status === 'success'
            && $currency === strtoupper($order->currency)
            && $amount >= $this->expectedMinorUnits($order);
    }

    protected function expectedMinorUnits(Order $order): int
    {
        return (int) round((float) $order->total * 100);
    }

    /**
     * @param  array<string, mixed>  $verifiedData
     */
    public function markFailed(Order $order, array $verifiedData): void
    {
        if ($order->fresh()?->isPaid()) {
            return;
        }

        // Paystack took money that does not match the order: keep what was
        // actually charged so it can be traced and returned.
        $mismatched = ($verifiedData['status'] ?? null) === 'success';

        Payment::updateOrCreate(
            ['reference' => $order->payment_reference],
            [
                'order_id' => $order->id,
                'gateway' => 'paystack',
                'amount' => $mismatched ? ($verifiedData['amount'] ?? 0) / 100 : $order->total,
                'currency' => $mismatched ? ($verifiedData['currency'] ?? $order->currency) : $order->currency,
                'status' => $mismatched ? 'mismatch' : 'failed',
                'gateway_transaction_id' => $verifiedData['id'] ?? null,
                'raw_response' => $verifiedData,
            ]
        );

        $order->update(['payment_status' => 'failed']);
    }
}
