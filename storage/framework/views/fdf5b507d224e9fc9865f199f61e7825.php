<?php # [BlazeFolded]:{flux::icon.chevron-left}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chevron-left.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::select}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/select/index.blade.php}:{1788798826} ?>
<?php

use App\Models\Order;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Order Details')] class extends Component {
    public Order $order;

    public string $status = '';

    public function mount(Order $order): void
    {
        abort_unless($order->isPaid(), 404);

        $this->order = $order->load('items.product', 'payment', 'user');
        $this->status = $order->status;
    }

    /**
     * Only orders paid through checkout can be moved through fulfilment.
     */
    public function updateStatus(): void
    {
        abort_unless($this->order->fresh()?->isPaid(), 404);

        $this->validate(['status' => ['required', Rule::in(Order::FULFILMENT_STATUSES)]]);

        $this->order->update(['status' => $this->status]);

        Flux::toast(variant: 'success', text: 'Order status updated.');
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <a href="<?php echo e(route('admin.orders.index')); ?>" wire:navigate
        class="mb-4 inline-flex items-center gap-1.5 text-sm text-teal-700 hover:underline">
        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
        Back to Orders
    </a>

    <div class="rounded-xl border border-zinc-200 bg-white p-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-zinc-900">Order <?php echo e($order->order_number); ?></h1>
                <p class="text-sm text-zinc-500">Placed on <?php echo e($order->created_at->format('d M Y, h:i A')); ?></p>
            </div>
            <?php if (isset($component)) { $__componentOriginal27b56cd42c93b4755bf06165abfc46ce = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal27b56cd42c93b4755bf06165abfc46ce = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.status-badge','data' => ['status' => $order->payment_status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->payment_status)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal27b56cd42c93b4755bf06165abfc46ce)): ?>
<?php $attributes = $__attributesOriginal27b56cd42c93b4755bf06165abfc46ce; ?>
<?php unset($__attributesOriginal27b56cd42c93b4755bf06165abfc46ce); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal27b56cd42c93b4755bf06165abfc46ce)): ?>
<?php $component = $__componentOriginal27b56cd42c93b4755bf06165abfc46ce; ?>
<?php unset($__componentOriginal27b56cd42c93b4755bf06165abfc46ce); ?>
<?php endif; ?>
        </div>

        <div class="mb-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-zinc-50 p-4 text-sm">
                <p class="mb-1 font-semibold text-zinc-700">Delivery Address</p>
                <p class="text-zinc-600"><?php echo e($order->shipping_address); ?></p>
                <p class="mt-2 text-zinc-600"><?php echo e($order->customer_phone); ?></p>
            </div>
            <div class="rounded-lg bg-zinc-50 p-4 text-sm">
                <p class="mb-1 font-semibold text-zinc-700">Customer</p>
                <p class="text-zinc-600"><?php echo e($order->customer_name); ?></p>
                <p class="text-zinc-600"><?php echo e($order->customer_email); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->user): ?>
                    <p class="mt-1 text-xs text-zinc-400">Registered customer</p>
                <?php else: ?>
                    <p class="mt-1 text-xs text-zinc-400">Guest checkout</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->notes): ?>
            <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                <p class="mb-1 font-semibold">Order Notes</p>
                <?php echo e($order->notes); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="mb-6 flex items-end gap-3 rounded-lg border border-zinc-200 p-4">
            <div class="flex-1">
                <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Order Status

    
    
    </ui-label>
        
        
        <select
    class="appearance-none [:where(&amp;)]:w-full ps-3 pe-10 block h-10 py-2 text-base sm:text-sm leading-[1.375rem] rounded-lg shadow-xs border bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 dark:text-zinc-300 disabled:text-zinc-500 dark:disabled:text-zinc-400 has-[option.placeholder:checked]:text-zinc-400 dark:has-[option.placeholder:checked]:text-zinc-400 dark:[&amp;_option]:bg-zinc-700 dark:[&amp;_option]:text-white disabled:shadow-none border border-zinc-200 border-b-zinc-300/80 dark:border-white/10" wire:model="status" label="Order Status"
         name="status"         data-flux-control
    data-flux-select-native
    data-flux-group-target
>
    
    <?php ob_start(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Models\Order::FULFILMENT_STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($statusOption); ?>"><?php echo e(ucfirst($statusOption)); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php echo trim(ob_get_clean()); ?>

</select>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'status',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
            </div>
            <button wire:click="updateStatus"
                class="rounded-lg bg-teal-600 px-5 py-2.5 font-semibold text-white hover:bg-teal-700">
                Update Status
            </button>
        </div>

        <h2 class="mb-3 font-semibold text-zinc-800">Items</h2>
        <div class="divide-y divide-zinc-100 rounded-lg border border-zinc-100">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="flex items-center gap-3 p-3 text-sm">
                    <span class="size-12 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->product_image): ?>
                            <img src="<?php echo e($item->product_image); ?>" class="h-full w-full object-contain p-1" />
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </span>
                    <span class="flex-1 text-zinc-700">
                        <?php echo e($item->product_name); ?> &times; <?php echo e($item->quantity); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->product): ?>
                            <a href="<?php echo e(route('admin.products.edit', $item->product)); ?>" wire:navigate
                                class="ml-2 text-xs text-teal-700 hover:underline">manage stock</a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </span>
                    <span class="font-medium text-zinc-900">KES <?php echo e(number_format((float) $item->subtotal, 0)); ?></span>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <div class="mt-4 ml-auto max-w-xs space-y-1 text-sm">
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
            <div class="flex justify-between border-t border-zinc-200 pt-2 text-base font-bold text-zinc-900">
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

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->payment): ?>
            <div class="mt-6 rounded-lg bg-zinc-50 p-4 text-sm">
                <p class="mb-1 font-semibold text-zinc-700">Payment</p>
                <p class="text-zinc-600">Gateway: <?php echo e(ucfirst($order->payment->gateway)); ?></p>
                <p class="text-zinc-600">Reference: <?php echo e($order->payment->reference); ?></p>
                <p class="text-zinc-600">Status: <?php echo e(ucfirst($order->payment->status)); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                    $order->payment->status !== 'success' &&
                        ($reason =
                            $order->payment->raw_response['gateway_response'] ?? ($order->payment->raw_response['message'] ?? null))): ?>
                    <p class="text-zinc-600">Reason: <?php echo e($reason); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡order-show.blade.php ENDPATH**/ ?>