@props([
    'title',
    'description',
    'routeName',
    'updated',
    'intro' => null,
])

{{--
    Shared layout for the policy pages (returns, terms, privacy): SEO meta,
    breadcrumbs, a table of contents built from each section's id, styled
    body copy and a contact box using the letterhead business details.
--}}
@php
    $business = \App\Support\Letterhead::details();
    $phone = $business['phone'];
    $policyLinks = [
        'returns' => 'Returns & Refunds',
        'terms' => 'Terms & Conditions',
        'privacy' => 'Privacy Policy',
        'cookies' => 'Cookie Policy',
    ];
@endphp

<div>
    <x-seo.meta
        :title="$title"
        :description="$description"
        :canonical="route($routeName)"
        :json-ld="[\App\Support\StructuredData::breadcrumbs([
            ['name' => 'Home', 'url' => route('home')],
            ['name' => $title, 'url' => route($routeName)],
        ])]" />

    <div class="bg-gradient-to-b from-teal-50 to-zinc-50">
        <div class="mx-auto max-w-3xl px-4 pt-8 pb-6">
            <nav aria-label="Breadcrumb" class="mb-4 text-sm text-zinc-500">
                <a href="{{ route('home') }}" wire:navigate class="hover:text-teal-700">Home</a>
                <span class="mx-1">/</span>
                <span class="text-zinc-700" aria-current="page">{{ $title }}</span>
            </nav>
            <h1 class="text-2xl font-bold text-zinc-900 sm:text-3xl">{{ $title }}</h1>
            <p class="mt-1 text-sm text-zinc-500">Last updated {{ $updated }}</p>
            @if ($intro)
                <p class="mt-4 text-zinc-600">{{ $intro }}</p>
            @endif

            <nav aria-label="Policies" class="no-scrollbar -mx-4 mt-5 flex gap-2 overflow-x-auto px-4 text-sm">
                @foreach ($policyLinks as $name => $label)
                    <a href="{{ route($name) }}" wire:navigate @if ($name === $routeName) aria-current="page" @endif
                        @class([
                            'shrink-0 rounded-full border px-3 py-1 transition',
                            'border-teal-600 bg-teal-600 text-white' => $name === $routeName,
                            'border-zinc-200 bg-white text-zinc-700 hover:border-teal-600 hover:text-teal-700' => $name !== $routeName,
                        ])>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-4 pb-10">
        <article
            class="rounded-2xl border border-zinc-200 bg-white p-5 text-[15px] leading-relaxed text-zinc-600 sm:p-8
                [&_a]:font-medium [&_a]:text-teal-700 [&_a:hover]:underline
                [&_h2]:mt-8 [&_h2]:mb-3 [&_h2]:scroll-mt-24 [&_h2]:text-lg [&_h2]:font-semibold [&_h2]:text-zinc-900 [&_h2:first-child]:mt-0
                [&_h3]:mt-5 [&_h3]:mb-2 [&_h3]:font-semibold [&_h3]:text-zinc-800
                [&_li]:pl-1 [&_ol]:list-decimal [&_ol]:space-y-1.5 [&_ol]:pl-5
                [&_p]:mb-3 [&_strong]:text-zinc-800
                [&_ul]:mb-3 [&_ul]:list-disc [&_ul]:space-y-1.5 [&_ul]:pl-5">
            {{ $slot }}
        </article>

        <section class="mt-6 flex flex-col gap-4 rounded-2xl bg-teal-600 p-5 text-white sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <h2 class="text-lg font-semibold">Questions about this policy?</h2>
                <p class="text-sm text-teal-50">Our customer care team is happy to help.</p>
            </div>
            <div class="flex flex-wrap gap-2 text-sm font-semibold">
                @if ($phone)
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-4 py-2 text-teal-700 hover:bg-teal-50">
                        <flux:icon.phone class="size-4" /> {{ $phone }}
                    </a>
                @endif
                <a href="{{ route('contact') }}" wire:navigate class="inline-flex items-center gap-1.5 rounded-xl border border-white/40 px-4 py-2 hover:bg-white/10">
                    <flux:icon.chat-bubble-left-right class="size-4" /> Contact us
                </a>
            </div>
        </section>
    </div>
</div>
