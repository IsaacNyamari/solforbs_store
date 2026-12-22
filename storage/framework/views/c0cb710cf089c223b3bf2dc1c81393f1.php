<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'sidebar' => false,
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
    'sidebar' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sidebar): ?>
    <?php if (!function_exists('_02e126f67f2ee7ae7913db811812414a')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/sidebar/brand.blade.php', $__blaze->compiledPath.'/02e126f67f2ee7ae7913db811812414a.php'); require $__blaze->compiledPath.'/02e126f67f2ee7ae7913db811812414a.php'; } ?>
<?php if (isset($__slots02e126f67f2ee7ae7913db811812414a)) { $__slotsStack02e126f67f2ee7ae7913db811812414a[] = $__slots02e126f67f2ee7ae7913db811812414a; } ?>
<?php if (isset($__attrs02e126f67f2ee7ae7913db811812414a)) { $__attrsStack02e126f67f2ee7ae7913db811812414a[] = $__attrs02e126f67f2ee7ae7913db811812414a; } ?>
<?php $__attrs02e126f67f2ee7ae7913db811812414a = ['name' => config('app.name', 'Laravel'),'attributes' => $attributes]; ?>
<?php $__slots02e126f67f2ee7ae7913db811812414a = []; ?>
<?php $__blaze->pushData($__attrs02e126f67f2ee7ae7913db811812414a); ?>
<?php ob_start(); ?>
         <?php ob_start(); ?>
            <?php if (isset($component)) { $__componentOriginal159d6670770cb479b1921cea6416c26c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal159d6670770cb479b1921cea6416c26c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-logo-icon','data' => ['class' => 'size-5 fill-current text-white dark:text-black']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-logo-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'size-5 fill-current text-white dark:text-black']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $attributes = $__attributesOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__attributesOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $component = $__componentOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__componentOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
        <?php $__slots02e126f67f2ee7ae7913db811812414a['logo'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), ['class' => 'flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground']); ?>
    <?php $__slots02e126f67f2ee7ae7913db811812414a['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots02e126f67f2ee7ae7913db811812414a); ?>
<?php _02e126f67f2ee7ae7913db811812414a($__blaze, $__attrs02e126f67f2ee7ae7913db811812414a, $__slots02e126f67f2ee7ae7913db811812414a, ['name', 'attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack02e126f67f2ee7ae7913db811812414a)) { $__slots02e126f67f2ee7ae7913db811812414a = array_pop($__slotsStack02e126f67f2ee7ae7913db811812414a); } ?>
<?php if (! empty($__attrsStack02e126f67f2ee7ae7913db811812414a)) { $__attrs02e126f67f2ee7ae7913db811812414a = array_pop($__attrsStack02e126f67f2ee7ae7913db811812414a); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php if (!function_exists('_98827d012162ebbd2cffe38bfd09a64f')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/brand.blade.php', $__blaze->compiledPath.'/98827d012162ebbd2cffe38bfd09a64f.php'); require $__blaze->compiledPath.'/98827d012162ebbd2cffe38bfd09a64f.php'; } ?>
<?php if (isset($__slots98827d012162ebbd2cffe38bfd09a64f)) { $__slotsStack98827d012162ebbd2cffe38bfd09a64f[] = $__slots98827d012162ebbd2cffe38bfd09a64f; } ?>
<?php if (isset($__attrs98827d012162ebbd2cffe38bfd09a64f)) { $__attrsStack98827d012162ebbd2cffe38bfd09a64f[] = $__attrs98827d012162ebbd2cffe38bfd09a64f; } ?>
<?php $__attrs98827d012162ebbd2cffe38bfd09a64f = ['name' => config('app.name', 'Laravel'),'attributes' => $attributes]; ?>
<?php $__slots98827d012162ebbd2cffe38bfd09a64f = []; ?>
<?php $__blaze->pushData($__attrs98827d012162ebbd2cffe38bfd09a64f); ?>
<?php ob_start(); ?>
         <?php ob_start(); ?>
            <?php if (isset($component)) { $__componentOriginal159d6670770cb479b1921cea6416c26c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal159d6670770cb479b1921cea6416c26c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-logo-icon','data' => ['class' => 'size-5 fill-current text-white dark:text-black']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-logo-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'size-5 fill-current text-white dark:text-black']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $attributes = $__attributesOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__attributesOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $component = $__componentOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__componentOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
        <?php $__slots98827d012162ebbd2cffe38bfd09a64f['logo'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), ['class' => 'flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground']); ?>
    <?php $__slots98827d012162ebbd2cffe38bfd09a64f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots98827d012162ebbd2cffe38bfd09a64f); ?>
<?php _98827d012162ebbd2cffe38bfd09a64f($__blaze, $__attrs98827d012162ebbd2cffe38bfd09a64f, $__slots98827d012162ebbd2cffe38bfd09a64f, ['name', 'attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack98827d012162ebbd2cffe38bfd09a64f)) { $__slots98827d012162ebbd2cffe38bfd09a64f = array_pop($__slotsStack98827d012162ebbd2cffe38bfd09a64f); } ?>
<?php if (! empty($__attrsStack98827d012162ebbd2cffe38bfd09a64f)) { $__attrs98827d012162ebbd2cffe38bfd09a64f = array_pop($__attrsStack98827d012162ebbd2cffe38bfd09a64f); } ?>
<?php $__blaze->popData(); ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /var/www/store/resources/views/components/app-logo.blade.php ENDPATH**/ ?>