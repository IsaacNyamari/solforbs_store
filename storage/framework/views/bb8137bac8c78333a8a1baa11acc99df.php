<?php
if (!function_exists('_bb8137bac8c78333a8a1baa11acc99df')):
function _bb8137bac8c78333a8a1baa11acc99df($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'name' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
unset($__defaults);
?>

<?php
// We only want to show the name attribute on the checkbox if it has been set
// manually, but not if it has been set from the wire:model attribute...
$showName = isset($name);

if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$classes = Flux::classes()
    ->add('flex size-[1.125rem] rounded-[.3rem] mt-px outline-offset-2')
    ;
?>

<?php if (!function_exists('_5f6389869afb7e0c658eee7ef52d0dbe')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/with-inline-field.blade.php', $__blaze->compiledPath.'/5f6389869afb7e0c658eee7ef52d0dbe.php'); require $__blaze->compiledPath.'/5f6389869afb7e0c658eee7ef52d0dbe.php'; } ?>
<?php if (isset($__slots5f6389869afb7e0c658eee7ef52d0dbe)) { $__slotsStack5f6389869afb7e0c658eee7ef52d0dbe[] = $__slots5f6389869afb7e0c658eee7ef52d0dbe; } ?>
<?php if (isset($__attrs5f6389869afb7e0c658eee7ef52d0dbe)) { $__attrsStack5f6389869afb7e0c658eee7ef52d0dbe[] = $__attrs5f6389869afb7e0c658eee7ef52d0dbe; } ?>
<?php $__attrs5f6389869afb7e0c658eee7ef52d0dbe = ['attributes' => $attributes]; ?>
<?php $__slots5f6389869afb7e0c658eee7ef52d0dbe = []; ?>
<?php $__blaze->pushData($__attrs5f6389869afb7e0c658eee7ef52d0dbe); ?>
<?php ob_start(); ?>
    <ui-checkbox <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> data-flux-control data-flux-checkbox>
        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::checkbox.indicator", []); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_3cec29fdb0aa844f8e0053f209e4ddc5')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/checkbox/indicator.blade.php', $__blaze->compiledPath.'/3cec29fdb0aa844f8e0053f209e4ddc5.php'); require $__blaze->compiledPath.'/3cec29fdb0aa844f8e0053f209e4ddc5.php'; } ?>
<?php $__blaze->pushData([]); ?>
<?php _3cec29fdb0aa844f8e0053f209e4ddc5($__blaze, [], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
    </ui-checkbox>
<?php $__slots5f6389869afb7e0c658eee7ef52d0dbe['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5f6389869afb7e0c658eee7ef52d0dbe); ?>
<?php _5f6389869afb7e0c658eee7ef52d0dbe($__blaze, $__attrs5f6389869afb7e0c658eee7ef52d0dbe, $__slots5f6389869afb7e0c658eee7ef52d0dbe, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5f6389869afb7e0c658eee7ef52d0dbe)) { $__slots5f6389869afb7e0c658eee7ef52d0dbe = array_pop($__slotsStack5f6389869afb7e0c658eee7ef52d0dbe); } ?>
<?php if (! empty($__attrsStack5f6389869afb7e0c658eee7ef52d0dbe)) { $__attrs5f6389869afb7e0c658eee7ef52d0dbe = array_pop($__attrsStack5f6389869afb7e0c658eee7ef52d0dbe); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/checkbox/variants/default.blade.php ENDPATH**/ ?>