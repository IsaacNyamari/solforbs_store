<?php

use App\Actions\RequestExport;
use Flux\Flux;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * "Export" dropdown for admin list pages: queues the file and opens Exports,
 * where it can be downloaded once ready.
 */
new class extends Component {
    #[Locked]
    public string $dataset = '';

    #[Locked]
    public string $from = '';

    #[Locked]
    public string $to = '';

    public function export(string $format, RequestExport $requestExport): void
    {
        try {
            $requestExport(auth()->user(), $this->dataset, $format, array_filter(['from' => $this->from, 'to' => $this->to]));
        } catch (ValidationException $exception) {
            Flux::toast(variant: 'danger', text: (string) collect($exception->errors())->flatten()->first());

            return;
        }

        Flux::toast(variant: 'success', text: 'Preparing your file. Download it from Exports when it is ready.');
        $this->redirectRoute('admin.exports.index', navigate: true);
    }
};
?>

<flux:dropdown position="bottom" align="end">
    <button type="button" class="flex items-center gap-2 rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
        <flux:icon.arrow-down-tray class="size-4" wire:loading.remove wire:target="export" />
        <flux:icon.arrow-path class="size-4 animate-spin" wire:loading wire:target="export" />
        Export
    </button>
    <flux:menu>
        <flux:menu.item icon="document" wire:click="export('pdf')">PDF</flux:menu.item>
        <flux:menu.item icon="table-cells" wire:click="export('xlsx')">Excel</flux:menu.item>
    </flux:menu>
</flux:dropdown>
