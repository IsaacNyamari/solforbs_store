<?php

use App\Jobs\DownloadMediaAsset;
use App\Models\Brand;
use App\Models\Category;
use App\Models\MediaAsset;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\Media\ImageDownloadException;
use App\Services\Media\MediaAssetProcessor;
use App\Services\Media\RemoteImageDownloader;
use Flux\Flux;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Creates a new product (no product passed) or edits an existing one.
 */
new #[Layout('layouts.admin')] #[Title('Product')] class extends Component {
    use WithFileUploads;

    /**
     * Upload rules: extension/size checks plus a content check, because the
     * mimes rule alone trusts the file name for temporary uploads.
     *
     * @return array<int, mixed>
     */
    protected function imageRules(): array
    {
        return [
            'file',
            'mimes:jpg,jpeg,png,webp,gif,avif',
            'max:10240',
            function (string $attribute, mixed $value, \Closure $fail): void {
                try {
                    app(RemoteImageDownloader::class)->validate($value instanceof TemporaryUploadedFile ? (string) $value->get() : '');
                } catch (ImageDownloadException) {
                    $fail('This file is not a valid JPG, PNG, WebP, GIF or AVIF image.');
                }
            },
        ];
    }

    public ?Product $product = null;

    public string $name = '';

    public string $slug = '';

    public bool $slugManuallyEdited = false;

    public ?int $categoryId = null;

    public ?int $brandId = null;

    public string $sku = '';

    public float $price = 0;

    public float $regularPrice = 0;

    public ?float $salePrice = null;

    public bool $onSale = false;

    public int $stockQuantity = 0;

    public bool $isActive = true;

    public bool $isFeatured = false;

    public string $shortDescription = '';

    public string $description = '';

    // Images: a main image (uploaded file or https link) and extra gallery uploads.
    public ?TemporaryUploadedFile $mainImage = null;

    public string $mainImageUrl = '';

    /**
     * @var array<int, TemporaryUploadedFile>
     */
    public array $galleryUploads = [];

    /**
     * Files picked in the latest gallery selection; appended to $galleryUploads
     * so choosing more photos adds to the list instead of replacing it.
     *
     * @var array<int, TemporaryUploadedFile>
     */
    public array $newGalleryUploads = [];

    // SEO overrides (empty = use the automatically generated text)
    public string $metaTitle = '';

    public string $metaDescription = '';

    public string $ogTitle = '';

    public string $ogDescription = '';

    public function mount(?Product $product = null): void
    {
        if (! $product?->exists) {
            return;
        }

        $this->product = $product->load('images.mediaAsset');
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->slugManuallyEdited = true;
        $this->categoryId = $product->category_id;
        $this->brandId = $product->brand_id;
        $this->sku = (string) $product->sku;
        $this->price = (float) $product->price;
        $this->regularPrice = (float) $product->regular_price;
        $this->salePrice = $product->sale_price !== null ? (float) $product->sale_price : null;
        $this->onSale = $product->on_sale;
        $this->stockQuantity = $product->stock_quantity;
        $this->isActive = $product->is_active;
        $this->isFeatured = $product->is_featured;
        $this->shortDescription = (string) $product->short_description;
        $this->description = (string) $product->description;
        $this->metaTitle = (string) $product->meta_title;
        $this->metaDescription = (string) $product->meta_description;
        $this->ogTitle = (string) $product->og_title;
        $this->ogDescription = (string) $product->og_description;
    }

    public function updatedName(string $value): void
    {
        if (! $this->slugManuallyEdited) {
            $this->slug = $this->uniqueSlug(Str::slug($value));
        }
    }

    public function updatedSlug(): void
    {
        $this->slugManuallyEdited = true;
    }

    /**
     * Validate a picked image straight away so problems show before saving.
     */
    public function updatedMainImage(): void
    {
        $this->validateOnly('mainImage');
        $this->mainImageUrl = '';
    }

    /**
     * Adds the valid files from the latest selection to the gallery list and
     * reports any that were rejected, instead of discarding the whole batch.
     */
    public function updatedNewGalleryUploads(): void
    {
        $this->resetValidation('galleryUploads');

        $validator = Validator::make(['files' => $this->newGalleryUploads], ['files.*' => $this->imageRules()]);
        $valid = collect($this->newGalleryUploads)->reject(fn ($file, $index) => $validator->errors()->has("files.{$index}"));
        $rejected = count($this->newGalleryUploads) - $valid->count();
        $room = 10 - count($this->galleryUploads);

        $this->galleryUploads = [...$this->galleryUploads, ...$valid->take(max(0, $room))->values()->all()];
        $this->newGalleryUploads = [];

        if ($rejected > 0) {
            $this->addError('galleryUploads', $rejected . ' ' . Str::plural('file', $rejected) . ' skipped: images must be JPG, PNG, WebP, GIF or AVIF and at most 10 MB.');
        } elseif ($valid->count() > $room) {
            $this->addError('galleryUploads', 'Only 10 gallery images can be added at once; the extra files were skipped.');
        }
    }

    public function clearMainImage(): void
    {
        $this->mainImage = null;
        $this->resetValidation('mainImage');
    }

    public function removeGalleryUpload(int $index): void
    {
        unset($this->galleryUploads[$index]);
        $this->galleryUploads = array_values($this->galleryUploads);
        $this->resetValidation('galleryUploads.*');
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:250'],
            'slug' => ['required', 'string', 'max:250', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('products', 'slug')->ignore($this->product?->id)],
            'categoryId' => ['nullable', 'exists:categories,id'],
            'brandId' => ['nullable', 'exists:brands,id'],
            'sku' => ['nullable', 'string', 'max:180'],
            'price' => ['required', 'numeric', 'min:0'],
            'regularPrice' => ['required', 'numeric', 'min:0'],
            'salePrice' => ['nullable', 'numeric', 'min:0'],
            'stockQuantity' => ['required', 'integer', 'min:0'],
            'shortDescription' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'mainImage' => ['nullable', ...$this->imageRules()],
            'mainImageUrl' => ['nullable', 'url:https', 'max:2048'],
            'galleryUploads' => ['array', 'max:10'],
            'galleryUploads.*' => $this->imageRules(),
            'metaTitle' => ['nullable', 'string', 'max:70'],
            'metaDescription' => ['nullable', 'string', 'max:160'],
            'ogTitle' => ['nullable', 'string', 'max:95'],
            'ogDescription' => ['nullable', 'string', 'max:200'],
        ];
    }

    protected function messages(): array
    {
        return [
            'slug.regex' => 'Use lowercase letters, numbers and single hyphens only.',
            'mainImageUrl.url' => 'Enter a full https:// image address.',
            'mainImage.mimes' => 'Upload a JPG, PNG, WebP, GIF or AVIF image.',
            'galleryUploads.*.mimes' => 'Gallery images must be JPG, PNG, WebP, GIF or AVIF.',
            'mainImage.max' => 'Images can be at most 10 MB.',
            'galleryUploads.*.max' => 'Images can be at most 10 MB.',
        ];
    }

    public function save(MediaAssetProcessor $processor): void
    {
        $validated = $this->validate();
        $isNew = $this->product === null;

        // Process uploads before touching the product so a bad file changes nothing.
        try {
            $mainAsset = $this->mainImage ? $processor->storeUpload($this->mainImage->get()) : null;
            $galleryAssets = collect($this->galleryUploads)->map(fn (TemporaryUploadedFile $file) => $processor->storeUpload($file->get()));
        } catch (ImageDownloadException $exception) {
            $this->addError('mainImage', 'That file is not a usable image: ' . $exception->getMessage());

            return;
        }

        $attributes = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'category_id' => $validated['categoryId'],
            'brand_id' => $validated['brandId'],
            'sku' => filled($validated['sku']) ? $validated['sku'] : null,
            'price' => $validated['price'],
            'regular_price' => $validated['regularPrice'],
            'sale_price' => $validated['salePrice'],
            'on_sale' => $this->onSale,
            'stock_quantity' => $validated['stockQuantity'],
            'is_active' => $this->isActive,
            'is_featured' => $this->isFeatured,
            'short_description' => $validated['shortDescription'],
            'description' => $validated['description'],
            'meta_title' => filled($validated['metaTitle']) ? trim($validated['metaTitle']) : null,
            'meta_description' => filled($validated['metaDescription']) ? trim($validated['metaDescription']) : null,
            'og_title' => filled($validated['ogTitle']) ? trim($validated['ogTitle']) : null,
            'og_description' => filled($validated['ogDescription']) ? trim($validated['ogDescription']) : null,
        ];

        if ($mainAsset) {
            $attributes['image_url'] = $mainAsset->originalUrl();
            $attributes['image_asset_id'] = $mainAsset->id;
        } elseif (filled($validated['mainImageUrl'])) {
            $linkedAsset = MediaAsset::findOrCreateForUrl($validated['mainImageUrl']);
            $attributes['image_url'] = $linkedAsset->source_url;
            $attributes['image_asset_id'] = $linkedAsset->id;

            if ($linkedAsset->status !== MediaAsset::STATUS_COMPLETED) {
                DownloadMediaAsset::dispatch($linkedAsset->id);
            }
        }

        $previousCategoryId = $this->product?->category_id;
        $product = $this->product ?? new Product(['currency' => config('shop.currency')]);
        $product->fill($attributes)->save();

        $this->syncPrimaryCategory($product, $previousCategoryId);

        if (isset($attributes['image_asset_id'])) {
            $this->setMainGalleryImage($product, $attributes['image_url'], $attributes['image_asset_id']);
        }

        $nextOrder = (int) $product->images()->max('sort_order');

        foreach ($galleryAssets as $index => $asset) {
            $product->images()->create(['url' => $asset->originalUrl(), 'media_asset_id' => $asset->id, 'sort_order' => $nextOrder + $index + 1]);
        }

        $this->reset('mainImage', 'mainImageUrl', 'galleryUploads', 'newGalleryUploads');

        if ($isNew) {
            session()->flash('product_created', true);
            $this->redirect(route('admin.products.edit', $product), navigate: true);

            return;
        }

        $this->product = $product->fresh(['images.mediaAsset']);
        Flux::toast(variant: 'success', text: 'Product updated successfully.');
    }

    public function removeGalleryImage(int $imageId): void
    {
        abort_unless($this->product, 404);

        $image = $this->product->images()->whereKey($imageId)->firstOrFail();

        // The first image mirrors the main product image; replace it rather than delete it.
        abort_if($image->is($this->product->images()->first()), 422);

        $image->delete();
        $this->product = $this->product->fresh(['images.mediaAsset']);

        Flux::toast(text: 'Gallery image removed.');
    }

    /**
     * Category listings filter through the category_product pivot, so the
     * primary category must be attached there too. Other (imported) category
     * links are kept.
     */
    protected function syncPrimaryCategory(Product $product, ?int $previousCategoryId): void
    {
        if ($previousCategoryId !== null && $previousCategoryId !== $product->category_id) {
            $product->categories()->detach($previousCategoryId);
        }

        if ($product->category_id) {
            $product->categories()->syncWithoutDetaching([$product->category_id]);
        }
    }

    /**
     * Imported products keep their main image as the first gallery row; keep that true.
     */
    protected function setMainGalleryImage(Product $product, string $url, int $assetId): void
    {
        $first = $product->images()->first();

        if ($first) {
            $first->update(['url' => $url, 'media_asset_id' => $assetId]);
        } else {
            $product->images()->create(['url' => $url, 'media_asset_id' => $assetId, 'sort_order' => 0]);
        }
    }

    protected function uniqueSlug(string $base): string
    {
        $base = $base !== '' ? Str::limit($base, 240, '') : 'product';
        $slug = $base;
        $suffix = 2;

        while (Product::query()->where('slug', $slug)->when($this->product, fn ($query) => $query->whereKeyNot($this->product->id))->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    /**
     * An unsaved copy of the product with the current form values, so the SEO
     * previews show exactly what the automatic text will be.
     */
    protected function previewProduct(): Product
    {
        $preview = (new Product)->forceFill([
            'name' => $this->name !== '' ? $this->name : 'New product',
            'slug' => $this->slug !== '' ? $this->slug : 'new-product',
            'price' => $this->price,
            'currency' => config('shop.currency'),
            'stock_quantity' => $this->stockQuantity,
            'short_description' => $this->shortDescription,
            'description' => $this->description,
        ]);

        return $preview->setRelation('brand', $this->brandId ? Brand::query()->find($this->brandId) : null);
    }

    public function with(): array
    {
        return [
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'brands' => Brand::query()->orderBy('name')->get(['id', 'name']),
            'previewProduct' => $this->previewProduct(),
            'mainImagePreview' => $this->previewUrl($this->mainImage),
        ];
    }

    /**
     * Livewire's signed temporary URL for a picked file, or null when the file
     * failed validation or its type can't be previewed (never throws).
     */
    public function previewUrl(?TemporaryUploadedFile $file): ?string
    {
        if (! $file || ! $file->isPreviewable()) {
            return null;
        }

        try {
            return $file->temporaryUrl();
        } catch (\Throwable) {
            return null;
        }
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <a href="{{ route('admin.products.index') }}" wire:navigate
        class="mb-4 inline-flex items-center gap-1.5 text-sm text-teal-700 hover:underline">
        <flux:icon.chevron-left class="size-4" />
        Back to Products
    </a>

    @if (session('product_created'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            Product created. It is live in the store{{ $isActive ? '' : ' once you mark it active' }} and will be in the next hourly sitemap.
        </div>
    @endif

    <div class="mb-6 flex items-center gap-4">
        <span class="size-16 shrink-0 overflow-hidden rounded-lg border border-zinc-200 bg-white">
            @if ($product?->displayImageUrl())
                <img src="{{ $product->displayImageUrl(320) }}" alt="{{ $product->name }}" class="h-full w-full object-contain p-1" />
            @else
                <span class="flex h-full w-full items-center justify-center text-zinc-300"><flux:icon.photo class="size-6" /></span>
            @endif
        </span>
        <div>
            <h1 class="text-xl font-bold text-zinc-900">{{ $product ? $product->name : 'Add Product' }}</h1>
            @if ($product)
                <a href="{{ route('shop.product', $product->slug) }}" target="_blank"
                    class="text-sm text-teal-700 hover:underline">View on store &rarr;</a>
            @else
                <p class="text-sm text-zinc-500">Fill in the details below. Only name, slug and prices are required.</p>
            @endif
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="grid gap-4 rounded-xl border border-zinc-200 bg-white p-5 sm:grid-cols-2">
            <flux:input wire:model.live.debounce.400ms="name" label="Product Name" required />
            <flux:input wire:model.blur="slug" label="URL slug" required
                :description="'store URL: /product/' . ($slug !== '' ? $slug : '…') . ($product && $slug !== $product->slug ? ' (the old URL will redirect here)' : '')" />
            <flux:input wire:model="sku" label="SKU" />

            <flux:select wire:model="categoryId" label="Category">
                <option value="">— No Category —</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="brandId" label="Brand">
                <option value="">— No Brand —</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                @endforeach
            </flux:select>

            <flux:input wire:model="stockQuantity" type="number" min="0" label="Stock Quantity" required />

            <flux:input wire:model="price" type="number" step="0.01" min="0" label="Selling Price (KES)"
                required />
            <flux:input wire:model="regularPrice" type="number" step="0.01" min="0"
                label="Regular Price (KES)" required />
            <flux:input wire:model="salePrice" type="number" step="0.01" min="0"
                label="Sale Price (KES, optional)" />

            <div class="flex flex-col justify-center gap-2">
                <flux:checkbox wire:model="onSale" label="Mark as on sale" />
                <flux:checkbox wire:model="isActive" label="Active (visible in store)" />
                <flux:checkbox wire:model="isFeatured" label="Featured product" />
            </div>
        </div>

        <div class="space-y-4 rounded-xl border border-zinc-200 bg-white p-5">
            <div>
                <h2 class="font-bold text-zinc-900">Images</h2>
                <p class="text-sm text-zinc-500">JPG, PNG, WebP, GIF or AVIF up to 10 MB. Images are stored on this server and resized automatically.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                {{-- Main image --}}
                <div class="space-y-3">
                    <p class="text-sm font-medium text-zinc-800">{{ $product?->displayImageUrl() ? 'Replace main image' : 'Main image' }}</p>

                    @if ($mainImage)
                        <div class="overflow-hidden rounded-lg border {{ $errors->has('mainImage') ? 'border-red-300' : 'border-zinc-200' }}">
                            <div class="flex h-48 items-center justify-center bg-zinc-50">
                                @if ($mainImagePreview && ! $errors->has('mainImage'))
                                    <img src="{{ $mainImagePreview }}" alt="Preview of {{ $mainImage->getClientOriginalName() }}" class="h-full w-full object-contain p-3" />
                                @else
                                    <flux:icon.photo class="size-10 text-zinc-300" />
                                @endif
                            </div>
                            <div class="flex items-center justify-between gap-3 border-t border-zinc-200 px-3 py-2 text-xs">
                                <span class="min-w-0 truncate text-zinc-600">
                                    {{ $mainImage->getClientOriginalName() }} &middot; {{ Number::fileSize($mainImage->getSize(), 1) }}
                                </span>
                                <button type="button" wire:click="clearMainImage" class="shrink-0 font-medium text-red-600 hover:underline">Remove</button>
                            </div>
                        </div>
                    @else
                        <div x-data="{ uploading: false, progress: 0 }"
                            x-on:livewire-upload-start="uploading = true; progress = 0"
                            x-on:livewire-upload-finish="uploading = false"
                            x-on:livewire-upload-cancel="uploading = false"
                            x-on:livewire-upload-error="uploading = false"
                            x-on:livewire-upload-progress="progress = $event.detail.progress">
                            <label class="flex h-48 cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-zinc-300 bg-zinc-50 text-sm text-zinc-500 hover:border-teal-500 hover:text-teal-700">
                                <flux:icon.arrow-up-tray class="size-6" />
                                <span x-show="! uploading">Choose an image</span>
                                <span x-show="uploading" x-cloak>Uploading… <span x-text="progress + '%'"></span></span>
                                <input type="file" wire:model="mainImage" accept="image/jpeg,image/png,image/webp,image/gif,image/avif" class="sr-only" />
                            </label>
                            <div x-show="uploading" x-cloak class="mt-2 h-1.5 overflow-hidden rounded-full bg-zinc-100">
                                <div class="h-full rounded-full bg-teal-600 transition-all" x-bind:style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>

                        <flux:input wire:model="mainImageUrl" label="…or image link" placeholder="https://..."
                            description="The image is downloaded to this server in the background." />
                    @endif

                    @error('mainImage') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Gallery uploads --}}
                <div class="space-y-3">
                    <p class="text-sm font-medium text-zinc-800">Add gallery images <span class="font-normal text-zinc-400">({{ count($galleryUploads) }}/10)</span></p>

                    <div x-data="{ uploading: false, progress: 0 }"
                        x-on:livewire-upload-start="uploading = true; progress = 0"
                        x-on:livewire-upload-finish="uploading = false"
                        x-on:livewire-upload-cancel="uploading = false"
                        x-on:livewire-upload-error="uploading = false"
                        x-on:livewire-upload-progress="progress = $event.detail.progress">
                        <label class="flex h-24 cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border-2 border-dashed border-zinc-300 bg-zinc-50 text-sm text-zinc-500 hover:border-teal-500 hover:text-teal-700 {{ count($galleryUploads) >= 10 ? 'pointer-events-none opacity-50' : '' }}">
                            <flux:icon.photo class="size-5" />
                            <span x-show="! uploading">Choose one or more images</span>
                            <span x-show="uploading" x-cloak>Uploading… <span x-text="progress + '%'"></span></span>
                            <input type="file" wire:model="newGalleryUploads" multiple accept="image/jpeg,image/png,image/webp,image/gif,image/avif" class="sr-only" @disabled(count($galleryUploads) >= 10) />
                        </label>
                        <div x-show="uploading" x-cloak class="mt-2 h-1.5 overflow-hidden rounded-full bg-zinc-100">
                            <div class="h-full rounded-full bg-teal-600 transition-all" x-bind:style="'width: ' + progress + '%'"></div>
                        </div>
                    </div>

                    @error('galleryUploads') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    @error('galleryUploads.*') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                    @if ($galleryUploads !== [])
                        <div class="grid grid-cols-3 gap-2">
                            @foreach ($galleryUploads as $index => $upload)
                                @php
                                    $uploadPreview = $this->previewUrl($upload);
                                @endphp
                                <div wire:key="gallery-upload-{{ $index }}-{{ $upload->getFilename() }}" class="group relative overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50">
                                    <div class="flex aspect-square items-center justify-center">
                                        @if ($uploadPreview)
                                            <img src="{{ $uploadPreview }}" alt="Preview of {{ $upload->getClientOriginalName() }}" class="h-full w-full object-contain p-1.5" />
                                        @else
                                            <flux:icon.photo class="size-6 text-zinc-300" />
                                        @endif
                                    </div>
                                    <p class="truncate border-t border-zinc-200 bg-white px-1.5 py-1 text-[10px] text-zinc-500" title="{{ $upload->getClientOriginalName() }}">
                                        {{ Number::fileSize($upload->getSize(), 0) }} &middot; {{ $upload->getClientOriginalName() }}
                                    </p>
                                    <button type="button" wire:click="removeGalleryUpload({{ $index }})"
                                        aria-label="Remove {{ $upload->getClientOriginalName() }}"
                                        class="absolute top-1 right-1 flex size-6 items-center justify-center rounded-full bg-white/90 text-zinc-500 shadow ring-1 ring-zinc-200 hover:text-red-600">
                                        <flux:icon.x-mark class="size-3.5" />
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-zinc-500">Not saved yet. They're added to the gallery when you {{ $product ? 'save' : 'create the product' }}.</p>
                    @endif
                </div>
            </div>

            @if ($product && $product->images->isNotEmpty())
                <div>
                    <p class="mb-2 text-sm font-medium text-zinc-800">Current gallery</p>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($product->images as $image)
                            <div wire:key="gallery-{{ $image->id }}" class="relative">
                                <img src="{{ $image->displayUrl(320) }}" alt="{{ $image->altText($product->name, $loop->index) }}"
                                    class="size-20 rounded-lg border border-zinc-200 bg-white object-contain p-1" />
                                @if ($loop->first)
                                    <span class="absolute bottom-1 left-1 rounded bg-teal-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">Main</span>
                                @else
                                    <x-confirm-modal name="remove-image-{{ $image->id }}" action="removeGalleryImage({{ $image->id }})" title="Remove this image from the gallery?" confirm="Remove">
                                        <button type="button"
                                            aria-label="Remove image {{ $loop->iteration }}"
                                            class="absolute -top-2 -right-2 flex size-6 items-center justify-center rounded-full bg-white text-zinc-500 shadow ring-1 ring-zinc-200 hover:text-red-600">
                                            <flux:icon.x-mark class="size-3.5" />
                                        </button>
                                    </x-confirm-modal>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-4 rounded-xl border border-zinc-200 bg-white p-5">
            <flux:textarea wire:model.live.debounce.600ms="shortDescription" label="Short Description" rows="4" />
            <flux:textarea wire:model="description" label="Full Description" rows="10" />
        </div>

        @php
            $autoTitle = $previewProduct->automaticSeoTitle();
            $autoDescription = $previewProduct->automaticMetaDescription();
            $previewTitle = (filled($metaTitle) ? trim($metaTitle) : $autoTitle) . ' - ' . config('app.name');
            $previewDescription = filled($metaDescription) ? trim($metaDescription) : $autoDescription;
            $previewSocialTitle = filled($ogTitle) ? trim($ogTitle) : $previewTitle;
            $previewSocialDescription = filled($ogDescription) ? trim($ogDescription) : $previewDescription;
            $previewImage = $mainImagePreview && ! $errors->has('mainImage') ? $mainImagePreview : $product?->displayImageUrl(640);
            $counter = fn (string $value, int $limit) => mb_strlen($value) . ' / ' . $limit;
        @endphp

        <div class="space-y-5 rounded-xl border border-zinc-200 bg-white p-5">
            <div>
                <h2 class="font-bold text-zinc-900">SEO &amp; Social Sharing</h2>
                <p class="text-sm text-zinc-500">Optional. Leave a field empty to use the automatic text shown as its placeholder.</p>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold text-zinc-700">Google search result</h3>
                    <div>
                        <flux:input wire:model.live.debounce.300ms="metaTitle" label="SEO title" :placeholder="$autoTitle" maxlength="70" />
                        <p class="mt-1 text-right text-xs {{ mb_strlen($metaTitle) > 60 ? 'text-amber-600' : 'text-zinc-400' }}">{{ $counter($metaTitle, 60) }} recommended</p>
                    </div>
                    <div>
                        <flux:textarea wire:model.live.debounce.300ms="metaDescription" label="Meta description" :placeholder="$autoDescription" rows="3" maxlength="160" />
                        <p class="mt-1 text-right text-xs {{ mb_strlen($metaDescription) > 155 ? 'text-amber-600' : 'text-zinc-400' }}">{{ $counter($metaDescription, 155) }} recommended</p>
                    </div>

                    <div class="rounded-lg border border-zinc-200 p-4" aria-label="Google result preview">
                        <p class="mb-2 text-xs font-medium tracking-wide text-zinc-400 uppercase">Preview</p>
                        <p class="truncate text-xs text-zinc-600">{{ route('shop.product', $previewProduct->slug) }}</p>
                        <p class="truncate text-lg leading-snug text-[#1a0dab]">{{ $previewTitle }}</p>
                        <p class="line-clamp-2 text-sm text-zinc-600">{{ $previewDescription }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-semibold text-zinc-700">Social share (og:title / og:description)</h3>
                    <div>
                        <flux:input wire:model.live.debounce.300ms="ogTitle" label="Social title" placeholder="Same as SEO title" maxlength="95" />
                        <p class="mt-1 text-right text-xs text-zinc-400">{{ $counter($ogTitle, 95) }}</p>
                    </div>
                    <div>
                        <flux:textarea wire:model.live.debounce.300ms="ogDescription" label="Social description" placeholder="Same as meta description" rows="3" maxlength="200" />
                        <p class="mt-1 text-right text-xs text-zinc-400">{{ $counter($ogDescription, 200) }}</p>
                    </div>

                    <div class="overflow-hidden rounded-lg border border-zinc-200" aria-label="Social share preview">
                        <div class="flex aspect-[1.91/1] items-center justify-center bg-zinc-50">
                            @if ($previewImage)
                                <img src="{{ $previewImage }}" alt="" class="h-full w-full object-contain p-3" />
                            @else
                                <flux:icon.photo class="size-10 text-zinc-300" />
                            @endif
                        </div>
                        <div class="border-t border-zinc-200 bg-zinc-50 px-3 py-2">
                            <p class="truncate text-xs text-zinc-500 uppercase">{{ parse_url(config('app.url'), PHP_URL_HOST) }}</p>
                            <p class="truncate text-sm font-semibold text-zinc-900">{{ $previewSocialTitle }}</p>
                            <p class="line-clamp-2 text-xs text-zinc-600">{{ $previewSocialDescription }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" wire:loading.attr="disabled" wire:target="save,mainImage,newGalleryUploads"
                class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700 disabled:opacity-60">
                <span wire:loading.remove wire:target="save">{{ $product ? 'Save Changes' : 'Create Product' }}</span>
                <span wire:loading wire:target="save">Saving…</span>
            </button>
        </div>
    </form>
</div>
