<?php

use App\Events\OrderPaid;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// New paid orders, for the admin panel's live alerts.
Broadcast::channel(OrderPaid::CHANNEL, fn ($user) => $user->isAdmin());
