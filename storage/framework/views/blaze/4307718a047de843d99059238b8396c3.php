<?php
if (!function_exists('__4307718a047de843d99059238b8396c3')):
function __4307718a047de843d99059238b8396c3($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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

<?php if (!function_exists('__8b567fd41343cd7be0c12fd369ce7613')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/8b567fd41343cd7be0c12fd369ce7613.php'); require $__blaze->compiledPath.'/8b567fd41343cd7be0c12fd369ce7613.php'; } ?>
<?php if (isset($__slots8b567fd41343cd7be0c12fd369ce7613)) { $__slotsStack8b567fd41343cd7be0c12fd369ce7613[] = $__slots8b567fd41343cd7be0c12fd369ce7613; } ?>
<?php if (isset($__attrs8b567fd41343cd7be0c12fd369ce7613)) { $__attrsStack8b567fd41343cd7be0c12fd369ce7613[] = $__attrs8b567fd41343cd7be0c12fd369ce7613; } ?>
<?php $__attrs8b567fd41343cd7be0c12fd369ce7613 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputViewable','xOn:click' => 'toggle()','xBind:dataViewableOpen' => 'open','ariaLabel' => e(__('Toggle password visibility'))]; ?>
<?php $__slots8b567fd41343cd7be0c12fd369ce7613 = []; ?>
<?php $__blaze->pushData($__attrs8b567fd41343cd7be0c12fd369ce7613); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('__c35dfab05f261ba7b16bd5209bc9adbd')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/eye-slash.blade.php', $__blaze->compiledPath.'/c35dfab05f261ba7b16bd5209bc9adbd.php'); require $__blaze->compiledPath.'/c35dfab05f261ba7b16bd5209bc9adbd.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block']); ?>
<?php __c35dfab05f261ba7b16bd5209bc9adbd($__blaze, ['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('__e06c7bd9117c4ba74a255ba2d047c833')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/eye.blade.php', $__blaze->compiledPath.'/e06c7bd9117c4ba74a255ba2d047c833.php'); require $__blaze->compiledPath.'/e06c7bd9117c4ba74a255ba2d047c833.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden']); ?>
<?php __e06c7bd9117c4ba74a255ba2d047c833($__blaze, ['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots8b567fd41343cd7be0c12fd369ce7613['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots8b567fd41343cd7be0c12fd369ce7613); ?>
<?php __8b567fd41343cd7be0c12fd369ce7613($__blaze, $__attrs8b567fd41343cd7be0c12fd369ce7613, $__slots8b567fd41343cd7be0c12fd369ce7613, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataViewableOpen' => 'x-bind:data-viewable-open', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8b567fd41343cd7be0c12fd369ce7613)) { $__slots8b567fd41343cd7be0c12fd369ce7613 = array_pop($__slotsStack8b567fd41343cd7be0c12fd369ce7613); } ?>
<?php if (! empty($__attrsStack8b567fd41343cd7be0c12fd369ce7613)) { $__attrs8b567fd41343cd7be0c12fd369ce7613 = array_pop($__attrsStack8b567fd41343cd7be0c12fd369ce7613); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/viewable.blade.php ENDPATH**/ ?>