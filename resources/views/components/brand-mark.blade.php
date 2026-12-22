{{-- The store's square mark: the uploaded site icon, or the first letter of the store name. --}}
@props(['rounded' => 'rounded-lg'])

@if ($iconUrl = \App\Support\SiteIdentity::iconUrl(192))
    <img src="{{ $iconUrl }}" alt="" {{ $attributes->class(['shrink-0 object-contain', $rounded]) }} />
@else
    <span {{ $attributes->class(['flex shrink-0 items-center justify-center bg-teal-600 text-sm font-bold text-white', $rounded]) }}>{{ Str::upper(Str::substr(config('app.name'), 0, 1)) }}</span>
@endif
