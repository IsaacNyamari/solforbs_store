<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * A checkout payment was confirmed. Broadcast to every admin browser (Reverb)
 * so the new order pops up instantly. Queued, so a Reverb outage can never
 * slow down or break the shopper's payment confirmation.
 */
class OrderPaid implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public const CHANNEL = 'admin.orders';

    public function __construct(public Order $order) {}

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return [new PrivateChannel(self::CHANNEL)];
    }

    public function broadcastAs(): string
    {
        return 'order.paid';
    }

    /**
     * @return array{order_number: string, customer: string, total: string, items: int, url: string}
     */
    public function broadcastWith(): array
    {
        return [
            'order_number' => (string) $this->order->order_number,
            'customer' => (string) $this->order->customer_name,
            'total' => $this->order->currency.' '.number_format((float) $this->order->total, 2),
            'items' => (int) $this->order->items()->sum('quantity'),
            'url' => route('admin.orders.show', $this->order),
        ];
    }
}
