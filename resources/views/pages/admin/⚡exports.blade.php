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

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8" @if ($hasRunning) wire:poll.5s @endif>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-zinc-900">Exports &amp; Price List</h1>
        <p class="text-sm text-zinc-500">Download store data as PDF or Excel, printed on your letterhead. Large files take a minute or two to prepare.</p>
    </div>

    {{-- Master price list --}}
    <div class="mb-6 rounded-xl border border-teal-200 bg-gradient-to-br from-teal-50 to-white p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-teal-600 text-white">
                    <flux:icon.document-text class="size-5" />
                </span>
                <div>
                    <h2 class="text-lg font-bold text-zinc-900">Master price list</h2>
                    <p class="text-sm text-zinc-600">Every product on sale with its price, grouped by category, with your logo, contact details and how to pay.
                        <a href="{{ route('admin.settings') }}" wire:navigate class="text-teal-700 hover:underline">Edit letterhead</a></p>
                </div>
            </div>
            <div class="flex shrink-0 gap-2">
                @foreach ([Export::FORMAT_PDF => 'PDF', Export::FORMAT_EXCEL => 'Excel'] as $format => $label)
                    <button type="button" wire:click="export('price-list', '{{ $format }}')" wire:loading.attr="disabled" wire:target="export('price-list', '{{ $format }}')"
                        class="flex items-center gap-2 rounded-lg {{ $format === 'pdf' ? 'bg-teal-600 text-white hover:bg-teal-700' : 'border border-teal-600 bg-white text-teal-700 hover:bg-teal-50' }} px-4 py-2.5 text-sm font-semibold disabled:opacity-60">
                        <flux:icon.arrow-path class="size-4 animate-spin" wire:loading wire:target="export('price-list', '{{ $format }}')" />
                        <flux:icon.arrow-down-tray class="size-4" wire:loading.remove wire:target="export('price-list', '{{ $format }}')" />
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        @if ($latestPriceLists->isNotEmpty())
            <p class="mt-4 flex flex-wrap gap-x-4 gap-y-1 border-t border-teal-100 pt-3 text-sm text-zinc-600">
                Latest:
                @foreach ($latestPriceLists as $format => $priceList)
                    @if ($priceList->isDownloadable())
                        <a href="{{ route('admin.exports.download', $priceList) }}" class="font-medium text-teal-700 hover:underline">{{ strtoupper($format === 'xlsx' ? 'Excel' : $format) }} &middot; {{ $priceList->completed_at?->diffForHumans() }}</a>
                    @endif
                @endforeach
            </p>
        @endif
    </div>

    {{-- Other datasets --}}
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
            @foreach ($datasets as $key => $dataset)
                @continue($key === 'price-list')
                <li wire:key="dataset-{{ $key }}" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-medium text-zinc-900">{{ $dataset['label'] }}
                            @if ($dataset['dated'])
                                <span class="ml-1 rounded bg-zinc-100 px-1.5 py-0.5 text-[11px] font-normal text-zinc-500">uses date range</span>
                            @endif
                        </p>
                        <p class="text-sm text-zinc-500">{{ $dataset['description'] }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        @foreach ([Export::FORMAT_PDF => 'PDF', Export::FORMAT_EXCEL => 'Excel'] as $format => $label)
                            <button type="button" wire:click="export('{{ $key }}', '{{ $format }}')" wire:loading.attr="disabled" wire:target="export('{{ $key }}', '{{ $format }}')"
                                class="flex items-center gap-1.5 rounded-lg border border-zinc-300 px-3 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50 disabled:opacity-60">
                                <flux:icon.arrow-path class="size-4 animate-spin" wire:loading wire:target="export('{{ $key }}', '{{ $format }}')" />
                                <flux:icon.arrow-down-tray class="size-4" wire:loading.remove wire:target="export('{{ $key }}', '{{ $format }}')" />
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Recent exports --}}
    <div class="rounded-xl border border-zinc-200 bg-white">
        <div class="flex items-center justify-between border-b border-zinc-100 p-4">
            <h2 class="font-bold text-zinc-900">Recent exports</h2>
            <span class="text-xs text-zinc-400">Files are kept for {{ Export::KEEP_DAYS }} days.</span>
        </div>
        @if ($exports->isEmpty())
            <p class="p-6 text-center text-sm text-zinc-500">No exports yet. Choose PDF or Excel above.</p>
        @else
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
                        @foreach ($exports as $export)
                            <tr wire:key="export-{{ $export->id }}">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-zinc-900">{{ $datasets[$export->dataset]['label'] ?? $export->dataset }}
                                        <span class="ml-1 rounded px-1.5 py-0.5 text-[11px] font-semibold {{ $export->format === 'pdf' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">{{ $export->format === 'pdf' ? 'PDF' : 'Excel' }}</span>
                                    </p>
                                    @if (! empty($export->options['from']))
                                        <p class="text-xs text-zinc-500">{{ \Illuminate\Support\Carbon::parse($export->options['from'])->format('d M Y') }} to {{ \Illuminate\Support\Carbon::parse($export->options['to'])->format('d M Y') }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-zinc-600">
                                    {{ $export->created_at->diffForHumans() }}
                                    <span class="block text-xs text-zinc-400">{{ $export->user?->name }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @switch($export->status)
                                        @case(Export::STATUS_COMPLETED)
                                            <span class="text-green-700">Ready</span>
                                            <span class="block text-xs text-zinc-400">{{ number_format((int) $export->row_count) }} rows</span>
                                            @break
                                        @case(Export::STATUS_FAILED)
                                            <span class="text-red-600" title="{{ $export->error }}">Failed</span>
                                            @break
                                        @default
                                            <span class="flex items-center gap-1.5 text-amber-700">
                                                <flux:icon.arrow-path class="size-4 animate-spin" />
                                                {{ $export->status === Export::STATUS_PROCESSING ? 'Preparing...' : 'Queued' }}
                                            </span>
                                    @endswitch
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    @if ($export->isDownloadable())
                                        <a href="{{ route('admin.exports.download', $export) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-teal-700">
                                            <flux:icon.arrow-down-tray class="size-4" /> Download
                                        </a>
                                    @endif
                                    @if ($export->isFinished())
                                        <x-confirm-modal name="delete-export-{{ $export->id }}" action="deleteExport({{ $export->id }})" title="Delete this file?" confirm="Delete">
                                            <button type="button" aria-label="Delete export"
                                                class="ml-1 rounded-lg p-1.5 text-zinc-400 hover:bg-red-50 hover:text-red-600">
                                                <flux:icon.trash class="size-4" />
                                            </button>
                                        </x-confirm-modal>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
