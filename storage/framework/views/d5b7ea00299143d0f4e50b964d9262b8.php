<?php
if (!function_exists('_d5b7ea00299143d0f4e50b964d9262b8')):
function _d5b7ea00299143d0f4e50b964d9262b8($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<ui-menu-checkbox-group <?php echo e($attributes); ?> data-flux-menu-checkbox-group>
    <?php echo e($slot); ?>

</ui-menu-checkbox-group>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/menu/checkbox/group.blade.php ENDPATH**/ ?>