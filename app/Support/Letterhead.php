<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Business details printed on exported documents (price list, reports),
 * edited in Admin → Settings → General.
 */
class Letterhead
{
    public const SETTINGS = [
        'tagline' => 'letterhead_tagline',
        'address' => 'letterhead_address',
        'email' => 'letterhead_email',
        'payment' => 'letterhead_payment',
    ];

    public const DEFAULT_PAYMENT = 'Order online and pay securely with M-Pesa via Paystack at checkout.';

    /**
     * @return array{name: string, tagline: ?string, address: ?string, phone: ?string, email: ?string, website: string, payment: string, delivery: string, logo_path: ?string}
     */
    public static function details(): array
    {
        $email = Setting::get(self::SETTINGS['email']) ?: (string) config('mail.from.address');

        return [
            'name' => (string) config('app.name'),
            'tagline' => Setting::get(self::SETTINGS['tagline']) ?: null,
            'address' => Setting::get(self::SETTINGS['address']) ?: null,
            'phone' => Setting::get('contact_phone', config('shop.contact_phone')) ?: null,
            'email' => $email !== '' && ! str_ends_with($email, '@example.com') ? $email : null,
            'website' => (string) preg_replace('#^https?://#', '', rtrim(url('/'), '/')),
            'payment' => Setting::get(self::SETTINGS['payment']) ?: self::DEFAULT_PAYMENT,
            'delivery' => Shipping::onlineOnlyNotice().' '.Shipping::summary(),
            'logo_path' => SiteIdentity::logoFile() ?? SiteIdentity::iconFile(512),
        ];
    }
}
