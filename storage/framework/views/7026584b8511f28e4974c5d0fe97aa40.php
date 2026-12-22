<?php # [BlazeFolded]:{flux::icon.phone}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/phone.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.chat-bubble-left-right}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chat-bubble-left-right.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.clock}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/clock.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.truck}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/truck.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.credit-card}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/credit-card.blade.php}:{1788798826} ?>
<footer class="mt-12 border-t border-zinc-200 bg-zinc-900 pb-24 text-zinc-300 md:pb-0">
    <div class="mx-auto grid max-w-5xl grid-cols-2 gap-8 px-4 py-10 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <div class="mb-3 flex items-center gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoUrl = \App\Support\SiteIdentity::logoUrl()): ?>
                    <span class="inline-flex rounded-lg bg-white px-3 py-2">
                        <img src="<?php echo e($logoUrl); ?>" alt="<?php echo e(config('app.name')); ?>" loading="lazy" class="h-8 w-auto max-w-40 object-contain" />
                    </span>
                <?php else: ?>
                    <?php if (isset($component)) { $__componentOriginal282477a66be4db050d8fe3eab27ef4c6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal282477a66be4db050d8fe3eab27ef4c6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand-mark','data' => ['class' => 'size-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand-mark'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'size-8']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal282477a66be4db050d8fe3eab27ef4c6)): ?>
<?php $attributes = $__attributesOriginal282477a66be4db050d8fe3eab27ef4c6; ?>
<?php unset($__attributesOriginal282477a66be4db050d8fe3eab27ef4c6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal282477a66be4db050d8fe3eab27ef4c6)): ?>
<?php $component = $__componentOriginal282477a66be4db050d8fe3eab27ef4c6; ?>
<?php unset($__componentOriginal282477a66be4db050d8fe3eab27ef4c6); ?>
<?php endif; ?>
                    <span class="text-lg font-bold text-white"><?php echo e(config('app.name')); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <p class="text-sm text-zinc-400">
                <?php echo e($footerDescription); ?>

            </p>
        </div>

        <div>
            <h3 class="mb-3 text-sm font-semibold text-white uppercase">Shop</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="<?php echo e(route('shop.index')); ?>" wire:navigate class="hover:text-white">All Products</a></li>
                <li><a href="<?php echo e(route('cart')); ?>" wire:navigate class="hover:text-white">My Cart</a></li>
                <li><a href="<?php echo e(route('orders.index')); ?>" wire:navigate class="hover:text-white">Order History</a></li>
                <li><a href="<?php echo e(route('delivery')); ?>" wire:navigate class="hover:text-white">Delivery Information</a></li>
                <li><a href="<?php echo e(route('returns')); ?>" wire:navigate class="hover:text-white">Returns &amp; Refunds</a></li>
                <li><a href="<?php echo e(route('contact')); ?>" wire:navigate class="hover:text-white">Contact Us</a></li>
            </ul>
        </div>

        <div>
            <h3 class="mb-3 text-sm font-semibold text-white uppercase">Customer Care</h3>
            <ul class="space-y-2 text-sm">
                <li>
                    <a href="tel:<?php echo e(preg_replace('/[^\d+]/', '', $contactPhone)); ?>" class="flex items-center gap-2 hover:text-white">
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> <?php echo e($contactPhone); ?>

                    </a>
                </li>
                <li class="flex items-center gap-2"><?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                    <?php echo e(config('mail.from.address')); ?></li>
                <li class="flex items-center gap-2">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> <?php echo e($footerHours); ?>

                </li>
                <li class="flex items-center gap-2">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> Online store, delivery only
                </li>
            </ul>
        </div>

        <div>
            <h3 class="mb-3 text-sm font-semibold text-white uppercase">We Accept</h3>
            <div class="flex items-center gap-2 rounded-lg bg-white/5 px-3 py-2 text-sm">
                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5 text-teal-400" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                <?php echo e($footerWeAcceptText); ?>

            </div>
        </div>
    </div>

    <div class="flex flex-col items-center gap-2 border-t border-white/10 px-4 py-4 text-center text-xs text-zinc-500 lg:flex-row lg:justify-center lg:gap-6">
        <span><?php echo e(strtr($footerCopyrightText, ['{year}' => now()->year, '{store}' => config('app.name')])); ?></span>
        <span class="flex flex-wrap justify-center gap-x-4 gap-y-1">
            <a href="<?php echo e(route('returns')); ?>" wire:navigate class="hover:text-white">Returns &amp; refunds</a>
            <a href="<?php echo e(route('terms')); ?>" wire:navigate class="hover:text-white">Terms</a>
            <a href="<?php echo e(route('privacy')); ?>" wire:navigate class="hover:text-white">Privacy</a>
            <a href="<?php echo e(route('cookies')); ?>" wire:navigate class="hover:text-white">Cookies</a>
            <button type="button" x-data x-on:click="window.dispatchEvent(new Event('open-cookie-settings'))" class="hover:text-white">Cookie settings</button>
        </span>
    </div>
</footer>
<?php /**PATH /var/www/store/resources/views/partials/shop-footer.blade.php ENDPATH**/ ?>