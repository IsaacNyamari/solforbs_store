<?php

namespace App\Http\Controllers;

use App\Actions\ConfirmOrderPayment;
use App\Models\Order;
use App\Services\RefundService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaystackWebhookController extends Controller
{
    public function handle(Request $request, ConfirmOrderPayment $confirm, RefundService $refunds): Response
    {
        $secret = (string) config('services.paystack.secret_key');

        $signature = $request->header('x-paystack-signature', '');
        $expected = hash_hmac('sha512', $request->getContent(), $secret);

        if ($secret === '' || ! hash_equals($expected, $signature)) {
            return response('Invalid signature', 401);
        }

        $payload = $request->json()->all();

        // The body only says which order to look at; what happened is read back
        // from Paystack. If that fails, the error response makes Paystack retry.
        $event = (string) ($payload['event'] ?? '');

        if ($event === 'charge.success') {
            $order = $this->findOrder($payload['data']['reference'] ?? null);

            if ($order) {
                $confirm($order);
            }
        } elseif (str_starts_with($event, 'refund.')) {
            $order = $this->findOrder($payload['data']['transaction_reference'] ?? null);

            if ($order) {
                $refunds->sync($order);
            }
        }

        return response('OK', 200);
    }

    private function findOrder(?string $reference): ?Order
    {
        return $reference ? Order::query()->where('payment_reference', $reference)->first() : null;
    }
}
