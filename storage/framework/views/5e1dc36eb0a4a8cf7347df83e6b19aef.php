<?php # [BlazeFolded]:{flux::icon.chevron-left}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chevron-left.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.chevron-right}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chevron-right.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-right}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-right.blade.php}:{1788798826} ?>

<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title',
    'subtitle' => null,
    'href' => null,
    'linkText' => 'View all',
    'icon' => null,
    'iconClass' => 'text-teal-600',
    'tone' => 'light',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'title',
    'subtitle' => null,
    'href' => null,
    'linkText' => 'View all',
    'icon' => null,
    'iconClass' => 'text-teal-600',
    'tone' => 'light',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $dark = $tone === 'dark';
?>

<section <?php echo e($attributes->class(['min-w-0'])); ?>

    x-data="{
        atStart: true,
        atEnd: false,
        update() {
            const track = this.$refs.track;
            this.atStart = track.scrollLeft <= 4;
            this.atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
        },
        scroll(direction) {
            const track = this.$refs.track;
            track.scrollBy({ left: direction * Math.max(track.clientWidth * 0.85, 200), behavior: 'smooth' });
        },
    }"
    x-init="$nextTick(() => update())">
    <div class="mb-4 flex items-end justify-between gap-3">
        <div class="min-w-0">
            <h2 class="flex items-center gap-2 text-xl font-extrabold tracking-tight sm:text-2xl <?php echo e($dark ? 'text-white' : 'text-zinc-900'); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($icon): ?>
                    <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => $icon, 'variant' => 'solid', 'class' => 'size-6 shrink-0 '.e($iconClass)]); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_55da405c458bb15dd797a1843ceb93fe')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'); require $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'; } ?>
<?php $__blaze->pushData(['name' => $icon,'variant' => 'solid','class' => 'size-6 shrink-0 '.e($iconClass)]); ?>
<?php _55da405c458bb15dd797a1843ceb93fe($__blaze, ['name' => $icon,'variant' => 'solid','class' => 'size-6 shrink-0 '.e($iconClass)], [], ['name'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <span class="truncate"><?php echo e($title); ?></span>
            </h2>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($subtitle || isset($meta)): ?>
                <div class="mt-1 text-sm <?php echo e($dark ? 'text-zinc-300' : 'text-zinc-500'); ?>"><?php echo e($meta ?? $subtitle); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($href): ?>
                <a href="<?php echo e($href); ?>" wire:navigate class="hidden text-sm font-semibold sm:inline <?php echo e($dark ? 'text-teal-300 hover:text-white' : 'text-teal-700 hover:underline'); ?>"><?php echo e($linkText); ?></a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <button type="button" x-on:click="scroll(-1)" x-bind:disabled="atStart" aria-label="Scroll <?php echo e($title); ?> left"
                class="flex size-9 items-center justify-center rounded-full border transition disabled:opacity-30 <?php echo e($dark ? 'border-white/20 text-white hover:bg-white/10' : 'border-zinc-200 bg-white text-zinc-700 shadow-sm hover:bg-zinc-50'); ?>">
                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            </button>
            <button type="button" x-on:click="scroll(1)" x-bind:disabled="atEnd" aria-label="Scroll <?php echo e($title); ?> right"
                class="flex size-9 items-center justify-center rounded-full border transition disabled:opacity-30 <?php echo e($dark ? 'border-white/20 text-white hover:bg-white/10' : 'border-zinc-200 bg-white text-zinc-700 shadow-sm hover:bg-zinc-50'); ?>">
                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            </button>
        </div>
    </div>

    <div x-ref="track" x-on:scroll.debounce.50ms="update()"
        class="no-scrollbar -mx-4 flex snap-x snap-mandatory scroll-px-4 gap-3 overflow-x-auto overscroll-x-contain px-4 pb-2 sm:gap-4">
        <?php echo e($slot); ?>

    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($href): ?>
        <a href="<?php echo e($href); ?>" wire:navigate class="mt-3 inline-flex items-center gap-1 text-sm font-semibold sm:hidden <?php echo e($dark ? 'text-teal-300' : 'text-teal-700'); ?>">
            <?php echo e($linkText); ?> <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
        </a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</section>
<?php /**PATH /var/www/store/resources/views/components/shop/carousel.blade.php ENDPATH**/ ?>