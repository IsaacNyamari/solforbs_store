<?php
if (!function_exists('_d3ad75c79860be27b9659deba54e6aae')):
function _d3ad75c79860be27b9659deba54e6aae($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
$classes = Flux::classes()
    ->add('*:data-flux-field:mb-3')
    ->add('[&>[data-flux-field]:has(>[data-flux-description])]:mb-4')
    ->add('[&>[data-flux-field]:last-child]:mb-0!')
    ;

// Support adding the .self modifier to the wire:model directive...
if (($wireModel = $attributes->wire('model')) && $wireModel->directive && ! $wireModel->hasModifier('self')) {
    unset($attributes[$wireModel->directive]);

    $wireModel->directive .= '.self';

    $attributes = $attributes->merge([$wireModel->directive => $wireModel->value]);
}
?>

<?php if (!function_exists('_55b8a3c5dd4452ea2f41cd2b90b371db')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/55b8a3c5dd4452ea2f41cd2b90b371db.php'); require $__blaze->compiledPath.'/55b8a3c5dd4452ea2f41cd2b90b371db.php'; } ?>
<?php if (isset($__slots55b8a3c5dd4452ea2f41cd2b90b371db)) { $__slotsStack55b8a3c5dd4452ea2f41cd2b90b371db[] = $__slots55b8a3c5dd4452ea2f41cd2b90b371db; } ?>
<?php if (isset($__attrs55b8a3c5dd4452ea2f41cd2b90b371db)) { $__attrsStack55b8a3c5dd4452ea2f41cd2b90b371db[] = $__attrs55b8a3c5dd4452ea2f41cd2b90b371db; } ?>
<?php $__attrs55b8a3c5dd4452ea2f41cd2b90b371db = ['attributes' => $attributes]; ?>
<?php $__slots55b8a3c5dd4452ea2f41cd2b90b371db = []; ?>
<?php $__blaze->pushData($__attrs55b8a3c5dd4452ea2f41cd2b90b371db); ?>
<?php ob_start(); ?>
    <ui-checkbox-group <?php echo e($attributes->class($classes)); ?> data-flux-checkbox-group>
        <?php echo e($slot); ?>

    </ui-checkbox-group>
<?php $__slots55b8a3c5dd4452ea2f41cd2b90b371db['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots55b8a3c5dd4452ea2f41cd2b90b371db); ?>
<?php _55b8a3c5dd4452ea2f41cd2b90b371db($__blaze, $__attrs55b8a3c5dd4452ea2f41cd2b90b371db, $__slots55b8a3c5dd4452ea2f41cd2b90b371db, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack55b8a3c5dd4452ea2f41cd2b90b371db)) { $__slots55b8a3c5dd4452ea2f41cd2b90b371db = array_pop($__slotsStack55b8a3c5dd4452ea2f41cd2b90b371db); } ?>
<?php if (! empty($__attrsStack55b8a3c5dd4452ea2f41cd2b90b371db)) { $__attrs55b8a3c5dd4452ea2f41cd2b90b371db = array_pop($__attrsStack55b8a3c5dd4452ea2f41cd2b90b371db); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/checkbox/group/variants/default.blade.php ENDPATH**/ ?>