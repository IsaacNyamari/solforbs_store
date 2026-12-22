@props(['status'])

@php
    $colors = match ($status) {
        'pending', 'unknown', 'needs-attention' => 'bg-amber-100 text-amber-700',
        'processing', 'packaging', 'in_transit' => 'bg-blue-100 text-blue-700',
        'completed', 'delivered', 'paid', 'success', 'active', 'processed' => 'bg-green-100 text-green-700',
        'cancelled', 'failed', 'inactive', 'mismatch' => 'bg-red-100 text-red-700',
        'refunded', 'returned' => 'bg-purple-100 text-purple-700',
        default => 'bg-zinc-100 text-zinc-600',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold capitalize $colors"]) }}>
    {{ str_replace('_', ' ', $status) }}
</span>
