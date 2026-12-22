<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Product image migration
    |--------------------------------------------------------------------------
    |
    | Product images imported from external hosts are downloaded on the
    | production server (never committed to Git) into this disk/directory.
    | The "public" disk lives in storage/app/public, which must be a
    | persistent directory shared between releases.
    |
    */

    'disk' => env('MEDIA_DISK', 'public'),

    'directory' => env('MEDIA_DIRECTORY', 'products'),

    /*
    | Feature flag: serve downloaded local copies instead of the external URLs.
    | Turn off to instantly fall back to the original image hosts.
    */

    'use_local_images' => (bool) env('MEDIA_USE_LOCAL_IMAGES', true),

    'allowed_schemes' => env('MEDIA_ALLOW_HTTP', false) ? ['https', 'http'] : ['https'],

    /*
    | Optional allowlist of hosts images may be fetched from (empty = any public host).
    */

    'allowed_hosts' => array_values(array_filter(explode(',', (string) env('MEDIA_ALLOWED_HOSTS', '')))),

    /*
    | Hosts whose images the business owns or is licensed to reuse. Images from
    | any other host are flagged for a rights review in the audit report.
    */

    'trusted_source_hosts' => array_values(array_filter(explode(',', (string) env('MEDIA_TRUSTED_SOURCE_HOSTS', 'rapidtech.co.ke')))),

    'max_bytes' => (int) env('MEDIA_MAX_BYTES', 10 * 1024 * 1024),

    'max_pixels' => (int) env('MEDIA_MAX_PIXELS', 40_000_000),

    'connect_timeout' => (int) env('MEDIA_CONNECT_TIMEOUT', 5),

    'timeout' => (int) env('MEDIA_TIMEOUT', 30),

    'max_redirects' => 3,

    'max_attempts' => (int) env('MEDIA_MAX_ATTEMPTS', 5),

    'stale_processing_minutes' => 30,

    'queue' => env('MEDIA_QUEUE', 'default'),

    /*
    | Responsive WebP widths generated once at download time. Smaller source
    | images are never upscaled.
    */

    'variant_widths' => [320, 640, 1024],

    'webp_quality' => 80,

    'avif' => (bool) env('MEDIA_GENERATE_AVIF', false),

    'avif_quality' => 55,

];
