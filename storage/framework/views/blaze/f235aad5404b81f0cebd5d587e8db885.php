<?php
if (!function_exists('__f235aad5404b81f0cebd5d587e8db885')):
function __f235aad5404b81f0cebd5d587e8db885($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'interactive' => null,
    'position' => 'top',
    'align' => 'center',
    'content' => null,
    'kbd' => null,
    'toggleable' => null,
];
$interactive ??= $attributes['interactive'] ?? $__defaults['interactive']; unset($attributes['interactive']);
$position ??= $attributes['position'] ?? $__defaults['position']; unset($attributes['position']);
$align ??= $attributes['align'] ?? $__defaults['align']; unset($attributes['align']);
$content ??= $attributes['content'] ?? $__defaults['content']; unset($attributes['content']);
$kbd ??= $attributes['kbd'] ?? $__defaults['kbd']; unset($attributes['kbd']);
$toggleable ??= $attributes['toggleable'] ?? $__defaults['toggleable']; unset($attributes['toggleable']);
unset($__defaults);
?>

<?php
// Support adding the .self modifier to the wire:model directive...
if (($wireModel = $attributes->wire('model')) && $wireModel->directive && ! $wireModel->hasModifier('self')) {
    unset($attributes[$wireModel->directive]);

    $wireModel->directive .= '.self';

    $attributes = $attributes->merge([$wireModel->directive => $wireModel->value]);
}
?>

<?php if ($toggleable): ?>
    <ui-dropdown position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-tooltip>
        <?php echo e($slot); ?>


        <?php if ($content !== null): ?>
            <?php if (!function_exists('__05c9f74843c7d3aadda32c88842b4d3b')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/05c9f74843c7d3aadda32c88842b4d3b.php'); require $__blaze->compiledPath.'/05c9f74843c7d3aadda32c88842b4d3b.php'; } ?>
<?php if (isset($__slots05c9f74843c7d3aadda32c88842b4d3b)) { $__slotsStack05c9f74843c7d3aadda32c88842b4d3b[] = $__slots05c9f74843c7d3aadda32c88842b4d3b; } ?>
<?php if (isset($__attrs05c9f74843c7d3aadda32c88842b4d3b)) { $__attrsStack05c9f74843c7d3aadda32c88842b4d3b[] = $__attrs05c9f74843c7d3aadda32c88842b4d3b; } ?>
<?php $__attrs05c9f74843c7d3aadda32c88842b4d3b = ['kbd' => $kbd]; ?>
<?php $__slots05c9f74843c7d3aadda32c88842b4d3b = []; ?>
<?php $__blaze->pushData($__attrs05c9f74843c7d3aadda32c88842b4d3b); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slots05c9f74843c7d3aadda32c88842b4d3b['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots05c9f74843c7d3aadda32c88842b4d3b); ?>
<?php __05c9f74843c7d3aadda32c88842b4d3b($__blaze, $__attrs05c9f74843c7d3aadda32c88842b4d3b, $__slots05c9f74843c7d3aadda32c88842b4d3b, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack05c9f74843c7d3aadda32c88842b4d3b)) { $__slots05c9f74843c7d3aadda32c88842b4d3b = array_pop($__slotsStack05c9f74843c7d3aadda32c88842b4d3b); } ?>
<?php if (! empty($__attrsStack05c9f74843c7d3aadda32c88842b4d3b)) { $__attrs05c9f74843c7d3aadda32c88842b4d3b = array_pop($__attrsStack05c9f74843c7d3aadda32c88842b4d3b); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    </ui-dropdown>
<?php else: ?>
    <ui-tooltip position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-tooltip <?php if($interactive): ?> interactive <?php endif; ?>>
        <?php echo e($slot); ?>


        <?php if ($content !== null): ?>
            <?php if (!function_exists('__05c9f74843c7d3aadda32c88842b4d3b')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/05c9f74843c7d3aadda32c88842b4d3b.php'); require $__blaze->compiledPath.'/05c9f74843c7d3aadda32c88842b4d3b.php'; } ?>
<?php if (isset($__slots05c9f74843c7d3aadda32c88842b4d3b)) { $__slotsStack05c9f74843c7d3aadda32c88842b4d3b[] = $__slots05c9f74843c7d3aadda32c88842b4d3b; } ?>
<?php if (isset($__attrs05c9f74843c7d3aadda32c88842b4d3b)) { $__attrsStack05c9f74843c7d3aadda32c88842b4d3b[] = $__attrs05c9f74843c7d3aadda32c88842b4d3b; } ?>
<?php $__attrs05c9f74843c7d3aadda32c88842b4d3b = ['kbd' => $kbd]; ?>
<?php $__slots05c9f74843c7d3aadda32c88842b4d3b = []; ?>
<?php $__blaze->pushData($__attrs05c9f74843c7d3aadda32c88842b4d3b); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slots05c9f74843c7d3aadda32c88842b4d3b['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots05c9f74843c7d3aadda32c88842b4d3b); ?>
<?php __05c9f74843c7d3aadda32c88842b4d3b($__blaze, $__attrs05c9f74843c7d3aadda32c88842b4d3b, $__slots05c9f74843c7d3aadda32c88842b4d3b, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack05c9f74843c7d3aadda32c88842b4d3b)) { $__slots05c9f74843c7d3aadda32c88842b4d3b = array_pop($__slotsStack05c9f74843c7d3aadda32c88842b4d3b); } ?>
<?php if (! empty($__attrsStack05c9f74843c7d3aadda32c88842b4d3b)) { $__attrs05c9f74843c7d3aadda32c88842b4d3b = array_pop($__attrsStack05c9f74843c7d3aadda32c88842b4d3b); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    </ui-tooltip>
<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/tooltip/index.blade.php ENDPATH**/ ?>