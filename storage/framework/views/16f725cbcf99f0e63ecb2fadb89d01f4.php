<?php
if (!function_exists('_16f725cbcf99f0e63ecb2fadb89d01f4')):
function _16f725cbcf99f0e63ecb2fadb89d01f4($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
<?php $__attrs8b567fd41343cd7be0c12fd369ce7613 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm']; ?>
<?php $__slots8b567fd41343cd7be0c12fd369ce7613 = []; ?>
<?php $__blaze->pushData($__attrs8b567fd41343cd7be0c12fd369ce7613); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_6f0a2409ca4cc9f586587dcb1407bc8c')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chevron-down.blade.php', $__blaze->compiledPath.'/6f0a2409ca4cc9f586587dcb1407bc8c.php'); require $__blaze->compiledPath.'/6f0a2409ca4cc9f586587dcb1407bc8c.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant]); ?>
<?php _6f0a2409ca4cc9f586587dcb1407bc8c($__blaze, ['variant' => $iconVariant], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots8b567fd41343cd7be0c12fd369ce7613['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8b567fd41343cd7be0c12fd369ce7613); ?>
<?php _8b567fd41343cd7be0c12fd369ce7613($__blaze, $__attrs8b567fd41343cd7be0c12fd369ce7613, $__slots8b567fd41343cd7be0c12fd369ce7613, ['attributes', 'size'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8b567fd41343cd7be0c12fd369ce7613)) { $__slots8b567fd41343cd7be0c12fd369ce7613 = array_pop($__slotsStack8b567fd41343cd7be0c12fd369ce7613); } ?>
<?php if (! empty($__attrsStack8b567fd41343cd7be0c12fd369ce7613)) { $__attrs8b567fd41343cd7be0c12fd369ce7613 = array_pop($__attrsStack8b567fd41343cd7be0c12fd369ce7613); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/expandable.blade.php ENDPATH**/ ?>