<?php
if (!function_exists('_5e2c12c6c68941696aa8c327708fd31e')):
function _5e2c12c6c68941696aa8c327708fd31e($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
$classes = Flux::classes('[grid-area:footer]')
    ->add($attributes->has('container') ? '' : 'p-6 lg:p-8')
    ;
?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-footer>
    <?php if (!function_exists('_a86dc7ebcc16d719bc8a08c60ee91fec')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/with-container.blade.php', $__blaze->compiledPath.'/a86dc7ebcc16d719bc8a08c60ee91fec.php'); require $__blaze->compiledPath.'/a86dc7ebcc16d719bc8a08c60ee91fec.php'; } ?>
<?php if (isset($__slotsa86dc7ebcc16d719bc8a08c60ee91fec)) { $__slotsStacka86dc7ebcc16d719bc8a08c60ee91fec[] = $__slotsa86dc7ebcc16d719bc8a08c60ee91fec; } ?>
<?php if (isset($__attrsa86dc7ebcc16d719bc8a08c60ee91fec)) { $__attrsStacka86dc7ebcc16d719bc8a08c60ee91fec[] = $__attrsa86dc7ebcc16d719bc8a08c60ee91fec; } ?>
<?php $__attrsa86dc7ebcc16d719bc8a08c60ee91fec = ['attributes' => $attributes->except('class')->class('p-6 lg:p-8')]; ?>
<?php $__slotsa86dc7ebcc16d719bc8a08c60ee91fec = []; ?>
<?php $__blaze->pushData($__attrsa86dc7ebcc16d719bc8a08c60ee91fec); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slotsa86dc7ebcc16d719bc8a08c60ee91fec['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsa86dc7ebcc16d719bc8a08c60ee91fec); ?>
<?php _a86dc7ebcc16d719bc8a08c60ee91fec($__blaze, $__attrsa86dc7ebcc16d719bc8a08c60ee91fec, $__slotsa86dc7ebcc16d719bc8a08c60ee91fec, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStacka86dc7ebcc16d719bc8a08c60ee91fec)) { $__slotsa86dc7ebcc16d719bc8a08c60ee91fec = array_pop($__slotsStacka86dc7ebcc16d719bc8a08c60ee91fec); } ?>
<?php if (! empty($__attrsStacka86dc7ebcc16d719bc8a08c60ee91fec)) { $__attrsa86dc7ebcc16d719bc8a08c60ee91fec = array_pop($__attrsStacka86dc7ebcc16d719bc8a08c60ee91fec); } ?>
<?php $__blaze->popData(); ?>
</div>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/footer.blade.php ENDPATH**/ ?>