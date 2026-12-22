<?php # [BlazeFolded]:{flux::icon.chevron-left}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chevron-left.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.photo}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/photo.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::select}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/select/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::select}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/select/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::checkbox}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/checkbox/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::checkbox}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/checkbox/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::checkbox}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/checkbox/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.photo}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/photo.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-up-tray}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-up-tray.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.photo}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/photo.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.photo}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/photo.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.x-mark}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/x-mark.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.x-mark}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/x-mark.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::textarea}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/textarea.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::textarea}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/textarea.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::textarea}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/textarea.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::textarea}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/textarea.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.photo}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/photo.blade.php}:{1788798826} ?>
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
    <a href="<?php echo e(route('admin.products.index')); ?>" wire:navigate
        class="mb-4 inline-flex items-center gap-1.5 text-sm text-teal-700 hover:underline">
        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
        Back to Products
    </a>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('product_created')): ?>
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            Product created. It is live in the store<?php echo e($isActive ? '' : ' once you mark it active'); ?> and will be in the next hourly sitemap.
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="mb-6 flex items-center gap-4">
        <span class="size-16 shrink-0 overflow-hidden rounded-lg border border-zinc-200 bg-white">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product?->displayImageUrl()): ?>
                <img src="<?php echo e($product->displayImageUrl(320)); ?>" alt="<?php echo e($product->name); ?>" class="h-full w-full object-contain p-1" />
            <?php else: ?>
                <span class="flex h-full w-full items-center justify-center text-zinc-300"><?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-6" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </span>
        <div>
            <h1 class="text-xl font-bold text-zinc-900"><?php echo e($product ? $product->name : 'Add Product'); ?></h1>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product): ?>
                <a href="<?php echo e(route('shop.product', $product->slug)); ?>" target="_blank"
                    class="text-sm text-teal-700 hover:underline">View on store &rarr;</a>
            <?php else: ?>
                <p class="text-sm text-zinc-500">Fill in the details below. Only name, slug and prices are required.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="grid gap-4 rounded-xl border border-zinc-200 bg-white p-5 sm:grid-cols-2">
            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Product Name

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model.live.debounce.400ms="name" label="Product Name" required="required"
                 name="name"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'name',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                 wire:loading.class="pe-10"                  wire:target="name"             >

                            <div class="absolute top-0 bottom-0 flex items-center gap-x-1.5 pe-2 border-e border-transparent end-0 text-xs text-zinc-400">
                    
                                            <svg class="shrink-0 [:where(&amp;)]:size-5 animate-spin" wire:loading="" wire:target="name" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true" data-slot="icon">
    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
</svg>
                            
                    
                    
                    
                    
                    
                                    </div>
                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'name',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
            <?php if (!function_exists('_0866e1a174cb9d411233b6c879d968c5')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php', $__blaze->compiledPath.'/0866e1a174cb9d411233b6c879d968c5.php'); require $__blaze->compiledPath.'/0866e1a174cb9d411233b6c879d968c5.php'; } ?>
<?php $__blaze->pushData(['wire:model.blur' => 'slug','label' => 'URL slug','required' => true,'description' => 'store URL: /product/' . ($slug !== '' ? $slug : '…') . ($product && $slug !== $product->slug ? ' (the old URL will redirect here)' : '')]); ?>
<?php _0866e1a174cb9d411233b6c879d968c5($__blaze, ['wire:model.blur' => 'slug','label' => 'URL slug','required' => true,'description' => 'store URL: /product/' . ($slug !== '' ? $slug : '…') . ($product && $slug !== $product->slug ? ' (the old URL will redirect here)' : '')], [], ['required', 'description'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    SKU

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="sku" label="SKU"
                 name="sku"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'sku',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'sku',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>

            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Category

    
    
    </ui-label>
        
        
        <select
    class="appearance-none [:where(&amp;)]:w-full ps-3 pe-10 block h-10 py-2 text-base sm:text-sm leading-[1.375rem] rounded-lg shadow-xs border bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 dark:text-zinc-300 disabled:text-zinc-500 dark:disabled:text-zinc-400 has-[option.placeholder:checked]:text-zinc-400 dark:has-[option.placeholder:checked]:text-zinc-400 dark:[&amp;_option]:bg-zinc-700 dark:[&amp;_option]:text-white disabled:shadow-none border border-zinc-200 border-b-zinc-300/80 dark:border-white/10" wire:model="categoryId" label="Category"
         name="categoryId"         data-flux-control
    data-flux-select-native
    data-flux-group-target
>
    
    <?php ob_start(); ?>
                <option value="">— No Category —</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <?php echo trim(ob_get_clean()); ?>

</select>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'categoryId',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>

            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Brand

    
    
    </ui-label>
        
        
        <select
    class="appearance-none [:where(&amp;)]:w-full ps-3 pe-10 block h-10 py-2 text-base sm:text-sm leading-[1.375rem] rounded-lg shadow-xs border bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 dark:text-zinc-300 disabled:text-zinc-500 dark:disabled:text-zinc-400 has-[option.placeholder:checked]:text-zinc-400 dark:has-[option.placeholder:checked]:text-zinc-400 dark:[&amp;_option]:bg-zinc-700 dark:[&amp;_option]:text-white disabled:shadow-none border border-zinc-200 border-b-zinc-300/80 dark:border-white/10" wire:model.live="brandId" label="Brand"
         name="brandId"         data-flux-control
    data-flux-select-native
    data-flux-group-target
>
    
    <?php ob_start(); ?>
                <option value="">— No Brand —</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($brand->id); ?>"><?php echo e($brand->name); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <?php echo trim(ob_get_clean()); ?>

</select>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'brandId',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>

            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Stock Quantity

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="number"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="stockQuantity" min="0" label="Stock Quantity" required="required"
                 name="stockQuantity"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'stockQuantity',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'stockQuantity',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>

            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Selling Price (KES)

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="number"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="price" step="0.01" min="0" label="Selling Price (KES)" required="required"
                 name="price"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'price',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'price',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Regular Price (KES)

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="number"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="regularPrice" step="0.01" min="0" label="Regular Price (KES)" required="required"
                 name="regularPrice"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'regularPrice',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'regularPrice',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Sale Price (KES, optional)

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="number"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="salePrice" step="0.01" min="0" label="Sale Price (KES, optional)"
                 name="salePrice"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'salePrice',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'salePrice',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>

            <div class="flex flex-col justify-center gap-2">
                <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 grid gap-x-3 gap-y-1.5 has-[[data-flux-label]~[data-flux-control]]:grid-cols-[1fr_auto] has-[[data-flux-control]~[data-flux-label]]:grid-cols-[auto_1fr] [&amp;&gt;[data-flux-control]~[data-flux-description]]:row-start-2 [&amp;&gt;[data-flux-control]~[data-flux-description]]:col-start-2 [&amp;&gt;[data-flux-control]~[data-flux-error]]:col-span-2 [&amp;&gt;[data-flux-control]~[data-flux-error]]:mt-1 [&amp;&gt;[data-flux-label]~[data-flux-control]]:row-start-1 [&amp;&gt;[data-flux-label]~[data-flux-control]]:col-start-2" data-flux-field>
    <ui-checkbox class="flex size-[1.125rem] rounded-[.3rem] mt-px outline-offset-2" wire:model="onSale" label="Mark as on sale"  data-flux-control data-flux-checkbox>
        <div class="shrink-0 size-[1.125rem] rounded-[.3rem] flex justify-center items-center text-sm text-zinc-700 dark:text-zinc-800 shadow-xs [ui-checkbox[disabled]_&amp;]:opacity-75 [ui-checkbox[data-checked][disabled]_&amp;]:opacity-50 [ui-checkbox[disabled]_&amp;]:shadow-none [ui-checkbox[data-checked]_&amp;]:shadow-none [ui-checkbox[data-indeterminate]_&amp;]:shadow-none [ui-checkbox[data-checked]:not([data-indeterminate])_&amp;&gt;svg:first-child]:block [ui-checkbox[data-indeterminate]_&amp;&gt;svg:last-child]:block border border-zinc-300 dark:border-white/10 [ui-checkbox[disabled]_&amp;]:border-zinc-200 dark:[ui-checkbox[disabled]_&amp;]:border-white/5 [ui-checkbox[data-checked]_&amp;]:border-transparent [ui-checkbox[data-indeterminate]_&amp;]:border-transparent [ui-checkbox[disabled][data-checked]_&amp;]:border-transparent [ui-checkbox[disabled][data-indeterminate]_&amp;]:border-transparent [print-color-adjust:exact] bg-white dark:bg-white/10 [ui-checkbox[data-checked]_&amp;]:bg-[var(--color-accent)] hover:[ui-checkbox[data-checked]_&amp;]:bg-(--color-accent) focus:[ui-checkbox[data-checked]_&amp;]:bg-(--color-accent) [ui-checkbox[data-indeterminate]_&amp;]:bg-[var(--color-accent)] hover:[ui-checkbox[data-indeterminate]_&amp;]:bg-(--color-accent) focus:[ui-checkbox[data-indeterminate]_&amp;]:bg-(--color-accent)" data-flux-checkbox-indicator>
    <svg class="shrink-0 [:where(&amp;)]:size-4 hidden text-[var(--color-accent-foreground)]" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd"/>
</svg>

            <svg class="shrink-0 [:where(&amp;)]:size-4 hidden text-[var(--color-accent-foreground)]" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path d="M3.75 7.25a.75.75 0 0 0 0 1.5h8.5a.75.75 0 0 0 0-1.5h-8.5Z"/>
</svg>

        </div>
    </ui-checkbox>

                    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Mark as on sale

    
    
    </ui-label>
        
        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'onSale',
); ?>
            <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['name' => $scope['name']]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['name' => $scope['name']], [], ['name'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>

<?php echo ltrim(ob_get_clean()); ?>
                <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 grid gap-x-3 gap-y-1.5 has-[[data-flux-label]~[data-flux-control]]:grid-cols-[1fr_auto] has-[[data-flux-control]~[data-flux-label]]:grid-cols-[auto_1fr] [&amp;&gt;[data-flux-control]~[data-flux-description]]:row-start-2 [&amp;&gt;[data-flux-control]~[data-flux-description]]:col-start-2 [&amp;&gt;[data-flux-control]~[data-flux-error]]:col-span-2 [&amp;&gt;[data-flux-control]~[data-flux-error]]:mt-1 [&amp;&gt;[data-flux-label]~[data-flux-control]]:row-start-1 [&amp;&gt;[data-flux-label]~[data-flux-control]]:col-start-2" data-flux-field>
    <ui-checkbox class="flex size-[1.125rem] rounded-[.3rem] mt-px outline-offset-2" wire:model="isActive" label="Active (visible in store)"  data-flux-control data-flux-checkbox>
        <div class="shrink-0 size-[1.125rem] rounded-[.3rem] flex justify-center items-center text-sm text-zinc-700 dark:text-zinc-800 shadow-xs [ui-checkbox[disabled]_&amp;]:opacity-75 [ui-checkbox[data-checked][disabled]_&amp;]:opacity-50 [ui-checkbox[disabled]_&amp;]:shadow-none [ui-checkbox[data-checked]_&amp;]:shadow-none [ui-checkbox[data-indeterminate]_&amp;]:shadow-none [ui-checkbox[data-checked]:not([data-indeterminate])_&amp;&gt;svg:first-child]:block [ui-checkbox[data-indeterminate]_&amp;&gt;svg:last-child]:block border border-zinc-300 dark:border-white/10 [ui-checkbox[disabled]_&amp;]:border-zinc-200 dark:[ui-checkbox[disabled]_&amp;]:border-white/5 [ui-checkbox[data-checked]_&amp;]:border-transparent [ui-checkbox[data-indeterminate]_&amp;]:border-transparent [ui-checkbox[disabled][data-checked]_&amp;]:border-transparent [ui-checkbox[disabled][data-indeterminate]_&amp;]:border-transparent [print-color-adjust:exact] bg-white dark:bg-white/10 [ui-checkbox[data-checked]_&amp;]:bg-[var(--color-accent)] hover:[ui-checkbox[data-checked]_&amp;]:bg-(--color-accent) focus:[ui-checkbox[data-checked]_&amp;]:bg-(--color-accent) [ui-checkbox[data-indeterminate]_&amp;]:bg-[var(--color-accent)] hover:[ui-checkbox[data-indeterminate]_&amp;]:bg-(--color-accent) focus:[ui-checkbox[data-indeterminate]_&amp;]:bg-(--color-accent)" data-flux-checkbox-indicator>
    <svg class="shrink-0 [:where(&amp;)]:size-4 hidden text-[var(--color-accent-foreground)]" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd"/>
</svg>

            <svg class="shrink-0 [:where(&amp;)]:size-4 hidden text-[var(--color-accent-foreground)]" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path d="M3.75 7.25a.75.75 0 0 0 0 1.5h8.5a.75.75 0 0 0 0-1.5h-8.5Z"/>
</svg>

        </div>
    </ui-checkbox>

                    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Active (visible in store)

    
    
    </ui-label>
        
        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'isActive',
); ?>
            <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['name' => $scope['name']]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['name' => $scope['name']], [], ['name'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>

<?php echo ltrim(ob_get_clean()); ?>
                <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 grid gap-x-3 gap-y-1.5 has-[[data-flux-label]~[data-flux-control]]:grid-cols-[1fr_auto] has-[[data-flux-control]~[data-flux-label]]:grid-cols-[auto_1fr] [&amp;&gt;[data-flux-control]~[data-flux-description]]:row-start-2 [&amp;&gt;[data-flux-control]~[data-flux-description]]:col-start-2 [&amp;&gt;[data-flux-control]~[data-flux-error]]:col-span-2 [&amp;&gt;[data-flux-control]~[data-flux-error]]:mt-1 [&amp;&gt;[data-flux-label]~[data-flux-control]]:row-start-1 [&amp;&gt;[data-flux-label]~[data-flux-control]]:col-start-2" data-flux-field>
    <ui-checkbox class="flex size-[1.125rem] rounded-[.3rem] mt-px outline-offset-2" wire:model="isFeatured" label="Featured product"  data-flux-control data-flux-checkbox>
        <div class="shrink-0 size-[1.125rem] rounded-[.3rem] flex justify-center items-center text-sm text-zinc-700 dark:text-zinc-800 shadow-xs [ui-checkbox[disabled]_&amp;]:opacity-75 [ui-checkbox[data-checked][disabled]_&amp;]:opacity-50 [ui-checkbox[disabled]_&amp;]:shadow-none [ui-checkbox[data-checked]_&amp;]:shadow-none [ui-checkbox[data-indeterminate]_&amp;]:shadow-none [ui-checkbox[data-checked]:not([data-indeterminate])_&amp;&gt;svg:first-child]:block [ui-checkbox[data-indeterminate]_&amp;&gt;svg:last-child]:block border border-zinc-300 dark:border-white/10 [ui-checkbox[disabled]_&amp;]:border-zinc-200 dark:[ui-checkbox[disabled]_&amp;]:border-white/5 [ui-checkbox[data-checked]_&amp;]:border-transparent [ui-checkbox[data-indeterminate]_&amp;]:border-transparent [ui-checkbox[disabled][data-checked]_&amp;]:border-transparent [ui-checkbox[disabled][data-indeterminate]_&amp;]:border-transparent [print-color-adjust:exact] bg-white dark:bg-white/10 [ui-checkbox[data-checked]_&amp;]:bg-[var(--color-accent)] hover:[ui-checkbox[data-checked]_&amp;]:bg-(--color-accent) focus:[ui-checkbox[data-checked]_&amp;]:bg-(--color-accent) [ui-checkbox[data-indeterminate]_&amp;]:bg-[var(--color-accent)] hover:[ui-checkbox[data-indeterminate]_&amp;]:bg-(--color-accent) focus:[ui-checkbox[data-indeterminate]_&amp;]:bg-(--color-accent)" data-flux-checkbox-indicator>
    <svg class="shrink-0 [:where(&amp;)]:size-4 hidden text-[var(--color-accent-foreground)]" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd"/>
</svg>

            <svg class="shrink-0 [:where(&amp;)]:size-4 hidden text-[var(--color-accent-foreground)]" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path d="M3.75 7.25a.75.75 0 0 0 0 1.5h8.5a.75.75 0 0 0 0-1.5h-8.5Z"/>
</svg>

        </div>
    </ui-checkbox>

                    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Featured product

    
    
    </ui-label>
        
        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'isFeatured',
); ?>
            <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['name' => $scope['name']]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['name' => $scope['name']], [], ['name'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>

<?php echo ltrim(ob_get_clean()); ?>
            </div>
        </div>

        <div class="space-y-4 rounded-xl border border-zinc-200 bg-white p-5">
            <div>
                <h2 class="font-bold text-zinc-900">Images</h2>
                <p class="text-sm text-zinc-500">JPG, PNG, WebP, GIF or AVIF up to 10 MB. Images are stored on this server and resized automatically.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                
                <div class="space-y-3">
                    <p class="text-sm font-medium text-zinc-800"><?php echo e($product?->displayImageUrl() ? 'Replace main image' : 'Main image'); ?></p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mainImage): ?>
                        <div class="overflow-hidden rounded-lg border <?php echo e($errors->has('mainImage') ? 'border-red-300' : 'border-zinc-200'); ?>">
                            <div class="flex h-48 items-center justify-center bg-zinc-50">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mainImagePreview && ! $errors->has('mainImage')): ?>
                                    <img src="<?php echo e($mainImagePreview); ?>" alt="Preview of <?php echo e($mainImage->getClientOriginalName()); ?>" class="h-full w-full object-contain p-3" />
                                <?php else: ?>
                                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-10 text-zinc-300" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="flex items-center justify-between gap-3 border-t border-zinc-200 px-3 py-2 text-xs">
                                <span class="min-w-0 truncate text-zinc-600">
                                    <?php echo e($mainImage->getClientOriginalName()); ?> &middot; <?php echo e(Number::fileSize($mainImage->getSize(), 1)); ?>

                                </span>
                                <button type="button" wire:click="clearMainImage" class="shrink-0 font-medium text-red-600 hover:underline">Remove</button>
                            </div>
                        </div>
                    <?php else: ?>
                        <div x-data="{ uploading: false, progress: 0 }"
                            x-on:livewire-upload-start="uploading = true; progress = 0"
                            x-on:livewire-upload-finish="uploading = false"
                            x-on:livewire-upload-cancel="uploading = false"
                            x-on:livewire-upload-error="uploading = false"
                            x-on:livewire-upload-progress="progress = $event.detail.progress">
                            <label class="flex h-48 cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-zinc-300 bg-zinc-50 text-sm text-zinc-500 hover:border-teal-500 hover:text-teal-700">
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-6" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                <span x-show="! uploading">Choose an image</span>
                                <span x-show="uploading" x-cloak>Uploading… <span x-text="progress + '%'"></span></span>
                                <input type="file" wire:model="mainImage" accept="image/jpeg,image/png,image/webp,image/gif,image/avif" class="sr-only" />
                            </label>
                            <div x-show="uploading" x-cloak class="mt-2 h-1.5 overflow-hidden rounded-full bg-zinc-100">
                                <div class="h-full rounded-full bg-teal-600 transition-all" x-bind:style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>

                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    …or image link

    
    
    </ui-label>
        
                    <ui-description class="text-sm text-zinc-500 dark:text-white/60" data-flux-description>
    The image is downloaded to this server in the background.
</ui-description>
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="mainImageUrl" label="…or image link" placeholder="https://..." description="The image is downloaded to this server in the background."
                 name="mainImageUrl"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'mainImageUrl',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'mainImageUrl',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['mainImage'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div class="space-y-3">
                    <p class="text-sm font-medium text-zinc-800">Add gallery images <span class="font-normal text-zinc-400">(<?php echo e(count($galleryUploads)); ?>/10)</span></p>

                    <div x-data="{ uploading: false, progress: 0 }"
                        x-on:livewire-upload-start="uploading = true; progress = 0"
                        x-on:livewire-upload-finish="uploading = false"
                        x-on:livewire-upload-cancel="uploading = false"
                        x-on:livewire-upload-error="uploading = false"
                        x-on:livewire-upload-progress="progress = $event.detail.progress">
                        <label class="flex h-24 cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border-2 border-dashed border-zinc-300 bg-zinc-50 text-sm text-zinc-500 hover:border-teal-500 hover:text-teal-700 <?php echo e(count($galleryUploads) >= 10 ? 'pointer-events-none opacity-50' : ''); ?>">
                            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                            <span x-show="! uploading">Choose one or more images</span>
                            <span x-show="uploading" x-cloak>Uploading… <span x-text="progress + '%'"></span></span>
                            <input type="file" wire:model="newGalleryUploads" multiple accept="image/jpeg,image/png,image/webp,image/gif,image/avif" class="sr-only" <?php if(count($galleryUploads) >= 10): echo 'disabled'; endif; ?> />
                        </label>
                        <div x-show="uploading" x-cloak class="mt-2 h-1.5 overflow-hidden rounded-full bg-zinc-100">
                            <div class="h-full rounded-full bg-teal-600 transition-all" x-bind:style="'width: ' + progress + '%'"></div>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['galleryUploads'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['galleryUploads.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($galleryUploads !== []): ?>
                        <div class="grid grid-cols-3 gap-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $galleryUploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $uploadPreview = $this->previewUrl($upload);
                                ?>
                                <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'gallery-upload-'.e($index).'-'.e($upload->getFilename()).''; ?>wire:key="gallery-upload-<?php echo e($index); ?>-<?php echo e($upload->getFilename()); ?>" class="group relative overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50">
                                    <div class="flex aspect-square items-center justify-center">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($uploadPreview): ?>
                                            <img src="<?php echo e($uploadPreview); ?>" alt="Preview of <?php echo e($upload->getClientOriginalName()); ?>" class="h-full w-full object-contain p-1.5" />
                                        <?php else: ?>
                                            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-6 text-zinc-300" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <p class="truncate border-t border-zinc-200 bg-white px-1.5 py-1 text-[10px] text-zinc-500" title="<?php echo e($upload->getClientOriginalName()); ?>">
                                        <?php echo e(Number::fileSize($upload->getSize(), 0)); ?> &middot; <?php echo e($upload->getClientOriginalName()); ?>

                                    </p>
                                    <button type="button" wire:click="removeGalleryUpload(<?php echo e($index); ?>)"
                                        aria-label="Remove <?php echo e($upload->getClientOriginalName()); ?>"
                                        class="absolute top-1 right-1 flex size-6 items-center justify-center rounded-full bg-white/90 text-zinc-500 shadow ring-1 ring-zinc-200 hover:text-red-600">
                                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-3.5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                    </button>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                        <p class="text-xs text-zinc-500">Not saved yet. They're added to the gallery when you <?php echo e($product ? 'save' : 'create the product'); ?>.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product && $product->images->isNotEmpty()): ?>
                <div>
                    <p class="mb-2 text-sm font-medium text-zinc-800">Current gallery</p>
                    <div class="flex flex-wrap gap-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'gallery-'.e($image->id).''; ?>wire:key="gallery-<?php echo e($image->id); ?>" class="relative">
                                <img src="<?php echo e($image->displayUrl(320)); ?>" alt="<?php echo e($image->altText($product->name, $loop->index)); ?>"
                                    class="size-20 rounded-lg border border-zinc-200 bg-white object-contain p-1" />
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->first): ?>
                                    <span class="absolute bottom-1 left-1 rounded bg-teal-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">Main</span>
                                <?php else: ?>
                                    <button type="button" wire:click="removeGalleryImage(<?php echo e($image->id); ?>)" wire:confirm="Remove this image from the gallery?"
                                        aria-label="Remove image <?php echo e($loop->iteration); ?>"
                                        class="absolute -top-2 -right-2 flex size-6 items-center justify-center rounded-full bg-white text-zinc-500 shadow ring-1 ring-zinc-200 hover:text-red-600">
                                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-3.5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                    </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="space-y-4 rounded-xl border border-zinc-200 bg-white p-5">
            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Short Description

    
    
    </ui-label>
        
        
        <textarea
        class="block p-3 w-full shadow-xs disabled:shadow-none border rounded-lg bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] resize-y  text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 border-zinc-200 border-b-zinc-300/80 dark:border-white/10 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500" wire:model.live.debounce.600ms="shortDescription" label="Short Description"
        rows="4"
         name="shortDescription"         <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'shortDescription',
  'invalid' => false,
); ?>
        <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
        aria-invalid="true" data-invalid
        <?php endif; ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        data-flux-control
        data-flux-textarea
    ></textarea>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'shortDescription',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Full Description

    
    
    </ui-label>
        
        
        <textarea
        class="block p-3 w-full shadow-xs disabled:shadow-none border rounded-lg bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] resize-y  text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 border-zinc-200 border-b-zinc-300/80 dark:border-white/10 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500" wire:model="description" label="Full Description"
        rows="10"
         name="description"         <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'description',
  'invalid' => false,
); ?>
        <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
        aria-invalid="true" data-invalid
        <?php endif; ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        data-flux-control
        data-flux-textarea
    ></textarea>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'description',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
        </div>

        <?php
            $autoTitle = $previewProduct->automaticSeoTitle();
            $autoDescription = $previewProduct->automaticMetaDescription();
            $previewTitle = (filled($metaTitle) ? trim($metaTitle) : $autoTitle) . ' - ' . config('app.name');
            $previewDescription = filled($metaDescription) ? trim($metaDescription) : $autoDescription;
            $previewSocialTitle = filled($ogTitle) ? trim($ogTitle) : $previewTitle;
            $previewSocialDescription = filled($ogDescription) ? trim($ogDescription) : $previewDescription;
            $previewImage = $mainImagePreview && ! $errors->has('mainImage') ? $mainImagePreview : $product?->displayImageUrl(640);
            $counter = fn (string $value, int $limit) => mb_strlen($value) . ' / ' . $limit;
        ?>

        <div class="space-y-5 rounded-xl border border-zinc-200 bg-white p-5">
            <div>
                <h2 class="font-bold text-zinc-900">SEO &amp; Social Sharing</h2>
                <p class="text-sm text-zinc-500">Optional. Leave a field empty to use the automatic text shown as its placeholder.</p>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold text-zinc-700">Google search result</h3>
                    <div>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    SEO title

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model.live.debounce.300ms="metaTitle" label="SEO title" <?php if (($__blazeAttr = $autoTitle) !== false && !is_null($__blazeAttr)): ?>placeholder="<?php echo e($__blazeAttr === true ? 'placeholder' : $__blazeAttr); ?>"<?php endif; unset($__blazeAttr); ?> maxlength="70"
                 name="metaTitle"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'metaTitle',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                 wire:loading.class="pe-10"                  wire:target="metaTitle"             >

                            <div class="absolute top-0 bottom-0 flex items-center gap-x-1.5 pe-2 border-e border-transparent end-0 text-xs text-zinc-400">
                    
                                            <svg class="shrink-0 [:where(&amp;)]:size-5 animate-spin" wire:loading="" wire:target="metaTitle" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true" data-slot="icon">
    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
</svg>
                            
                    
                    
                    
                    
                    
                                    </div>
                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'metaTitle',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <p class="mt-1 text-right text-xs <?php echo e(mb_strlen($metaTitle) > 60 ? 'text-amber-600' : 'text-zinc-400'); ?>"><?php echo e($counter($metaTitle, 60)); ?> recommended</p>
                    </div>
                    <div>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Meta description

    
    
    </ui-label>
        
        
        <textarea
        class="block p-3 w-full shadow-xs disabled:shadow-none border rounded-lg bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] resize-y  text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 border-zinc-200 border-b-zinc-300/80 dark:border-white/10 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500" wire:model.live.debounce.300ms="metaDescription" label="Meta description" <?php if (($__blazeAttr = $autoDescription) !== false && !is_null($__blazeAttr)): ?>placeholder="<?php echo e($__blazeAttr === true ? 'placeholder' : $__blazeAttr); ?>"<?php endif; unset($__blazeAttr); ?> maxlength="160"
        rows="3"
         name="metaDescription"         <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'metaDescription',
  'invalid' => false,
); ?>
        <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
        aria-invalid="true" data-invalid
        <?php endif; ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        data-flux-control
        data-flux-textarea
    ></textarea>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'metaDescription',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <p class="mt-1 text-right text-xs <?php echo e(mb_strlen($metaDescription) > 155 ? 'text-amber-600' : 'text-zinc-400'); ?>"><?php echo e($counter($metaDescription, 155)); ?> recommended</p>
                    </div>

                    <div class="rounded-lg border border-zinc-200 p-4" aria-label="Google result preview">
                        <p class="mb-2 text-xs font-medium tracking-wide text-zinc-400 uppercase">Preview</p>
                        <p class="truncate text-xs text-zinc-600"><?php echo e(route('shop.product', $previewProduct->slug)); ?></p>
                        <p class="truncate text-lg leading-snug text-[#1a0dab]"><?php echo e($previewTitle); ?></p>
                        <p class="line-clamp-2 text-sm text-zinc-600"><?php echo e($previewDescription); ?></p>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-semibold text-zinc-700">Social share (og:title / og:description)</h3>
                    <div>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Social title

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model.live.debounce.300ms="ogTitle" label="Social title" placeholder="Same as SEO title" maxlength="95"
                 name="ogTitle"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'ogTitle',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                 wire:loading.class="pe-10"                  wire:target="ogTitle"             >

                            <div class="absolute top-0 bottom-0 flex items-center gap-x-1.5 pe-2 border-e border-transparent end-0 text-xs text-zinc-400">
                    
                                            <svg class="shrink-0 [:where(&amp;)]:size-5 animate-spin" wire:loading="" wire:target="ogTitle" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true" data-slot="icon">
    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
</svg>
                            
                    
                    
                    
                    
                    
                                    </div>
                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'ogTitle',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <p class="mt-1 text-right text-xs text-zinc-400"><?php echo e($counter($ogTitle, 95)); ?></p>
                    </div>
                    <div>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Social description

    
    
    </ui-label>
        
        
        <textarea
        class="block p-3 w-full shadow-xs disabled:shadow-none border rounded-lg bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] resize-y  text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 border-zinc-200 border-b-zinc-300/80 dark:border-white/10 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500" wire:model.live.debounce.300ms="ogDescription" label="Social description" placeholder="Same as meta description" maxlength="200"
        rows="3"
         name="ogDescription"         <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'ogDescription',
  'invalid' => false,
); ?>
        <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
        aria-invalid="true" data-invalid
        <?php endif; ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        data-flux-control
        data-flux-textarea
    ></textarea>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'ogDescription',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <p class="mt-1 text-right text-xs text-zinc-400"><?php echo e($counter($ogDescription, 200)); ?></p>
                    </div>

                    <div class="overflow-hidden rounded-lg border border-zinc-200" aria-label="Social share preview">
                        <div class="flex aspect-[1.91/1] items-center justify-center bg-zinc-50">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previewImage): ?>
                                <img src="<?php echo e($previewImage); ?>" alt="" class="h-full w-full object-contain p-3" />
                            <?php else: ?>
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-10 text-zinc-300" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="border-t border-zinc-200 bg-zinc-50 px-3 py-2">
                            <p class="truncate text-xs text-zinc-500 uppercase"><?php echo e(parse_url(config('app.url'), PHP_URL_HOST)); ?></p>
                            <p class="truncate text-sm font-semibold text-zinc-900"><?php echo e($previewSocialTitle); ?></p>
                            <p class="line-clamp-2 text-xs text-zinc-600"><?php echo e($previewSocialDescription); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" wire:loading.attr="disabled" wire:target="save,mainImage,newGalleryUploads"
                class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700 disabled:opacity-60">
                <span wire:loading.remove wire:target="save"><?php echo e($product ? 'Save Changes' : 'Create Product'); ?></span>
                <span wire:loading wire:target="save">Saving…</span>
            </button>
        </div>
    </form>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡product-edit.blade.php ENDPATH**/ ?>