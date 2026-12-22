@props(['name', 'action', 'title', 'text' => null, 'confirm' => 'Confirm', 'variant' => 'danger'])

{{-- The slot is the button that opens the dialog; "action" runs only after confirming. --}}
<flux:modal.trigger :name="$name">
    {{ $slot }}
</flux:modal.trigger>

<flux:modal :name="$name" class="w-full max-w-sm text-left whitespace-normal">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">{{ $title }}</flux:heading>
            @if ($text)
                <flux:text class="mt-2">{{ $text }}</flux:text>
            @endif
        </div>

        <div class="flex justify-end gap-2">
            <flux:modal.close>
                <flux:button variant="ghost">Cancel</flux:button>
            </flux:modal.close>
            <flux:modal.close>
                <flux:button :variant="$variant" wire:click="{{ $action }}">{{ $confirm }}</flux:button>
            </flux:modal.close>
        </div>
    </div>
</flux:modal>
