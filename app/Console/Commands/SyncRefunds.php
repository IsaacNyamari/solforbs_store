<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Refund;
use App\Services\PaystackService;
use App\Services\RefundService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('refunds:sync')]
#[Description('Ask Paystack for the status of open refunds and update their orders')]
class SyncRefunds extends Command
{
    public function handle(PaystackService $paystack, RefundService $refunds): int
    {
        if (! $paystack->isConfigured()) {
            return self::SUCCESS;
        }

        $orders = Order::query()
            ->whereHas('refunds', fn ($query) => $query->whereNotIn('status', [Refund::STATUS_PROCESSED, Refund::STATUS_FAILED]))
            ->get();

        foreach ($orders as $order) {
            try {
                $refunds->sync($order);
                $this->line("{$order->order_number}: {$order->refunds()->pluck('status')->implode(', ')} (order {$order->fresh()?->status})");
            } catch (Throwable $e) {
                $this->warn("{$order->order_number}: {$e->getMessage()}");
            }
        }

        $this->info("Checked {$orders->count()} order(s) with open refunds.");

        return self::SUCCESS;
    }
}
