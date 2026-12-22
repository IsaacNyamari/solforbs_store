@php($seo = app(\App\Support\Seo::class))
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>{{ $seo->fullTitle($title ?? null) }}</title>

<meta name="robots" content="{{ $seo->robotsDirective($robots ?? null) }}" />
@if ($seo->isIndexable($robots ?? null))
    <link rel="canonical" href="{{ $seo->canonicalUrl() }}" />
@endif

@if (config('seo.verification.google'))
    <meta name="google-site-verification" content="{{ config('seo.verification.google') }}" />
@endif
@if (config('seo.verification.bing'))
    <meta name="msvalidate.01" content="{{ config('seo.verification.bing') }}" />
@endif

<meta name="description" content="{{ $seo->metaDescription() }}" />
<meta property="og:site_name" content="{{ config('app.name') }}" />
<meta property="og:locale" content="en_KE" />
<meta property="og:type" content="{{ $seo->type }}" />
<meta property="og:title" content="{{ $seo->socialTitle($title ?? null) }}" />
<meta property="og:description" content="{{ $seo->socialDescription() }}" />
<meta property="og:url" content="{{ $seo->canonicalUrl() }}" />
@if ($seo->image)
    <meta property="og:image" content="{{ url($seo->image) }}" />
@endif
<meta name="twitter:card" content="{{ $seo->image ? 'summary_large_image' : 'summary' }}" />
<meta name="twitter:title" content="{{ $seo->socialTitle($title ?? null) }}" />
<meta name="twitter:description" content="{{ $seo->socialDescription() }}" />
@if ($seo->image)
    <meta name="twitter:image" content="{{ url($seo->image) }}" />
@endif

@stack('meta')

@foreach ($seo->jsonLd as $schema)
    <script type="application/ld+json">{!! \App\Support\Seo::encodeJsonLd($schema) !!}</script>
@endforeach

@if (\App\Support\SiteIdentity::iconUrl())
    <link rel="icon" href="{{ \App\Support\SiteIdentity::iconUrl(32) }}" sizes="32x32" type="image/png">
    <link rel="icon" href="{{ \App\Support\SiteIdentity::iconUrl(192) }}" sizes="192x192" type="image/png">
    <link rel="apple-touch-icon" href="{{ \App\Support\SiteIdentity::iconUrl(180) }}">
@else
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
@endif

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance

@if (config('seo.google_analytics_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('seo.google_analytics_id') }}" data-navigate-once></script>
    <script data-navigate-once>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        const analyticsAllowed = () => /(?:^|;\s*)cookie_consent=all(?:;|$)/.test(document.cookie);
        gtag('consent', 'default', {
            analytics_storage: analyticsAllowed() ? 'granted' : 'denied',
            ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
        });
        window.addEventListener('cookie-consent', (event) => {
            gtag('consent', 'update', { analytics_storage: event.detail.choice === 'all' ? 'granted' : 'denied' });
        });
        gtag('js', new Date());
        gtag('config', @js(config('seo.google_analytics_id')), { send_page_view: false });
        document.addEventListener('livewire:navigated', () => {
            gtag('event', 'page_view', { page_location: location.href, page_title: document.title });
        });
        window.addEventListener('analytics', (event) => gtag('event', event.detail.name, event.detail.params));
    </script>
@endif
