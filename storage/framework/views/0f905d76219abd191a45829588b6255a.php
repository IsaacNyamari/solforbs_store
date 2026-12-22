<?php # [BlazeFolded]:{flux::button}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/button/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::modal.trigger}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/modal/trigger.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::heading}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/heading.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::text}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/text.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::spacer}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/spacer.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::button}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/button/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::modal.close}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/modal/close.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::button}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/button/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::modal}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/modal/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.x-mark}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/x-mark.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.chat-bubble-left-right}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chat-bubble-left-right.blade.php}:{1788798826} ?>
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
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                <span
                    class="ml-2 rounded-full bg-orange-500 px-2 py-0.5 text-xs font-bold text-white"><?php echo e($unreadCount); ?>

                    new</span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'admin-message-'.e($message->id).''; ?>wire:key="admin-message-<?php echo e($message->id); ?>"
                            class="<?php echo e($message->is_read ? '' : 'bg-teal-50/50 font-medium'); ?> hover:bg-zinc-50">
                            <td class="px-4 py-3">
                                <?php echo e($message->name); ?>

                                <div class="text-xs text-zinc-400"><?php echo e($message->email); ?></div>
                            </td>
                            <td class="px-4 py-3 text-zinc-600"><?php echo e($message->subject ?: '(No subject)'); ?></td>
                            <td class="px-4 py-3 text-zinc-500"><?php echo e($message->created_at->format('d M Y')); ?></td>
                            <td class="px-4 py-3 text-right">
                                <button wire:click="open(<?php echo e($message->id); ?>)"
                                    class="font-medium text-teal-700 hover:underline">
                                    <?php echo e($openMessageId === $message->id ? 'Viewing' : 'View'); ?>

                                </button>
                                <?php ob_start(); ?><div
    class="contents"
    x-data
    x-on:click="$el.querySelector('button[disabled]') || $dispatch('modal-show', { name: 'delete-message-<?php echo e($message->id); ?>' })"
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
         data-modal="delete-message-<?php echo e($message->id); ?>"                         <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'delete-message-'.e($message->id),
); ?>
        x-data="fluxModal(<?php echo \Illuminate\Support\Js::from($scope['name'])->toHtml() ?>, <?php echo \Illuminate\Support\Js::from(isset($__livewire) ? $__livewire->getId() : null)->toHtml() ?>)"
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        x-on:modal-show.document="handleShow($event)"
        x-on:modal-close.document="handleClose($event)"
    >
                    <?php ob_start(); ?>
                            <div class="space-y-6">
                                <div>
                                    <?php ob_start(); ?><div class="font-medium [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white text-base [&amp;:has(+[data-flux-subheading])]:mb-2 [[data-flux-subheading]+&amp;]:mt-2" data-flux-heading><?php ob_start(); ?>Delete message?<?php echo trim(ob_get_clean()); ?></div>
<?php echo ltrim(ob_get_clean()); ?>

                                    <?php ob_start(); ?><p class="[:where(&amp;)]:font-normal [:where(&amp;)]:text-sm [:where(&amp;)]:text-zinc-500 [:where(&amp;)]:dark:text-white/70 mt-2" data-flux-text ><?php ob_start(); ?>
                                        You're about to delete this message.<br>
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

                                    <?php ob_start(); ?><button type="submit" class="relative items-center font-medium justify-center whitespace-nowrap disabled:opacity-50 dark:disabled:opacity-50 disabled:cursor-default disabled:pointer-events-none disabled:shadow-none justify-center h-10 text-sm rounded-lg gap-2 ps-4 pe-4 inline-flex  bg-red-500 hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-500 text-white  shadow-[inset_0px_1px_var(--color-red-500),inset_0px_2px_--theme(--color-white/.15)] dark:shadow-none [[data-flux-button-group]_&amp;]:border-e [:is([data-flux-button-group]&gt;&amp;:last-child,_[data-flux-button-group]_:last-child&gt;&amp;)]:border-e-0 [[data-flux-button-group]_&amp;]:border-red-600 dark:[[data-flux-button-group]_&amp;]:border-red-900/25 *:transition-opacity [&amp;[disabled]&gt;:not([data-flux-loading-indicator])]:opacity-0 [&amp;[disabled]&gt;[data-flux-loading-indicator]]:opacity-100 [&amp;[disabled]]:pointer-events-none" data-flux-button="data-flux-button" data-flux-group-target="data-flux-group-target" wire:click="deleteMessage(<?php echo e($message->id); ?>)">
        <div class="absolute inset-0 flex items-center justify-center opacity-0" data-flux-loading-indicator>
                <svg class="shrink-0 [:where(&amp;)]:size-4 animate-spin" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true" data-slot="icon">
    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
</svg>
                    </div>
        
        
                    
            
            <span><?php ob_start(); ?>Delete message<?php echo trim(ob_get_clean()); ?></span>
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
                            <td colspan="4" class="px-4 py-10 text-center text-zinc-400">No messages found.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>

            <div class="p-4">
                <?php echo e($messages->links()); ?>

            </div>
        </div>

        <div class="h-fit rounded-xl border border-zinc-200 bg-white p-5">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($openMessage): ?>
                <div class="mb-3 flex items-start justify-between">
                    <div>
                        <p class="font-semibold text-zinc-900"><?php echo e($openMessage->name); ?></p>
                        <p class="text-xs text-zinc-500"><?php echo e($openMessage->email); ?></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($openMessage->phone): ?>
                            <p class="text-xs text-zinc-500"><?php echo e($openMessage->phone); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <button wire:click="close" class="text-zinc-400 hover:text-zinc-700">
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                    </button>
                </div>

                <p class="mb-1 text-sm font-semibold text-zinc-700"><?php echo e($openMessage->subject ?: '(No subject)'); ?></p>
                <p class="mb-4 text-sm whitespace-pre-line text-zinc-600"><?php echo e($openMessage->message); ?></p>

                <a href="mailto:<?php echo e($openMessage->email); ?>?subject=Re: <?php echo e($openMessage->subject ?: 'Your message'); ?>"
                    class="mb-3 flex w-full items-center justify-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                    Reply by Email
                </a>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$openMessage->replied_at): ?>
                    <button wire:click="markReplied(<?php echo e($openMessage->id); ?>)"
                        class="w-full text-center text-sm font-medium text-teal-700 hover:underline">
                        Mark as Replied
                    </button>
                <?php else: ?>
                    <p class="text-center text-xs text-zinc-400">Replied
                        <?php echo e($openMessage->replied_at->diffForHumans()); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php else: ?>
                <p class="text-center text-sm text-zinc-400">Select a message to view its details.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡messages.blade.php ENDPATH**/ ?>