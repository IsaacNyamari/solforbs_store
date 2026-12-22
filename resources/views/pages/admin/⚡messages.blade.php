<?php

use App\Models\Message;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Flux\Flux;

new #[Layout('layouts.admin')] #[Title('Messages')] class extends Component {
    use WithPagination;

    #[Url(as: 'filter')]
    public string $filter = 'all';

    public ?int $openMessageId = null;

    public function updatingFilter(): void
    {
        $this->resetPage();
    }

    public function open(int $messageId): void
    {
        $message = Message::query()->findOrFail($messageId);
        $message->update(['is_read' => true]);
        $this->openMessageId = $messageId;
    }

    public function close(): void
    {
        $this->openMessageId = null;
    }

    public function markReplied(int $messageId): void
    {
        Message::query()
            ->whereKey($messageId)
            ->update(['replied_at' => now()]);
    }

    public function with(): array
    {
        return [
            'messages' => Message::query()
                ->when($this->filter === 'unread', fn($q) => $q->where('is_read', false))
                ->when($this->filter === 'unreplied', fn($q) => $q->whereNull('replied_at'))
                ->latest()
                ->paginate(20),
            'unreadCount' => Message::query()->unread()->count(),
            'openMessage' => $this->openMessageId ? Message::find($this->openMessageId) : null,
        ];
    }
    public function deleteMessage(Message $message)
    {
        Flux::modals()->close();
        $message->delete();
        Flux::toast(variant: 'success', text: 'Message has been deleted successfully!');
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-zinc-900">
            Messages
            @if ($unreadCount > 0)
                <span
                    class="ml-2 rounded-full bg-orange-500 px-2 py-0.5 text-xs font-bold text-white">{{ $unreadCount }}
                    new</span>
            @endif
        </h1>

        <select wire:model.live="filter"
            class="rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none">
            <option value="all">All Messages</option>
            <option value="unread">Unread</option>
            <option value="unreplied">Awaiting Reply</option>
        </select>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white lg:col-span-2">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">From</th>
                        <th class="px-4 py-3">Subject</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($messages as $message)
                        <tr wire:key="admin-message-{{ $message->id }}"
                            class="{{ $message->is_read ? '' : 'bg-teal-50/50 font-medium' }} hover:bg-zinc-50">
                            <td class="px-4 py-3">
                                {{ $message->name }}
                                <div class="text-xs text-zinc-400">{{ $message->email }}</div>
                            </td>
                            <td class="px-4 py-3 text-zinc-600">{{ $message->subject ?: '(No subject)' }}</td>
                            <td class="px-4 py-3 text-zinc-500">{{ $message->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right">
                                <button wire:click="open({{ $message->id }})"
                                    class="font-medium text-teal-700 hover:underline">
                                    {{ $openMessageId === $message->id ? 'Viewing' : 'View' }}
                                </button>
                                <flux:modal.trigger name="delete-message-{{ $message->id }}">
                                    <flux:button variant="danger">Delete</flux:button>
                                </flux:modal.trigger>


                            </td>
                        </tr>
                        <flux:modal name="delete-message-{{ $message->id }}" class="min-w-[22rem]">
                            <div class="space-y-6">
                                <div>
                                    <flux:heading size="lg">Delete message?</flux:heading>

                                    <flux:text class="mt-2">
                                        You're about to delete this message.<br>
                                        This action cannot be reversed.
                                    </flux:text>
                                </div>

                                <div class="flex gap-2">
                                    <flux:spacer />

                                    <flux:modal.close>
                                        <flux:button variant="ghost">Cancel</flux:button>
                                    </flux:modal.close>

                                    <flux:button type="submit" variant="danger"
                                        wire:click="deleteMessage({{ $message->id }})">Delete message</flux:button>
                                </div>
                            </div>
                        </flux:modal>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-zinc-400">No messages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4">
                {{ $messages->links() }}
            </div>
        </div>

        <div class="h-fit rounded-xl border border-zinc-200 bg-white p-5">
            @if ($openMessage)
                <div class="mb-3 flex items-start justify-between">
                    <div>
                        <p class="font-semibold text-zinc-900">{{ $openMessage->name }}</p>
                        <p class="text-xs text-zinc-500">{{ $openMessage->email }}</p>
                        @if ($openMessage->phone)
                            <p class="text-xs text-zinc-500">{{ $openMessage->phone }}</p>
                        @endif
                    </div>
                    <button wire:click="close" class="text-zinc-400 hover:text-zinc-700">
                        <flux:icon.x-mark class="size-4" />
                    </button>
                </div>

                <p class="mb-1 text-sm font-semibold text-zinc-700">{{ $openMessage->subject ?: '(No subject)' }}</p>
                <p class="mb-4 text-sm whitespace-pre-line text-zinc-600">{{ $openMessage->message }}</p>

                <a href="mailto:{{ $openMessage->email }}?subject=Re: {{ $openMessage->subject ?: 'Your message' }}"
                    class="mb-3 flex w-full items-center justify-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                    <flux:icon.chat-bubble-left-right class="size-4" />
                    Reply by Email
                </a>

                @if (!$openMessage->replied_at)
                    <button wire:click="markReplied({{ $openMessage->id }})"
                        class="w-full text-center text-sm font-medium text-teal-700 hover:underline">
                        Mark as Replied
                    </button>
                @else
                    <p class="text-center text-xs text-zinc-400">Replied
                        {{ $openMessage->replied_at->diffForHumans() }}</p>
                @endif
            @else
                <p class="text-center text-sm text-zinc-400">Select a message to view its details.</p>
            @endif
        </div>
    </div>
</div>
