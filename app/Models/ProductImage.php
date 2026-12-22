<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['product_id', 'url', 'media_asset_id', 'alt', 'sort_order'])]
class ProductImage extends Model
{
    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function mediaAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class);
    }

    /**
     * The verified local copy when available, otherwise the original source URL.
     */
    public function displayUrl(?int $width = null): string
    {
        return $this->mediaAsset?->isAvailable() ? $this->mediaAsset->url($width) : $this->url;
    }

    /**
     * Imported alt text is often missing, a copy of the product name or even a
     * long AI prompt. Keep it only when it reads like a real description;
     * otherwise describe the image by its position in the gallery.
     */
    public function altText(string $productName, int $position): string
    {
        $alt = trim((string) $this->alt);

        if ($alt !== '' && mb_strlen($alt) <= 125 && strcasecmp($alt, $productName) !== 0) {
            return $alt;
        }

        return $position === 0 ? $productName : $productName.' - view '.($position + 1);
    }
}
