<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PaystackService
{
    private const BASE_URL = 'https://api.paystack.co';

    /**
     * Charge a customer's mobile money wallet (e.g. M-Pesa) directly, without
     * redirecting to a hosted Paystack checkout page. This triggers an STK
     * push / payment prompt on the customer's phone.
     *
     * @return array<string, mixed>
     */
    public function chargeMobileMoney(
        string $email,
        float $amount,
        string $reference,
        string $phone,
        string $currency = 'KES',
        string $provider = 'mpesa',
    ): array {
        $response = $this->client()->post('/charge', [
            'email' => $email,
            'amount' => (int) round($amount * 100),
            'reference' => $reference,
            'currency' => $currency,
            'mobile_money' => [
                'phone' => $this->normalizeKenyanPhone($phone),
                'provider' => $provider,
            ],
        ]);

        if ($response->failed() || ! $response->json('status')) {
            throw new RuntimeException(
                'Unable to start Paystack mobile money charge: '.$response->json('message', 'Unknown error')
            );
        }

        return $response->json('data', []);
    }

    /**
     * Normalize a Kenyan phone number to the "+254XXXXXXXXX" format Paystack's
     * mobile money charge requires (confirmed against the live API — local
     * "07XX..." and unprefixed "254XX..." are both rejected as invalid).
     */
    private function normalizeKenyanPhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '254') && strlen($digits) > 9) {
            return '+'.$digits;
        }

        if (str_starts_with($digits, '0')) {
            return '+254'.substr($digits, 1);
        }

        return '+254'.$digits;
    }

    /**
     * @return array<string, mixed>
     */
    public function verifyTransaction(string $reference): array
    {
        $response = $this->client()->get("/transaction/verify/{$reference}");

        if ($response->failed() || ! $response->json('status')) {
            throw new RuntimeException(
                'Unable to verify Paystack transaction: '.$response->json('message', 'Unknown error')
            );
        }

        return $response->json('data', []);
    }

    public function isConfigured(): bool
    {
        return filled(config('services.paystack.secret_key'));
    }

    private function client(): PendingRequest
    {
        return Http::withToken((string) config('services.paystack.secret_key'))
            ->acceptJson()
            ->baseUrl(self::BASE_URL);
    }
}
