<?php

namespace App\Models;

use App\Support\Branding;
use App\Support\Seo;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'external_id',
    'category_id',
    'brand_id',
    'name',
    'slug',
    'sku',
    'short_description',
    'description',
    'meta_title',
    'meta_description',
    'og_title',
    'og_description',
    'price',
    'regular_price',
    'sale_price',
    'on_sale',
    'currency',
    'image_url',
    'image_asset_id',
    'average_rating',
    'review_count',
    'stock_quantity',
    'is_active',
    'is_featured',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * The local image copy is needed wherever a product is displayed, so it is
     * always eager loaded to avoid an N+1 query on every product grid.
     *
     * @var list<string>
     */
    protected $with = ['imageAsset'];

    protected static function booted(): void
    {
        static::updating(function (Product $product): void {
            if ($product->isDirty('slug') && filled($product->getOriginal('slug'))) {
                ProductRedirect::query()->updateOrCreate(
                    ['old_slug' => $product->getOriginal('slug')],
                    ['product_id' => $product->id],
                );
            }

            if ($product->isDirty('image_url') && ! $product->isDirty('image_asset_id')) {
                $product->image_asset_id = null;
            }
        });

        static::saved(function (Product $product): void {
            if ($product->wasRecentlyCreated || $product->wasChanged('slug')) {
                ProductRedirect::query()->where('old_slug', $product->slug)->delete();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'regular_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'average_rating' => 'decimal:2',
            'on_sale' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * The imported description references the source store's name; display
     * this store's own name instead, wherever it's read.
     *
     * @return Attribute<string|null, never>
     */
    protected function description(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => Branding::apply($value),
        );
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsToMany<Category, $this>
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * @return BelongsTo<Brand, $this>
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * @return HasMany<ProductImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function imageAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'image_asset_id');
    }

    /**
     * The verified local copy of the main image when available, otherwise the
     * original external URL (so nothing breaks before/while images migrate).
     */
    public function displayImageUrl(?int $width = null): ?string
    {
        if ($this->imageAsset?->isAvailable()) {
            return $this->imageAsset->url($width);
        }

        return $this->image_url;
    }

    public function hasLocalImage(): bool
    {
        return (bool) $this->imageAsset?->isAvailable();
    }

    /**
     * Absolute URLs of every product image, main image first, for structured data and social cards.
     *
     * @return array<int, string>
     */
    public function allImageUrls(): array
    {
        $gallery = $this->relationLoaded('images')
            ? $this->images->map(fn (ProductImage $image) => $image->displayUrl())
            : collect();

        return collect([$this->displayImageUrl()])
            ->merge($gallery)
            ->filter()
            ->map(fn (string $url) => url($url))
            ->unique()
            ->values()
            ->all();
    }

    public function hasGenuineDiscount(): bool
    {
        return $this->on_sale && (float) $this->regular_price > (float) $this->price;
    }

    /**
     * Page title: the real product name, with "Price in Kenya" only when it still fits a search result.
     */
    public function seoTitle(): string
    {
        return filled($this->meta_title) ? trim($this->meta_title) : $this->automaticSeoTitle();
    }

    public function automaticSeoTitle(): string
    {
        $name = trim($this->name);
        $brand = $this->brand?->name;

        if ($brand && stripos($name, $brand) === false && mb_strlen($brand.' '.$name) <= 60) {
            $name = $brand.' '.$name;
        }

        return mb_strlen($name.' Price in Kenya') <= 60 ? $name.' Price in Kenya' : $name;
    }

    /**
     * Search-result description: the admin's custom text when set, otherwise generated.
     */
    public function metaDescription(): string
    {
        return filled($this->meta_description) ? Seo::clean($this->meta_description, 320) : $this->automaticMetaDescription();
    }

    /**
     * Social-share (og:title) text, or null to reuse the page title.
     */
    public function socialTitle(): ?string
    {
        return filled($this->og_title) ? trim($this->og_title) : null;
    }

    /**
     * Social-share (og:description) text, or null to reuse the meta description.
     */
    public function socialDescription(): ?string
    {
        return filled($this->og_description) ? Seo::clean($this->og_description, 320) : null;
    }

    public function automaticMetaDescription(): string
    {
        $price = $this->currency.' '.number_format((float) $this->price, 0);
        $lead = $this->isInStock()
            ? "Buy {$this->name} online in Kenya for {$price}."
            : "{$this->name} – {$price} in Kenya (currently out of stock).";

        $details = Seo::clean($this->short_description ?: $this->description, 300);

        return Seo::clean(trim($lead.' '.$details), 160);
    }

    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }
}
