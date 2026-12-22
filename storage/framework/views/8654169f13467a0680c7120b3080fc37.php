<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status']));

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

foreach (array_filter((['status']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $colors = match ($status) {
        'pending' => 'bg-amber-100 text-amber-700',
        'processing' => 'bg-blue-100 text-blue-700',
        'completed', 'paid', 'success', 'active' => 'bg-green-100 text-green-700',
        'cancelled', 'failed', 'inactive' => 'bg-red-100 text-red-700',
        'refunded' => 'bg-purple-100 text-purple-700',
        default => 'bg-zinc-100 text-zinc-600',
    };
?>

<span <?php echo e($attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold capitalize $colors"])); ?>>
    <?php echo e($status); ?>

</span>
<?php /**PATH /var/www/store/resources/views/components/shop/status-badge.blade.php ENDPATH**/ ?>