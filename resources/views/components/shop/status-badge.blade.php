@props(['status'])

@php
    $colors = match ($status) {
        'pending' => 'bg-amber-100 text-amber-700',
        'processing' => 'bg-blue-100 text-blue-700',
        'completed', 'paid', 'success', 'active' => 'bg-green-100 text-green-700',
        'cancelled', 'failed', 'inactive' => 'bg-red-100 text-red-700',
        'refunded' => 'bg-purple-100 text-purple-700',
        default => 'bg-zinc-100 text-zinc-600',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold capitalize $colors"]) }}>
    {{ $status }}
</span>
