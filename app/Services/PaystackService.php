<?php

namespace App\Services;

use App\Exceptions\PaystackException;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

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
        return (array) $this->send('Unable to start Paystack mobile money charge', fn (PendingRequest $client) => $client->post('/charge', [
            'email' => $email,
            'amount' => (int) round($amount * 100),
            'reference' => $reference,
            'currency' => $currency,
            'mobile_money' => [
                'phone' => $this->normalizeKenyanPhone($phone),
                'provider' => $provider,
            ],
        ]));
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
        return (array) $this->send('Unable to verify Paystack transaction', fn (PendingRequest $client) => $client->get('/transaction/verify/'.rawurlencode($reference)));
    }

    /**
     * @param  int  $amount  In the currency's subunit.
     * @return array<string, mixed>
     */
    public function createRefund(string $transactionReference, int $amount, string $currency, string $reference, string $merchantNote): array
    {
        return (array) $this->send('Paystack did not accept the refund', fn (PendingRequest $client) => $client->post('/refund', [
            'transaction' => $transactionReference,
            'amount' => $amount,
            'currency' => $currency,
            'reference' => $reference,
            'merchant_note' => $merchantNote,
        ]));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listRefunds(int $transactionId): array
    {
        return (array) $this->send('Unable to list Paystack refunds', fn (PendingRequest $client) => $client->get('/refund', [
            'transaction' => $transactionId,
            'perPage' => 100,
        ]));
    }

    /**
     * @return array<string, mixed>
     */
    public function fetchRefund(int $refundId): array
    {
        return (array) $this->send('Unable to fetch the Paystack refund', fn (PendingRequest $client) => $client->get("/refund/{$refundId}"));
    }

    /**
     * Only valid for a refund Paystack has flagged as "needs-attention".
     *
     * @return array<string, mixed>
     */
    public function retryRefund(int $refundId, string $currency, string $accountNumber, string $bankId): array
    {
        return (array) $this->send('Unable to retry the Paystack refund', fn (PendingRequest $client) => $client->post("/refund/retry_with_customer_details/{$refundId}", [
            'refund_account_details' => [
                'currency' => $currency,
                'account_number' => $accountNumber,
                'bank_id' => $bankId,
            ],
        ]));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listBanks(string $currency): array
    {
        return (array) $this->send('Unable to list Paystack banks', fn (PendingRequest $client) => $client->get('/bank', [
            'currency' => $currency,
        ]));
    }

    public function isConfigured(): bool
    {
        return filled(config('services.paystack.secret_key'));
    }

    /**
     * @param  Closure(PendingRequest): Response  $request
     */
    private function send(string $context, Closure $request): mixed
    {
        try {
            $response = $request($this->client());
        } catch (ConnectionException $e) {
            throw new PaystackException("{$context}: Paystack could not be reached.", previous: $e);
        }

        if ($response->failed() || ! $response->json('status')) {
            throw new PaystackException(
                "{$context}: ".$response->json('message', 'Unknown error'),
                rejected: ! $response->serverError(),
                httpStatus: $response->status(),
            );
        }

        return $response->json('data', []);
    }

    private function client(): PendingRequest
    {
        return Http::withToken((string) config('services.paystack.secret_key'))
            ->acceptJson()
            ->connectTimeout(10)
            ->timeout(30)
            ->baseUrl(self::BASE_URL);
    }
}
