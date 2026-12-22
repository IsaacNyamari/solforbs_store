<?php # [BlazeFolded]:{flux::icon.arrow-path}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-path.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.chat-bubble-left-right}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chat-bubble-left-right.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::switch}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/switch.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.chart-bar}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chart-bar.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.check-circle}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/check-circle.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.check-circle}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/check-circle.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.exclamation-triangle}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/exclamation-triangle.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.x-circle}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/x-circle.blade.php}:{1788798826} ?>
<?php

use App\Models\Order;
use App\Services\Admin\DashboardMetrics;
use App\Services\Assistant\ShoppingAssistant;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Admin Dashboard')] class extends Component {
    #[Url(as: 'period')]
    public string $period = '30d';

    public bool $assistantEnabled = true;

    public function mount(): void
    {
        $this->assistantEnabled = ShoppingAssistant::isEnabled();
    }

    /**
     * Shows or hides the storefront shopping assistant for all shoppers.
     */
    public function updatedAssistantEnabled(bool $enabled): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        ShoppingAssistant::setEnabled($enabled);

        Flux::toast(
            variant: $enabled ? 'success' : 'warning',
            text: $enabled ? 'Shopping assistant turned on. Shoppers will see it on their next page.' : 'Shopping assistant turned off. It is hidden from the store.',
        );
    }

    public function updatedPeriod(): void
    {
        if (! array_key_exists($this->period, DashboardMetrics::PERIODS)) {
            $this->period = '30d';
        }
    }

    /**
     * Re-renders when a new paid order arrives (live admin alerts).
     */
    #[On('order-paid')]
    public function refreshOnNewOrder(): void {}

    public function with(DashboardMetrics $metrics): array
    {
        $this->updatedPeriod();

        $series = $metrics->revenueSeries($this->period);
        $kpis = $metrics->kpis($this->period);

        return [
            'periods' => DashboardMetrics::PERIODS,
            'kpis' => $kpis,
            'totalOrders' => $kpis['orders']['value'],
            'series' => $series,
            'seriesMax' => max(1, max(array_column($series, 'value') ?: [0])),
            'topProducts' => $metrics->topProducts($this->period),
            'attention' => $metrics->attention(),
            'health' => $metrics->health(),
            'recentOrders' => Order::query()->paid()->latest('paid_at')->limit(8)->get(),
            'generatedAt' => now(),
        ];
    }
};
?>

<?php
    $money = fn (float|int $amount) => 'KES ' . number_format((float) $amount, 0);
?>

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Dashboard</h1>
            <p class="text-xs text-zinc-500">Paid orders only &middot; updated <?php echo e($generatedAt->format('H:i')); ?></p>
        </div>

        <div class="flex items-center gap-2">
            <div class="flex rounded-lg border border-zinc-200 bg-white p-0.5" role="tablist" aria-label="Period">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $periods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button type="button" role="tab" aria-selected="<?php echo e($period === $key ? 'true' : 'false'); ?>"
                        wire:click="$set('period', '<?php echo e($key); ?>')"
                        class="rounded-md px-3 py-1.5 text-sm font-medium <?php echo e($period === $key ? 'bg-teal-600 text-white' : 'text-zinc-600 hover:bg-zinc-100'); ?>">
                        <?php echo e($label); ?>

                    </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <button type="button" wire:click="$refresh" aria-label="Refresh dashboard"
                class="rounded-lg border border-zinc-200 bg-white p-2 text-zinc-500 hover:bg-zinc-50 hover:text-zinc-800">
                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" wire:loading.class="animate-spin" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            </button>
        </div>
    </div>

    
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-xl border p-4 <?php echo e($assistantEnabled ? 'border-teal-200 bg-teal-50' : 'border-zinc-200 bg-white'); ?>">
        <div class="flex items-center gap-3">
            <span class="flex size-10 items-center justify-center rounded-full <?php echo e($assistantEnabled ? 'bg-teal-600 text-white' : 'bg-zinc-200 text-zinc-500'); ?>">
                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            </span>
            <div>
                <p class="font-semibold text-zinc-900">Shopping assistant</p>
                <p class="text-sm <?php echo e($assistantEnabled ? 'text-teal-800' : 'text-zinc-500'); ?>">
                    <?php echo e($assistantEnabled ? 'On: shoppers see the "Find a product" chat on every store page.' : 'Off: the chat is hidden from the store.'); ?>

                </p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span wire:loading wire:target="assistantEnabled" class="text-xs text-zinc-500">Saving…</span>
            <?php ob_start(); ?><ui-switch class="group h-5 w-8 min-w-8 relative inline-flex items-center outline-offset-2 rounded-full transition bg-zinc-800/15 [&amp;[disabled]]:opacity-50 dark:bg-transparent dark:border dark:border-white/20 dark:[&amp;[disabled]]:border-white/10 [print-color-adjust:exact] data-checked:bg-(--color-accent) data-checked:border-0" wire:model.live="assistantEnabled" aria-label="Turn the shopping assistant on or off"   data-flux-control data-flux-switch>
            <span class="size-3.5 rounded-full transition translate-x-[0.1875rem] dark:translate-x-[0.125rem] rtl:-translate-x-[0.1875rem] dark:rtl:-translate-x-[0.125rem] bg-white group-data-checked:translate-x-[0.9375rem] rtl:group-data-checked:-translate-x-[0.9375rem] dark:group-data-checked:translate-x-[0.9375rem] dark:rtl:group-data-checked:-translate-x-[0.9375rem] group-data-checked:bg-(--color-accent-foreground)"></span>
        </ui-switch>

<?php echo ltrim(ob_get_clean()); ?>
        </div>
    </div>

    <div wire:loading.class="opacity-60" wire:target="period,$refresh" class="space-y-6 transition-opacity">
        
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                'revenue' => ['Revenue', true],
                'orders' => ['Paid orders', false],
                'average_order' => ['Average order', true],
                'new_customers' => ['New customers', false],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => [$label, $isMoney]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    $kpi = $kpis[$key];
                ?>
                <div class="rounded-xl border border-zinc-200 bg-white p-4">
                    <p class="text-xs font-medium text-zinc-500 uppercase"><?php echo e($label); ?></p>
                    <p class="mt-1 text-xl font-bold text-zinc-900"><?php echo e($isMoney ? $money($kpi['value']) : number_format($kpi['value'])); ?></p>
                    <p class="mt-1 text-xs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kpi['change'] === null): ?>
                            <span class="text-zinc-400">No earlier data to compare</span>
                        <?php else: ?>
                            <span class="<?php echo e($kpi['change'] >= 0 ? 'text-green-700' : 'text-red-600'); ?> font-semibold">
                                <?php echo e($kpi['change'] >= 0 ? '▲' : '▼'); ?> <?php echo e(abs($kpi['change'])); ?>%
                            </span>
                            <span class="text-zinc-400">vs previous <?php echo e(strtolower($periods[$period])); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            <?php
                $payments = $kpis['payment_success'];
            ?>
            <div class="col-span-2 rounded-xl border border-zinc-200 bg-white p-4 lg:col-span-1">
                <p class="text-xs font-medium text-zinc-500 uppercase">Payment success</p>
                <p class="mt-1 text-xl font-bold <?php echo e($payments['rate'] !== null && $payments['rate'] < 50 ? 'text-red-600' : 'text-zinc-900'); ?>">
                    <?php echo e($payments['rate'] !== null ? $payments['rate'] . '%' : '—'); ?>

                </p>
                <p class="mt-1 text-xs text-zinc-400"><?php echo e($payments['paid']); ?> of <?php echo e($payments['settled']); ?> M-Pesa checkouts paid</p>
            </div>
        </div>

        
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 lg:col-span-2">
                <div class="mb-4 flex items-baseline justify-between">
                    <h2 class="font-bold text-zinc-900">Revenue</h2>
                    <a href="<?php echo e(route('admin.reports')); ?>" wire:navigate class="text-sm font-medium text-teal-700 hover:underline">Full reports</a>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kpis['revenue']['value'] > 0): ?>
                    <div class="flex h-44 items-end gap-0.5" role="img" aria-label="Revenue by <?php echo e($period === 'today' ? 'hour' : 'day'); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $series; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="group relative flex h-full flex-1 items-end" title="<?php echo e($point['label']); ?>: <?php echo e($money($point['value'])); ?>">
                                <div class="w-full rounded-t <?php echo e($point['value'] > 0 ? 'bg-teal-500 group-hover:bg-teal-600' : 'bg-zinc-100'); ?>"
                                    style="height: <?php echo e(max(2, $point['value'] / $seriesMax * 100)); ?>%"></div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <div class="mt-2 flex justify-between text-[10px] text-zinc-400">
                        <span><?php echo e($series[0]['label'] ?? ''); ?></span>
                        <span><?php echo e(end($series)['label'] ?? ''); ?></span>
                    </div>
                <?php else: ?>
                    <div class="flex h-44 flex-col items-center justify-center rounded-lg bg-zinc-50 text-sm text-zinc-400">
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mb-2 size-8 text-zinc-300" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        No paid orders in this period yet.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-3 font-bold text-zinc-900">Needs attention</h2>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $attention; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $toneClass = match ($item['tone']) {
                            'red' => 'bg-red-100 text-red-700',
                            'amber' => 'bg-amber-100 text-amber-800',
                            'blue' => 'bg-blue-100 text-blue-700',
                            default => 'bg-zinc-100 text-zinc-700',
                        };
                    ?>
                    <div class="flex items-center justify-between gap-3 border-b border-zinc-100 py-2.5 text-sm last:border-0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['url']): ?>
                            <a href="<?php echo e($item['url']); ?>" wire:navigate class="text-zinc-700 hover:text-teal-700 hover:underline"><?php echo e($item['label']); ?></a>
                        <?php else: ?>
                            <span class="text-zinc-700"><?php echo e($item['label']); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-bold <?php echo e($toneClass); ?>"><?php echo e(number_format($item['count'])); ?></span>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="flex flex-col items-center py-6 text-center text-sm text-zinc-500">
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mb-2 size-8 text-green-500" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        All clear. Nothing needs your attention.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-3 font-bold text-zinc-900">Best sellers <span class="text-sm font-normal text-zinc-400">(<?php echo e(strtolower($periods[$period])); ?>)</span></h2>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $top): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="flex items-center gap-3 border-b border-zinc-100 py-2.5 text-sm last:border-0">
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-xs font-bold text-zinc-600"><?php echo e($index + 1); ?></span>
                        <span class="min-w-0 flex-1 truncate">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($top['product_id']): ?>
                                <a href="<?php echo e(route('admin.products.edit', $top['product_id'])); ?>" wire:navigate class="text-zinc-800 hover:text-teal-700 hover:underline"><?php echo e($top['name']); ?></a>
                            <?php else: ?>
                                <span class="text-zinc-800"><?php echo e($top['name']); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                        <span class="shrink-0 text-xs text-zinc-500"><?php echo e($top['quantity']); ?> sold</span>
                        <span class="w-24 shrink-0 text-right font-medium text-zinc-900"><?php echo e($money($top['revenue'])); ?></span>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <p class="py-6 text-center text-sm text-zinc-400">No sales in this period yet.</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-3 font-bold text-zinc-900">Store health</h2>
                <ul class="space-y-2.5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $health; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $check): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li class="flex items-start gap-3 text-sm">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($check['status'] === 'ok'): ?>
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mt-0.5 size-5 shrink-0 text-green-600" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                            <?php elseif($check['status'] === 'warn'): ?>
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mt-0.5 size-5 shrink-0 text-amber-500" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                            <?php else: ?>
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 mt-0.5 size-5 shrink-0 text-red-600" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <span class="min-w-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($check['url']): ?>
                                    <a href="<?php echo e($check['url']); ?>" wire:navigate class="font-medium text-zinc-900 hover:text-teal-700 hover:underline"><?php echo e($check['label']); ?></a>
                                <?php else: ?>
                                    <span class="font-medium text-zinc-900"><?php echo e($check['label']); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="block text-xs text-zinc-500"><?php echo e($check['detail']); ?></span>
                            </span>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ul>
            </div>
        </div>

        
        <div class="rounded-xl border border-zinc-200 bg-white">
            <div class="flex items-center justify-between border-b border-zinc-200 p-5">
                <h2 class="font-bold text-zinc-900">Recent paid orders</h2>
                <a href="<?php echo e(route('admin.orders.index')); ?>" wire:navigate
                    class="text-sm font-medium text-teal-700 hover:underline">View all (<?php echo e(number_format($totalOrders)); ?> this period)</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                        <tr>
                            <th class="px-5 py-3">Order</th>
                            <th class="px-5 py-3">Customer</th>
                            <th class="px-5 py-3">Paid</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Total</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="hover:bg-zinc-50">
                                <td class="px-5 py-3 font-medium text-zinc-900"><?php echo e($order->order_number); ?></td>
                                <td class="px-5 py-3 text-zinc-600"><?php echo e($order->customer_name); ?></td>
                                <td class="px-5 py-3 text-zinc-500" title="<?php echo e($order->paid_at?->format('d M Y H:i')); ?>"><?php echo e($order->paid_at?->diffForHumans()); ?></td>
                                <td class="px-5 py-3"><?php if (isset($component)) { $__componentOriginal27b56cd42c93b4755bf06165abfc46ce = $component; } ?>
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
<?php endif; ?></td>
                                <td class="px-5 py-3 text-right font-medium text-zinc-900"><?php echo e($money($order->total)); ?></td>
                                <td class="px-5 py-3 text-right">
                                    <a href="<?php echo e(route('admin.orders.show', $order)); ?>" wire:navigate
                                        class="font-medium text-teal-700 hover:underline">View</a>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-zinc-400">No paid orders yet.</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡dashboard.blade.php ENDPATH**/ ?>