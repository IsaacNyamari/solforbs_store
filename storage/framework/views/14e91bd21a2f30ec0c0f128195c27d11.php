<?php
if (!function_exists('_14e91bd21a2f30ec0c0f128195c27d11')):
function _14e91bd21a2f30ec0c0f128195c27d11($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'class' => '-me-1 [[data-flux-input]:has(input:placeholder-shown)_&]:hidden [[data-flux-input]:has(input[disabled])_&]:hidden',
    'square' => true,
    'size' => null,
]);
?>

<?php if (!function_exists('_8b567fd41343cd7be0c12fd369ce7613')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/8b567fd41343cd7be0c12fd369ce7613.php'); require $__blaze->compiledPath.'/8b567fd41343cd7be0c12fd369ce7613.php'; } ?>
<?php if (isset($__slots8b567fd41343cd7be0c12fd369ce7613)) { $__slotsStack8b567fd41343cd7be0c12fd369ce7613[] = $__slots8b567fd41343cd7be0c12fd369ce7613; } ?>
<?php if (isset($__attrs8b567fd41343cd7be0c12fd369ce7613)) { $__attrsStack8b567fd41343cd7be0c12fd369ce7613[] = $__attrs8b567fd41343cd7be0c12fd369ce7613; } ?>
<?php $__attrs8b567fd41343cd7be0c12fd369ce7613 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputClearable','xOn:click' => 'clear()','tabindex' => '-1','ariaLabel' => e(__('Clear input')),'dataFluxClearButton' => true]; ?>
<?php $__slots8b567fd41343cd7be0c12fd369ce7613 = []; ?>
<?php $__blaze->pushData($__attrs8b567fd41343cd7be0c12fd369ce7613); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_9c80104f90037ed86fcc5c5564d2c2df')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/x-mark.blade.php', $__blaze->compiledPath.'/9c80104f90037ed86fcc5c5564d2c2df.php'); require $__blaze->compiledPath.'/9c80104f90037ed86fcc5c5564d2c2df.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant]); ?>
<?php _9c80104f90037ed86fcc5c5564d2c2df($__blaze, ['variant' => $iconVariant], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots8b567fd41343cd7be0c12fd369ce7613['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8b567fd41343cd7be0c12fd369ce7613); ?>
<?php _8b567fd41343cd7be0c12fd369ce7613($__blaze, $__attrs8b567fd41343cd7be0c12fd369ce7613, $__slots8b567fd41343cd7be0c12fd369ce7613, ['attributes', 'size', 'dataFluxClearButton'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'ariaLabel' => 'aria-label', 'dataFluxClearButton' => 'data-flux-clear-button'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8b567fd41343cd7be0c12fd369ce7613)) { $__slots8b567fd41343cd7be0c12fd369ce7613 = array_pop($__slotsStack8b567fd41343cd7be0c12fd369ce7613); } ?>
<?php if (! empty($__attrsStack8b567fd41343cd7be0c12fd369ce7613)) { $__attrs8b567fd41343cd7be0c12fd369ce7613 = array_pop($__attrsStack8b567fd41343cd7be0c12fd369ce7613); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/clearable.blade.php ENDPATH**/ ?>