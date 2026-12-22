<?php # [BlazeFolded]:{flux::icon.building-storefront}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/building-storefront.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.shopping-cart}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/shopping-cart.blade.php}:{1788798826} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['product']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="group relative flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white transition hover:shadow-lg">
    <a href="<?php echo e(route('shop.product', $product->slug)); ?>" wire:navigate class="relative block aspect-square overflow-hidden bg-zinc-50">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->hasGenuineDiscount()): ?>
            <span class="absolute top-2 left-2 z-10 rounded-full bg-gradient-to-r from-rose-500 to-orange-500 px-2 py-0.5 text-xs font-bold text-white shadow-sm">
                -<?php echo e((int) round((1 - (float) $product->price / (float) $product->regular_price) * 100)); ?>%
            </span>
        <?php elseif($product->on_sale): ?>
            <span class="absolute top-2 left-2 z-10 rounded-full bg-orange-500 px-2 py-0.5 text-xs font-bold text-white">Sale</span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->displayImageUrl()): ?>
            <?php if (isset($component)) { $__componentOriginal1971101677c2335c423f21a15b88af95 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1971101677c2335c423f21a15b88af95 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.product-image','data' => ['product' => $product,'width' => 320,'sizes' => '(min-width: 1024px) 240px, (min-width: 640px) 33vw, 50vw','class' => 'h-full w-full object-contain p-4 transition duration-300 group-hover:scale-105']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.product-image'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product),'width' => 320,'sizes' => '(min-width: 1024px) 240px, (min-width: 640px) 33vw, 50vw','class' => 'h-full w-full object-contain p-4 transition duration-300 group-hover:scale-105']); ?>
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
                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-12" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </a>

    <div class="flex flex-1 flex-col gap-1.5 p-3">
        <a href="<?php echo e(route('shop.product', $product->slug)); ?>" wire:navigate>
            <h3 class="line-clamp-2 min-h-10 text-sm font-medium text-zinc-800 hover:text-teal-700">
                <?php echo e($product->name); ?>

            </h3>
        </a>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->review_count > 0): ?>
            <div class="flex items-center gap-1 text-amber-500">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if (!function_exists('_b95c5e53ce2817c70303cde1b0df790d')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/star.blade.php', $__blaze->compiledPath.'/b95c5e53ce2817c70303cde1b0df790d.php'); require $__blaze->compiledPath.'/b95c5e53ce2817c70303cde1b0df790d.php'; } ?>
<?php $__blaze->pushData(['variant' => e($i <= round($product->average_rating) ? 'solid' : 'outline'),'class' => 'size-3.5']); ?>
<?php _b95c5e53ce2817c70303cde1b0df790d($__blaze, ['variant' => e($i <= round($product->average_rating) ? 'solid' : 'outline'),'class' => 'size-3.5'], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <span class="text-xs text-zinc-400">(<?php echo e($product->review_count); ?>)</span>
            </div>
        <?php else: ?>
            <div class="text-xs text-zinc-400">No rating available</div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="mt-auto flex items-baseline gap-2 pt-1">
            <span class="text-lg font-bold text-zinc-900"><?php echo e($product->currency); ?> <?php echo e(number_format((float) $product->price, 0)); ?></span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->on_sale && (float) $product->regular_price > (float) $product->price): ?>
                <span class="text-xs text-zinc-400 line-through"><?php echo e(number_format((float) $product->regular_price, 0)); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->stock_quantity > 0): ?>
            <button
                wire:click="addToCart(<?php echo e($product->id); ?>)"
                class="mt-2 flex w-full items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-teal-700"
            >
                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                Add to Cart
            </button>
        <?php else: ?>
            <button disabled class="mt-2 w-full rounded-lg bg-zinc-200 px-3 py-2 text-sm font-semibold text-zinc-500">
                Out of Stock
            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/components/shop/product-card.blade.php ENDPATH**/ ?>