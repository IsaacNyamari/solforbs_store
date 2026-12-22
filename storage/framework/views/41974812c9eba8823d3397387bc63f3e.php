<?php # [BlazeFolded]:{flux::button}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/button/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::modal.trigger}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/modal/trigger.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::heading}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/heading.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::text}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/text.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::spacer}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/spacer.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::button}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/button/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::modal.close}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/modal/close.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::button}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/button/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::modal}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/modal/index.blade.php}:{1788798826} ?>
<?php

use App\Models\Order;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.admin')] #[Title('Orders')] class extends Component {
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'status')]
    public string $status = 'all';

    public function updating($property): void
    {
        if (in_array($property, ['search', 'status'], true)) {
            $this->resetPage();
        }
    }

    /**
     * Only orders paid through checkout can be moved through fulfilment.
     */
    public function updateStatus(int $orderId, string $status): void
    {
        abort_unless(in_array($status, Order::FULFILMENT_STATUSES, true), 422);

        $order = Order::query()->paid()->findOrFail($orderId);
        $order->update(['status' => $status]);

        Flux::toast(variant: 'success', text: "Order {$order->order_number} marked as {$status}.");
    }

    /**
     * Re-renders when a new paid order arrives (live admin alerts).
     */
    #[On('order-paid')]
    public function refreshOnNewOrder(): void {}

    public function with(): array
    {
        return [
            'orders' => Order::query()
                ->paid()
                ->when(
                    $this->search !== '',
                    fn($q) => $q->where(
                        fn($qq) => $qq
                            ->where('order_number', 'like', '%' . $this->search . '%')
                            ->orWhere('customer_name', 'like', '%' . $this->search . '%')
                            ->orWhere('customer_email', 'like', '%' . $this->search . '%'),
                    ),
                )
                ->when($this->status !== 'all', fn($q) => $q->where('status', $this->status))
                ->latest()
                ->paginate(20),
            'statuses' => Order::FULFILMENT_STATUSES,
        ];
    }
    public function deleteOrder(Order $order)
    {
        $order->delete();
        Flux::modals()->close();
        Flux::toast(variant: 'success', text: "Order {$order->order_number} has been deleted successfully.");
    }
};
?>

<div class="mx-auto max-w-full px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-zinc-900">Orders</h1>

        <div class="flex flex-wrap items-center gap-2">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('export-menu', ['dataset' => 'orders']);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1373657836-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
            <div class="relative">
                <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search order #, customer..."
                    class="rounded-lg border border-zinc-300 py-2 pr-8 pl-3 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
                <svg wire:loading wire:target="search"
                    class="absolute top-1/2 right-2.5 size-4 -translate-y-1/2 animate-spin text-teal-600"
                    viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
            </div>
            <select wire:model.live="status"
                class="rounded-lg border border-zinc-300 px-3 py-2 text-sm capitalize focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none">
                <option value="all">All Statuses</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($statusOption); ?>"><?php echo e(ucfirst($statusOption)); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Order</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Payment</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'admin-order-'.e($order->id).''; ?>wire:key="admin-order-<?php echo e($order->id); ?>" class="hover:bg-zinc-50">
                        <td class="px-4 py-3 font-medium text-zinc-900"><?php echo e($order->order_number); ?></td>
                        <td class="px-4 py-3 text-zinc-600">
                            <?php echo e($order->customer_name); ?>

                            <div class="text-xs text-zinc-400"><?php echo e($order->customer_email); ?></div>
                        </td>
                        <td class="px-4 py-3 text-zinc-500"><?php echo e($order->created_at->format('d M Y')); ?></td>
                        <td class="px-4 py-3"><?php if (isset($component)) { $__componentOriginal27b56cd42c93b4755bf06165abfc46ce = $component; } ?>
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
<?php endif; ?></td>
                        <td class="px-4 py-3">
                            <select wire:change="updateStatus(<?php echo e($order->id); ?>, $event.target.value)"
                                class="rounded-md border border-zinc-300 py-1 pr-6 pl-2 text-xs capitalize focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($statusOption); ?>" <?php if($order->status === $statusOption): echo 'selected'; endif; ?>>
                                        <?php echo e(ucfirst($statusOption)); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-zinc-900">KES
                            <?php echo e(number_format((float) $order->total, 0)); ?></td>
                        <td class="px-4 py-3 text-right">
                            <a href="<?php echo e(route('admin.orders.show', $order)); ?>" wire:navigate
                                class="font-medium text-teal-700 hover:underline">View</a>
                        </td>
                        <td>
                            <?php ob_start(); ?><div
    class="contents"
    x-data
    x-on:click="$el.querySelector('button[disabled]') || $dispatch('modal-show', { name: 'delete-order-<?php echo e($order->id); ?>' })"
        data-flux-modal-trigger
>
    <?php ob_start(); ?>
                                <?php ob_start(); ?><button type="button" class="relative items-center font-medium justify-center whitespace-nowrap disabled:opacity-50 dark:disabled:opacity-50 disabled:cursor-default disabled:pointer-events-none disabled:shadow-none justify-center h-10 text-sm rounded-lg gap-2 ps-4 pe-4 inline-flex  bg-red-500 hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-500 text-white  shadow-[inset_0px_1px_var(--color-red-500),inset_0px_2px_--theme(--color-white/.15)] dark:shadow-none [[data-flux-button-group]_&amp;]:border-e [:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-e-0 [[data-flux-button-group]_&amp;]:border-red-600 dark:[[data-flux-button-group]_&amp;]:border-red-900/25" data-flux-button="data-flux-button" data-flux-group-target="data-flux-group-target">
        <?php ob_start(); ?>Delete<?php echo trim(ob_get_clean()); ?>

    </button>
<?php echo ltrim(ob_get_clean()); ?>
                            <?php echo trim(ob_get_clean()); ?>

</div>
<?php echo ltrim(ob_get_clean()); ?>
                        </td>
                    </tr>

                    <?php ob_start(); ?><ui-modal  data-flux-modal>
    
    <dialog
        wire:ignore.self 
        class="p-6 [:where(&amp;)]:max-w-xl [:where(&amp;)]:min-w-xs shadow-lg rounded-xl bg-white dark:bg-zinc-800 ring ring-black/5 dark:ring-zinc-700 shadow-lg rounded-xl min-w-[22rem]"
         data-modal="delete-order-<?php echo e($order->id); ?>"                         <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'delete-order-'.e($order->id),
); ?>
        x-data="fluxModal(<?php echo \Illuminate\Support\Js::from($scope['name'])->toHtml() ?>, <?php echo \Illuminate\Support\Js::from(isset($__livewire) ? $__livewire->getId() : null)->toHtml() ?>)"
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        x-on:modal-show.document="handleShow($event)"
        x-on:modal-close.document="handleClose($event)"
    >
                    <?php ob_start(); ?>
                        <div class="space-y-6">
                            <div>
                                <?php ob_start(); ?><div class="font-medium [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white text-base [&amp;:has(+[data-flux-subheading])]:mb-2 [[data-flux-subheading]+&amp;]:mt-2" data-flux-heading><?php ob_start(); ?>Delete order?<?php echo trim(ob_get_clean()); ?></div>
<?php echo ltrim(ob_get_clean()); ?>

                                <?php ob_start(); ?><p class="[:where(&amp;)]:font-normal [:where(&amp;)]:text-sm [:where(&amp;)]:text-zinc-500 [:where(&amp;)]:dark:text-white/70 mt-2" data-flux-text ><?php ob_start(); ?>
                                    You're about to delete this order.<br>
                                    This action cannot be reversed.
                                <?php echo trim(ob_get_clean()); ?></p><?php echo ltrim(ob_get_clean()); ?>
                            </div>

                            <div class="flex gap-2">
                                <?php ob_start(); ?><div class="flex-1" data-flux-spacer></div>
<?php echo ltrim(ob_get_clean()); ?>

                                <?php ob_start(); ?><ui-close data-flux-modal-close >
    <?php ob_start(); ?>
                                    <?php ob_start(); ?><button type="button" class="relative items-center font-medium justify-center whitespace-nowrap disabled:opacity-50 dark:disabled:opacity-50 disabled:cursor-default disabled:pointer-events-none disabled:shadow-none justify-center h-10 text-sm rounded-lg gap-2 ps-4 pe-4 inline-flex  bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-800 dark:text-white" data-flux-button="data-flux-button">
        <?php ob_start(); ?>Cancel<?php echo trim(ob_get_clean()); ?>

    </button>
<?php echo ltrim(ob_get_clean()); ?>
                                <?php echo trim(ob_get_clean()); ?>

</ui-close>
<?php echo ltrim(ob_get_clean()); ?>

                                <?php ob_start(); ?><button type="submit" class="relative items-center font-medium justify-center whitespace-nowrap disabled:opacity-50 dark:disabled:opacity-50 disabled:cursor-default disabled:pointer-events-none disabled:shadow-none justify-center h-10 text-sm rounded-lg gap-2 ps-4 pe-4 inline-flex  bg-red-500 hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-500 text-white  shadow-[inset_0px_1px_var(--color-red-500),inset_0px_2px_--theme(--color-white/.15)] dark:shadow-none [[data-flux-button-group]_&amp;]:border-e [:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-e-0 [[data-flux-button-group]_&amp;]:border-red-600 dark:[[data-flux-button-group]_&amp;]:border-red-900/25 *:transition-opacity [&amp;[disabled]&gt;:not([data-flux-loading-indicator])]:opacity-0 [&amp;[disabled]&gt;[data-flux-loading-indicator]]:opacity-100 [&amp;[disabled]]:pointer-events-none" data-flux-button="data-flux-button" data-flux-group-target="data-flux-group-target" wire:click="deleteOrder(<?php echo e($order->id); ?>)">
        <div class="absolute inset-0 flex items-center justify-center opacity-0" data-flux-loading-indicator>
                <svg class="shrink-0 [:where(&amp;)]:size-4 animate-spin" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true" data-slot="icon">
    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
</svg>
                    </div>
        
        
                    
            
            <span><?php ob_start(); ?>Delete order<?php echo trim(ob_get_clean()); ?></span>
    </button>
<?php echo ltrim(ob_get_clean()); ?>
                            </div>
                        </div>
                    <?php echo trim(ob_get_clean()); ?>


                            <div class="absolute top-0 end-0 mt-4 me-4">
                    <ui-close data-flux-modal-close >
    <button type="button" class="relative items-center font-medium justify-center whitespace-nowrap disabled:opacity-50 dark:disabled:opacity-50 disabled:cursor-default disabled:pointer-events-none disabled:shadow-none justify-center h-8 text-sm rounded-md gap-2 w-8 inline-flex  bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-800 dark:text-white       text-zinc-400! hover:text-zinc-800! dark:text-zinc-500! dark:hover:text-white!" data-flux-button="data-flux-button" aria-label="Close modal">
        <svg class="shrink-0 [:where(&amp;)]:size-5" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
</svg>
    </button>
</ui-close>
                </div>
                        </dialog>
</ui-modal>
<?php echo ltrim(ob_get_clean()); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-zinc-400">No orders found.</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <?php echo e($orders->links()); ?>

    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡orders.blade.php ENDPATH**/ ?>