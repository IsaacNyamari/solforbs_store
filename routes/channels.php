<?php

use App\Events\OrderPaid;
use App\Models\Order;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// New paid orders, for the admin panel's live alerts.
Broadcast::channel(OrderPaid::CHANNEL, fn ($user) => $user->isAdmin());

// Live progress of one order, for admins and the customer who placed it.
Broadcast::channel('orders.{order}', fn ($user, Order $order) => $user->isAdmin() || $order->user_id === $user->id);
