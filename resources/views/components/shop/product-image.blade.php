@props([
    'product',
    'image' => null,
    'alt' => null,
    'width' => 640,
    'sizes' => '(min-width: 1024px) 240px, 50vw',
    'eager' => false,
])

{{--
    Renders a product image from its verified local copy (responsive WebP srcset
    with intrinsic dimensions) or, until it has been migrated, the original URL.
    Pass `image` (a ProductImage) for gallery images; otherwise the main image is used.
--}}
@php
    $asset = $image ? $image->mediaAsset : $product->imageAsset;
    $isLocal = (bool) $asset?->isAvailable();
    $src = $image ? $image->displayUrl($width) : $product->displayImageUrl($width);
    $dimensions = $isLocal ? $asset->dimensions($width) : ['width' => null, 'height' => null];
@endphp

@if ($src)
    <img
        src="{{ $src }}"
        @if ($isLocal && $asset->srcset()) srcset="{{ $asset->srcset() }}" sizes="{{ $sizes }}" @endif
        @if ($dimensions['width'] && $dimensions['height']) width="{{ $dimensions['width'] }}" height="{{ $dimensions['height'] }}" @endif
        alt="{{ $alt ?? $product->name }}"
        loading="{{ $eager ? 'eager' : 'lazy' }}"
        decoding="{{ $eager ? 'auto' : 'async' }}"
        @if ($eager) fetchpriority="high" @endif
        {{ $attributes }}
    />
@endif
