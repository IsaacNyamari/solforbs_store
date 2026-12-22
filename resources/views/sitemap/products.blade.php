<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    @foreach ($products as $product)
    <url>
        <loc>{{ route('shop.product', $product->slug) }}</loc>
        <lastmod>{{ $product->updated_at->toAtomString() }}</lastmod>
        @if ($product->displayImageUrl())
        <image:image>
            <image:loc>{{ url($product->displayImageUrl(1024)) }}</image:loc>
        </image:image>
        @endif
    </url>
    @endforeach
</urlset>
