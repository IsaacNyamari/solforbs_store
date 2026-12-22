<?php
if (!function_exists('_55b8a3c5dd4452ea2f41cd2b90b371db')):
function _55b8a3c5dd4452ea2f41cd2b90b371db($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'name',
    'descriptionTrailing',
    'description',
    'label',
    'badge',
]));
?>

<?php $descriptionTrailing = $descriptionTrailing ??= $attributes->pluck('description:trailing'); ?>

<?php
$__defaults = [
    'name' => $attributes->whereStartsWith('wire:model')->first(),
    'descriptionTrailing' => null,
    'description' => null,
    'label' => null,
    'badge' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$descriptionTrailing ??= $attributes['description-trailing'] ?? $attributes['descriptionTrailing'] ?? $__defaults['descriptionTrailing']; unset($attributes['descriptionTrailing'], $attributes['description-trailing']);
$description ??= $attributes['description'] ?? $__defaults['description']; unset($attributes['description']);
$label ??= $attributes['label'] ?? $__defaults['label']; unset($attributes['label']);
$badge ??= $attributes['badge'] ?? $__defaults['badge']; unset($attributes['badge']);
unset($__defaults);
?>

<?php if (isset($label) || isset($description) || isset($descriptionTrailing)): ?>
    <?php

        $fieldAttributes = Flux::attributesAfter('field:', $attributes, []);
        $labelAttributes = Flux::attributesAfter('label:', $attributes, ['badge' => $badge]);
        $descriptionAttributes = Flux::attributesAfter('description:', $attributes, []);
        $errorAttributes = Flux::attributesAfter('error:', $attributes, ['name' => $name]);
    ?>
    <?php if (!function_exists('_83af454d4c1b5d6340859606421532d3')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/field.blade.php', $__blaze->compiledPath.'/83af454d4c1b5d6340859606421532d3.php'); require $__blaze->compiledPath.'/83af454d4c1b5d6340859606421532d3.php'; } ?>
<?php if (isset($__slots83af454d4c1b5d6340859606421532d3)) { $__slotsStack83af454d4c1b5d6340859606421532d3[] = $__slots83af454d4c1b5d6340859606421532d3; } ?>
<?php if (isset($__attrs83af454d4c1b5d6340859606421532d3)) { $__attrsStack83af454d4c1b5d6340859606421532d3[] = $__attrs83af454d4c1b5d6340859606421532d3; } ?>
<?php $__attrs83af454d4c1b5d6340859606421532d3 = ['attributes' => $fieldAttributes]; ?>
<?php $__slots83af454d4c1b5d6340859606421532d3 = []; ?>
<?php $__blaze->pushData($__attrs83af454d4c1b5d6340859606421532d3); ?>
<?php ob_start(); ?>
        <?php if (isset($label)): ?>
            <?php if (!function_exists('_7e339afc41ca068432b60b8b880d8bea')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/label.blade.php', $__blaze->compiledPath.'/7e339afc41ca068432b60b8b880d8bea.php'); require $__blaze->compiledPath.'/7e339afc41ca068432b60b8b880d8bea.php'; } ?>
<?php if (isset($__slots7e339afc41ca068432b60b8b880d8bea)) { $__slotsStack7e339afc41ca068432b60b8b880d8bea[] = $__slots7e339afc41ca068432b60b8b880d8bea; } ?>
<?php if (isset($__attrs7e339afc41ca068432b60b8b880d8bea)) { $__attrsStack7e339afc41ca068432b60b8b880d8bea[] = $__attrs7e339afc41ca068432b60b8b880d8bea; } ?>
<?php $__attrs7e339afc41ca068432b60b8b880d8bea = ['attributes' => $labelAttributes]; ?>
<?php $__slots7e339afc41ca068432b60b8b880d8bea = []; ?>
<?php $__blaze->pushData($__attrs7e339afc41ca068432b60b8b880d8bea); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slots7e339afc41ca068432b60b8b880d8bea['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7e339afc41ca068432b60b8b880d8bea); ?>
<?php _7e339afc41ca068432b60b8b880d8bea($__blaze, $__attrs7e339afc41ca068432b60b8b880d8bea, $__slots7e339afc41ca068432b60b8b880d8bea, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7e339afc41ca068432b60b8b880d8bea)) { $__slots7e339afc41ca068432b60b8b880d8bea = array_pop($__slotsStack7e339afc41ca068432b60b8b880d8bea); } ?>
<?php if (! empty($__attrsStack7e339afc41ca068432b60b8b880d8bea)) { $__attrs7e339afc41ca068432b60b8b880d8bea = array_pop($__attrsStack7e339afc41ca068432b60b8b880d8bea); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php if (isset($description)): ?>
            <?php if (!function_exists('_fc14c709cb6477a8c29b8a4311fa0f39')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/fc14c709cb6477a8c29b8a4311fa0f39.php'); require $__blaze->compiledPath.'/fc14c709cb6477a8c29b8a4311fa0f39.php'; } ?>
<?php if (isset($__slotsfc14c709cb6477a8c29b8a4311fa0f39)) { $__slotsStackfc14c709cb6477a8c29b8a4311fa0f39[] = $__slotsfc14c709cb6477a8c29b8a4311fa0f39; } ?>
<?php if (isset($__attrsfc14c709cb6477a8c29b8a4311fa0f39)) { $__attrsStackfc14c709cb6477a8c29b8a4311fa0f39[] = $__attrsfc14c709cb6477a8c29b8a4311fa0f39; } ?>
<?php $__attrsfc14c709cb6477a8c29b8a4311fa0f39 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsfc14c709cb6477a8c29b8a4311fa0f39 = []; ?>
<?php $__blaze->pushData($__attrsfc14c709cb6477a8c29b8a4311fa0f39); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slotsfc14c709cb6477a8c29b8a4311fa0f39['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsfc14c709cb6477a8c29b8a4311fa0f39); ?>
<?php _fc14c709cb6477a8c29b8a4311fa0f39($__blaze, $__attrsfc14c709cb6477a8c29b8a4311fa0f39, $__slotsfc14c709cb6477a8c29b8a4311fa0f39, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackfc14c709cb6477a8c29b8a4311fa0f39)) { $__slotsfc14c709cb6477a8c29b8a4311fa0f39 = array_pop($__slotsStackfc14c709cb6477a8c29b8a4311fa0f39); } ?>
<?php if (! empty($__attrsStackfc14c709cb6477a8c29b8a4311fa0f39)) { $__attrsfc14c709cb6477a8c29b8a4311fa0f39 = array_pop($__attrsStackfc14c709cb6477a8c29b8a4311fa0f39); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php echo e($slot); ?>


        
        <?php $__getScope = fn($scope = []) => $scope; ?><?php if (isset($scope)) $__scope = $scope; ?><?php $scope = $__getScope(scope: ['attributes' => $errorAttributes->getAttributes()]); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>

        <?php if (isset($descriptionTrailing)): ?>
            <?php if (!function_exists('_fc14c709cb6477a8c29b8a4311fa0f39')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/fc14c709cb6477a8c29b8a4311fa0f39.php'); require $__blaze->compiledPath.'/fc14c709cb6477a8c29b8a4311fa0f39.php'; } ?>
<?php if (isset($__slotsfc14c709cb6477a8c29b8a4311fa0f39)) { $__slotsStackfc14c709cb6477a8c29b8a4311fa0f39[] = $__slotsfc14c709cb6477a8c29b8a4311fa0f39; } ?>
<?php if (isset($__attrsfc14c709cb6477a8c29b8a4311fa0f39)) { $__attrsStackfc14c709cb6477a8c29b8a4311fa0f39[] = $__attrsfc14c709cb6477a8c29b8a4311fa0f39; } ?>
<?php $__attrsfc14c709cb6477a8c29b8a4311fa0f39 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsfc14c709cb6477a8c29b8a4311fa0f39 = []; ?>
<?php $__blaze->pushData($__attrsfc14c709cb6477a8c29b8a4311fa0f39); ?>
<?php ob_start(); ?><?php echo e($descriptionTrailing); ?><?php $__slotsfc14c709cb6477a8c29b8a4311fa0f39['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsfc14c709cb6477a8c29b8a4311fa0f39); ?>
<?php _fc14c709cb6477a8c29b8a4311fa0f39($__blaze, $__attrsfc14c709cb6477a8c29b8a4311fa0f39, $__slotsfc14c709cb6477a8c29b8a4311fa0f39, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackfc14c709cb6477a8c29b8a4311fa0f39)) { $__slotsfc14c709cb6477a8c29b8a4311fa0f39 = array_pop($__slotsStackfc14c709cb6477a8c29b8a4311fa0f39); } ?>
<?php if (! empty($__attrsStackfc14c709cb6477a8c29b8a4311fa0f39)) { $__attrsfc14c709cb6477a8c29b8a4311fa0f39 = array_pop($__attrsStackfc14c709cb6477a8c29b8a4311fa0f39); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    <?php $__slots83af454d4c1b5d6340859606421532d3['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots83af454d4c1b5d6340859606421532d3); ?>
<?php _83af454d4c1b5d6340859606421532d3($__blaze, $__attrs83af454d4c1b5d6340859606421532d3, $__slots83af454d4c1b5d6340859606421532d3, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack83af454d4c1b5d6340859606421532d3)) { $__slots83af454d4c1b5d6340859606421532d3 = array_pop($__slotsStack83af454d4c1b5d6340859606421532d3); } ?>
<?php if (! empty($__attrsStack83af454d4c1b5d6340859606421532d3)) { $__attrs83af454d4c1b5d6340859606421532d3 = array_pop($__attrsStack83af454d4c1b5d6340859606421532d3); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/with-field.blade.php ENDPATH**/ ?>