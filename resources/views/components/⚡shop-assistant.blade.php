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
    {{-- Greeting bubble with quick replies (once per browsing session) --}}
    <div x-show="teaser && ! open" x-cloak x-transition.opacity.duration.200ms
        class="fixed right-4 bottom-48 z-40 flex w-64 flex-col items-end gap-2 md:right-6 md:bottom-28">
        <div class="relative w-full rounded-2xl bg-white px-4 py-3 pr-8 text-sm text-zinc-800 shadow-lg ring-1 ring-zinc-200">
            <span aria-hidden="true">👋</span> Hi! What are you looking for today?
            <button type="button" x-on:click="markSeen()" aria-label="Dismiss"
                class="absolute top-1.5 right-1.5 rounded-full p-1 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-600">
                <flux:icon.x-mark class="size-3.5" />
            </button>
        </div>
        <button type="button" x-on:click="openChat()"
            class="rounded-full border border-teal-600 bg-white px-4 py-1.5 text-sm font-medium text-teal-700 shadow-sm hover:bg-teal-50">Find a product</button>
        <button type="button" x-on:click="ask('How much is delivery?')"
            class="rounded-full border border-teal-600 bg-white px-4 py-1.5 text-sm font-medium text-teal-700 shadow-sm hover:bg-teal-50">Delivery fees</button>
        <button type="button" x-on:click="ask('How do I pay?')"
            class="rounded-full border border-teal-600 bg-white px-4 py-1.5 text-sm font-medium text-teal-700 shadow-sm hover:bg-teal-50">How do I pay?</button>
    </div>

    {{-- Launcher --}}
    <button type="button" x-show="! open" x-on:click="openChat()"
        aria-label="Open shopping assistant" aria-haspopup="dialog"
        class="fixed right-4 bottom-28 z-40 flex size-14 items-center justify-center rounded-full bg-teal-600 text-white shadow-lg ring-4 ring-white transition hover:scale-105 hover:bg-teal-700 sm:size-16 md:right-6 md:bottom-6">
        <flux:icon.chat-bubble-oval-left-ellipsis variant="solid" class="size-7 sm:size-8" />
        <span x-show="! seen" x-cloak aria-hidden="true"
            class="absolute -top-1 -right-1 flex size-5 items-center justify-center rounded-full bg-red-600 text-[11px] font-bold text-white ring-2 ring-white">1</span>
    </button>

    {{-- Panel --}}
    <div x-show="open" x-cloak x-transition.opacity.duration.150ms role="dialog" aria-modal="false" aria-label="Shopping assistant"
        class="fixed inset-0 z-50 flex flex-col bg-white sm:inset-auto sm:right-6 sm:bottom-6 sm:h-[min(640px,calc(100vh-3rem))] sm:w-[400px] sm:rounded-2xl sm:border sm:border-zinc-200 sm:shadow-2xl">
        <header class="flex items-center justify-between gap-3 border-b border-zinc-200 px-4 py-3">
            <div class="flex items-center gap-2.5">
                <span class="flex size-9 items-center justify-center rounded-full bg-teal-600 text-white">
                    <flux:icon.sparkles class="size-5" />
                </span>
                <div>
                    <p class="text-sm font-bold text-zinc-900">Shopping assistant</p>
                    <p class="text-xs text-zinc-500">Search products and prices</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                @if ($messages !== [])
                    <button type="button" wire:click="clear" class="rounded-lg px-2 py-1 text-xs text-zinc-500 hover:bg-zinc-100 hover:text-zinc-700">New chat</button>
                @endif
                <button type="button" x-on:click="open = false" aria-label="Close shopping assistant"
                    class="rounded-lg p-1.5 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-800">
                    <flux:icon.x-mark class="size-5" />
                </button>
            </div>
        </header>

        <div x-ref="log" aria-live="polite" class="flex-1 space-y-3 overflow-y-auto bg-zinc-50 px-4 py-4"
            x-effect="pending; $nextTick(() => $refs.log.scrollTop = $refs.log.scrollHeight)">
            {{-- Welcome --}}
            <div class="flex">
                <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-white px-3.5 py-2.5 text-sm text-zinc-800 shadow-sm ring-1 ring-zinc-200">
                    Hi! Tell me what you're looking for, like a product name, brand or budget, and I'll show you what we have with prices.
                </div>
            </div>

            @if ($messages === [] && $suggestions !== [])
                <div class="flex flex-wrap gap-2" x-show="! pending">
                    @foreach ($suggestions as $suggestion)
                        <button type="button" wire:key="suggestion-{{ $loop->index }}"
                            x-on:click="pending = @js($suggestion); $wire.send(@js($suggestion)).then(() => pending = '')"
                            class="rounded-full border border-teal-200 bg-white px-3 py-1.5 text-xs font-medium text-teal-700 hover:bg-teal-50">
                            {{ $suggestion }}
                        </button>
                    @endforeach
                </div>
            @endif

            @foreach ($messages as $index => $turn)
                @if ($turn['role'] === 'user')
                    <div wire:key="assistant-msg-{{ $index }}" class="flex justify-end">
                        <div class="max-w-[85%] rounded-2xl rounded-tr-sm bg-teal-600 px-3.5 py-2.5 text-sm break-words text-white">{{ $turn['text'] }}</div>
                    </div>
                @else
                    <div wire:key="assistant-msg-{{ $index }}" class="space-y-2">
                        <div class="flex">
                            <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-white px-3.5 py-2.5 text-sm break-words text-zinc-800 shadow-sm ring-1 ring-zinc-200">{{ $turn['text'] }}</div>
                        </div>

                        @if ($turn['products'] !== [])
                            <ul class="space-y-2">
                                @foreach ($turn['products'] as $card)
                                    <li wire:key="assistant-card-{{ $index }}-{{ $card['id'] }}">
                                        <a href="{{ $card['url'] }}" wire:navigate
                                            class="flex items-center gap-3 rounded-xl bg-white p-2.5 shadow-sm ring-1 ring-zinc-200 transition hover:ring-teal-500">
                                            <span class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-zinc-50">
                                                @if ($card['image'])
                                                    <img src="{{ $card['image'] }}" alt="" loading="lazy" class="h-full w-full object-contain p-1" />
                                                @else
                                                    <flux:icon.photo class="size-6 text-zinc-300" />
                                                @endif
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="line-clamp-2 text-sm font-medium text-zinc-900">{{ $card['name'] }}</span>
                                                <span class="mt-1 flex flex-wrap items-baseline gap-x-2">
                                                    <span class="text-sm font-bold text-teal-700">{{ $card['price'] }}</span>
                                                    @if ($card['regular_price'])
                                                        <span class="text-xs text-zinc-400 line-through"><span class="sr-only">Was</span>{{ $card['regular_price'] }}</span>
                                                    @endif
                                                </span>
                                                <span class="text-xs {{ $card['in_stock'] ? 'text-green-700' : 'text-red-600' }}">{{ $card['in_stock'] ? 'In stock' : 'Out of stock' }}</span>
                                            </span>
                                            <flux:icon.chevron-right class="size-4 shrink-0 text-zinc-400" />
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            @endforeach

            {{-- Optimistic bubble + typing indicator while waiting for a reply --}}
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
                    <flux:icon.paper-airplane x-show="! pending" class="size-4" />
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
