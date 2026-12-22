<?php
if (!function_exists('_43651753a4aabdd8b26123eb986b1cd3')):
function _43651753a4aabdd8b26123eb986b1cd3($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<?php $iconTrailing ??= $attributes->pluck('icon:trailing'); ?>
<?php $iconVariant ??= $attributes->pluck('icon:variant'); ?>

<?php
$__awareDefaults = [ 'variant' ];
$variant = $__blaze->getConsumableData('variant');
unset($__awareDefaults);
?>

<?php
$__defaults = [
    'iconVariant' => 'outline',
    'iconTrailing' => null,
    'badgeColor' => null,
    'variant' => null,
    'iconDot' => null,
    'accent' => true,
    'square' => null,
    'badge' => null,
    'icon' => null,
];
$iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant']; unset($attributes['iconVariant'], $attributes['icon-variant']);
$iconTrailing ??= $attributes['icon-trailing'] ?? $attributes['iconTrailing'] ?? $__defaults['iconTrailing']; unset($attributes['iconTrailing'], $attributes['icon-trailing']);
$badgeColor ??= $attributes['badge-color'] ?? $attributes['badgeColor'] ?? $__defaults['badgeColor']; unset($attributes['badgeColor'], $attributes['badge-color']);
$variant ??= $attributes['variant'] ?? $__defaults['variant']; unset($attributes['variant']);
$iconDot ??= $attributes['icon-dot'] ?? $attributes['iconDot'] ?? $__defaults['iconDot']; unset($attributes['iconDot'], $attributes['icon-dot']);
$accent ??= $attributes['accent'] ?? $__defaults['accent']; unset($attributes['accent']);
$square ??= $attributes['square'] ?? $__defaults['square']; unset($attributes['square']);
$badge ??= $attributes['badge'] ?? $__defaults['badge']; unset($attributes['badge']);
$icon ??= $attributes['icon'] ?? $__defaults['icon']; unset($attributes['icon']);
unset($__defaults);
?>

<?php
// Button should be a square if it has no text contents...
$square ??= $slot->isEmpty();

$iconClasses = Flux::classes('size-5');

$classes = Flux::classes()
    ->add('px-3 h-8 flex items-center rounded-lg')
    ->add('relative') // This is here for the "active" bar at the bottom to be positioned correctly...
    ->add($square ? 'px-2.5!' : '')
    ->add('text-zinc-500 dark:text-white/80 ')
    // Styles for when this link is the "current" one...
    ->add('data-current:after:absolute data-current:after:-bottom-3 data-current:after:inset-x-0 data-current:after:h-[2px]')
    ->add([
        '[--hover-fill:color-mix(in_oklab,_var(--color-accent-content),_transparent_90%)]',

    ])
    ->add(match ($accent) {
        true => [
            'hover:text-zinc-800 dark:hover:text-white',
            'data-current:text-(--color-accent-content) hover:data-current:text-(--color-accent-content) hover:bg-zinc-800/5 dark:hover:bg-white/10 hover:data-current:bg-(--hover-fill)',
            'data-current:after:bg-(--color-accent-content)',
        ],
        false => [
            'hover:text-zinc-800 dark:hover:text-white',
            'data-current:text-zinc-800 dark:data-current:text-zinc-100 hover:bg-zinc-100 dark:hover:bg-white/10',
            'data-current:after:bg-zinc-800 dark:data-current:after:bg-white',
        ],
    })
    ;
?>

<?php if (!function_exists('_ca0d10851be91f2df58cef5c1c96237e')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/button-or-link.blade.php', $__blaze->compiledPath.'/ca0d10851be91f2df58cef5c1c96237e.php'); require $__blaze->compiledPath.'/ca0d10851be91f2df58cef5c1c96237e.php'; } ?>
<?php if (isset($__slotsca0d10851be91f2df58cef5c1c96237e)) { $__slotsStackca0d10851be91f2df58cef5c1c96237e[] = $__slotsca0d10851be91f2df58cef5c1c96237e; } ?>
<?php if (isset($__attrsca0d10851be91f2df58cef5c1c96237e)) { $__attrsStackca0d10851be91f2df58cef5c1c96237e[] = $__attrsca0d10851be91f2df58cef5c1c96237e; } ?>
<?php $__attrsca0d10851be91f2df58cef5c1c96237e = ['attributes' => $attributes->class($classes),'dataFluxNavbarItems' => true]; ?>
<?php $__slotsca0d10851be91f2df58cef5c1c96237e = []; ?>
<?php $__blaze->pushData($__attrsca0d10851be91f2df58cef5c1c96237e); ?>
<?php ob_start(); ?>
    <?php if ($icon): ?>
        <div class="relative">
            <?php if (is_string($icon) && $icon !== ''): ?>
                <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['icon' => $icon, 'variant' => $iconVariant, 'class' => $iconClasses]); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_55da405c458bb15dd797a1843ceb93fe')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'); require $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'; } ?>
<?php $__blaze->pushData(['icon' => $icon,'variant' => $iconVariant,'class' => $iconClasses]); ?>
<?php _55da405c458bb15dd797a1843ceb93fe($__blaze, ['icon' => $icon,'variant' => $iconVariant,'class' => $iconClasses], [], ['icon', 'variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
            <?php else: ?>
                <?php echo e($icon); ?>

            <?php endif; ?>

            <?php if ($iconDot): ?>
                <div class="absolute top-[-2px] end-[-2px]">
                    <div class="size-[6px] rounded-full bg-zinc-500 dark:bg-zinc-400"></div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($slot->isNotEmpty()): ?>
        <div class="<?php echo e($icon ? 'ms-3' : ''); ?> flex-1 text-sm font-medium leading-none whitespace-nowrap [[data-nav-footer]_&]:hidden [[data-nav-sidebar]_[data-nav-footer]_&]:block" data-content><?php echo e($slot); ?></div>
    <?php endif; ?>

    <?php if ($iconDot && ! $icon && $iconTrailing): ?>
        <div class="relative ms-1">
            <?php if (is_string($iconTrailing) && $iconTrailing !== ''): ?>
                <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $iconClasses]); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_55da405c458bb15dd797a1843ceb93fe')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'); require $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'; } ?>
<?php $__blaze->pushData(['icon' => $iconTrailing,'variant' => $iconVariant,'class' => $iconClasses]); ?>
<?php _55da405c458bb15dd797a1843ceb93fe($__blaze, ['icon' => $iconTrailing,'variant' => $iconVariant,'class' => $iconClasses], [], ['icon', 'variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
            <?php else: ?>
                <?php echo e($iconTrailing); ?>

            <?php endif; ?>

            <div class="absolute top-[-2px] end-[-2px]">
                <div class="size-[6px] rounded-full bg-zinc-500 dark:bg-zinc-400"></div>
            </div>
        </div>
    <?php elseif (is_string($iconTrailing) && $iconTrailing !== ''): ?>
        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['icon' => $iconTrailing, 'variant' => $iconVariant, 'class' => $iconClasses.' ms-1']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_55da405c458bb15dd797a1843ceb93fe')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'); require $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'; } ?>
<?php $__blaze->pushData(['icon' => $iconTrailing,'variant' => $iconVariant,'class' => $iconClasses.' ms-1']); ?>
<?php _55da405c458bb15dd797a1843ceb93fe($__blaze, ['icon' => $iconTrailing,'variant' => $iconVariant,'class' => $iconClasses.' ms-1'], [], ['icon', 'variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
    <?php elseif ($iconTrailing): ?>
        <?php echo e($iconTrailing); ?>

    <?php endif; ?>

    <?php if (isset($badge) && $badge !== ''): ?>
        <?php $badgeAttributes = Flux::attributesAfter('badge:', $attributes, ['color' => $badgeColor, 'class' => 'ms-2']); ?>
        <?php if (!function_exists('_aaf67df8f029f764803580d5cbfc9f52')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/navbar/badge.blade.php', $__blaze->compiledPath.'/aaf67df8f029f764803580d5cbfc9f52.php'); require $__blaze->compiledPath.'/aaf67df8f029f764803580d5cbfc9f52.php'; } ?>
<?php if (isset($__slotsaaf67df8f029f764803580d5cbfc9f52)) { $__slotsStackaaf67df8f029f764803580d5cbfc9f52[] = $__slotsaaf67df8f029f764803580d5cbfc9f52; } ?>
<?php if (isset($__attrsaaf67df8f029f764803580d5cbfc9f52)) { $__attrsStackaaf67df8f029f764803580d5cbfc9f52[] = $__attrsaaf67df8f029f764803580d5cbfc9f52; } ?>
<?php $__attrsaaf67df8f029f764803580d5cbfc9f52 = ['attributes' => $badgeAttributes]; ?>
<?php $__slotsaaf67df8f029f764803580d5cbfc9f52 = []; ?>
<?php $__blaze->pushData($__attrsaaf67df8f029f764803580d5cbfc9f52); ?>
<?php ob_start(); ?><?php echo e($badge); ?><?php $__slotsaaf67df8f029f764803580d5cbfc9f52['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsaaf67df8f029f764803580d5cbfc9f52); ?>
<?php _aaf67df8f029f764803580d5cbfc9f52($__blaze, $__attrsaaf67df8f029f764803580d5cbfc9f52, $__slotsaaf67df8f029f764803580d5cbfc9f52, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackaaf67df8f029f764803580d5cbfc9f52)) { $__slotsaaf67df8f029f764803580d5cbfc9f52 = array_pop($__slotsStackaaf67df8f029f764803580d5cbfc9f52); } ?>
<?php if (! empty($__attrsStackaaf67df8f029f764803580d5cbfc9f52)) { $__attrsaaf67df8f029f764803580d5cbfc9f52 = array_pop($__attrsStackaaf67df8f029f764803580d5cbfc9f52); } ?>
<?php $__blaze->popData(); ?>
    <?php endif; ?>
<?php $__slotsca0d10851be91f2df58cef5c1c96237e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsca0d10851be91f2df58cef5c1c96237e); ?>
<?php _ca0d10851be91f2df58cef5c1c96237e($__blaze, $__attrsca0d10851be91f2df58cef5c1c96237e, $__slotsca0d10851be91f2df58cef5c1c96237e, ['attributes', 'dataFluxNavbarItems'], ['dataFluxNavbarItems' => 'data-flux-navbar-items'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackca0d10851be91f2df58cef5c1c96237e)) { $__slotsca0d10851be91f2df58cef5c1c96237e = array_pop($__slotsStackca0d10851be91f2df58cef5c1c96237e); } ?>
<?php if (! empty($__attrsStackca0d10851be91f2df58cef5c1c96237e)) { $__attrsca0d10851be91f2df58cef5c1c96237e = array_pop($__attrsStackca0d10851be91f2df58cef5c1c96237e); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH /var/www/store/vendor/livewire/flux/stubs/resources/views/flux/navbar/item.blade.php ENDPATH**/ ?>