<?php
if (!function_exists('__3106dd0c5cbfcdd9f3ffd38b07a7efca')):
function __3106dd0c5cbfcdd9f3ffd38b07a7efca($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
$__defaults = [
    'name' => null,
    'variant' => null,
    'size' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$variant ??= $attributes['variant'] ?? $__defaults['variant']; unset($attributes['variant']);
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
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
    ->add('block flex p-1')
    ->add('rounded-lg bg-zinc-800/5 dark:bg-white/10')
    ->add($size === 'sm' ? 'h-8 py-[3px] px-[3px]' : 'h-10 p-1')
    ->add($size === 'sm' ? '-my-px h-[calc(2rem+2px)]' : '')
    ;
?>

<?php if (!function_exists('__55b8a3c5dd4452ea2f41cd2b90b371db')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/55b8a3c5dd4452ea2f41cd2b90b371db.php'); require $__blaze->compiledPath.'/55b8a3c5dd4452ea2f41cd2b90b371db.php'; } ?>
<?php if (isset($__slots55b8a3c5dd4452ea2f41cd2b90b371db)) { $__slotsStack55b8a3c5dd4452ea2f41cd2b90b371db[] = $__slots55b8a3c5dd4452ea2f41cd2b90b371db; } ?>
<?php if (isset($__attrs55b8a3c5dd4452ea2f41cd2b90b371db)) { $__attrsStack55b8a3c5dd4452ea2f41cd2b90b371db[] = $__attrs55b8a3c5dd4452ea2f41cd2b90b371db; } ?>
<?php $__attrs55b8a3c5dd4452ea2f41cd2b90b371db = ['attributes' => $attributes]; ?>
<?php $__slots55b8a3c5dd4452ea2f41cd2b90b371db = []; ?>
<?php $__blaze->pushData($__attrs55b8a3c5dd4452ea2f41cd2b90b371db); ?>
<?php ob_start(); ?>
    <ui-radio-group <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> data-flux-radio-group-segmented>
        <?php echo e($slot); ?>

    </ui-radio-group>
<?php $__slots55b8a3c5dd4452ea2f41cd2b90b371db['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots55b8a3c5dd4452ea2f41cd2b90b371db); ?>
<?php __55b8a3c5dd4452ea2f41cd2b90b371db($__blaze, $__attrs55b8a3c5dd4452ea2f41cd2b90b371db, $__slots55b8a3c5dd4452ea2f41cd2b90b371db, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack55b8a3c5dd4452ea2f41cd2b90b371db)) { $__slots55b8a3c5dd4452ea2f41cd2b90b371db = array_pop($__slotsStack55b8a3c5dd4452ea2f41cd2b90b371db); } ?>
<?php if (! empty($__attrsStack55b8a3c5dd4452ea2f41cd2b90b371db)) { $__attrs55b8a3c5dd4452ea2f41cd2b90b371db = array_pop($__attrsStack55b8a3c5dd4452ea2f41cd2b90b371db); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/radio/group/variants/segmented.blade.php ENDPATH**/ ?>