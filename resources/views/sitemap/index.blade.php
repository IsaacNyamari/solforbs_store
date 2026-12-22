<?xml version="1.0" encoding="UTF-8"?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <sitemap>
        <loc>{{ $staticUrl }}</loc>
    </sitemap>
    <sitemap>
        <loc>{{ $categoriesUrl }}</loc>
    </sitemap>
    <sitemap>
        <loc>{{ $brandsUrl }}</loc>
    </sitemap>
    @for ($i = 1; $i <= $productChunks; $i++)
    <sitemap>
        <loc>{{ route('sitemap.products', $i) }}</loc>
    </sitemap>
    @endfor
</sitemapindex>
