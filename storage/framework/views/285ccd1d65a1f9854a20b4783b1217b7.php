<?php
if (!function_exists('_285ccd1d65a1f9854a20b4783b1217b7')):
function _285ccd1d65a1f9854a20b4783b1217b7($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<?php if (!function_exists('_4a712d9a2b2983f4bebb786b2ece88dd')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/checkbox/index.blade.php', $__blaze->compiledPath.'/4a712d9a2b2983f4bebb786b2ece88dd.php'); require $__blaze->compiledPath.'/4a712d9a2b2983f4bebb786b2ece88dd.php'; } ?>
<?php $__blaze->pushData(['all' => true,'attributes' => $attributes]); ?>
<?php _4a712d9a2b2983f4bebb786b2ece88dd($__blaze, ['all' => true,'attributes' => $attributes], [], ['all', 'attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/checkbox/all.blade.php ENDPATH**/ ?>