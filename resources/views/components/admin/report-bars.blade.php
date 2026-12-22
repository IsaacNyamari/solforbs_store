@props(['title', 'rows', 'empty' => 'No sales in this period.'])

{{-- Horizontal bars: each row is ['label' => string, 'value' => number, 'display' => string]. --}}
@php
    $max = max(1, collect($rows)->max('value'));
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border border-zinc-200 bg-white p-5']) }}>
    <h2 class="mb-4 font-bold text-zinc-900">{{ $title }}</h2>

    @forelse ($rows as $row)
        <div class="mb-3 last:mb-0">
            <div class="mb-1 flex justify-between gap-3 text-sm">
                <span class="truncate text-zinc-700">{{ $row['label'] }}</span>
                <span class="shrink-0 font-medium text-zinc-900">{{ $row['display'] }}</span>
            </div>
            <div class="h-2 w-full rounded-full bg-zinc-100">
                <div class="h-2 rounded-full bg-teal-600" style="width: {{ $row['value'] / $max * 100 }}%"></div>
            </div>
        </div>
    @empty
        <p class="py-6 text-center text-sm text-zinc-400">{{ $empty }}</p>
    @endforelse
</div>
