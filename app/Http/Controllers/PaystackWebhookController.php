<?php

namespace App\Http\Controllers;

use App\Actions\CompletePaidOrder;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaystackWebhookController extends Controller
{
    public function handle(Request $request, CompletePaidOrder $completeOrder): Response
    {
        $secret = (string) config('services.paystack.secret_key');

        $signature = $request->header('x-paystack-signature', '');
        $expected = hash_hmac('sha512', $request->getContent(), $secret);

        if ($secret === '' || ! hash_equals($expected, $signature)) {
            return response('Invalid signature', 401);
        }

        $payload = $request->json()->all();

        if (($payload['event'] ?? null) === 'charge.success') {
            $data = $payload['data'] ?? [];
            $reference = $data['reference'] ?? null;

            $order = $reference ? Order::query()->where('payment_reference', $reference)->first() : null;

            if ($order) {
                $completeOrder($order, $data);
            }
        }

        return response('OK', 200);
    }
}
