<?php

namespace App\Models;

use App\Events\OrderUpdated;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'order_number',
    'user_id',
    'status',
    'payment_status',
    'payment_gateway',
    'payment_reference',
    'currency',
    'subtotal',
    'shipping_fee',
    'total',
    'customer_name',
    'customer_email',
    'customer_phone',
    'shipping_address',
    'notes',
    'paid_at',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasOne<Payment, $this>
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * @return HasMany<Refund, $this>
     */
    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    /**
     * Statuses an admin may set on a paid order. Money is only ever returned
     * through a refund, so "refunded" is not something to set by hand.
     */
    public const FULFILMENT_STATUSES = ['processing', 'packaging', 'in_transit', 'delivered', 'cancelled', 'returned'];

    /**
     * Where an order may go from each status. Single steps back are allowed
     * to undo a mistake.
     */
    private const TRANSITIONS = [
        'pending' => ['processing', 'cancelled'],
        'processing' => ['packaging', 'in_transit', 'delivered', 'cancelled'],
        'packaging' => ['processing', 'in_transit', 'delivered', 'cancelled'],
        'in_transit' => ['packaging', 'delivered', 'cancelled', 'returned'],
        'delivered' => ['in_transit', 'returned'],
        'cancelled' => ['processing'],
        'returned' => ['delivered'],
        'refunded' => [],
    ];

    /**
     * @return array<int, string>
     */
    public function nextStatuses(): array
    {
        return self::TRANSITIONS[$this->status] ?? [];
    }

    public static function statusLabel(string $status): string
    {
        return ucfirst(str_replace('_', ' ', $status));
    }

    /**
     * @return HasMany<OrderStatusHistory, $this>
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    protected static function booted(): void
    {
        static::created(fn (Order $order) => $order->recordStatus());
        static::updated(function (Order $order): void {
            if ($order->wasChanged('status')) {
                $order->recordStatus();
            }
        });
    }

    private function recordStatus(): void
    {
        $this->statusHistories()->create(['status' => $this->status ?? 'pending', 'user_id' => auth()->id()]);

        OrderUpdated::dispatch($this->id);
    }

    /**
     * Statuses that allow the customer's money to be refunded.
     */
    public const REFUNDABLE_STATUSES = ['cancelled', 'returned', 'refunded'];

    public function isRefundable(): bool
    {
        return $this->isPaid() && in_array($this->status, self::REFUNDABLE_STATUSES, true);
    }

    /**
     * Why the order may not be moved to the given status, or null if it may.
     */
    public function statusChangeBlocker(string $status): ?string
    {
        if ($status === $this->status) {
            return null;
        }

        if (! in_array($status, $this->nextStatuses(), true)) {
            return 'An order that is '.strtolower(self::statusLabel($this->status)).' cannot be moved to '.strtolower(self::statusLabel($status)).'.';
        }

        if (in_array($status, self::REFUNDABLE_STATUSES, true)) {
            return null;
        }

        if ($this->refunds()->where('status', '!=', Refund::STATUS_FAILED)->exists()) {
            return 'This order has a refund, so it cannot go back into fulfilment.';
        }

        if ($this->payment()->where('status', '!=', 'success')->exists()) {
            return 'Paystack has not confirmed this payment, so the order cannot be processed.';
        }

        return null;
    }

    /**
     * Only orders paid through checkout are real orders; unpaid checkout
     * attempts are kept for payment reconciliation but never shown in admin.
     */
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    /**
     * Checkout charges the products only and the delivery fee is collected on
     * delivery. Orders placed before that change had the fee in their total.
     */
    public function deliveryFeeDueOnDelivery(): bool
    {
        return (float) $this->shipping_fee > 0 && round((float) $this->total, 2) < round((float) $this->subtotal + (float) $this->shipping_fee, 2);
    }

    public function deliveryFeeLabel(): string
    {
        if ((float) $this->shipping_fee <= 0) {
            return 'Free';
        }

        $amount = $this->currency.' '.number_format((float) $this->shipping_fee, 0);

        return $this->deliveryFeeDueOnDelivery() ? $amount.', paid on delivery' : $amount;
    }

    /**
     * @param  Builder<Order>  $query
     * @return Builder<Order>
     */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('payment_status', 'paid');
    }
}
