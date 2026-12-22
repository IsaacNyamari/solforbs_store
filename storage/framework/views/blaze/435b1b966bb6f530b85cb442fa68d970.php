<?php
if (!function_exists('__435b1b966bb6f530b85cb442fa68d970')):
function __435b1b966bb6f530b85cb442fa68d970($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'align' => 'right',
    'checked' => null
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$align ??= $attributes['align'] ?? $__defaults['align']; unset($attributes['align']);
$checked ??= $attributes['checked'] ?? $__defaults['checked']; unset($attributes['checked']);
unset($__defaults);
?>

<?php
// We only want to show the name attribute it has been set manually
// but not if it has been set from the `wire:model` attribute...
$showName = isset($name);
if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$classes = Flux::classes()
    ->add('group h-5 w-8 min-w-8 relative inline-flex items-center outline-offset-2')
    ->add('rounded-full')
    ->add('transition')
    ->add('bg-zinc-800/15 [&[disabled]]:opacity-50 dark:bg-transparent dark:border dark:border-white/20 dark:[&[disabled]]:border-white/10')
    ->add('[print-color-adjust:exact]')
    ->add([
        'data-checked:bg-(--color-accent)',
        'data-checked:border-0',
    ])
    ;

$indicatorClasses = Flux::classes()
    ->add('size-3.5')
    ->add('rounded-full')
    ->add('transition translate-x-[0.1875rem] dark:translate-x-[0.125rem] rtl:-translate-x-[0.1875rem] dark:rtl:-translate-x-[0.125rem]')
    ->add('bg-white')
    ->add([
        'group-data-checked:translate-x-[0.9375rem] rtl:group-data-checked:-translate-x-[0.9375rem]',
        // We have to add the dark variant of the `translate-x-[0.9375rem]` to ensure that if `.dark` is added to an element mid way
        // down the DOM instead of on the root HTML element, that the above `dark:translate-x-[0.125rem]` doesn't over ride it...
        'dark:group-data-checked:translate-x-[0.9375rem] dark:rtl:group-data-checked:-translate-x-[0.9375rem]',
        'group-data-checked:bg-(--color-accent-foreground)',
    ]);
?>

<?php if ($align === 'left' || $align === 'start'): ?>
    <?php if (!function_exists('__5f6389869afb7e0c658eee7ef52d0dbe')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/with-inline-field.blade.php', $__blaze->compiledPath.'/5f6389869afb7e0c658eee7ef52d0dbe.php'); require $__blaze->compiledPath.'/5f6389869afb7e0c658eee7ef52d0dbe.php'; } ?>
<?php if (isset($__slots5f6389869afb7e0c658eee7ef52d0dbe)) { $__slotsStack5f6389869afb7e0c658eee7ef52d0dbe[] = $__slots5f6389869afb7e0c658eee7ef52d0dbe; } ?>
<?php if (isset($__attrs5f6389869afb7e0c658eee7ef52d0dbe)) { $__attrsStack5f6389869afb7e0c658eee7ef52d0dbe[] = $__attrs5f6389869afb7e0c658eee7ef52d0dbe; } ?>
<?php $__attrs5f6389869afb7e0c658eee7ef52d0dbe = ['attributes' => $attributes]; ?>
<?php $__slots5f6389869afb7e0c658eee7ef52d0dbe = []; ?>
<?php $__blaze->pushData($__attrs5f6389869afb7e0c658eee7ef52d0dbe); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> <?php if($checked): ?> checked data-checked <?php endif; ?> data-flux-control data-flux-switch>
            <span class="<?php echo e(\Illuminate\Support\Arr::toCssClasses($indicatorClasses)); ?>"></span>
        </ui-switch>
    <?php $__slots5f6389869afb7e0c658eee7ef52d0dbe['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots5f6389869afb7e0c658eee7ef52d0dbe); ?>
<?php __5f6389869afb7e0c658eee7ef52d0dbe($__blaze, $__attrs5f6389869afb7e0c658eee7ef52d0dbe, $__slots5f6389869afb7e0c658eee7ef52d0dbe, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5f6389869afb7e0c658eee7ef52d0dbe)) { $__slots5f6389869afb7e0c658eee7ef52d0dbe = array_pop($__slotsStack5f6389869afb7e0c658eee7ef52d0dbe); } ?>
<?php if (! empty($__attrsStack5f6389869afb7e0c658eee7ef52d0dbe)) { $__attrs5f6389869afb7e0c658eee7ef52d0dbe = array_pop($__attrsStack5f6389869afb7e0c658eee7ef52d0dbe); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php if (!function_exists('__c6380c17859f1ec81216438ccc12b53a')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/with-reversed-inline-field.blade.php', $__blaze->compiledPath.'/c6380c17859f1ec81216438ccc12b53a.php'); require $__blaze->compiledPath.'/c6380c17859f1ec81216438ccc12b53a.php'; } ?>
<?php if (isset($__slotsc6380c17859f1ec81216438ccc12b53a)) { $__slotsStackc6380c17859f1ec81216438ccc12b53a[] = $__slotsc6380c17859f1ec81216438ccc12b53a; } ?>
<?php if (isset($__attrsc6380c17859f1ec81216438ccc12b53a)) { $__attrsStackc6380c17859f1ec81216438ccc12b53a[] = $__attrsc6380c17859f1ec81216438ccc12b53a; } ?>
<?php $__attrsc6380c17859f1ec81216438ccc12b53a = ['attributes' => $attributes]; ?>
<?php $__slotsc6380c17859f1ec81216438ccc12b53a = []; ?>
<?php $__blaze->pushData($__attrsc6380c17859f1ec81216438ccc12b53a); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> <?php if($checked): ?> checked data-checked <?php endif; ?> data-flux-control data-flux-switch>
            <span class="<?php echo e(\Illuminate\Support\Arr::toCssClasses($indicatorClasses)); ?>"></span>
        </ui-switch>
    <?php $__slotsc6380c17859f1ec81216438ccc12b53a['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsc6380c17859f1ec81216438ccc12b53a); ?>
<?php __c6380c17859f1ec81216438ccc12b53a($__blaze, $__attrsc6380c17859f1ec81216438ccc12b53a, $__slotsc6380c17859f1ec81216438ccc12b53a, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackc6380c17859f1ec81216438ccc12b53a)) { $__slotsc6380c17859f1ec81216438ccc12b53a = array_pop($__slotsStackc6380c17859f1ec81216438ccc12b53a); } ?>
<?php if (! empty($__attrsStackc6380c17859f1ec81216438ccc12b53a)) { $__attrsc6380c17859f1ec81216438ccc12b53a = array_pop($__attrsStackc6380c17859f1ec81216438ccc12b53a); } ?>
<?php $__blaze->popData(); ?>
<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/switch.blade.php ENDPATH**/ ?>