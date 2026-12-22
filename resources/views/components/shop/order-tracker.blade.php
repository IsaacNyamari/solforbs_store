@props(['order'])

@php
    $steps = [
        'processing' => ['Processing', 'cog-6-tooth', 'track-spin'],
        'packaging' => ['Packaging', 'shopping-bag', 'track-bag'],
        'in_transit' => ['In transit', 'truck', 'track-truck'],
        'delivered' => ['Delivered', 'home', 'track-pop'],
        'cancelled' => ['Cancelled', 'x-circle', 'track-shake'],
        'returned' => ['Returned', 'arrow-uturn-left', 'track-sway'],
        'refunded' => ['Refunded', 'banknotes', 'track-float'],
    ];

    $reached = $order->statusHistories()->oldest('id')->get()->keyBy('status');
    $main = ['processing', 'packaging', 'in_transit', 'delivered'];
    $status = $order->status;

    $returned = $status === 'returned' || ($status === 'refunded' && $reached->has('returned'));
    $cancelled = ! $returned && in_array($status, ['cancelled', 'refunded'], true);

    $path = match (true) {
        $returned => [...$main, 'returned', 'refunded'],
        $cancelled => [...array_filter($main, fn ($step) => $step === 'processing' || $reached->has($step)), 'cancelled', 'refunded'],
        default => $main,
    };

    $current = array_search($status, $path, true);
    $current = $current === false ? 0 : $current;
    $hasRefund = $order->refunds()->where('status', '!=', 'failed')->exists();
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border border-zinc-200 bg-white p-5']) }}>
    <ol class="flex flex-col gap-5 sm:flex-row sm:gap-0" aria-label="Order progress">
        @foreach (array_values($path) as $index => $key)
            @php
                [$label, $icon, $animation] = $steps[$key];
                $state = $index < $current ? 'done' : ($index === $current ? 'current' : 'upcoming');
                $alert = in_array($key, ['cancelled', 'returned'], true);
                $circle = match (true) {
                    $state === 'upcoming' => 'border-zinc-200 bg-white text-zinc-300',
                    $alert => 'border-red-500 bg-red-50 text-red-600',
                    $key === 'refunded' => 'border-purple-500 bg-purple-50 text-purple-600',
                    $state === 'done' => 'border-teal-600 bg-teal-600 text-white',
                    default => 'border-teal-600 bg-teal-50 text-teal-700',
                };
                $time = $state === 'upcoming' ? null : $reached->get($key)?->created_at;
            @endphp
            <li wire:key="track-{{ $order->id }}-{{ $key }}-{{ $state }}"
                class="relative flex items-center gap-3 sm:flex-1 sm:flex-col sm:gap-2 sm:text-center"
                @if ($state === 'current') aria-current="step" @endif>
                @if ($index > 0)
                    <span aria-hidden="true"
                        class="absolute -top-5 left-6 h-5 w-0.5 sm:top-6 sm:right-1/2 sm:left-auto sm:h-1 sm:w-full {{ $index <= $current ? ($index === $current ? 'track-flow' : 'bg-teal-600') : 'bg-zinc-200' }}"></span>
                @endif
                <span class="relative z-10 flex size-12 shrink-0 items-center justify-center rounded-full border-2 {{ $circle }} {{ $state === 'current' ? 'track-halo' : '' }}">
                    <flux:icon :name="$icon" class="size-6 {{ $state === 'current' ? $animation : '' }}" />
                </span>
                <span>
                    <span class="block text-sm font-semibold {{ $state === 'upcoming' ? 'text-zinc-400' : 'text-zinc-900' }}">{{ $label }}</span>
                    <span class="block text-xs text-zinc-500">
                        @if ($time)
                            {{ $time->format('d M, h:i A') }}
                        @elseif ($key === 'refunded' && $hasRefund)
                            Refund in progress
                        @elseif ($key === 'refunded')
                            Not refunded
                        @endif
                    </span>
                </span>
            </li>
        @endforeach
    </ol>
</div>
