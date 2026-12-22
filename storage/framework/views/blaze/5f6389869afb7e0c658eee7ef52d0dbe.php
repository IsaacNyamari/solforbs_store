<?php
if (!function_exists('__5f6389869afb7e0c658eee7ef52d0dbe')):
function __5f6389869afb7e0c658eee7ef52d0dbe($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
extract(Flux::forwardedattributes($attributes, [
    'name',
    'description',
    'label',
]));
?>

<?php
$__defaults = [
    'name' => $attributes->whereStartsWith('wire:model')->first(),
    'description' => null,
    'label' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$description ??= $attributes['description'] ?? $__defaults['description']; unset($attributes['description']);
$label ??= $attributes['label'] ?? $__defaults['label']; unset($attributes['label']);
unset($__defaults);
?>

<?php if (isset($label) || isset($description)): ?>
    <?php if (!function_exists('__83af454d4c1b5d6340859606421532d3')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/field.blade.php', $__blaze->compiledPath.'/83af454d4c1b5d6340859606421532d3.php'); require $__blaze->compiledPath.'/83af454d4c1b5d6340859606421532d3.php'; } ?>
<?php if (isset($__slots83af454d4c1b5d6340859606421532d3)) { $__slotsStack83af454d4c1b5d6340859606421532d3[] = $__slots83af454d4c1b5d6340859606421532d3; } ?>
<?php if (isset($__attrs83af454d4c1b5d6340859606421532d3)) { $__attrsStack83af454d4c1b5d6340859606421532d3[] = $__attrs83af454d4c1b5d6340859606421532d3; } ?>
<?php $__attrs83af454d4c1b5d6340859606421532d3 = ['variant' => 'inline']; ?>
<?php $__slots83af454d4c1b5d6340859606421532d3 = []; ?>
<?php $__blaze->pushData($__attrs83af454d4c1b5d6340859606421532d3); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>


        <?php if (isset($label)): ?>
            <?php if (!function_exists('__7e339afc41ca068432b60b8b880d8bea')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/label.blade.php', $__blaze->compiledPath.'/7e339afc41ca068432b60b8b880d8bea.php'); require $__blaze->compiledPath.'/7e339afc41ca068432b60b8b880d8bea.php'; } ?>
<?php if (isset($__slots7e339afc41ca068432b60b8b880d8bea)) { $__slotsStack7e339afc41ca068432b60b8b880d8bea[] = $__slots7e339afc41ca068432b60b8b880d8bea; } ?>
<?php if (isset($__attrs7e339afc41ca068432b60b8b880d8bea)) { $__attrsStack7e339afc41ca068432b60b8b880d8bea[] = $__attrs7e339afc41ca068432b60b8b880d8bea; } ?>
<?php $__attrs7e339afc41ca068432b60b8b880d8bea = []; ?>
<?php $__slots7e339afc41ca068432b60b8b880d8bea = []; ?>
<?php $__blaze->pushData($__attrs7e339afc41ca068432b60b8b880d8bea); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slots7e339afc41ca068432b60b8b880d8bea['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots7e339afc41ca068432b60b8b880d8bea); ?>
<?php __7e339afc41ca068432b60b8b880d8bea($__blaze, $__attrs7e339afc41ca068432b60b8b880d8bea, $__slots7e339afc41ca068432b60b8b880d8bea, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7e339afc41ca068432b60b8b880d8bea)) { $__slots7e339afc41ca068432b60b8b880d8bea = array_pop($__slotsStack7e339afc41ca068432b60b8b880d8bea); } ?>
<?php if (! empty($__attrsStack7e339afc41ca068432b60b8b880d8bea)) { $__attrs7e339afc41ca068432b60b8b880d8bea = array_pop($__attrsStack7e339afc41ca068432b60b8b880d8bea); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php if (isset($description)): ?>
            <?php if (!function_exists('__fc14c709cb6477a8c29b8a4311fa0f39')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/fc14c709cb6477a8c29b8a4311fa0f39.php'); require $__blaze->compiledPath.'/fc14c709cb6477a8c29b8a4311fa0f39.php'; } ?>
<?php if (isset($__slotsfc14c709cb6477a8c29b8a4311fa0f39)) { $__slotsStackfc14c709cb6477a8c29b8a4311fa0f39[] = $__slotsfc14c709cb6477a8c29b8a4311fa0f39; } ?>
<?php if (isset($__attrsfc14c709cb6477a8c29b8a4311fa0f39)) { $__attrsStackfc14c709cb6477a8c29b8a4311fa0f39[] = $__attrsfc14c709cb6477a8c29b8a4311fa0f39; } ?>
<?php $__attrsfc14c709cb6477a8c29b8a4311fa0f39 = []; ?>
<?php $__slotsfc14c709cb6477a8c29b8a4311fa0f39 = []; ?>
<?php $__blaze->pushData($__attrsfc14c709cb6477a8c29b8a4311fa0f39); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slotsfc14c709cb6477a8c29b8a4311fa0f39['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsfc14c709cb6477a8c29b8a4311fa0f39); ?>
<?php __fc14c709cb6477a8c29b8a4311fa0f39($__blaze, $__attrsfc14c709cb6477a8c29b8a4311fa0f39, $__slotsfc14c709cb6477a8c29b8a4311fa0f39, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackfc14c709cb6477a8c29b8a4311fa0f39)) { $__slotsfc14c709cb6477a8c29b8a4311fa0f39 = array_pop($__slotsStackfc14c709cb6477a8c29b8a4311fa0f39); } ?>
<?php if (! empty($__attrsStackfc14c709cb6477a8c29b8a4311fa0f39)) { $__attrsfc14c709cb6477a8c29b8a4311fa0f39 = array_pop($__attrsStackfc14c709cb6477a8c29b8a4311fa0f39); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        [STARTCOMPILEDUNBLAZE:hH48uxEXml]<?php \Livewire\Blaze\Unblaze::storeScope("hH48uxEXml", scope: ['name' => $name]) ?><?php \Livewire\Blaze\Unblaze::storeReplacement("hH48uxEXml", "CiAgICAgICAgICAgIDxmbHV4OmVycm9yIDpuYW1lPSIkc2NvcGVbJ25hbWUnXSIgLz4KICAgICAgICA=") ?>[ENDCOMPILEDUNBLAZE:hH48uxEXml]
    <?php $__slots83af454d4c1b5d6340859606421532d3['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots83af454d4c1b5d6340859606421532d3); ?>
<?php __83af454d4c1b5d6340859606421532d3($__blaze, $__attrs83af454d4c1b5d6340859606421532d3, $__slots83af454d4c1b5d6340859606421532d3, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack83af454d4c1b5d6340859606421532d3)) { $__slots83af454d4c1b5d6340859606421532d3 = array_pop($__slotsStack83af454d4c1b5d6340859606421532d3); } ?>
<?php if (! empty($__attrsStack83af454d4c1b5d6340859606421532d3)) { $__attrs83af454d4c1b5d6340859606421532d3 = array_pop($__attrsStack83af454d4c1b5d6340859606421532d3); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>

<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/with-inline-field.blade.php ENDPATH**/ ?>