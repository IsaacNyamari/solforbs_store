<?php
if (!function_exists('__92f0533046a6295f72f5e200ebe8e456')):
function __92f0533046a6295f72f5e200ebe8e456($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<?php
extract(Flux::forwardedAttributes($attributes, [
    'tooltipPosition',
    'tooltipKbd',
    'tooltip',
]));
?>

<?php $tooltipPosition = $tooltipPosition ??= $attributes->pluck('tooltip:position'); ?>
<?php $tooltipKbd = $tooltipKbd ??= $attributes->pluck('tooltip:kbd'); ?>
<?php $tooltip = $tooltip ??= $attributes->pluck('tooltip'); ?>

<?php
$__defaults = [
    'tooltipPosition' => 'top',
    'tooltipKbd' => null,
    'tooltip' => null,
];
$tooltipPosition ??= $attributes['tooltip-position'] ?? $attributes['tooltipPosition'] ?? $__defaults['tooltipPosition']; unset($attributes['tooltipPosition'], $attributes['tooltip-position']);
$tooltipKbd ??= $attributes['tooltip-kbd'] ?? $attributes['tooltipKbd'] ?? $__defaults['tooltipKbd']; unset($attributes['tooltipKbd'], $attributes['tooltip-kbd']);
$tooltip ??= $attributes['tooltip'] ?? $__defaults['tooltip']; unset($attributes['tooltip']);
unset($__defaults);
?>

<?php if ($tooltip): ?>
    <?php if (!function_exists('__f235aad5404b81f0cebd5d587e8db885')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/tooltip/index.blade.php', $__blaze->compiledPath.'/f235aad5404b81f0cebd5d587e8db885.php'); require $__blaze->compiledPath.'/f235aad5404b81f0cebd5d587e8db885.php'; } ?>
<?php if (isset($__slotsf235aad5404b81f0cebd5d587e8db885)) { $__slotsStackf235aad5404b81f0cebd5d587e8db885[] = $__slotsf235aad5404b81f0cebd5d587e8db885; } ?>
<?php if (isset($__attrsf235aad5404b81f0cebd5d587e8db885)) { $__attrsStackf235aad5404b81f0cebd5d587e8db885[] = $__attrsf235aad5404b81f0cebd5d587e8db885; } ?>
<?php $__attrsf235aad5404b81f0cebd5d587e8db885 = ['class' => 'inline-flex','content' => $tooltip,'position' => $tooltipPosition,'kbd' => $tooltipKbd]; ?>
<?php $__slotsf235aad5404b81f0cebd5d587e8db885 = []; ?>
<?php $__blaze->pushData($__attrsf235aad5404b81f0cebd5d587e8db885); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slotsf235aad5404b81f0cebd5d587e8db885['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsf235aad5404b81f0cebd5d587e8db885); ?>
<?php __f235aad5404b81f0cebd5d587e8db885($__blaze, $__attrsf235aad5404b81f0cebd5d587e8db885, $__slotsf235aad5404b81f0cebd5d587e8db885, ['content', 'position', 'kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf235aad5404b81f0cebd5d587e8db885)) { $__slotsf235aad5404b81f0cebd5d587e8db885 = array_pop($__slotsStackf235aad5404b81f0cebd5d587e8db885); } ?>
<?php if (! empty($__attrsStackf235aad5404b81f0cebd5d587e8db885)) { $__attrsf235aad5404b81f0cebd5d587e8db885 = array_pop($__attrsStackf235aad5404b81f0cebd5d587e8db885); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/with-tooltip.blade.php ENDPATH**/ ?>