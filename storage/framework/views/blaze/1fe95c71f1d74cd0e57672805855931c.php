<?php
if (!function_exists('__1fe95c71f1d74cd0e57672805855931c')):
function __1fe95c71f1d74cd0e57672805855931c($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<div class="-mx-[.3125rem] my-[.3125rem] h-px" <?php echo e($attributes); ?> data-flux-menu-separator>
    <?php if (!function_exists('__de9300c119fdcb028e65f241d71f3270')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/separator.blade.php', $__blaze->compiledPath.'/de9300c119fdcb028e65f241d71f3270.php'); require $__blaze->compiledPath.'/de9300c119fdcb028e65f241d71f3270.php'; } ?>
<?php $__blaze->pushData(['class' => 'dark:bg-zinc-600!']); ?>
<?php __de9300c119fdcb028e65f241d71f3270($__blaze, ['class' => 'dark:bg-zinc-600!'], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
</div>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/menu/separator.blade.php ENDPATH**/ ?>