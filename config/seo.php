<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Indexability
    |--------------------------------------------------------------------------
    |
    | When false every page is served with "noindex, nofollow" and robots.txt
    | disallows crawling, so staging / local copies never end up in Google.
    | Defaults to true only when APP_ENV=production.
    |
    */

    'indexable' => (bool) env('SEO_INDEXABLE', env('APP_ENV') === 'production'),

    /*
    | 301-redirect GET requests on a non-canonical scheme/host (http://, www.)
    | to the scheme and host of APP_URL. Enable only once DNS/TLS is final.
    */

    'redirect_to_canonical_host' => (bool) env('SEO_REDIRECT_TO_CANONICAL_HOST', false),

    'default_description' => 'Shop genuine electronics, gadgets and accessories online in Kenya. Prices in KES with secure Paystack checkout.',

    /*
    | schema.org itemCondition for every product (e.g. "NewCondition"). Left
    | null unless the business confirms every listed item has that condition.
    */

    'item_condition' => env('SEO_ITEM_CONDITION'),

    'organization' => [
        'logo' => env('SEO_ORGANIZATION_LOGO'),
        'same_as' => array_values(array_filter(explode(',', (string) env('SEO_SAME_AS', '')))),
    ],

    /*
    | Route names that must never be indexed (account, cart, checkout, auth...).
    */

    'noindex_routes' => [
        'cart',
        'checkout',
        'order.success',
        'orders.*',
        'dashboard',
        'login',
        'register',
        'password.*',
        'verification.*',
        'two-factor.*',
        'profile.edit',
        'appearance.edit',
        'security.edit',
        'admin.*',
    ],

    'verification' => [
        'google' => env('GOOGLE_SITE_VERIFICATION'),
        'bing' => env('BING_SITE_VERIFICATION'),
    ],

    'google_analytics_id' => env('GOOGLE_ANALYTICS_ID'),

];
