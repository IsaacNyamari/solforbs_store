<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'product',
    'image' => null,
    'alt' => null,
    'width' => 640,
    'sizes' => '(min-width: 1024px) 240px, 50vw',
    'eager' => false,
]));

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

foreach (array_filter(([
    'product',
    'image' => null,
    'alt' => null,
    'width' => 640,
    'sizes' => '(min-width: 1024px) 240px, 50vw',
    'eager' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>


<?php
    $asset = $image ? $image->mediaAsset : $product->imageAsset;
    $isLocal = (bool) $asset?->isAvailable();
    $src = $image ? $image->displayUrl($width) : $product->displayImageUrl($width);
    $dimensions = $isLocal ? $asset->dimensions($width) : ['width' => null, 'height' => null];
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($src): ?>
    <img
        src="<?php echo e($src); ?>"
        <?php if($isLocal && $asset->srcset()): ?> srcset="<?php echo e($asset->srcset()); ?>" sizes="<?php echo e($sizes); ?>" <?php endif; ?>
        <?php if($dimensions['width'] && $dimensions['height']): ?> width="<?php echo e($dimensions['width']); ?>" height="<?php echo e($dimensions['height']); ?>" <?php endif; ?>
        alt="<?php echo e($alt ?? $product->name); ?>"
        loading="<?php echo e($eager ? 'eager' : 'lazy'); ?>"
        decoding="<?php echo e($eager ? 'auto' : 'async'); ?>"
        <?php if($eager): ?> fetchpriority="high" <?php endif; ?>
        <?php echo e($attributes); ?>

    />
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /var/www/store/resources/views/components/shop/product-image.blade.php ENDPATH**/ ?>