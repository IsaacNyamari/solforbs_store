<?php
if (!function_exists('_4b6a880825368f0ba93236b3c764d92b')):
function _4b6a880825368f0ba93236b3c764d92b($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<?php
$__defaults = [
    'iconVariant' => 'mini',
    'size' => null,
];
$iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant']; unset($attributes['iconVariant'], $attributes['icon-variant']);
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
unset($__defaults);
?>

<?php
$attributes = $attributes->merge([
    'variant' => 'subtle',
    'class' => '-me-1',
    'square' => true,
    'size' => null,
]);
?>

<?php if (!function_exists('_8b567fd41343cd7be0c12fd369ce7613')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/8b567fd41343cd7be0c12fd369ce7613.php'); require $__blaze->compiledPath.'/8b567fd41343cd7be0c12fd369ce7613.php'; } ?>
<?php if (isset($__slots8b567fd41343cd7be0c12fd369ce7613)) { $__slotsStack8b567fd41343cd7be0c12fd369ce7613[] = $__slots8b567fd41343cd7be0c12fd369ce7613; } ?>
<?php if (isset($__attrs8b567fd41343cd7be0c12fd369ce7613)) { $__attrsStack8b567fd41343cd7be0c12fd369ce7613[] = $__attrs8b567fd41343cd7be0c12fd369ce7613; } ?>
<?php $__attrs8b567fd41343cd7be0c12fd369ce7613 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputCopyable','xOn:click' => 'copy()','xBind:dataCopyableCopied' => 'copied','ariaLabel' => e(__('Copy to clipboard'))]; ?>
<?php $__slots8b567fd41343cd7be0c12fd369ce7613 = []; ?>
<?php $__blaze->pushData($__attrs8b567fd41343cd7be0c12fd369ce7613); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_b9f43728187e5ce2e74e5ff0f611b157')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/clipboard-document-check.blade.php', $__blaze->compiledPath.'/b9f43728187e5ce2e74e5ff0f611b157.php'); require $__blaze->compiledPath.'/b9f43728187e5ce2e74e5ff0f611b157.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'hidden [[data-copyable-copied]>&]:block']); ?>
<?php _b9f43728187e5ce2e74e5ff0f611b157($__blaze, ['variant' => $iconVariant,'class' => 'hidden [[data-copyable-copied]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('_86ad2f38660ff9326b8524763c1c12d5')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/clipboard-document.blade.php', $__blaze->compiledPath.'/86ad2f38660ff9326b8524763c1c12d5.php'); require $__blaze->compiledPath.'/86ad2f38660ff9326b8524763c1c12d5.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'block [[data-copyable-copied]>&]:hidden']); ?>
<?php _86ad2f38660ff9326b8524763c1c12d5($__blaze, ['variant' => $iconVariant,'class' => 'block [[data-copyable-copied]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots8b567fd41343cd7be0c12fd369ce7613['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8b567fd41343cd7be0c12fd369ce7613); ?>
<?php _8b567fd41343cd7be0c12fd369ce7613($__blaze, $__attrs8b567fd41343cd7be0c12fd369ce7613, $__slots8b567fd41343cd7be0c12fd369ce7613, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataCopyableCopied' => 'x-bind:data-copyable-copied', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8b567fd41343cd7be0c12fd369ce7613)) { $__slots8b567fd41343cd7be0c12fd369ce7613 = array_pop($__slotsStack8b567fd41343cd7be0c12fd369ce7613); } ?>
<?php if (! empty($__attrsStack8b567fd41343cd7be0c12fd369ce7613)) { $__attrs8b567fd41343cd7be0c12fd369ce7613 = array_pop($__attrsStack8b567fd41343cd7be0c12fd369ce7613); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/copyable.blade.php ENDPATH**/ ?>