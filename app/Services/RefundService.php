<?php

namespace App\Services;

use App\Exceptions\PaystackException;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class RefundService
{
    /**
     * Transaction statuses under which money can still be (partly) returned.
     */
    private const REFUNDABLE_TRANSACTION_STATUSES = ['success', 'reversed', 'reversal_pending', 'reversal-pending'];

    public function __construct(private PaystackService $paystack) {}

    /**
     * Refund a percentage of what the customer actually paid.
     *
     * Paystack is consulted first (the transaction, then every refund already
     * on it, including ones issued from the Paystack dashboard) and the refund
     * is recorded locally before it is sent, so it can never be sent twice or
     * exceed the amount paid. If Paystack cannot be reached nothing is sent.
     *
     * @throws RuntimeException with a message safe to show an admin.
     */
    public function refund(Order $order, float $percentage, string $reason, User $admin): Refund
    {
        if ($percentage <= 0 || $percentage > 100) {
            throw new RuntimeException('The refund percentage must be above 0 and at most 100.');
        }

        $payment = $order->payment;

        if (! $order->isRefundable() || $payment === null) {
            throw new RuntimeException('Only paid orders marked cancelled or returned can be refunded.');
        }

        $transaction = $this->verifiedTransaction($order, $payment);

        $this->sync($order);

        $refund = DB::transaction(function () use ($order, $payment, $percentage, $reason, $admin, $transaction): Refund {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

            if (! $locked->isRefundable()) {
                throw new RuntimeException('The order status changed. Reload the page and try again.');
            }

            $refunds = $locked->refunds()->get()->filter->holdsMoney();

            if ($refunds->contains('status', Refund::STATUS_UNKNOWN)) {
                throw new RuntimeException('An earlier refund is unconfirmed. Resend it before creating another.');
            }

            // Reversed with no refund on record (e.g. a chargeback): the money
            // has already left, so refunding again would pay twice.
            if ($transaction['status'] !== 'success' && $refunds->isEmpty()) {
                throw new RuntimeException('Paystack shows this transaction as reversed. Check the Paystack dashboard.');
            }

            $amount = $this->amountFor($payment, $percentage);
            $remaining = $this->refundableMinorUnits($locked);

            if ($amount < 1 || $amount > $remaining) {
                throw new RuntimeException('Only '.$order->currency.' '.number_format($remaining / 100, 2).' can still be refunded on this order.');
            }

            return $locked->refunds()->create([
                'payment_id' => $payment->id,
                'requested_by' => $admin->id,
                'reference' => 'RF-'.$locked->order_number.'-'.Str::upper(Str::random(6)),
                'percentage' => $percentage,
                'amount' => $amount / 100,
                'currency' => $payment->currency,
                'status' => Refund::STATUS_UNKNOWN,
                'reason' => $reason,
            ]);
        });

        return $this->send($refund);
    }

    /**
     * Send (or safely resend) a recorded refund. Paystack rejects a reference
     * it has already seen, so resending can never refund twice.
     *
     * @throws RuntimeException
     */
    public function send(Refund $refund): Refund
    {
        if ($refund->status !== Refund::STATUS_UNKNOWN) {
            return $refund;
        }

        try {
            $data = $this->paystack->createRefund(
                transactionReference: $refund->payment->reference,
                amount: $refund->amountInMinorUnits(),
                currency: $refund->currency,
                reference: $refund->reference,
                merchantNote: Str::limit("[{$refund->reference}] {$refund->reason}", 200),
            );
        } catch (PaystackException $e) {
            Log::error('Paystack refund request failed', [
                'refund' => $refund->reference,
                'http_status' => $e->httpStatus,
                'message' => $e->getMessage(),
            ]);

            // 409: Paystack already has this reference.
            if ($e->httpStatus === 409) {
                $this->sync($refund->order);

                return $refund->refresh();
            }

            if ($e->rejected) {
                $refund->update(['status' => Refund::STATUS_FAILED, 'failure_message' => Str::limit($e->getMessage(), 250)]);

                throw $e;
            }

            throw new RuntimeException('Paystack did not confirm the refund. It is saved as unconfirmed: use "Refresh from Paystack", then "Resend" if it is still unconfirmed.', previous: $e);
        }

        $this->apply($refund, $data);

        return $refund;
    }

    /**
     * Bring the local refunds in line with Paystack, which is the source of
     * truth for money that has moved.
     *
     * @throws PaystackException
     */
    public function sync(Order $order): void
    {
        $payment = $order->payment()->first();

        if ($payment === null) {
            return;
        }

        if ($payment->gateway_transaction_id === null) {
            $this->verifiedTransaction($order, $payment);
        }

        $transactionId = (int) $payment->gateway_transaction_id;
        $seen = [];

        foreach ($this->paystack->listRefunds($transactionId) as $data) {
            $transaction = $data['transaction'] ?? null;

            if ((int) (is_array($transaction) ? ($transaction['id'] ?? 0) : $transaction) !== $transactionId) {
                continue;
            }

            $refund = $order->refunds()->where('gateway_refund_id', $data['id'])->first()
                ?? $order->refunds()->whereNull('gateway_refund_id')->get()
                    ->first(fn (Refund $candidate): bool => str_contains((string) ($data['merchant_note'] ?? ''), "[{$candidate->reference}]"))
                ?? $order->refunds()->create([
                    'payment_id' => $payment->id,
                    'reference' => 'EXT-'.$data['id'],
                    'amount' => ($data['amount'] ?? 0) / 100,
                    'currency' => $data['currency'] ?? $payment->currency,
                    'reason' => 'Issued outside this store',
                ]);

            $this->apply($refund, $data);
            $seen[] = $refund->id;
        }

        foreach ($order->refunds()->whereNotNull('gateway_refund_id')->whereNotIn('id', $seen)->get() as $refund) {
            $this->apply($refund, $this->paystack->fetchRefund((int) $refund->gateway_refund_id));
        }
    }

    /**
     * Send the customer's account details for a refund Paystack could not
     * complete on its own.
     *
     * @throws PaystackException
     */
    public function retryWithAccount(Refund $refund, string $accountNumber, string $bankId): void
    {
        $this->sync($refund->order);
        $refund->refresh();

        if ($refund->status !== Refund::STATUS_NEEDS_ATTENTION || $refund->gateway_refund_id === null) {
            throw new RuntimeException('Paystack is no longer asking for account details on this refund.');
        }

        $this->apply($refund, $this->paystack->retryRefund((int) $refund->gateway_refund_id, $refund->currency, $accountNumber, $bankId));
    }

    public function amountFor(Payment $payment, float $percentage): int
    {
        $paid = (int) round((float) $payment->amount * 100);

        // Whole-number maths (percentage in hundredths), rounded down.
        return intdiv($paid * (int) round($percentage * 100), 10000);
    }

    public function refundableMinorUnits(Order $order): int
    {
        $paid = (int) round((float) ($order->payment()->value('amount') ?? 0) * 100);
        $held = $order->refunds()->get()->filter->holdsMoney()->sum(fn (Refund $refund): int => $refund->amountInMinorUnits());

        return max(0, $paid - (int) $held);
    }

    /**
     * @return array<string, mixed>
     */
    private function verifiedTransaction(Order $order, Payment $payment): array
    {
        $data = $this->paystack->verifyTransaction($payment->reference);

        $matches = ($data['reference'] ?? null) === $payment->reference
            && in_array($data['status'] ?? null, self::REFUNDABLE_TRANSACTION_STATUSES, true)
            && strtoupper((string) ($data['currency'] ?? '')) === strtoupper($payment->currency)
            && (int) ($data['amount'] ?? 0) === (int) round((float) $payment->amount * 100)
            && isset($data['id']);

        if (! $matches) {
            throw new RuntimeException("Paystack's record of this transaction does not match order {$order->order_number}. Verify it before refunding.");
        }

        $payment->update(['gateway_transaction_id' => $data['id'], 'verified_at' => now()]);

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function apply(Refund $refund, array $data): void
    {
        $known = [
            Refund::STATUS_PENDING,
            Refund::STATUS_PROCESSING,
            Refund::STATUS_NEEDS_ATTENTION,
            Refund::STATUS_PROCESSED,
            Refund::STATUS_FAILED,
        ];

        // An unrecognised status keeps the money counted as refunded.
        $status = in_array($data['status'] ?? null, $known, true) ? $data['status'] : Refund::STATUS_PENDING;

        $refund->update([
            'gateway_refund_id' => $data['id'] ?? $refund->gateway_refund_id,
            'status' => $status,
            'amount' => isset($data['amount']) ? $data['amount'] / 100 : $refund->amount,
            'failure_message' => null,
            'raw_response' => $data,
            'processed_at' => $status === Refund::STATUS_PROCESSED ? ($refund->processed_at ?? now()) : null,
        ]);

        // The money has reached Paystack's processor: move the order on.
        if ($status === Refund::STATUS_PROCESSED) {
            $order = $refund->order()->first();

            if ($order !== null && in_array($order->status, ['cancelled', 'returned'], true)) {
                $order->update(['status' => 'refunded']);
            }
        }
    }
}
