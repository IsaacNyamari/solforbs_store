<?php
if (!function_exists('__5fa832a2d6e296839f980ffa339b7974')):
function __5fa832a2d6e296839f980ffa339b7974($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'name' => $attributes->whereStartsWith('wire:model')->first(),
    'resize' => 'vertical',
    'invalid' => null,
    'rows' => 4,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$resize ??= $attributes['resize'] ?? $__defaults['resize']; unset($attributes['resize']);
$invalid ??= $attributes['invalid'] ?? $__defaults['invalid']; unset($attributes['invalid']);
$rows ??= $attributes['rows'] ?? $__defaults['rows']; unset($attributes['rows']);
unset($__defaults);
?>

<?php
$classes = Flux::classes()
    ->add('block p-3 w-full')
    ->add('shadow-xs disabled:shadow-none border rounded-lg')
    ->add('bg-white dark:bg-white/10 dark:disabled:bg-white/[7%]')
    ->add($resize ? match ($resize) {
        'none' => 'resize-none',
        'both' => 'resize',
        'horizontal' => 'resize-x',
        'vertical' => 'resize-y',
        default => 'resize-y',
    } : 'resize-none')
    ->add($rows === 'auto' ? 'field-sizing-content' : '')
    ->add('text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500')
    ->add('border-zinc-200 border-b-zinc-300/80 dark:border-white/10')
    ->add('data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500')
    ;
?>

<?php if (!function_exists('__55b8a3c5dd4452ea2f41cd2b90b371db')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/55b8a3c5dd4452ea2f41cd2b90b371db.php'); require $__blaze->compiledPath.'/55b8a3c5dd4452ea2f41cd2b90b371db.php'; } ?>
<?php if (isset($__slots55b8a3c5dd4452ea2f41cd2b90b371db)) { $__slotsStack55b8a3c5dd4452ea2f41cd2b90b371db[] = $__slots55b8a3c5dd4452ea2f41cd2b90b371db; } ?>
<?php if (isset($__attrs55b8a3c5dd4452ea2f41cd2b90b371db)) { $__attrsStack55b8a3c5dd4452ea2f41cd2b90b371db[] = $__attrs55b8a3c5dd4452ea2f41cd2b90b371db; } ?>
<?php $__attrs55b8a3c5dd4452ea2f41cd2b90b371db = ['attributes' => $attributes]; ?>
<?php $__slots55b8a3c5dd4452ea2f41cd2b90b371db = []; ?>
<?php $__blaze->pushData($__attrs55b8a3c5dd4452ea2f41cd2b90b371db); ?>
<?php ob_start(); ?>
    <textarea
        <?php echo e($attributes->class($classes)); ?>

        rows="<?php echo e($rows); ?>"
        <?php if(isset($name)): ?> name="<?php echo e($name); ?>" <?php endif; ?>
        [STARTCOMPILEDUNBLAZE:n1pBi1zptB]<?php \Livewire\Blaze\Unblaze::storeScope("n1pBi1zptB", scope: ['name' => $name ?? null, 'invalid' => $invalid ?? false]) ?><?php \Livewire\Blaze\Unblaze::storeReplacement("n1pBi1zptB", "CiAgICAgICAgPD9waHAgaWYgKCRzY29wZVsnaW52YWxpZCddIHx8ICgkc2NvcGVbJ25hbWUnXSAmJiAkZXJyb3JzLT5oYXMoJHNjb3BlWyduYW1lJ10pKSk6ID8+CiAgICAgICAgYXJpYS1pbnZhbGlkPSJ0cnVlIiBkYXRhLWludmFsaWQKICAgICAgICA8P3BocCBlbmRpZjsgPz4KICAgICAgICA=") ?>[ENDCOMPILEDUNBLAZE:n1pBi1zptB]
        data-flux-control
        data-flux-textarea
    ><?php echo e($slot); ?></textarea>
<?php $__slots55b8a3c5dd4452ea2f41cd2b90b371db['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots55b8a3c5dd4452ea2f41cd2b90b371db); ?>
<?php __55b8a3c5dd4452ea2f41cd2b90b371db($__blaze, $__attrs55b8a3c5dd4452ea2f41cd2b90b371db, $__slots55b8a3c5dd4452ea2f41cd2b90b371db, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack55b8a3c5dd4452ea2f41cd2b90b371db)) { $__slots55b8a3c5dd4452ea2f41cd2b90b371db = array_pop($__slotsStack55b8a3c5dd4452ea2f41cd2b90b371db); } ?>
<?php if (! empty($__attrsStack55b8a3c5dd4452ea2f41cd2b90b371db)) { $__attrs55b8a3c5dd4452ea2f41cd2b90b371db = array_pop($__attrsStack55b8a3c5dd4452ea2f41cd2b90b371db); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/textarea.blade.php ENDPATH**/ ?>