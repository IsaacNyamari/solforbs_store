<?php # [BlazeFolded]:{flux::icon.x-mark}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/x-mark.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.chat-bubble-oval-left-ellipsis}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chat-bubble-oval-left-ellipsis.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.sparkles}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/sparkles.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.x-mark}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/x-mark.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.photo}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/photo.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.chevron-right}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/chevron-right.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.paper-airplane}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/paper-airplane.blade.php}:{1788798826} ?>
<?php

use App\Models\Category;
use App\Services\Assistant\ShoppingAssistant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Floating shopping assistant: shoppers describe what they want and get
 * product cards (from the store's own catalogue) that link to the product page.
 * Conversations live only in this component's state; nothing is stored.
 */
new class extends Component {
    private const MAX_MESSAGES = 20;

    /**
     * @var array<int, array{role: 'user'|'assistant', text: string, products: array<int, array<string, mixed>>}>
     */
    public array $messages = [];

    public string $message = '';

    public function send(?string $text = null): void
    {
        $assistant = app(ShoppingAssistant::class);
        $text = trim(Str::limit(strip_tags($text ?? $this->message), 300, ''));
        $this->message = '';

        if ($text === '') {
            return;
        }

        // Switched off from the admin dashboard while this chat was open.
        if (! ShoppingAssistant::isEnabled()) {
            $this->messages[] = ['role' => 'user', 'text' => $text, 'products' => []];
            $this->messages[] = ['role' => 'assistant', 'text' => 'The shopping assistant is currently unavailable. You can still use the search bar at the top of the page.', 'products' => []];
            $this->trimHistory();

            return;
        }

        $key = 'shop-assistant:' . (auth()->id() ?? session()->getId() . '|' . request()->ip());

        if (RateLimiter::tooManyAttempts($key . ':minute', 8) || RateLimiter::tooManyAttempts($key . ':hour', 60)) {
            $this->messages[] = ['role' => 'user', 'text' => $text, 'products' => []];
            $this->messages[] = ['role' => 'assistant', 'text' => 'You are sending messages very quickly. Please wait a moment and try again.', 'products' => []];
            $this->trimHistory();

            return;
        }

        RateLimiter::hit($key . ':minute', 60);
        RateLimiter::hit($key . ':hour', 3600);

        $history = collect($this->messages)->map(fn (array $turn) => ['role' => $turn['role'], 'text' => $turn['text']])->all();
        $response = $assistant->respond($text, $history);

        $this->messages[] = ['role' => 'user', 'text' => $text, 'products' => []];
        $this->messages[] = ['role' => 'assistant', 'text' => $response['reply'], 'products' => $response['products']];
        $this->trimHistory();
    }

    public function clear(): void
    {
        $this->reset('messages', 'message');
    }

    protected function trimHistory(): void
    {
        $this->messages = array_values(array_slice($this->messages, -self::MAX_MESSAGES));
    }

    public function with(): array
    {
        return [
            'suggestions' => Cache::remember('assistant:suggestions', 3600, fn () => Category::query()
                ->whereHas('allProducts', fn ($query) => $query->active())
                ->withCount('allProducts')
                ->orderByDesc('all_products_count')
                ->limit(3)
                ->pluck('name')
                ->all()),
        ];
    }
};
?>

<div x-data="{
        open: false,
        pending: '',
        teaser: false,
        seen: (() => { try { return sessionStorage.getItem('assistant-seen') === '1' } catch (e) { return false } })(),
        markSeen() { this.seen = true; this.teaser = false; try { sessionStorage.setItem('assistant-seen', '1') } catch (e) {} },
        openChat() { this.open = true; this.markSeen(); this.$nextTick(() => this.$refs.input.focus()) },
        ask(text) { this.open = true; this.markSeen(); if (this.pending) return; this.pending = text; this.$wire.send(text).then(() => this.pending = '') },
    }"
    x-init="if (! seen) setTimeout(() => { if (! open && ! seen) teaser = true }, 2500)"
    x-on:keydown.escape.window="open = false" class="print:hidden">
    
    <div x-show="teaser && ! open" x-cloak x-transition.opacity.duration.200ms
        class="fixed right-4 bottom-48 z-40 flex w-64 flex-col items-end gap-2 md:right-6 md:bottom-28">
        <div class="relative w-full rounded-2xl bg-white px-4 py-3 pr-8 text-sm text-zinc-800 shadow-lg ring-1 ring-zinc-200">
            <span aria-hidden="true">👋</span> Hi! What are you looking for today?
            <button type="button" x-on:click="markSeen()" aria-label="Dismiss"
                class="absolute top-1.5 right-1.5 rounded-full p-1 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-600">
                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-3.5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            </button>
        </div>
        <button type="button" x-on:click="openChat()"
            class="rounded-full border border-teal-600 bg-white px-4 py-1.5 text-sm font-medium text-teal-700 shadow-sm hover:bg-teal-50">Find a product</button>
        <button type="button" x-on:click="ask('How much is delivery?')"
            class="rounded-full border border-teal-600 bg-white px-4 py-1.5 text-sm font-medium text-teal-700 shadow-sm hover:bg-teal-50">Delivery fees</button>
        <button type="button" x-on:click="ask('How do I pay?')"
            class="rounded-full border border-teal-600 bg-white px-4 py-1.5 text-sm font-medium text-teal-700 shadow-sm hover:bg-teal-50">How do I pay?</button>
    </div>

    
    <button type="button" x-show="! open" x-on:click="openChat()"
        aria-label="Open shopping assistant" aria-haspopup="dialog"
        class="fixed right-4 bottom-28 z-40 flex size-14 items-center justify-center rounded-full bg-teal-600 text-white shadow-lg ring-4 ring-white transition hover:scale-105 hover:bg-teal-700 sm:size-16 md:right-6 md:bottom-6">
        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-7 sm:size-8" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path fill-rule="evenodd" d="M4.804 21.644A6.707 6.707 0 0 0 6 21.75a6.721 6.721 0 0 0 3.583-1.029c.774.182 1.584.279 2.417.279 5.322 0 9.75-3.97 9.75-9 0-5.03-4.428-9-9.75-9s-9.75 3.97-9.75 9c0 2.409 1.025 4.587 2.674 6.192.232.226.277.428.254.543a3.73 3.73 0 0 1-.814 1.686.75.75 0 0 0 .44 1.223ZM8.25 10.875a1.125 1.125 0 1 0 0 2.25 1.125 1.125 0 0 0 0-2.25ZM10.875 12a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Zm4.875-1.125a1.125 1.125 0 1 0 0 2.25 1.125 1.125 0 0 0 0-2.25Z" clip-rule="evenodd"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
        <span x-show="! seen" x-cloak aria-hidden="true"
            class="absolute -top-1 -right-1 flex size-5 items-center justify-center rounded-full bg-red-600 text-[11px] font-bold text-white ring-2 ring-white">1</span>
    </button>

    
    <div x-show="open" x-cloak x-transition.opacity.duration.150ms role="dialog" aria-modal="false" aria-label="Shopping assistant"
        class="fixed inset-0 z-50 flex flex-col bg-white sm:inset-auto sm:right-6 sm:bottom-6 sm:h-[min(640px,calc(100vh-3rem))] sm:w-[400px] sm:rounded-2xl sm:border sm:border-zinc-200 sm:shadow-2xl">
        <header class="flex items-center justify-between gap-3 border-b border-zinc-200 px-4 py-3">
            <div class="flex items-center gap-2.5">
                <span class="flex size-9 items-center justify-center rounded-full bg-teal-600 text-white">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                </span>
                <div>
                    <p class="text-sm font-bold text-zinc-900">Shopping assistant</p>
                    <p class="text-xs text-zinc-500">Search products and prices</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($messages !== []): ?>
                    <button type="button" wire:click="clear" class="rounded-lg px-2 py-1 text-xs text-zinc-500 hover:bg-zinc-100 hover:text-zinc-700">New chat</button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <button type="button" x-on:click="open = false" aria-label="Close shopping assistant"
                    class="rounded-lg p-1.5 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-800">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                </button>
            </div>
        </header>

        <div x-ref="log" aria-live="polite" class="flex-1 space-y-3 overflow-y-auto bg-zinc-50 px-4 py-4"
            x-effect="pending; $nextTick(() => $refs.log.scrollTop = $refs.log.scrollHeight)">
            
            <div class="flex">
                <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-white px-3.5 py-2.5 text-sm text-zinc-800 shadow-sm ring-1 ring-zinc-200">
                    Hi! Tell me what you're looking for, like a product name, brand or budget, and I'll show you what we have with prices.
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($messages === [] && $suggestions !== []): ?>
                <div class="flex flex-wrap gap-2" x-show="! pending">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $suggestions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suggestion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button type="button" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'suggestion-'.e($loop->index).''; ?>wire:key="suggestion-<?php echo e($loop->index); ?>"
                            x-on:click="pending = <?php echo \Illuminate\Support\Js::from($suggestion)->toHtml() ?>; $wire.send(<?php echo \Illuminate\Support\Js::from($suggestion)->toHtml() ?>).then(() => pending = '')"
                            class="rounded-full border border-teal-200 bg-white px-3 py-1.5 text-xs font-medium text-teal-700 hover:bg-teal-50">
                            <?php echo e($suggestion); ?>

                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $turn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($turn['role'] === 'user'): ?>
                    <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'assistant-msg-'.e($index).''; ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'assistant-msg-'.e($index).''; ?>wire:key="assistant-msg-<?php echo e($index); ?>" class="flex justify-end">
                        <div class="max-w-[85%] rounded-2xl rounded-tr-sm bg-teal-600 px-3.5 py-2.5 text-sm break-words text-white"><?php echo e($turn['text']); ?></div>
                    </div>
                <?php else: ?>
                    <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'assistant-msg-'.e($index).''; ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'assistant-msg-'.e($index).''; ?>wire:key="assistant-msg-<?php echo e($index); ?>" class="space-y-2">
                        <div class="flex">
                            <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-white px-3.5 py-2.5 text-sm break-words text-zinc-800 shadow-sm ring-1 ring-zinc-200"><?php echo e($turn['text']); ?></div>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($turn['products'] !== []): ?>
                            <ul class="space-y-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $turn['products']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <li <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'assistant-card-'.e($index).'-'.e($card['id']).''; ?>wire:key="assistant-card-<?php echo e($index); ?>-<?php echo e($card['id']); ?>">
                                        <a href="<?php echo e($card['url']); ?>" wire:navigate
                                            class="flex items-center gap-3 rounded-xl bg-white p-2.5 shadow-sm ring-1 ring-zinc-200 transition hover:ring-teal-500">
                                            <span class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-zinc-50">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($card['image']): ?>
                                                    <img src="<?php echo e($card['image']); ?>" alt="" loading="lazy" class="h-full w-full object-contain p-1" />
                                                <?php else: ?>
                                                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-6 text-zinc-300" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="line-clamp-2 text-sm font-medium text-zinc-900"><?php echo e($card['name']); ?></span>
                                                <span class="mt-1 flex flex-wrap items-baseline gap-x-2">
                                                    <span class="text-sm font-bold text-teal-700"><?php echo e($card['price']); ?></span>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($card['regular_price']): ?>
                                                        <span class="text-xs text-zinc-400 line-through"><span class="sr-only">Was</span><?php echo e($card['regular_price']); ?></span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </span>
                                                <span class="text-xs <?php echo e($card['in_stock'] ? 'text-green-700' : 'text-red-600'); ?>"><?php echo e($card['in_stock'] ? 'In stock' : 'Out of stock'); ?></span>
                                            </span>
                                            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 shrink-0 text-zinc-400" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                        </a>
                                    </li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </ul>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            
            <template x-if="pending">
                <div class="space-y-3">
                    <div class="flex justify-end">
                        <div class="max-w-[85%] rounded-2xl rounded-tr-sm bg-teal-600 px-3.5 py-2.5 text-sm break-words text-white" x-text="pending"></div>
                    </div>
                    <div class="flex" aria-label="Assistant is typing">
                        <div class="flex gap-1 rounded-2xl rounded-tl-sm bg-white px-4 py-3 shadow-sm ring-1 ring-zinc-200">
                            <span class="size-2 animate-bounce rounded-full bg-zinc-400 [animation-delay:-0.3s]"></span>
                            <span class="size-2 animate-bounce rounded-full bg-zinc-400 [animation-delay:-0.15s]"></span>
                            <span class="size-2 animate-bounce rounded-full bg-zinc-400"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <form class="border-t border-zinc-200 p-3"
            x-on:submit.prevent="if (pending || ! $wire.message.trim()) return; pending = $wire.message; $wire.message = ''; $wire.send(pending).then(() => pending = '')">
            <div class="flex items-center gap-2">
                <label for="shop-assistant-input" class="sr-only">Ask about a product</label>
                <input id="shop-assistant-input" x-ref="input" type="text" wire:model="message" maxlength="300" autocomplete="off"
                    placeholder="e.g. WiFi router under 5,000"
                    class="min-w-0 flex-1 rounded-full border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
                <button type="submit" x-bind:disabled="!! pending" aria-label="Send"
                    class="flex size-10 shrink-0 items-center justify-center rounded-full bg-teal-600 text-white hover:bg-teal-700 disabled:opacity-60">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" x-show="! pending" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                    <svg x-show="pending" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </button>
            </div>
            <p class="mt-1.5 text-center text-[10px] text-zinc-400">AI-assisted search. Prices and stock come from our store.</p>
        </form>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/components/⚡shop-assistant.blade.php ENDPATH**/ ?>