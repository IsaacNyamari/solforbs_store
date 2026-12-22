<?php

namespace App\Support;

/**
 * Single source of truth for delivery fees, shared by checkout, the
 * storefront delivery copy and the Product structured data.
 *
 * The store sells online only and delivers every order: there is no walk-in
 * shopping or collection. Checkout charges the products; the delivery fee is
 * recorded on the order and paid on delivery.
 */
class Shipping
{
    public static function onlineOnlyNotice(): string
    {
        return 'We are an online-only store: every order is delivered to you. There is no walk-in shopping or in-store collection.';
    }

    /**
     * @return array<string, array{label: string, fee: float}>
     */
    public static function zones(): array
    {
        return (array) config('shop.shipping.zones', []);
    }

    /**
     * The delivery fee in the given zone, or null when the zone is unknown
     * (e.g. the customer hasn't chosen one yet).
     */
    public static function feeFor(string $zone): ?float
    {
        $settings = self::zones()[$zone] ?? null;

        return $settings === null ? null : (float) $settings['fee'];
    }

    /**
     * A rate that holds for delivery anywhere in Kenya (the highest zone
     * fee), used where a single country-level rate is
     * needed, such as Product structured data.
     */
    public static function nationwideFee(): float
    {
        return (float) collect(self::zones())->max('fee');
    }

    public static function summary(): string
    {
        $currency = config('shop.currency');
        $format = fn (float $amount) => $currency.' '.number_format($amount, 0);
        $fees = collect(self::zones())->pluck('fee')->unique();

        $charge = $fees->count() === 1
            ? 'Delivery across Kenya is '.$format((float) $fees->first()).'.'
            : 'Delivery is '.collect(self::zones())
                ->map(fn (array $zone) => $format((float) $zone['fee']).' '.lcfirst($zone['label']))
                ->implode(' and ').'.';

        return $charge.' The delivery fee is paid on delivery, not at checkout.';
    }

    /**
     * @return array{0: int, 1: int}|null
     */
    public static function dayRange(?string $configured): ?array
    {
        if (blank($configured) || ! preg_match('/^\s*(\d+)\s*(?:-\s*(\d+))?\s*$/', $configured, $matches)) {
            return null;
        }

        $min = (int) $matches[1];

        return [$min, isset($matches[2]) ? max($min, (int) $matches[2]) : $min];
    }

    /**
     * @return array<string, array{name: string, county?: string, intro?: ?string, delivery_estimate?: ?string}>
     */
    public static function serviceAreas(): array
    {
        return (array) config('shop.service_areas', []);
    }
}
