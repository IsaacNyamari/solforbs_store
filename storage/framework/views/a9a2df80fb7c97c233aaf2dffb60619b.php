<?php # [BlazeFolded]:{flux::icon.magnifying-glass}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/magnifying-glass.blade.php}:{1788798826} ?>
<?php

use Livewire\Component;

new class extends Component
{
    public string $q = '';

    public function mount(): void
    {
        $this->q = (string) request('q', '');
    }

    public function search(): void
    {
        $this->redirect(route('shop.index', array_filter(['q' => $this->q])), navigate: true);
    }
};
?>

<form wire:submit="search" class="flex flex-1 items-center">
    <div class="relative w-full">
        <input
            type="text"
            wire:model="q"
            placeholder="Search for a product..."
            class="w-full rounded-full border border-zinc-300 bg-zinc-50 py-2.5 pr-4 pl-5 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none"
        />
        <button type="submit" wire:loading.attr="disabled" wire:target="search" class="absolute top-1/2 right-1.5 -translate-y-1/2 rounded-full bg-teal-600 p-2 text-white hover:bg-teal-700 disabled:opacity-70">
            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" wire:loading.remove="" wire:target="search" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            <svg wire:loading wire:target="search" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
        </button>
    </div>
</form>
<?php /**PATH /var/www/store/resources/views/components/⚡search-box.blade.php ENDPATH**/ ?>