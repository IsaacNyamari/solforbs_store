<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Collection;

/**
 * Builds schema.org JSON-LD from real catalogue data. Nothing here invents
 * values: optional properties (condition, delivery times, logo, phone...)
 * are only emitted when the business has actually configured them.
 */
class StructuredData
{
    public static function organizationId(): string
    {
        return url('/').'#organization';
    }

    /**
     * @return array<string, mixed>
     */
    public static function product(Product $product): array
    {
        $url = route('shop.product', $product->slug);
        $currency = $product->currency ?: config('shop.currency');
        $price = (float) $product->price;

        $offer = array_filter([
            '@type' => 'Offer',
            'url' => $url,
            'price' => number_format($price, 2, '.', ''),
            'priceCurrency' => $currency,
            'availability' => $product->isInStock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => config('seo.item_condition') ? 'https://schema.org/'.config('seo.item_condition') : null,
            'priceSpecification' => $product->hasGenuineDiscount() ? [
                '@type' => 'UnitPriceSpecification',
                'priceType' => 'https://schema.org/StrikethroughPrice',
                'price' => number_format((float) $product->regular_price, 2, '.', ''),
                'priceCurrency' => $currency,
            ] : null,
            'shippingDetails' => self::shippingDetails($currency),
            'seller' => ['@id' => self::organizationId()],
        ], fn ($value) => $value !== null);

        $description = Seo::clean($product->description ?: $product->short_description, 5000);

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            '@id' => $url.'#product',
            'name' => $product->name,
            'description' => $description !== '' ? $description : null,
            'url' => $url,
            'image' => $product->allImageUrls() ?: null,
            'sku' => filled($product->sku) ? $product->sku : null,
            'brand' => $product->brand ? ['@type' => 'Brand', 'name' => $product->brand->name] : null,
            'category' => $product->category?->name,
            'offers' => $offer,
            'aggregateRating' => $product->review_count > 0 && (float) $product->average_rating > 0 ? [
                '@type' => 'AggregateRating',
                'ratingValue' => (float) $product->average_rating,
                'reviewCount' => $product->review_count,
                'bestRating' => 5,
                'worstRating' => 1,
            ] : null,
        ], fn ($value) => $value !== null);
    }

    /**
     * Country-level shipping for Kenya. Free delivery only applies within
     * Nairobi, so the rate published here is the one that holds anywhere in
     * Kenya; advertising "free" nationwide would understate the cost.
     *
     * @return array<string, mixed>
     */
    public static function shippingDetails(string $currency): array
    {
        $handling = Shipping::dayRange(config('shop.shipping.handling_days'));
        $transit = Shipping::dayRange(config('shop.shipping.transit_days'));

        return array_filter([
            '@type' => 'OfferShippingDetails',
            'shippingRate' => [
                '@type' => 'MonetaryAmount',
                'value' => number_format(Shipping::nationwideFee(), 2, '.', ''),
                'currency' => $currency,
            ],
            'shippingDestination' => [
                '@type' => 'DefinedRegion',
                'addressCountry' => 'KE',
            ],
            'deliveryTime' => $handling && $transit ? [
                '@type' => 'ShippingDeliveryTime',
                'handlingTime' => ['@type' => 'QuantitativeValue', 'minValue' => $handling[0], 'maxValue' => $handling[1], 'unitCode' => 'DAY'],
                'transitTime' => ['@type' => 'QuantitativeValue', 'minValue' => $transit[0], 'maxValue' => $transit[1], 'unitCode' => 'DAY'],
            ] : null,
        ], fn ($value) => $value !== null);
    }

    /**
     * @param  array<int, array{name: string, url: string}>  $crumbs
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $crumbs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)->values()->map(fn (array $crumb, int $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ])->all(),
        ];
    }

    /**
     * @param  Collection<int, Product>  $products
     * @return array<string, mixed>
     */
    public static function itemList(Collection $products, string $name, int $startPosition = 1): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => $name,
            'itemListElement' => $products->values()->map(fn (Product $product, int $index) => [
                '@type' => 'ListItem',
                'position' => $startPosition + $index,
                'url' => route('shop.product', $product->slug),
                'name' => $product->name,
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function organization(): array
    {
        $email = (string) config('mail.from.address');
        $phone = Setting::get('contact_phone', config('shop.contact_phone'));

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'OnlineStore',
            '@id' => self::organizationId(),
            'name' => config('app.name'),
            'url' => url('/'),
            'logo' => config('seo.organization.logo') ?: SiteIdentity::iconUrl(512) ?? SiteIdentity::logoUrl(),
            'email' => $email !== '' && ! str_ends_with($email, '@example.com') ? $email : null,
            'telephone' => filled($phone) ? $phone : null,
            'currenciesAccepted' => config('shop.currency'),
            'areaServed' => ['@type' => 'Country', 'name' => 'Kenya'],
            'sameAs' => config('seo.organization.same_as') ?: null,
        ], fn ($value) => $value !== null);
    }

    /**
     * @return array<string, mixed>
     */
    public static function website(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('app.name'),
            'url' => url('/'),
            'inLanguage' => 'en-KE',
            'publisher' => ['@id' => self::organizationId()],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => ['@type' => 'EntryPoint', 'urlTemplate' => route('shop.index').'?q={search_term_string}'],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }
}
