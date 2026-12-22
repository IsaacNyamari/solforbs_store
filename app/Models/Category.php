<?php

namespace App\Models;

use App\Support\Branding;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['external_id', 'parent_id', 'name', 'slug', 'description', 'image_url', 'image_asset_id'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::updating(function (Category $category): void {
            if ($category->isDirty('image_url') && ! $category->isDirty('image_asset_id')) {
                $category->image_asset_id = null;
            }
        });
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function imageAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'image_asset_id');
    }

    /**
     * The verified local copy of the category image when available, otherwise the original URL.
     */
    public function displayImageUrl(?int $width = null): ?string
    {
        if ($this->imageAsset?->isAvailable()) {
            return $this->imageAsset->url($width);
        }

        return $this->image_url;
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
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @return BelongsToMany<Product, $this>
     */
    public function allProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * @return HasMany<Category, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('name');
    }

    /**
     * @param  Builder<Category>  $query
     * @return Builder<Category>
     */
    public function scopeTopLevel(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    /**
     * This category's id plus every descendant id (children, grandchildren, ...),
     * used to include products from subcategories when browsing a parent category.
     *
     * @return array<int, int>
     */
    public function descendantAndSelfIds(): array
    {
        /** @var array<int, int|null> $parentByCategoryId */
        $parentByCategoryId = static::query()->pluck('parent_id', 'id')->all();

        $ids = [$this->id];
        $frontier = [$this->id];

        while ($frontier !== []) {
            $next = [];

            foreach ($parentByCategoryId as $id => $parentId) {
                if ($parentId !== null && in_array($parentId, $frontier, true) && ! in_array($id, $ids, true)) {
                    $next[] = $id;
                    $ids[] = $id;
                }
            }

            $frontier = $next;
        }

        return $ids;
    }
}
