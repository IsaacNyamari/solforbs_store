<?php # [BlazeFolded]:{flux::icon.check-circle}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/check-circle.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.clock}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/clock.blade.php}:{1788798826} ?>
<?php

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Order Confirmed')] class extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        $this->order = $order->load('items');
    }

    /**
     * The GA4 purchase event fires once per paid order per session, so
     * refreshing the confirmation page never double-counts revenue.
     */
    public function shouldTrackPurchase(): bool
    {
        if (! config('seo.google_analytics_id') || $this->order->payment_status !== 'paid') {
            return false;
        }

        $key = 'analytics_purchase_tracked.' . $this->order->id;

        if (session()->has($key)) {
            return false;
        }

        session()->put($key, true);

        return true;
    }
};
?>

<div class="mx-auto max-w-3xl px-4 py-12">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->shouldTrackPurchase()): ?>
        <script>
            window.gtag && gtag('event', 'purchase', <?php echo \Illuminate\Support\Js::from([
                'transaction_id' => $order->order_number,
                'currency' => $order->currency,
                'value' => (float) $order->total,
                'shipping' => (float) $order->shipping_fee,
                'items' => $order->items->map(fn ($item) => ['item_id' => (string) ($item->product_id ?? $item->product_name), 'item_name' => $item->product_name, 'price' => (float) $item->unit_price, 'quantity' => $item->quantity])->values()->all(),
            ])->toHtml() ?>);
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="rounded-xl border border-zinc-200 bg-white p-8 text-center">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->payment_status === 'paid'): ?>
            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mx-auto mb-4 size-14 text-green-600" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            <h1 class="text-2xl font-bold text-zinc-900">Thank you! Your order is confirmed.</h1>
            <p class="mt-2 text-zinc-500">We've received your payment and your order is being processed.</p>
        <?php else: ?>
            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mx-auto mb-4 size-14 text-amber-500" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            <h1 class="text-2xl font-bold text-zinc-900">Order received</h1>
            <p class="mt-2 text-zinc-500">We are still confirming your payment for this order.</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="mt-6 inline-block rounded-lg bg-zinc-50 px-6 py-3 text-left">
            <p class="text-xs text-zinc-500">Order Number</p>
            <p class="text-lg font-bold text-zinc-900"><?php echo e($order->order_number); ?></p>
        </div>
    </div>

    <div class="mt-6 rounded-xl border border-zinc-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-bold text-zinc-900">Order Summary</h2>

        <div class="divide-y divide-zinc-100">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="flex items-center gap-3 py-3 text-sm">
                    <span class="size-12 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->product_image): ?>
                            <img src="<?php echo e($item->product_image); ?>" class="h-full w-full object-contain p-1" />
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </span>
                    <span class="flex-1 text-zinc-700"><?php echo e($item->product_name); ?> &times; <?php echo e($item->quantity); ?></span>
                    <span class="font-medium text-zinc-900">KES <?php echo e(number_format((float) $item->subtotal, 0)); ?></span>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <div class="mt-4 space-y-1 border-t border-zinc-200 pt-4 text-sm">
            <div class="flex justify-between text-zinc-600">
                <span>Subtotal</span>
                <span>KES <?php echo e(number_format((float) $order->subtotal, 0)); ?></span>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($order->deliveryFeeDueOnDelivery())): ?>
                <div class="flex justify-between text-zinc-600">
                    <span>Delivery</span>
                    <span><?php echo e($order->deliveryFeeLabel()); ?></span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="flex justify-between pt-2 text-base font-bold text-zinc-900">
                <span><?php echo e($order->deliveryFeeDueOnDelivery() ? 'Total paid' : 'Total'); ?></span>
                <span>KES <?php echo e(number_format((float) $order->total, 0)); ?></span>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->deliveryFeeDueOnDelivery()): ?>
                <div class="flex justify-between rounded-md bg-amber-50 px-2 py-1.5 text-amber-800">
                    <span>Delivery fee (paid on delivery)</span>
                    <span><?php echo e($order->currency); ?> <?php echo e(number_format((float) $order->shipping_fee, 0)); ?></span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
        <a href="<?php echo e(route('orders.index')); ?>" wire:navigate class="rounded-lg border border-zinc-300 px-5 py-2.5 text-center font-medium text-zinc-700 hover:bg-zinc-50">
            View My Orders
        </a>
        <a href="<?php echo e(route('shop.index')); ?>" wire:navigate class="rounded-lg bg-teal-600 px-5 py-2.5 text-center font-semibold text-white hover:bg-teal-700">
            Continue Shopping
        </a>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡order-success.blade.php ENDPATH**/ ?>