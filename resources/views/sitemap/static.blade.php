<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
    </url>
    <url>
        <loc>{{ route('shop.index') }}</loc>
    </url>
    <url>
        <loc>{{ route('delivery') }}</loc>
    </url>
    <url>
        <loc>{{ route('contact') }}</loc>
    </url>
    <url>
        <loc>{{ route('returns') }}</loc>
    </url>
    <url>
        <loc>{{ route('terms') }}</loc>
    </url>
    <url>
        <loc>{{ route('privacy') }}</loc>
    </url>
    @foreach ($serviceAreaSlugs as $slug)
    <url>
        <loc>{{ route('delivery.area', $slug) }}</loc>
    </url>
    @endforeach
</urlset>
