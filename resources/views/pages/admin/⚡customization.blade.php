<?php

use App\Models\Category;
use App\Models\Setting;
use App\Support\SiteContent;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Customize Store')] class extends Component {
    public string $activeSection = 'promo';

    public string $promoBarText = '';

    public string $contactPhone = '';

    public string $heroBadgeText = '';

    public string $heroTitle = '';

    public string $heroSubtitle = '';

    public string $heroButtonText = '';

    public string $footerDescription = '';

    public string $footerHours = '';

    public string $footerWeAcceptText = '';

    public string $footerCopyrightText = '';

    public string $categoryDescriptionTemplate = '';

    public string $allProductsDescription = '';

    /**
     * @return array<string, array{label: string, icon: string, description: string}>
     */
    public function sections(): array
    {
        return [
            'promo' => ['label' => 'Promo Bar', 'icon' => 'speaker-wave', 'description' => 'The announcement strip shown above the header on every page.'],
            'hero' => ['label' => 'Homepage Hero', 'icon' => 'photo', 'description' => 'The large banner at the top of the homepage.'],
            'footer' => ['label' => 'Footer', 'icon' => 'document-text', 'description' => 'Store description, contact details and copyright shown in the footer.'],
            'category' => ['label' => 'Category Pages', 'icon' => 'tag', 'description' => 'Fallback text shown when a category has no imported description.'],
        ];
    }

    public function mount(): void
    {
        $this->promoBarText = SiteContent::get('promo_bar_text', 'Free Delivery in Nairobi on Orders of KES 5,000+ · Pay Securely with Paystack');

        $this->contactPhone = SiteContent::get('contact_phone', config('shop.contact_phone'));

        $this->heroBadgeText = SiteContent::get('hero_badge_text', 'Legendary Tech Deals');
        $this->heroTitle = SiteContent::get('hero_title', 'Genuine Electronics & Gadgets, Delivered Fast Across Kenya');
        $this->heroSubtitle = SiteContent::get('hero_subtitle', 'Routers, MiFi devices, laptops, accessories and more — all backed by our value promise and secure Paystack checkout.');
        $this->heroButtonText = SiteContent::get('hero_button_text', 'Shop All Products');

        $this->footerDescription = SiteContent::get('footer_description', 'Your trusted online destination for genuine electronics, gadgets and accessories in Kenya.');
        $this->footerHours = SiteContent::get('footer_hours', 'Mon - Sat, 8am - 6pm');
        $this->footerWeAcceptText = SiteContent::get('footer_we_accept_text', 'Secure payments powered by Paystack');
        $this->footerCopyrightText = SiteContent::get('footer_copyright_text', '© {year} {store}. All rights reserved.');

        $this->categoryDescriptionTemplate = SiteContent::get('category_description_template', 'Shop {category} in Kenya. Genuine products, competitive prices, fast delivery and secure Paystack checkout at {store}.');
        $this->allProductsDescription = SiteContent::get('all_products_description', 'Browse the full catalogue of genuine electronics, gadgets and accessories in Kenya with fast delivery and secure Paystack checkout.');

        $this->refreshDraft();
    }

    protected function rules(): array
    {
        return [
            'promoBarText' => ['required', 'string', 'max:255'],

            'contactPhone' => ['required', 'string', 'max:30'],

            'heroBadgeText' => ['required', 'string', 'max:100'],
            'heroTitle' => ['required', 'string', 'max:255'],
            'heroSubtitle' => ['required', 'string', 'max:500'],
            'heroButtonText' => ['required', 'string', 'max:50'],

            'footerDescription' => ['required', 'string', 'max:255'],
            'footerHours' => ['required', 'string', 'max:100'],
            'footerWeAcceptText' => ['required', 'string', 'max:100'],
            'footerCopyrightText' => ['required', 'string', 'max:255'],

            'categoryDescriptionTemplate' => ['required', 'string', 'max:500'],
            'allProductsDescription' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string|null>
     */
    protected function settingValues(): array
    {
        return [
            'promo_bar_text' => $this->promoBarText,

            'contact_phone' => $this->contactPhone,

            'hero_badge_text' => $this->heroBadgeText,
            'hero_title' => $this->heroTitle,
            'hero_subtitle' => $this->heroSubtitle,
            'hero_button_text' => $this->heroButtonText,

            'footer_description' => $this->footerDescription,
            'footer_hours' => $this->footerHours,
            'footer_we_accept_text' => $this->footerWeAcceptText,
            'footer_copyright_text' => $this->footerCopyrightText,

            'category_description_template' => $this->categoryDescriptionTemplate,
            'all_products_description' => $this->allProductsDescription,
        ];
    }

    protected function refreshDraft(): void
    {
        session(['customizer_draft' => $this->settingValues()]);
    }

    public function updated(string $property): void
    {
        $this->refreshDraft();
    }

    public function setActiveSection(string $section): void
    {
        if (array_key_exists($section, $this->sections())) {
            $this->activeSection = $section;
        }
    }

    public function save(): void
    {
        $this->validate();

        Setting::setMany($this->settingValues());

        $this->refreshDraft();

        Flux::toast(variant: 'success', text: 'Store appearance published.');
    }

    public function resetToDefaults(): void
    {
        Setting::query()
            ->whereIn('key', ['promo_bar_text', 'contact_phone', 'hero_badge_text', 'hero_title', 'hero_subtitle', 'hero_button_text', 'hero_image_url', 'footer_description', 'footer_hours', 'footer_we_accept_text', 'footer_copyright_text', 'category_description_template', 'all_products_description'])
            ->delete();

        $this->mount();

        Flux::toast(variant: 'success', text: 'Reset to default appearance.');
    }

    public function with(): array
    {
        $previewCategorySlug = Category::query()->topLevel()->whereHas('products')->value('slug') ?? Category::query()->topLevel()->value('slug');

        $baseUrl = $this->activeSection === 'category' && $previewCategorySlug ? route('shop.category', $previewCategorySlug) : route('home');

        return [
            'previewUrl' => $baseUrl . '?customize_preview=1&t=' . str_replace('.', '', microtime(true)),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Customize Store</h1>
            <p class="text-sm text-zinc-500">Edit your site section by section and watch the live preview update.</p>
        </div>

        <div class="flex items-center gap-3">
            <x-confirm-modal name="reset-customization" action="resetToDefaults" title="Reset to defaults?" confirm="Reset" text="Every customized section goes back to its default text.">
                <button type="button"
                    class="text-sm font-medium text-zinc-500 hover:text-red-600">
                    Reset to Defaults
                </button>
            </x-confirm-modal>
            <button type="button" wire:click="save"
                class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">
                Publish Changes
            </button>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[22rem_1fr]">
        {{-- Sidebar: WordPress-style sections --}}
        <div class="space-y-2">
            @foreach ($this->sections() as $key => $section)
                <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white">
                    <button type="button" wire:click="setActiveSection('{{ $key }}')"
                        class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left hover:bg-zinc-50">
                        <span class="flex items-center gap-3">
                            <span
                                class="flex size-9 shrink-0 items-center justify-center rounded-lg {{ $activeSection === $key ? 'bg-teal-600 text-white' : 'bg-zinc-100 text-zinc-500' }}">
                                @switch($section['icon'])
                                    @case('speaker-wave')
                                        <flux:icon.speaker-wave class="size-5" />
                                    @break

                                    @case('photo')
                                        <flux:icon.photo class="size-5" />
                                    @break

                                    @case('document-text')
                                        <flux:icon.document-text class="size-5" />
                                    @break

                                    @case('tag')
                                        <flux:icon.tag class="size-5" />
                                    @break
                                @endswitch
                            </span>
                            <span>
                                <span class="block text-sm font-semibold text-zinc-900">{{ $section['label'] }}</span>
                                <span class="block text-xs text-zinc-400">{{ $section['description'] }}</span>
                            </span>
                        </span>
                        <flux:icon.chevron-right
                            class="size-4 shrink-0 text-zinc-400 {{ $activeSection === $key ? 'rotate-90' : '' }}" />
                    </button>

                    @if ($activeSection === $key)
                        <div class="space-y-4 border-t border-zinc-100 px-4 py-4">
                            @switch($key)
                                @case('promo')
                                    <flux:input wire:model.live.debounce.500ms="promoBarText" label="Promo Bar Text" />
                                @break

                                @case('hero')
                                    <flux:input wire:model.live.debounce.500ms="heroBadgeText" label="Badge Text" />
                                    <flux:input wire:model.live.debounce.500ms="heroTitle" label="Title" />
                                    <flux:textarea wire:model.live.debounce.500ms="heroSubtitle" label="Subtitle"
                                        rows="3" />
                                    <flux:input wire:model.live.debounce.500ms="heroButtonText" label="Button Text" />
                                @break

                                @case('footer')
                                    <flux:input wire:model.live.debounce.500ms="contactPhone" label="Contact Phone"
                                        description="Shown in the footer's Customer Care section." />
                                    <flux:textarea wire:model.live.debounce.500ms="footerDescription" label="Store Description"
                                        rows="3" />
                                    <flux:input wire:model.live.debounce.500ms="footerHours" label="Business Hours" />
                                    <flux:input wire:model.live.debounce.500ms="footerWeAcceptText"
                                        label="\"We Accept\" Text" />
                                    <flux:input wire:model.live.debounce.500ms="footerCopyrightText" label="Copyright Text"
                                        description="Use {year} and {store} as placeholders." />
                                @break

                                @case('category')
                                    <flux:textarea wire:model.live.debounce.500ms="categoryDescriptionTemplate"
                                        label="Category Fallback Description"
                                        description="Use {category} and {store} as placeholders. Shown when a category has no imported description."
                                        rows="3" />
                                    <flux:textarea wire:model.live.debounce.500ms="allProductsDescription"
                                        label="\"All Products\" Page Description" rows="3" />
                                @break
                            @endswitch
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Live preview --}}
        <div class="flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white">
            <div class="flex items-center justify-between border-b border-zinc-200 bg-zinc-50 px-4 py-2">
                <span class="flex items-center gap-2 text-xs font-medium text-zinc-500">
                    <flux:icon.globe-alt class="size-4" />
                    Live Preview
                </span>
                <span class="text-xs text-zinc-400">{{ $this->sections()[$activeSection]['label'] }}</span>
            </div>
            <iframe src="{{ $previewUrl }}" class="h-[75vh] w-full" title="Live store preview"></iframe>
        </div>
    </div>
</div>
