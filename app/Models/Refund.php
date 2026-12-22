<?php

namespace App\Models;

use App\Events\OrderUpdated;
use Database\Factories\RefundFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id',
    'payment_id',
    'requested_by',
    'reference',
    'gateway_refund_id',
    'percentage',
    'amount',
    'currency',
    'status',
    'reason',
    'failure_message',
    'raw_response',
    'processed_at',
])]
class Refund extends Model
{
    /** @use HasFactory<RefundFactory> */
    use HasFactory;

    /**
     * Sent (or about to be sent) to Paystack, but Paystack has not confirmed
     * whether it accepted it.
     */
    public const STATUS_UNKNOWN = 'unknown';

    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_NEEDS_ATTENTION = 'needs-attention';

    public const STATUS_PROCESSED = 'processed';

    public const STATUS_FAILED = 'failed';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'amount' => 'decimal:2',
            'raw_response' => 'array',
            'processed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (Refund $refund): void {
            if ($refund->wasRecentlyCreated || $refund->wasChanged('status')) {
                OrderUpdated::dispatch((int) $refund->order_id);
            }
        });
    }

    /**
     * Only a failed refund is known not to take money back from the store;
     * every other status counts against what can still be refunded.
     */
    public function holdsMoney(): bool
    {
        return $this->status !== self::STATUS_FAILED;
    }

    public function amountInMinorUnits(): int
    {
        return (int) round((float) $this->amount * 100);
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<Payment, $this>
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}
