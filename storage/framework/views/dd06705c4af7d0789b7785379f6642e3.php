<?php # [BlazeFolded]:{flux::icon.phone}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/phone.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.chat-bubble-left-right}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chat-bubble-left-right.blade.php}:{1788798826} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title',
    'description',
    'routeName',
    'updated',
    'intro' => null,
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
    'description',
    'routeName',
    'updated',
    'intro' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>


<?php
    $business = \App\Support\Letterhead::details();
    $phone = $business['phone'];
    $policyLinks = [
        'returns' => 'Returns & Refunds',
        'terms' => 'Terms & Conditions',
        'privacy' => 'Privacy Policy',
        'cookies' => 'Cookie Policy',
    ];
?>

<div>
    <?php if (isset($component)) { $__componentOriginal5d0a24dd43287eafaf3e24ec153646b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.seo.meta','data' => ['title' => $title,'description' => $description,'canonical' => route($routeName),'jsonLd' => [\App\Support\StructuredData::breadcrumbs([
            ['name' => 'Home', 'url' => route('home')],
            ['name' => $title, 'url' => route($routeName)],
        ])]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('seo.meta'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($title),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($description),'canonical' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route($routeName)),'json-ld' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([\App\Support\StructuredData::breadcrumbs([
            ['name' => 'Home', 'url' => route('home')],
            ['name' => $title, 'url' => route($routeName)],
        ])])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3)): ?>
<?php $attributes = $__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3; ?>
<?php unset($__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5d0a24dd43287eafaf3e24ec153646b3)): ?>
<?php $component = $__componentOriginal5d0a24dd43287eafaf3e24ec153646b3; ?>
<?php unset($__componentOriginal5d0a24dd43287eafaf3e24ec153646b3); ?>
<?php endif; ?>

    <div class="bg-gradient-to-b from-teal-50 to-zinc-50">
        <div class="mx-auto max-w-3xl px-4 pt-8 pb-6">
            <nav aria-label="Breadcrumb" class="mb-4 text-sm text-zinc-500">
                <a href="<?php echo e(route('home')); ?>" wire:navigate class="hover:text-teal-700">Home</a>
                <span class="mx-1">/</span>
                <span class="text-zinc-700" aria-current="page"><?php echo e($title); ?></span>
            </nav>
            <h1 class="text-2xl font-bold text-zinc-900 sm:text-3xl"><?php echo e($title); ?></h1>
            <p class="mt-1 text-sm text-zinc-500">Last updated <?php echo e($updated); ?></p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($intro): ?>
                <p class="mt-4 text-zinc-600"><?php echo e($intro); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <nav aria-label="Policies" class="no-scrollbar -mx-4 mt-5 flex gap-2 overflow-x-auto px-4 text-sm">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $policyLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <a href="<?php echo e(route($name)); ?>" wire:navigate <?php if($name === $routeName): ?> aria-current="page" <?php endif; ?>
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'shrink-0 rounded-full border px-3 py-1 transition',
                            'border-teal-600 bg-teal-600 text-white' => $name === $routeName,
                            'border-zinc-200 bg-white text-zinc-700 hover:border-teal-600 hover:text-teal-700' => $name !== $routeName,
                        ]); ?>"><?php echo e($label); ?></a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </nav>
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-4 pb-10">
        <article
            class="rounded-2xl border border-zinc-200 bg-white p-5 text-[15px] leading-relaxed text-zinc-600 sm:p-8
                [&_a]:font-medium [&_a]:text-teal-700 [&_a:hover]:underline
                [&_h2]:mt-8 [&_h2]:mb-3 [&_h2]:scroll-mt-24 [&_h2]:text-lg [&_h2]:font-semibold [&_h2]:text-zinc-900 [&_h2:first-child]:mt-0
                [&_h3]:mt-5 [&_h3]:mb-2 [&_h3]:font-semibold [&_h3]:text-zinc-800
                [&_li]:pl-1 [&_ol]:list-decimal [&_ol]:space-y-1.5 [&_ol]:pl-5
                [&_p]:mb-3 [&_strong]:text-zinc-800
                [&_ul]:mb-3 [&_ul]:list-disc [&_ul]:space-y-1.5 [&_ul]:pl-5">
            <?php echo e($slot); ?>

        </article>

        <section class="mt-6 flex flex-col gap-4 rounded-2xl bg-teal-600 p-5 text-white sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <h2 class="text-lg font-semibold">Questions about this policy?</h2>
                <p class="text-sm text-teal-50">Our customer care team is happy to help.</p>
            </div>
            <div class="flex flex-wrap gap-2 text-sm font-semibold">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($phone): ?>
                    <a href="tel:<?php echo e(preg_replace('/[^\d+]/', '', $phone)); ?>" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-4 py-2 text-teal-700 hover:bg-teal-50">
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> <?php echo e($phone); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <a href="<?php echo e(route('contact')); ?>" wire:navigate class="inline-flex items-center gap-1.5 rounded-xl border border-white/40 px-4 py-2 hover:bg-white/10">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> Contact us
                </a>
            </div>
        </section>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/components/shop/legal-page.blade.php ENDPATH**/ ?>