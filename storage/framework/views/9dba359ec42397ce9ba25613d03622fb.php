<?php # [BlazeFolded]:{flux::icon.shopping-cart}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/shopping-cart.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.trash}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/trash.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.minus}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/minus.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.plus}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/plus.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.chevron-left}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chevron-left.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.chevron-right}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chevron-right.blade.php}:{1788798826} ?>
<?php

use App\Services\Cart;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Your Cart')] class extends Component {
    public function updateQuantity(int $productId, int $quantity, Cart $cart): void
    {
        $cart->update($productId, $quantity);
        $this->dispatch('cart-updated');
    }

    public function removeItem(int $productId, Cart $cart): void
    {
        $cart->remove($productId);
        $this->dispatch('cart-updated');
        Flux::toast(variant: 'success', text: 'Item removed from cart.');
    }

    public function with(Cart $cart): array
    {
        $items = $cart->items();

        return [
            'items' => $items,
            'subtotal' => $cart->subtotal(),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="mb-6 text-2xl font-bold text-zinc-900">Your Cart</h1>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->isEmpty()): ?>
        <div class="rounded-xl border border-dashed border-zinc-300 bg-white py-20 text-center">
            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mx-auto mb-4 size-12 text-zinc-300" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            <p class="mb-4 text-zinc-500">Your cart is empty.</p>
            <a href="<?php echo e(route('shop.index')); ?>" wire:navigate
                class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-5 py-2.5 font-semibold text-white hover:bg-teal-700">
                Start Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="divide-y divide-zinc-200 rounded-xl border border-zinc-200 bg-white">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'cart-item-'.e($item['product']->id).''; ?>wire:key="cart-item-<?php echo e($item['product']->id); ?>" class="flex gap-4 p-4">
                            <a href="<?php echo e(route('shop.product', $item['product']->slug)); ?>" wire:navigate
                                class="size-20 shrink-0 overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['product']->displayImageUrl()): ?>
                                    <img src="<?php echo e($item['product']->displayImageUrl(320)); ?>" loading="lazy" alt="<?php echo e($item['product']->name); ?>"
                                        class="h-full w-full object-contain p-1" />
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </a>

                            <div class="flex flex-1 flex-col justify-between">
                                <div class="flex items-start justify-between gap-2">
                                    <a href="<?php echo e(route('shop.product', $item['product']->slug)); ?>" wire:navigate
                                        class="text-sm font-medium text-zinc-800 hover:text-teal-700">
                                        <?php echo e($item['product']->name); ?>

                                    </a>
                                    <button wire:click="removeItem(<?php echo e($item['product']->id); ?>)"
                                        class="text-zinc-400 hover:text-red-600">
                                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                    </button>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div class="flex items-center rounded-lg border border-zinc-300">
                                        <button
                                            wire:click="updateQuantity(<?php echo e($item['product']->id); ?>, <?php echo e($item['quantity'] - 1); ?>)"
                                            class="px-2.5 py-1 text-zinc-600 hover:bg-zinc-100">
                                            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-3.5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                        </button>
                                        <span
                                            class="w-8 text-center text-sm font-medium"><?php echo e($item['quantity']); ?></span>
                                        <button
                                            wire:click="updateQuantity(<?php echo e($item['product']->id); ?>, <?php echo e($item['quantity'] + 1); ?>)"
                                            class="px-2.5 py-1 text-zinc-600 hover:bg-zinc-100">
                                            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-3.5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                        </button>
                                    </div>

                                    <span class="font-semibold text-zinc-900">
                                        <?php echo e($item['product']->currency); ?> <?php echo e(number_format($item['subtotal'], 0)); ?>

                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <a href="<?php echo e(route('shop.index')); ?>" wire:navigate
                    class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-teal-700 hover:underline">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                    Continue Shopping
                </a>
            </div>

            <div class="h-fit rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-4 text-lg font-bold text-zinc-900">Order Summary</h2>

                <div class="mb-4 space-y-2 text-sm">
                    <div class="flex justify-between text-zinc-600">
                        <span>Subtotal</span>
                        <span>KES <?php echo e(number_format($subtotal, 0)); ?></span>
                    </div>
                    <div class="flex justify-between text-zinc-600">
                        <span>Delivery</span>
                        <span class="text-green-600">Calculated at checkout</span>
                    </div>
                </div>

                <div class="mb-5 flex justify-between border-t border-zinc-200 pt-3 text-base font-bold text-zinc-900">
                    <span>Total</span>
                    <span>KES <?php echo e(number_format($subtotal, 0)); ?></span>
                </div>

                <a href="<?php echo e(route('checkout')); ?>" wire:navigate
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-teal-600 px-5 py-3 font-semibold text-white hover:bg-teal-700">
                    Proceed to Checkout
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                </a>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡cart.blade.php ENDPATH**/ ?>