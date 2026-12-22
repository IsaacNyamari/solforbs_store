<?php

namespace App\Console\Commands;

use App\Actions\ConfirmOrderPayment;
use App\Models\Order;
use App\Services\PaystackService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('payments:reconcile {--hours=48 : How far back to look for unconfirmed payments}')]
#[Description('Re-check unconfirmed payments with Paystack')]
class ReconcilePayments extends Command
{
    public function handle(PaystackService $paystack, ConfirmOrderPayment $confirm): int
    {
        if (! $paystack->isConfigured()) {
            return self::SUCCESS;
        }

        // Customers who paid after closing the page, where the webhook was missed.
        $unconfirmed = Order::query()
            ->where('payment_status', '!=', 'paid')
            ->whereNotNull('payment_reference')
            ->whereBetween('created_at', [now()->subHours((int) $this->option('hours')), now()->subMinutes(2)])
            ->get();

        foreach ($unconfirmed as $order) {
            try {
                $confirm($order);
            } catch (Throwable $e) {
                $this->warn("{$order->order_number}: {$e->getMessage()}");
            }
        }

        $this->info("Checked {$unconfirmed->count()} unconfirmed payment(s).");

        return self::SUCCESS;
    }
}
