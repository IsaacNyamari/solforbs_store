<?php # [BlazeFolded]:{flux::icon.shopping-cart}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/shopping-cart.blade.php}:{1788798826} ?>
<?php

use App\Services\Cart;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Bottom navigation for phones and small tablets: Home, Shop, a raised Cart
 * button with the item count, Deals and Account. Persisted across
 * wire:navigate, so the active tab is tracked in the browser.
 */
new class extends Component {
    public int $count = 0;

    public function mount(Cart $cart): void
    {
        $this->count = $cart->count();
    }

    #[On('cart-updated')]
    public function refreshCount(Cart $cart): void
    {
        $this->count = $cart->count();
    }
};
?>

<nav aria-label="Main" class="fixed inset-x-0 bottom-0 z-40 px-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] md:hidden print:hidden"
    x-data="{
        path: window.location.pathname,
        search: window.location.search,
        is(name) {
            const p = this.path;
            switch (name) {
                case 'home': return p === '/';
                case 'deals': return p.startsWith('/shop') && this.search.includes('on_sale=1');
                case 'shop': return (p.startsWith('/shop') || p.startsWith('/category') || p.startsWith('/brand') || p.startsWith('/product')) && ! this.search.includes('on_sale=1');
                case 'cart': return p.startsWith('/cart') || p.startsWith('/checkout');
                case 'account': return p.startsWith('/orders') || p.startsWith('/login') || p.startsWith('/register') || p.startsWith('/settings');
            }
            return false;
        },
    }"
    x-on:livewire:navigated.window="path = window.location.pathname; search = window.location.search">
    <div class="relative mx-auto grid h-16 max-w-md grid-cols-5 items-center rounded-2xl bg-teal-600 px-1 text-white shadow-xl shadow-teal-900/25">
        <?php
            $tabs = [
                ['key' => 'home', 'label' => 'Home', 'icon' => 'home', 'href' => route('home')],
                ['key' => 'shop', 'label' => 'Shop', 'icon' => 'squares-2x2', 'href' => route('shop.index')],
                null,
                ['key' => 'deals', 'label' => 'Deals', 'icon' => 'fire', 'href' => route('shop.index', ['on_sale' => 1])],
                auth()->check()
                    ? ['key' => 'account', 'label' => 'Orders', 'icon' => 'user', 'href' => route('orders.index')]
                    : ['key' => 'account', 'label' => 'Sign in', 'icon' => 'user', 'href' => route('login')],
            ];
        ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tab === null): ?>
                
                <div class="flex justify-center">
                    <a href="<?php echo e(route('cart')); ?>" wire:navigate aria-label="Cart, <?php echo e($count); ?> <?php echo e(Str::plural('item', $count)); ?>"
                        class="absolute -top-6 left-1/2 flex size-16 -translate-x-1/2 items-center justify-center rounded-full bg-white text-teal-700 shadow-lg ring-4 ring-teal-600 transition active:scale-95"
                        x-bind:class="is('cart') ? 'ring-lime-300' : 'ring-teal-600'">
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-7" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($count > 0): ?>
                            <span class="absolute -top-0.5 -right-0.5 flex h-6 min-w-6 items-center justify-center rounded-full bg-orange-500 px-1 text-xs font-bold text-white ring-2 ring-white">
                                <?php echo e($count > 99 ? '99+' : $count); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </a>
                    <span class="mt-9 text-[10px] font-semibold" x-bind:class="is('cart') ? 'text-white' : 'text-teal-100/80'">Cart</span>
                </div>
            <?php else: ?>
                <a href="<?php echo e($tab['href']); ?>" wire:navigate
                    class="flex h-full flex-col items-center justify-center gap-0.5 rounded-xl transition active:scale-95"
                    x-bind:class="is('<?php echo e($tab['key']); ?>') ? 'text-white' : 'text-teal-100/80 hover:text-white'"
                    x-bind:aria-current="is('<?php echo e($tab['key']); ?>') ? 'page' : null">
                    <span class="flex h-7 w-11 items-center justify-center rounded-full transition"
                        x-bind:class="is('<?php echo e($tab['key']); ?>') ? 'bg-white/20' : ''">
                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => $tab['icon'], 'class' => 'size-5']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_55da405c458bb15dd797a1843ceb93fe')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'); require $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'; } ?>
<?php $__blaze->pushData(['name' => $tab['icon'],'class' => 'size-5']); ?>
<?php _55da405c458bb15dd797a1843ceb93fe($__blaze, ['name' => $tab['icon'],'class' => 'size-5'], [], ['name'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                    </span>
                    <span class="text-[10px] font-semibold"><?php echo e($tab['label']); ?></span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
</nav>
<?php /**PATH /var/www/store/resources/views/components/⚡mobile-nav.blade.php ENDPATH**/ ?>