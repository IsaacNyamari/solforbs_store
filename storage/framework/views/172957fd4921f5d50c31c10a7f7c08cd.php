<?php

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Sales Reports')] class extends Component {
    #[Url(as: 'from')]
    public string $from = '';

    #[Url(as: 'to')]
    public string $to = '';

    public function mount(): void
    {
        $this->from = $this->from !== '' ? $this->from : now()->subDays(29)->toDateString();
        $this->to = $this->to !== '' ? $this->to : now()->toDateString();
    }

    public function with(): array
    {
        $start = Carbon::parse($this->from)->startOfDay();
        $end = Carbon::parse($this->to)->endOfDay();

        $paidOrders = Order::query()
            ->paid()
            ->whereBetween('paid_at', [$start, $end]);

        $revenue = (clone $paidOrders)->sum('total');
        $orderCount = (clone $paidOrders)->count();
        $averageOrderValue = $orderCount > 0 ? $revenue / $orderCount : 0;

        $dailyRevenue = (clone $paidOrders)->selectRaw('DATE(paid_at) as day, SUM(total) as total')->groupBy('day')->orderBy('day')->pluck('total', 'day');

        $chart = collect(Carbon::parse($start)->toPeriod($end, '1 day'))->map(
            fn(Carbon $date) => [
                'label' => $date->format('d M'),
                'value' => (float) ($dailyRevenue[$date->toDateString()] ?? 0),
            ],
        );

        $maxDaily = max(1, $chart->max('value'));

        $topProducts = OrderItem::query()->selectRaw('product_name, SUM(quantity) as qty_sold, SUM(subtotal) as revenue')->whereHas('order', fn($q) => $q->paid()->whereBetween('paid_at', [$start, $end]))->groupBy('product_name')->orderByDesc('qty_sold')->limit(8)->get();

        $statusBreakdown = Order::query()
            ->paid()
            ->whereBetween('paid_at', [$start, $end])
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'revenue' => $revenue,
            'orderCount' => $orderCount,
            'averageOrderValue' => $averageOrderValue,
            'chart' => $chart,
            'maxDaily' => $maxDaily,
            'topProducts' => $topProducts,
            'statusBreakdown' => $statusBreakdown,
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-zinc-900">Sales Reports</h1>

        <div class="flex items-center gap-2 text-sm">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('export-menu', ['dataset' => 'analytics','from' => $from,'to' => $to]);

$__keyOuter = $__key ?? null;

$__key = 'export-' . $from . $to;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-884661008-0', $__key);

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
            <input type="date" wire:model.live="from"
                class="rounded-lg border border-zinc-300 px-3 py-2 focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
            <span class="text-zinc-400">to</span>
            <input type="date" wire:model.live="to"
                class="rounded-lg border border-zinc-300 px-3 py-2 focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
        </div>
    </div>

    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <p class="text-xs font-medium text-zinc-500 uppercase">Revenue</p>
            <p class="mt-1 text-2xl font-bold text-zinc-900">KES <?php echo e(number_format($revenue, 0)); ?></p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <p class="text-xs font-medium text-zinc-500 uppercase">Paid Orders</p>
            <p class="mt-1 text-2xl font-bold text-zinc-900"><?php echo e(number_format($orderCount)); ?></p>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <p class="text-xs font-medium text-zinc-500 uppercase">Average Order Value</p>
            <p class="mt-1 text-2xl font-bold text-zinc-900">KES <?php echo e(number_format($averageOrderValue, 0)); ?></p>
        </div>
    </div>

    <div class="mb-8 rounded-xl border border-zinc-200 bg-white p-5">
        <h2 class="mb-4 font-bold text-zinc-900">Revenue Over Time</h2>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($chart->sum('value') > 0): ?>
            <div class="flex h-48 items-end gap-1 overflow-x-auto">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $chart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="flex min-w-[20px] flex-1 flex-col items-center gap-1"
                        title="<?php echo e($point['label']); ?>: KES <?php echo e(number_format($point['value'], 0)); ?>">
                        <div class="w-full rounded-t bg-teal-500"
                            style="height: <?php echo e(max(2, ($point['value'] / $maxDaily) * 160)); ?>px"></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($chart->count() <= 31): ?>
                            <span class="text-[9px] whitespace-nowrap text-zinc-400"><?php echo e($point['label']); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php else: ?>
            <p class="py-10 text-center text-sm text-zinc-400">No paid orders in this date range.</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-4 font-bold text-zinc-900">Top Selling Products</h2>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($topProducts->isEmpty()): ?>
                <p class="py-6 text-center text-sm text-zinc-400">No sales data for this period.</p>
            <?php else: ?>
                <table class="w-full text-left text-sm">
                    <thead class="text-xs tracking-wide text-zinc-500 uppercase">
                        <tr>
                            <th class="py-2">Product</th>
                            <th class="py-2 text-right">Qty Sold</th>
                            <th class="py-2 text-right">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr>
                                <td class="max-w-[220px] truncate py-2 text-zinc-700"><?php echo e($product->product_name); ?></td>
                                <td class="py-2 text-right text-zinc-600"><?php echo e($product->qty_sold); ?></td>
                                <td class="py-2 text-right font-medium text-zinc-900">KES
                                    <?php echo e(number_format((float) $product->revenue, 0)); ?></td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-4 font-bold text-zinc-900">Orders by Status</h2>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusBreakdown->isEmpty()): ?>
                <p class="py-6 text-center text-sm text-zinc-400">No orders in this period.</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $statusBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusName => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div>
                            <div class="mb-1 flex justify-between text-sm">
                                <?php if (isset($component)) { $__componentOriginal27b56cd42c93b4755bf06165abfc46ce = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal27b56cd42c93b4755bf06165abfc46ce = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.status-badge','data' => ['status' => $statusName]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($statusName)]); ?>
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
                                <span class="font-medium text-zinc-700"><?php echo e($count); ?></span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-zinc-100">
                                <div class="h-2 rounded-full bg-teal-600"
                                    style="width: <?php echo e(($count / max(1, $statusBreakdown->sum())) * 100); ?>%"></div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡reports.blade.php ENDPATH**/ ?>