<?php # [BlazeFolded]:{flux::icon.clipboard-document-list}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/clipboard-document-list.blade.php}:{1788798826} ?>
<?php

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.shop')] #[Title('My Orders')] class extends Component {
    use WithPagination;

    public function with(): array
    {
        return [
            'orders' => Order::query()->where('user_id', auth()->id())->latest()->paginate(10),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="mb-6 text-2xl font-bold text-zinc-900">My Orders</h1>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orders->isEmpty()): ?>
        <div class="rounded-xl border border-dashed border-zinc-300 bg-white py-16 text-center">
            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mx-auto mb-3 size-10 text-zinc-300" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            <p class="mb-4 text-zinc-500">You haven't placed any orders yet.</p>
            <a href="<?php echo e(route('shop.index')); ?>" wire:navigate class="text-teal-700 hover:underline">Start shopping</a>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-zinc-200 bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Payment</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td class="px-4 py-3 font-medium text-zinc-900"><?php echo e($order->order_number); ?></td>
                            <td class="px-4 py-3 text-zinc-500"><?php echo e($order->created_at->format('d M Y')); ?></td>
                            <td class="px-4 py-3">
                                <?php if (isset($component)) { $__componentOriginal27b56cd42c93b4755bf06165abfc46ce = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal27b56cd42c93b4755bf06165abfc46ce = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.status-badge','data' => ['status' => $order->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->status)]); ?>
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
                            </td>
                            <td class="px-4 py-3">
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
                            </td>
                            <td class="px-4 py-3 text-right font-medium text-zinc-900">KES
                                <?php echo e(number_format((float) $order->total, 0)); ?></td>
                            <td class="px-4 py-3 text-right">
                                <a href="<?php echo e(route('orders.show', $order)); ?>" wire:navigate
                                    class="font-medium text-teal-700 hover:underline">View</a>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <?php echo e($orders->links()); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡orders.blade.php ENDPATH**/ ?>