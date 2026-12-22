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
            <flux:icon.magnifying-glass wire:loading.remove wire:target="search" class="size-4" />
            <svg wire:loading wire:target="search" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
        </button>
    </div>
</form>
