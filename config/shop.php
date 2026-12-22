<?php

return [

    'currency' => 'KES',

    /*
    | Customer care number shown in the footer and published in the store's
    | structured data. An admin can override it in Admin → Customize.
    */

    'contact_phone' => env('SHOP_CONTACT_PHONE', '+254 711 777 992'),

    /*
    |--------------------------------------------------------------------------
    | Shipping
    |--------------------------------------------------------------------------
    |
    | The customer picks a delivery zone at checkout. Each zone has a fee;
    | zones marked `free_over_threshold` deliver free once the cart subtotal
    | reaches `free_threshold`. Confirmed business rule: free delivery within
    | Nairobi on orders of KES 5,000 or more; otherwise KES 300 anywhere in Kenya. Checkout, the storefront copy and the Product
    | structured data all read these values, so what is advertised always
    | matches what is charged.
    |
    | Handling/transit days ("1-2") are only published when set, since they
    | must reflect real operational data.
    |
    */

    'shipping' => [
        'free_threshold' => (float) env('SHOP_FREE_SHIPPING_THRESHOLD', 5000),
        'zones' => [
            'nairobi' => [
                'label' => 'Within Nairobi',
                'fee' => (float) env('SHOP_NAIROBI_DELIVERY_FEE', 300),
                'free_over_threshold' => true,
            ],
            'outside_nairobi' => [
                'label' => 'Outside Nairobi',
                'fee' => (float) env('SHOP_OUTSIDE_NAIROBI_DELIVERY_FEE', 300),
                'free_over_threshold' => false,
            ],
        ],
        'handling_days' => env('SHOP_HANDLING_DAYS'),
        'transit_days' => env('SHOP_TRANSIT_DAYS'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Delivery service areas
    |--------------------------------------------------------------------------
    |
    | Towns that get their own delivery landing page (/delivery/{slug}). Only
    | list places the business genuinely delivers to. An area is indexed and
    | added to the sitemap only when it has a written, town-specific `intro`,
    | which keeps thin, name-swapped "doorway" pages out of search engines.
    |
    | Example:
    |
    | 'nairobi' => [
    |     'name' => 'Nairobi',
    |     'county' => 'Nairobi County',
    |     'intro' => 'We deliver across Nairobi, from the CBD to Westlands, Kilimani and Embakasi...',
    |     'delivery_estimate' => '1-2 business days',
    | ],
    |
    */

    'service_areas' => [],

    /*
    |--------------------------------------------------------------------------
    | Returns and refunds
    |--------------------------------------------------------------------------
    |
    | Published on the Returns & Refunds page and in the Terms. These are
    | business commitments, so confirm them before going live and change them
    | here (or in .env) rather than in the page copy.
    |
    */

    'returns' => [
        'window_days' => (int) env('SHOP_RETURN_WINDOW_DAYS', 7),
        'refund_days' => (int) env('SHOP_REFUND_DAYS', 7),

        // Percentage of the amount paid that is pre-filled when an admin
        // refunds an order. The admin can change it for each refund.
        'refund_percentage' => [
            'cancelled' => (float) env('SHOP_REFUND_PERCENT_CANCELLED', 100),
            'returned' => (float) env('SHOP_REFUND_PERCENT_RETURNED', 100),
        ],
    ],

];
