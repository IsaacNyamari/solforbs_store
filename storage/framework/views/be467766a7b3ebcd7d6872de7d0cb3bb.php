<?php # [BlazeFolded]:{flux::icon.building-storefront}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/building-storefront.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.check-circle}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/check-circle.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.x-mark}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/x-mark.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.minus}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/minus.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.plus}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/plus.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.shopping-cart}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/shopping-cart.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.truck}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/truck.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.shield-check}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/shield-check.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-path}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-path.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.credit-card}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/credit-card.blade.php}:{1788798826} ?>
<?php

use App\Models\Product;
use App\Services\Cart;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Product')] class extends Component {
    public Product $product;

    public int $quantity = 1;

    public int $activeImage = 0;

    public function mount(Product $product): void
    {
        abort_unless($product->is_active, 404);

        $this->product = $product->load(['images.mediaAsset', 'categories', 'category.parent', 'brand']);
    }

    /**
     * Related products are picked deterministically (same category, closest in
     * price) so crawlers see stable internal links instead of a random set.
     */
    #[Computed]
    public function relatedProducts()
    {
        $categoryIds = $this->product->categories->pluck('id');
        $price = (float) $this->product->price;

        return Product::query()
            ->active()
            ->where('id', '!=', $this->product->id)
            ->when($categoryIds->isNotEmpty(), fn ($query) => $query->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $categoryIds)))
            ->orderByRaw('ABS(price - ?)', [$price])
            ->orderBy('id')
            ->limit(5)
            ->get();
    }

    public function incrementQuantity(): void
    {
        $this->quantity = min($this->quantity + 1, max($this->product->stock_quantity, 1));
    }

    public function decrementQuantity(): void
    {
        $this->quantity = max($this->quantity - 1, 1);
    }

    public function addToCart(Cart $cart): void
    {
        if ($this->product->stock_quantity < 1) {
            Flux::toast(variant: 'danger', text: 'This product is out of stock.');

            return;
        }

        $cart->add($this->product, $this->quantity);
        $this->dispatch('cart-updated');
        $this->dispatch('analytics', name: 'add_to_cart', params: [
            'currency' => $this->product->currency,
            'value' => round((float) $this->product->price * $this->quantity, 2),
            'items' => [['item_id' => (string) ($this->product->sku ?: $this->product->id), 'item_name' => $this->product->name, 'price' => (float) $this->product->price, 'quantity' => $this->quantity]],
        ]);

        Flux::toast(variant: 'success', text: "{$this->product->name} added to cart.");
    }
};
?>

<div>
    <?php
        $breadcrumbs = collect([['name' => 'Home', 'url' => route('home')]])
            ->when($product->category?->parent, fn ($crumbs) => $crumbs->push(['name' => $product->category->parent->name, 'url' => route('shop.category', $product->category->parent->slug)]))
            ->when($product->category, fn ($crumbs) => $crumbs->push(['name' => $product->category->name, 'url' => route('shop.category', $product->category->slug)]))
            ->push(['name' => $product->name, 'url' => route('shop.product', $product->slug)]);

        $images = $product->images;
        $activeGalleryImage = $images->get($activeImage);
    ?>

    <?php if (isset($component)) { $__componentOriginal5d0a24dd43287eafaf3e24ec153646b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.seo.meta','data' => ['title' => $product->seoTitle(),'description' => $product->metaDescription(),'ogTitle' => $product->socialTitle(),'ogDescription' => $product->socialDescription(),'image' => $product->displayImageUrl(1024),'canonical' => route('shop.product', $product->slug),'type' => 'product','jsonLd' => [\App\Support\StructuredData::product($product), \App\Support\StructuredData::breadcrumbs($breadcrumbs->all())]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('seo.meta'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->seoTitle()),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->metaDescription()),'og-title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->socialTitle()),'og-description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->socialDescription()),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->displayImageUrl(1024)),'canonical' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('shop.product', $product->slug)),'type' => 'product','json-ld' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([\App\Support\StructuredData::product($product), \App\Support\StructuredData::breadcrumbs($breadcrumbs->all())])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3)): ?>
<?php $attributes = $__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3; ?>
<?php unset($__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5d0a24dd43287eafaf3e24ec153646b3)): ?>
<?php $component = $__componentOriginal5d0a24dd43287eafaf3e24ec153646b3; ?>
<?php unset($__componentOriginal5d0a24dd43287eafaf3e24ec153646b3); ?>
<?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('seo.google_analytics_id')): ?>
        <script>
            window.gtag && gtag('event', 'view_item', <?php echo \Illuminate\Support\Js::from([
                'currency' => $product->currency,
                'value' => (float) $product->price,
                'items' => [['item_id' => (string) ($product->sku ?: $product->id), 'item_name' => $product->name, 'item_brand' => $product->brand?->name, 'item_category' => $product->category?->name, 'price' => (float) $product->price]],
            ])->toHtml() ?>);
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="mx-auto max-w-5xl px-4 py-6">
        <nav aria-label="Breadcrumb" class="mb-4 text-sm text-zinc-500">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $crumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->last): ?>
                    <span class="text-zinc-700" aria-current="page"><?php echo e(Str::limit($crumb['name'], 60)); ?></span>
                <?php else: ?>
                    <a href="<?php echo e($crumb['url']); ?>" wire:navigate class="hover:text-teal-700"><?php echo e($crumb['name']); ?></a>
                    <span class="mx-1">/</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </nav>

        <div class="grid gap-8 lg:grid-cols-2">
            
            <div>
                <div class="mb-3 aspect-square overflow-hidden rounded-xl border border-zinc-200 bg-white">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeGalleryImage): ?>
                        <?php if (isset($component)) { $__componentOriginal1971101677c2335c423f21a15b88af95 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1971101677c2335c423f21a15b88af95 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.product-image','data' => ['product' => $product,'image' => $activeGalleryImage,'alt' => $activeGalleryImage->altText($product->name, $activeImage),'width' => 1024,'sizes' => '(min-width: 1024px) 480px, 100vw','eager' => true,'class' => 'h-full w-full object-contain p-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.product-image'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($activeGalleryImage),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($activeGalleryImage->altText($product->name, $activeImage)),'width' => 1024,'sizes' => '(min-width: 1024px) 480px, 100vw','eager' => true,'class' => 'h-full w-full object-contain p-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1971101677c2335c423f21a15b88af95)): ?>
<?php $attributes = $__attributesOriginal1971101677c2335c423f21a15b88af95; ?>
<?php unset($__attributesOriginal1971101677c2335c423f21a15b88af95); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1971101677c2335c423f21a15b88af95)): ?>
<?php $component = $__componentOriginal1971101677c2335c423f21a15b88af95; ?>
<?php unset($__componentOriginal1971101677c2335c423f21a15b88af95); ?>
<?php endif; ?>
                    <?php elseif($product->displayImageUrl()): ?>
                        <?php if (isset($component)) { $__componentOriginal1971101677c2335c423f21a15b88af95 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1971101677c2335c423f21a15b88af95 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.product-image','data' => ['product' => $product,'width' => 1024,'sizes' => '(min-width: 1024px) 480px, 100vw','eager' => true,'class' => 'h-full w-full object-contain p-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.product-image'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product),'width' => 1024,'sizes' => '(min-width: 1024px) 480px, 100vw','eager' => true,'class' => 'h-full w-full object-contain p-6']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1971101677c2335c423f21a15b88af95)): ?>
<?php $attributes = $__attributesOriginal1971101677c2335c423f21a15b88af95; ?>
<?php unset($__attributesOriginal1971101677c2335c423f21a15b88af95); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1971101677c2335c423f21a15b88af95)): ?>
<?php $component = $__componentOriginal1971101677c2335c423f21a15b88af95; ?>
<?php unset($__componentOriginal1971101677c2335c423f21a15b88af95); ?>
<?php endif; ?>
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center text-zinc-300">
                            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-16" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($images->count() > 1): ?>
                    <div class="flex flex-wrap gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <button wire:click="$set('activeImage', <?php echo e($index); ?>)"
                                aria-label="Show image <?php echo e($index + 1); ?> of <?php echo e($images->count()); ?>"
                                class="size-16 overflow-hidden rounded-lg border-2 bg-white <?php echo e($activeImage === $index ? 'border-teal-600' : 'border-zinc-200'); ?>">
                                <?php if (isset($component)) { $__componentOriginal1971101677c2335c423f21a15b88af95 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1971101677c2335c423f21a15b88af95 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.product-image','data' => ['product' => $product,'image' => $image,'alt' => $image->altText($product->name, $index),'width' => 320,'sizes' => '64px','class' => 'h-full w-full object-contain p-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.product-image'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product),'image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($image),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($image->altText($product->name, $index)),'width' => 320,'sizes' => '64px','class' => 'h-full w-full object-contain p-1']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1971101677c2335c423f21a15b88af95)): ?>
<?php $attributes = $__attributesOriginal1971101677c2335c423f21a15b88af95; ?>
<?php unset($__attributesOriginal1971101677c2335c423f21a15b88af95); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1971101677c2335c423f21a15b88af95)): ?>
<?php $component = $__componentOriginal1971101677c2335c423f21a15b88af95; ?>
<?php unset($__componentOriginal1971101677c2335c423f21a15b88af95); ?>
<?php endif; ?>
                            </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->brand): ?>
                    <a href="<?php echo e(route('shop.brand', $product->brand->slug)); ?>" wire:navigate
                        class="mb-1 inline-block text-sm font-medium text-teal-700 hover:underline"><?php echo e($product->brand->name); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <h1 class="mb-2 text-2xl font-bold text-zinc-900"><?php echo e($product->name); ?></h1>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->review_count > 0): ?>
                    <div class="mb-3 flex items-center gap-2">
                        <div class="flex items-center gap-0.5 text-amber-500">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php if (!function_exists('_b95c5e53ce2817c70303cde1b0df790d')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/star.blade.php', $__blaze->compiledPath.'/b95c5e53ce2817c70303cde1b0df790d.php'); require $__blaze->compiledPath.'/b95c5e53ce2817c70303cde1b0df790d.php'; } ?>
<?php $__blaze->pushData(['variant' => e($i <= round($product->average_rating) ? 'solid' : 'outline'),'class' => 'size-4']); ?>
<?php _b95c5e53ce2817c70303cde1b0df790d($__blaze, ['variant' => e($i <= round($product->average_rating) ? 'solid' : 'outline'),'class' => 'size-4'], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                        <span class="text-sm text-zinc-500"><?php echo e($product->review_count); ?> reviews</span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="mb-4 flex items-baseline gap-3">
                    <span class="text-3xl font-extrabold text-zinc-900"><?php echo e($product->currency); ?>

                        <?php echo e(number_format((float) $product->price, 0)); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->hasGenuineDiscount()): ?>
                        <span class="text-lg text-zinc-400 line-through">
                            <span class="sr-only">Was</span><?php echo e(number_format((float) $product->regular_price, 0)); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($product->sku)): ?>
                    <p class="mb-4 text-xs text-zinc-500">SKU: <?php echo e($product->sku); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->short_description): ?>
                    <div class="prose prose-sm mb-5 max-w-none text-zinc-600">
                        <?php echo $product->short_description; ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="mb-5 flex items-center gap-2 text-sm">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->stock_quantity > 0): ?>
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5 text-green-600" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <span class="font-medium text-green-700">In Stock</span>
                        <span class="text-zinc-400">(<?php echo e($product->stock_quantity); ?> available)</span>
                    <?php else: ?>
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5 text-red-600" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <span class="font-medium text-red-700">Out of Stock</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->stock_quantity > 0): ?>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center rounded-lg border border-zinc-300">
                            <button wire:click="decrementQuantity" class="px-3 py-2 text-zinc-600 hover:bg-zinc-100">
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                            </button>
                            <span class="w-10 text-center font-medium"><?php echo e($quantity); ?></span>
                            <button wire:click="incrementQuantity" class="px-3 py-2 text-zinc-600 hover:bg-zinc-100">
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                            </button>
                        </div>

                        <button wire:click="addToCart"
                            class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-teal-600 px-6 py-3 font-semibold text-white transition hover:bg-teal-700">
                            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                            Add to Cart
                        </button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="mt-6 rounded-lg border border-zinc-200 bg-zinc-50 p-3 text-sm text-zinc-600">
                    <p class="flex items-start gap-2">
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mt-0.5 size-4 shrink-0 text-teal-600" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <span>
                            <?php echo e(\App\Support\Shipping::summary()); ?>

                            <a href="<?php echo e(route('delivery')); ?>" wire:navigate class="text-teal-700 hover:underline">Delivery information</a>
                        </span>
                    </p>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3 text-xs text-zinc-500">
                    <div class="flex items-center gap-1.5"><?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 text-teal-600" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> 100%
                        Genuine Product</div>
                    <a href="<?php echo e(route('returns')); ?>" wire:navigate class="flex items-center gap-1.5 hover:text-teal-700"><?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 text-teal-600" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <?php echo e(config('shop.returns.window_days')); ?>-Day Returns</a>
                    <div class="flex items-center gap-1.5"><?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 text-teal-600" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> Secure
                        Paystack Checkout</div>
                </div>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->description): ?>
            <section class="mt-10 rounded-xl border border-zinc-200 bg-white p-6">
                <h2 class="mb-4 text-lg font-bold text-zinc-900">Product Description</h2>
                <div class="prose prose-sm max-w-none text-zinc-600">
                    <?php echo $product->description; ?>

                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->categories->isNotEmpty() || $product->brand): ?>
            <nav aria-label="Related collections" class="mt-6 flex flex-wrap items-center gap-2 text-sm">
                <span class="text-zinc-500">Shop more:</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $product->categories->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $productCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <a href="<?php echo e(route('shop.category', $productCategory->slug)); ?>" wire:navigate
                        class="rounded-full border border-zinc-200 bg-white px-3 py-1 text-zinc-700 hover:border-teal-600 hover:text-teal-700"><?php echo e($productCategory->name); ?></a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->brand): ?>
                    <a href="<?php echo e(route('shop.brand', $product->brand->slug)); ?>" wire:navigate
                        class="rounded-full border border-zinc-200 bg-white px-3 py-1 text-zinc-700 hover:border-teal-600 hover:text-teal-700">All <?php echo e($product->brand->name); ?> products</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </nav>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->relatedProducts->isNotEmpty()): ?>
            <section class="mt-10">
                <h2 class="mb-4 text-xl font-bold text-zinc-900">You May Also Like</h2>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginal789b6d25aea4eb0119c589010e2d673d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal789b6d25aea4eb0119c589010e2d673d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.product-card','data' => ['product' => $related]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($related)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal789b6d25aea4eb0119c589010e2d673d)): ?>
<?php $attributes = $__attributesOriginal789b6d25aea4eb0119c589010e2d673d; ?>
<?php unset($__attributesOriginal789b6d25aea4eb0119c589010e2d673d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal789b6d25aea4eb0119c589010e2d673d)): ?>
<?php $component = $__componentOriginal789b6d25aea4eb0119c589010e2d673d; ?>
<?php unset($__componentOriginal789b6d25aea4eb0119c589010e2d673d); ?>
<?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡product.blade.php ENDPATH**/ ?>