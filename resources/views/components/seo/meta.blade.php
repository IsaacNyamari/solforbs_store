@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => null,
    'canonical' => null,
    'robots' => null,
    'jsonLd' => [],
    'ogTitle' => null,
    'ogDescription' => null,
])

{{-- Fills the request's SEO metadata; partials/head renders it into the layout <head>. --}}
@php
    $seo = app(\App\Support\Seo::class)->fill([
        'title' => $title,
        'description' => $description,
        'image' => $image,
        'type' => $type,
        'canonical' => $canonical,
        'robots' => $robots,
        'ogTitle' => $ogTitle,
        'ogDescription' => $ogDescription,
    ]);

    foreach (array_filter($jsonLd) as $schema) {
        $seo->addJsonLd($schema);
    }
@endphp
