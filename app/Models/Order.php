<?php

namespace App\Models;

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
     * Statuses an admin may set on a paid order.
     */
    public const FULFILMENT_STATUSES = ['processing', 'completed', 'cancelled', 'refunded'];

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
