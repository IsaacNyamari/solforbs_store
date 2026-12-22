<?php # [BlazeFolded]:{flux::icon.document-text}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/document-text.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-path}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-path.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-down-tray}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-down-tray.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-path}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-path.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-down-tray}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-down-tray.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-path}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-path.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-down-tray}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-down-tray.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.trash}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/trash.blade.php}:{1788798826} ?>
<?php

use App\Actions\RequestExport;
use App\Models\Export;
use App\Services\Exports\ExportCatalog;
use Flux\Flux;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Exports & Price List')] class extends Component {
    public string $from = '';

    public string $to = '';

    public function mount(): void
    {
        $this->from = now()->subDays(29)->toDateString();
        $this->to = now()->toDateString();
    }

    public function export(string $dataset, string $format, RequestExport $requestExport): void
    {
        try {
            $requestExport(auth()->user(), $dataset, $format, ['from' => $this->from, 'to' => $this->to]);
        } catch (ValidationException $exception) {
            Flux::toast(variant: 'danger', text: (string) collect($exception->errors())->flatten()->first());

            return;
        }

        Flux::toast(variant: 'success', text: ExportCatalog::DATASETS[$dataset]['label'] . ' is being prepared. It will appear below when ready.');
    }

    public function deleteExport(int $exportId): void
    {
        Export::query()->whereKey($exportId)->first()?->delete();
    }

    /**
     * Refreshes the list as soon as an export finishes (broadcast over Reverb).
     */
    #[On('export-finished')]
    public function refreshExports(): void {}

    public function with(): array
    {
        $exports = Export::query()->with('user:id,name')->latest()->limit(25)->get();

        return [
            'datasets' => ExportCatalog::DATASETS,
            'exports' => $exports,
            'hasRunning' => $exports->contains(fn (Export $export) => ! $export->isFinished()),
            'latestPriceLists' => Export::query()
                ->where('dataset', 'price-list')
                ->where('status', Export::STATUS_COMPLETED)
                ->latest()
                ->get()
                ->unique('format')
                ->keyBy('format'),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8" <?php if($hasRunning): ?> wire:poll.5s <?php endif; ?>>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-zinc-900">Exports &amp; Price List</h1>
        <p class="text-sm text-zinc-500">Download store data as PDF or Excel, printed on your letterhead. Large files take a minute or two to prepare.</p>
    </div>

    
    <div class="mb-6 rounded-xl border border-teal-200 bg-gradient-to-br from-teal-50 to-white p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-teal-600 text-white">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                </span>
                <div>
                    <h2 class="text-lg font-bold text-zinc-900">Master price list</h2>
                    <p class="text-sm text-zinc-600">Every product on sale with its price, grouped by category, with your logo, contact details and how to pay.
                        <a href="<?php echo e(route('admin.settings')); ?>" wire:navigate class="text-teal-700 hover:underline">Edit letterhead</a></p>
                </div>
            </div>
            <div class="flex shrink-0 gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [Export::FORMAT_PDF => 'PDF', Export::FORMAT_EXCEL => 'Excel']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $format => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button type="button" wire:click="export('price-list', '<?php echo e($format); ?>')" wire:loading.attr="disabled" wire:target="export('price-list', '<?php echo e($format); ?>')"
                        class="flex items-center gap-2 rounded-lg <?php echo e($format === 'pdf' ? 'bg-teal-600 text-white hover:bg-teal-700' : 'border border-teal-600 bg-white text-teal-700 hover:bg-teal-50'); ?> px-4 py-2.5 text-sm font-semibold disabled:opacity-60">
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 animate-spin" wire:loading="" wire:target="export('price-list', '<?php echo e($format); ?>')" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" wire:loading.remove="" wire:target="export('price-list', '<?php echo e($format); ?>')" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <?php echo e($label); ?>

                    </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestPriceLists->isNotEmpty()): ?>
            <p class="mt-4 flex flex-wrap gap-x-4 gap-y-1 border-t border-teal-100 pt-3 text-sm text-zinc-600">
                Latest:
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $latestPriceLists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $format => $priceList): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($priceList->isDownloadable()): ?>
                        <a href="<?php echo e(route('admin.exports.download', $priceList)); ?>" class="font-medium text-teal-700 hover:underline"><?php echo e(strtoupper($format === 'xlsx' ? 'Excel' : $format)); ?> &middot; <?php echo e($priceList->completed_at?->diffForHumans()); ?></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="mb-6 rounded-xl border border-zinc-200 bg-white">
        <div class="flex flex-col gap-3 border-b border-zinc-100 p-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-bold text-zinc-900">Data exports</h2>
            <div class="flex items-center gap-2 text-sm">
                <span class="text-zinc-500">Orders &amp; analytics from</span>
                <input type="date" wire:model="from" class="rounded-lg border border-zinc-300 px-2 py-1.5 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
                <span class="text-zinc-400">to</span>
                <input type="date" wire:model="to" class="rounded-lg border border-zinc-300 px-2 py-1.5 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
            </div>
        </div>
        <ul class="divide-y divide-zinc-100">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $datasets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $dataset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if($key === 'price-list'): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php continue; ?><?php endif; ?>
                <li <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'dataset-'.e($key).''; ?>wire:key="dataset-<?php echo e($key); ?>" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-medium text-zinc-900"><?php echo e($dataset['label']); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dataset['dated']): ?>
                                <span class="ml-1 rounded bg-zinc-100 px-1.5 py-0.5 text-[11px] font-normal text-zinc-500">uses date range</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                        <p class="text-sm text-zinc-500"><?php echo e($dataset['description']); ?></p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [Export::FORMAT_PDF => 'PDF', Export::FORMAT_EXCEL => 'Excel']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $format => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <button type="button" wire:click="export('<?php echo e($key); ?>', '<?php echo e($format); ?>')" wire:loading.attr="disabled" wire:target="export('<?php echo e($key); ?>', '<?php echo e($format); ?>')"
                                class="flex items-center gap-1.5 rounded-lg border border-zinc-300 px-3 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50 disabled:opacity-60">
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 animate-spin" wire:loading="" wire:target="export('<?php echo e($key); ?>', '<?php echo e($format); ?>')" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" wire:loading.remove="" wire:target="export('<?php echo e($key); ?>', '<?php echo e($format); ?>')" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                <?php echo e($label); ?>

                            </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </li>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </ul>
    </div>

    
    <div class="rounded-xl border border-zinc-200 bg-white">
        <div class="flex items-center justify-between border-b border-zinc-100 p-4">
            <h2 class="font-bold text-zinc-900">Recent exports</h2>
            <span class="text-xs text-zinc-400">Files are kept for <?php echo e(Export::KEEP_DAYS); ?> days.</span>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($exports->isEmpty()): ?>
            <p class="p-6 text-center text-sm text-zinc-500">No exports yet. Choose PDF or Excel above.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs text-zinc-500 uppercase">
                        <tr>
                            <th class="px-4 py-2">Export</th>
                            <th class="px-4 py-2">Requested</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2 text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $exports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $export): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'export-'.e($export->id).''; ?>wire:key="export-<?php echo e($export->id); ?>">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-zinc-900"><?php echo e($datasets[$export->dataset]['label'] ?? $export->dataset); ?>

                                        <span class="ml-1 rounded px-1.5 py-0.5 text-[11px] font-semibold <?php echo e($export->format === 'pdf' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700'); ?>"><?php echo e($export->format === 'pdf' ? 'PDF' : 'Excel'); ?></span>
                                    </p>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($export->options['from'])): ?>
                                        <p class="text-xs text-zinc-500"><?php echo e(\Illuminate\Support\Carbon::parse($export->options['from'])->format('d M Y')); ?> to <?php echo e(\Illuminate\Support\Carbon::parse($export->options['to'])->format('d M Y')); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-zinc-600">
                                    <?php echo e($export->created_at->diffForHumans()); ?>

                                    <span class="block text-xs text-zinc-400"><?php echo e($export->user?->name); ?></span>
                                </td>
                                <td class="px-4 py-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($export->status):
                                        case (Export::STATUS_COMPLETED): ?>
                                            <span class="text-green-700">Ready</span>
                                            <span class="block text-xs text-zinc-400"><?php echo e(number_format((int) $export->row_count)); ?> rows</span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php break; ?>
                                        <?php case (Export::STATUS_FAILED): ?>
                                            <span class="text-red-600" title="<?php echo e($export->error); ?>">Failed</span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php break; ?>
                                        <?php default: ?>
                                            <span class="flex items-center gap-1.5 text-amber-700">
                                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 animate-spin" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                                <?php echo e($export->status === Export::STATUS_PROCESSING ? 'Preparing...' : 'Queued'); ?>

                                            </span>
                                    <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($export->isDownloadable()): ?>
                                        <a href="<?php echo e(route('admin.exports.download', $export)); ?>"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-teal-700">
                                            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> Download
                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($export->isFinished()): ?>
                                        <button type="button" wire:click="deleteExport(<?php echo e($export->id); ?>)" wire:confirm="Delete this file?" aria-label="Delete export"
                                            class="ml-1 rounded-lg p-1.5 text-zinc-400 hover:bg-red-50 hover:text-red-600">
                                            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡exports.blade.php ENDPATH**/ ?>