<?php

use App\Models\Product;
use App\Models\Setting;
use App\Services\EnvironmentSettingsService;
use App\Services\Media\ImageDownloadException;
use App\Services\SitemapGenerator;
use App\Support\Letterhead;
use App\Support\SiteIdentity;
use Flux\Flux;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new #[Layout('layouts.admin')] #[Title('Settings')] class extends Component {
    use WithFileUploads;

    #[Url(as: 'tab')]
    public string $tab = 'general';

    // General
    public string $appName = '';

    public string $appUrl = '';

    public bool $appDebug = false;

    // Letterhead (exported documents)
    public string $letterheadTagline = '';

    public string $letterheadAddress = '';

    public string $letterheadPhone = '';

    public string $letterheadEmail = '';

    public string $letterheadPayment = '';

    /** @var TemporaryUploadedFile|null */
    public $logoUpload = null;

    /** @var TemporaryUploadedFile|null */
    public $iconUpload = null;

    // Paystack
    public string $paystackPublicKey = '';

    public string $paystackSecretKey = '';

    // Mail
    public string $mailMailer = 'smtp';

    public string $mailHost = '';

    public string $mailPort = '';

    public string $mailUsername = '';

    public string $mailPassword = '';

    public string $mailEncryption = '';

    public string $mailFromAddress = '';

    public string $mailFromName = '';

    // SEO
    public bool $seoIndexable = false;

    public string $googleSiteVerification = '';

    public string $bingSiteVerification = '';

    public string $googleAnalyticsId = '';

    public string $organizationLogo = '';

    public string $socialProfiles = '';

    public string $itemCondition = '';

    // Advanced (free-form)
    public string $advancedKey = '';

    public string $advancedValue = '';

    public function mount(EnvironmentSettingsService $env): void
    {
        $this->appName = $env->get('APP_NAME', '');
        $this->appUrl = $env->get('APP_URL', '');
        $this->appDebug = $env->get('APP_DEBUG', 'false') === 'true';

        $this->letterheadTagline = (string) Setting::get(Letterhead::SETTINGS['tagline'], '');
        $this->letterheadAddress = (string) Setting::get(Letterhead::SETTINGS['address'], '');
        $this->letterheadPhone = (string) Setting::get('contact_phone', config('shop.contact_phone'));
        $this->letterheadEmail = (string) Setting::get(Letterhead::SETTINGS['email'], '');
        $this->letterheadPayment = (string) Setting::get(Letterhead::SETTINGS['payment'], Letterhead::DEFAULT_PAYMENT);

        $this->paystackPublicKey = $env->get('PAYSTACK_PUBLIC_KEY', '');
        $this->paystackSecretKey = $env->get('PAYSTACK_SECRET_KEY', '');

        $this->mailMailer = $env->get('MAIL_MAILER', 'smtp');
        $this->mailHost = $env->get('MAIL_HOST', '');
        $this->mailPort = $env->get('MAIL_PORT', '');
        $this->mailUsername = $env->get('MAIL_USERNAME', '');
        $this->mailPassword = $env->get('MAIL_PASSWORD', '');
        $this->mailEncryption = $env->get('MAIL_SCHEME', '');
        $this->mailFromAddress = $env->get('MAIL_FROM_ADDRESS', '');
        $this->mailFromName = $env->get('MAIL_FROM_NAME', '');

        $indexable = $env->get('SEO_INDEXABLE');
        $this->seoIndexable = $indexable === null || $indexable === '' ? (bool) config('seo.indexable') : filter_var($indexable, FILTER_VALIDATE_BOOL);
        $this->googleSiteVerification = $env->get('GOOGLE_SITE_VERIFICATION', '');
        $this->bingSiteVerification = $env->get('BING_SITE_VERIFICATION', '');
        $this->googleAnalyticsId = $env->get('GOOGLE_ANALYTICS_ID', '');
        $this->organizationLogo = $env->get('SEO_ORGANIZATION_LOGO', '');
        $this->socialProfiles = str_replace(',', "\n", $env->get('SEO_SAME_AS', ''));
        $this->itemCondition = $env->get('SEO_ITEM_CONDITION', '');
    }

    public function saveSeo(EnvironmentSettingsService $env): void
    {
        // Accept a pasted <meta ... content="..."> tag as well as the bare code.
        foreach (['googleSiteVerification', 'bingSiteVerification'] as $field) {
            if (preg_match('/content=["\']([^"\']+)["\']/', $this->{$field}, $matches)) {
                $this->{$field} = $matches[1];
            }

            $this->{$field} = trim($this->{$field});
        }

        $this->googleAnalyticsId = strtoupper(trim($this->googleAnalyticsId));

        $validated = $this->validate([
            'googleSiteVerification' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'bingSiteVerification' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'googleAnalyticsId' => ['nullable', 'string', 'max:50', 'regex:/^G-[A-Z0-9]+$/'],
            'organizationLogo' => ['nullable', 'url', 'max:2048'],
            'socialProfiles' => ['nullable', 'string', 'max:3000'],
            'itemCondition' => ['nullable', Rule::in(['NewCondition', 'RefurbishedCondition', 'UsedCondition'])],
        ], [
            'googleAnalyticsId.regex' => 'Use your GA4 measurement ID, which looks like G-XXXXXXXXXX.',
            'googleSiteVerification.regex' => 'Paste only the verification code (or the whole meta tag).',
            'bingSiteVerification.regex' => 'Paste only the verification code (or the whole meta tag).',
        ]);

        $profiles = collect(preg_split('/[\r\n,]+/', (string) $validated['socialProfiles']))->map(fn ($url) => trim($url))->filter()->values();
        $invalidProfile = $profiles->first(fn ($url) => filter_var($url, FILTER_VALIDATE_URL) === false || ! str_starts_with($url, 'https://'));

        if ($invalidProfile !== null) {
            $this->addError('socialProfiles', "\"{$invalidProfile}\" is not a valid https:// address.");

            return;
        }

        $env->set([
            'SEO_INDEXABLE' => $this->seoIndexable ? 'true' : 'false',
            'GOOGLE_SITE_VERIFICATION' => $validated['googleSiteVerification'],
            'BING_SITE_VERIFICATION' => $validated['bingSiteVerification'],
            'GOOGLE_ANALYTICS_ID' => $validated['googleAnalyticsId'],
            'SEO_ORGANIZATION_LOGO' => $validated['organizationLogo'],
            'SEO_SAME_AS' => $profiles->implode(','),
            'SEO_ITEM_CONDITION' => $validated['itemCondition'],
        ]);

        $this->socialProfiles = $profiles->implode("\n");

        Flux::toast(variant: 'success', text: 'SEO settings saved.');
    }

    public function regenerateSitemaps(SitemapGenerator $sitemaps): void
    {
        $key = 'sitemap-regenerate:' . auth()->id();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            Flux::toast(variant: 'warning', text: 'Sitemaps were just regenerated. Try again in a minute.');

            return;
        }

        RateLimiter::hit($key, 60);

        $summary = $sitemaps->generate();
        $productUrls = collect($summary)->filter(fn ($part, $name) => str_starts_with($name, 'products-'))->sum('urls');

        Flux::toast(variant: 'success', text: 'Sitemaps regenerated: ' . number_format($productUrls) . ' products, ' . number_format($summary['categories']['urls']) . ' categories, ' . number_format($summary['brands']['urls']) . ' brands.');
    }

    public function saveGeneral(EnvironmentSettingsService $env): void
    {
        $validated = $this->validate([
            'appName' => ['required', 'string', 'max:255'],
            'appUrl' => ['required', 'url', 'max:255'],
        ]);

        $env->set([
            'APP_NAME' => $validated['appName'],
            'APP_URL' => $validated['appUrl'],
            'APP_DEBUG' => $this->appDebug ? 'true' : 'false',
        ]);

        Flux::toast(variant: 'success', text: 'General settings saved.');
    }

    public function saveLetterhead(): void
    {
        $validated = $this->validate([
            'letterheadTagline' => ['nullable', 'string', 'max:120'],
            'letterheadAddress' => ['nullable', 'string', 'max:255'],
            'letterheadPhone' => ['nullable', 'string', 'max:60'],
            'letterheadEmail' => ['nullable', 'email', 'max:255'],
            'letterheadPayment' => ['nullable', 'string', 'max:1000'],
        ]);

        Setting::setMany([
            Letterhead::SETTINGS['tagline'] => trim((string) $validated['letterheadTagline']),
            Letterhead::SETTINGS['address'] => trim((string) $validated['letterheadAddress']),
            'contact_phone' => trim((string) $validated['letterheadPhone']),
            Letterhead::SETTINGS['email'] => trim((string) $validated['letterheadEmail']),
            Letterhead::SETTINGS['payment'] => trim((string) $validated['letterheadPayment']),
        ]);

        Flux::toast(variant: 'success', text: 'Letterhead details saved.');
    }

    /**
     * Saves the logo as soon as a file is picked; the store shows it on the next page load.
     */
    public function updatedLogoUpload(SiteIdentity $identity): void
    {
        $this->storeBrandingUpload('logoUpload', fn (string $contents) => $identity->saveLogo($contents), 'Logo updated.');
    }

    public function updatedIconUpload(SiteIdentity $identity): void
    {
        $this->storeBrandingUpload('iconUpload', fn (string $contents) => $identity->saveIcon($contents), 'Site icon updated.');
    }

    public function removeLogo(SiteIdentity $identity): void
    {
        $identity->removeLogo();
        Flux::toast(variant: 'success', text: 'Logo removed. The store name is shown instead.');
    }

    public function removeIcon(SiteIdentity $identity): void
    {
        $identity->removeIcon();
        Flux::toast(variant: 'success', text: 'Site icon removed.');
    }

    /**
     * @param  \Closure(string): void  $save
     */
    protected function storeBrandingUpload(string $property, \Closure $save, string $message): void
    {
        $this->validate([$property => ['required', 'file', 'mimes:png,jpg,jpeg,webp,gif', 'max:5120']], [
            "{$property}.mimes" => 'Upload a PNG, JPG or WebP image.',
            "{$property}.max" => 'The image must be 5 MB or smaller.',
        ]);

        try {
            $save((string) file_get_contents($this->{$property}->getRealPath()));
        } catch (ImageDownloadException $exception) {
            $this->addError($property, $exception->getMessage());

            return;
        } finally {
            $this->{$property}?->delete();
            $this->{$property} = null;
        }

        Flux::toast(variant: 'success', text: $message);
    }

    public function savePaystack(EnvironmentSettingsService $env): void
    {
        $validated = $this->validate([
            'paystackPublicKey' => ['nullable', 'string', 'max:255'],
            'paystackSecretKey' => ['nullable', 'string', 'max:255'],
        ]);

        $env->set([
            'PAYSTACK_PUBLIC_KEY' => $validated['paystackPublicKey'],
            'PAYSTACK_SECRET_KEY' => $validated['paystackSecretKey'],
        ]);

        Flux::toast(variant: 'success', text: 'Paystack settings saved.');
    }

    public function saveMail(EnvironmentSettingsService $env): void
    {
        $validated = $this->validate([
            'mailMailer' => ['required', 'string', 'max:50'],
            'mailHost' => ['nullable', 'string', 'max:255'],
            'mailPort' => ['nullable', 'string', 'max:10'],
            'mailUsername' => ['nullable', 'string', 'max:255'],
            'mailPassword' => ['nullable', 'string', 'max:255'],
            'mailEncryption' => ['nullable', 'string', 'max:20'],
            'mailFromAddress' => ['nullable', 'email', 'max:255'],
            'mailFromName' => ['nullable', 'string', 'max:255'],
        ]);

        $env->set([
            'MAIL_MAILER' => $validated['mailMailer'],
            'MAIL_HOST' => $validated['mailHost'],
            'MAIL_PORT' => $validated['mailPort'],
            'MAIL_USERNAME' => $validated['mailUsername'],
            'MAIL_PASSWORD' => $validated['mailPassword'],
            'MAIL_SCHEME' => $validated['mailEncryption'],
            'MAIL_FROM_ADDRESS' => $validated['mailFromAddress'],
            'MAIL_FROM_NAME' => $validated['mailFromName'],
        ]);

        Flux::toast(variant: 'success', text: 'Mail settings saved.');
    }

    public function saveAdvanced(EnvironmentSettingsService $env): void
    {
        $validated = $this->validate([
            'advancedKey' => ['required', 'string', 'max:255', 'regex:/^[A-Z0-9_]+$/'],
            'advancedValue' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($env->isProtected($validated['advancedKey'])) {
            $this->addError('advancedKey', 'This key is protected and cannot be edited here.');

            return;
        }

        $env->set([$validated['advancedKey'] => $validated['advancedValue']]);

        Flux::toast(variant: 'success', text: "{$validated['advancedKey']} saved.");
        $this->reset('advancedKey', 'advancedValue');
    }

    public function with(EnvironmentSettingsService $env, SitemapGenerator $sitemaps): array
    {
        return [
            'logoUrl' => $this->tab === 'general' ? SiteIdentity::logoUrl() : null,
            'iconUrl' => $this->tab === 'general' ? SiteIdentity::iconUrl(192) : null,
            'allEnvValues' => collect($env->all())->sortKeys(),
            'sitemapSummary' => $this->tab === 'seo' ? $sitemaps->lastSummary() : [],
            'sitemapLastGenerated' => $this->tab === 'seo' ? Setting::get(SitemapGenerator::LAST_GENERATED_SETTING) : null,
            'sampleProductUrl' => $this->tab === 'seo' ? (($slug = Product::query()->active()->orderBy('id')->value('slug')) ? route('shop.product', $slug) : null) : null,
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <h1 class="mb-6 text-2xl font-bold text-zinc-900">Settings</h1>

    <div class="grid gap-6 lg:grid-cols-[220px_1fr]">
        <nav class="flex gap-1 overflow-x-auto lg:flex-col">
            @foreach (['general' => 'General', 'paystack' => 'Paystack', 'mail' => 'Mail Configuration', 'seo' => 'SEO & Sitemaps', 'system' => 'System Configuration'] as $key => $label)
                <button wire:click="$set('tab', '{{ $key }}')"
                    class="shrink-0 rounded-lg px-4 py-2.5 text-left text-sm font-medium {{ $tab === $key ? 'bg-teal-600 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">
                    {{ $label }}
                </button>
            @endforeach
        </nav>

        <div class="min-w-0">
            @if ($tab === 'general')
                <form wire:submit="saveGeneral"
                    class="max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-zinc-900">General</h2>
                    <flux:input wire:model="appName" label="Store Name" required />
                    <flux:input wire:model="appUrl" label="Site URL" required />
                    <flux:checkbox wire:model="appDebug"
                        label="Debug mode (show detailed errors — disable in production)" />
                    <div class="flex justify-end">
                        <button type="submit"
                            class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">Save</button>
                    </div>
                </form>

                <div class="mt-6 max-w-2xl space-y-6 rounded-xl border border-zinc-200 bg-white p-6">
                    <div>
                        <h2 class="text-lg font-bold text-zinc-900">Logo &amp; site icon</h2>
                        <p class="text-sm text-zinc-500">Used across the store, sign-in pages, admin panel and browser tabs. Changes save as soon as you pick a file.</p>
                    </div>

                    {{-- Logo --}}
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                        <div class="flex h-24 w-full shrink-0 items-center justify-center rounded-lg border border-dashed border-zinc-300 bg-zinc-50 p-3 sm:w-56">
                            <div wire:loading.flex wire:target="logoUpload" class="items-center gap-2 text-xs text-zinc-500">
                                <flux:icon.arrow-path class="size-4 animate-spin" /> Uploading...
                            </div>
                            <div wire:loading.remove wire:target="logoUpload" class="flex h-full w-full items-center justify-center">
                                @if ($logoUrl)
                                    <img src="{{ $logoUrl }}" alt="Current logo" class="max-h-full max-w-full object-contain" />
                                @else
                                    <span class="text-center text-xs text-zinc-400">No logo yet.<br>The store name is shown.</span>
                                @endif
                            </div>
                        </div>
                        <div class="min-w-0 flex-1 space-y-2">
                            <p class="text-sm font-medium text-zinc-800">Logo</p>
                            <p class="text-xs text-zinc-500">Shown in the store header and footer. A wide PNG with a transparent background works best (for example 600×150 px).</p>
                            <div class="flex flex-wrap items-center gap-2">
                                <label class="cursor-pointer rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                                    {{ $logoUrl ? 'Replace logo' : 'Upload logo' }}
                                    <input type="file" wire:model="logoUpload" accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" />
                                </label>
                                @if ($logoUrl)
                                    <x-confirm-modal name="remove-logo" action="removeLogo" title="Remove the logo?" confirm="Remove">
                                        <button type="button" class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Remove</button>
                                    </x-confirm-modal>
                                @endif
                            </div>
                            <flux:error name="logoUpload" />
                        </div>
                    </div>

                    {{-- Site icon --}}
                    <div class="flex flex-col gap-4 border-t border-zinc-100 pt-6 sm:flex-row sm:items-start">
                        <div class="flex h-24 w-full shrink-0 items-center justify-center rounded-lg border border-dashed border-zinc-300 bg-zinc-50 p-3 sm:w-56">
                            <div wire:loading.flex wire:target="iconUpload" class="items-center gap-2 text-xs text-zinc-500">
                                <flux:icon.arrow-path class="size-4 animate-spin" /> Uploading...
                            </div>
                            <div wire:loading.remove wire:target="iconUpload" class="flex items-center gap-4">
                                @if ($iconUrl)
                                    <img src="{{ $iconUrl }}" alt="Current site icon" class="size-16 rounded-lg object-contain" />
                                    <img src="{{ $iconUrl }}" alt="" class="size-4" title="Browser tab size" />
                                @else
                                    <span class="text-center text-xs text-zinc-400">No icon yet.<br>The default icon is used.</span>
                                @endif
                            </div>
                        </div>
                        <div class="min-w-0 flex-1 space-y-2">
                            <p class="text-sm font-medium text-zinc-800">Site icon</p>
                            <p class="text-xs text-zinc-500">The browser-tab icon (favicon), phone home-screen icon and the small mark in the admin panel and sign-in pages. Use a square image of at least 512×512 px.</p>
                            <div class="flex flex-wrap items-center gap-2">
                                <label class="cursor-pointer rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                                    {{ $iconUrl ? 'Replace icon' : 'Upload icon' }}
                                    <input type="file" wire:model="iconUpload" accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" />
                                </label>
                                @if ($iconUrl)
                                    <x-confirm-modal name="remove-icon" action="removeIcon" title="Remove the site icon?" confirm="Remove">
                                        <button type="button" class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Remove</button>
                                    </x-confirm-modal>
                                @endif
                            </div>
                            <flux:error name="iconUpload" />
                        </div>
                    </div>
                </div>

                <form wire:submit="saveLetterhead" class="mt-6 max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                    <div>
                        <h2 class="text-lg font-bold text-zinc-900">Letterhead</h2>
                        <p class="text-sm text-zinc-500">Printed with your logo at the top of the price list and other PDF and Excel exports.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <flux:input wire:model="letterheadTagline" label="Tagline" placeholder="Genuine electronics, delivered across Kenya" />
                        <flux:input wire:model="letterheadAddress" label="Address" placeholder="Street, Town" />
                        <flux:input wire:model="letterheadPhone" label="Phone" description="Also shown in the store footer." />
                        <flux:input wire:model="letterheadEmail" type="email" label="Email" placeholder="sales@yourstore.co.ke" />
                    </div>
                    <flux:textarea wire:model="letterheadPayment" label="How to pay" rows="3"
                        description="Shown in the 'How to pay' box on the price list, e.g. paybill and account details." />
                    <div class="flex justify-end">
                        <button type="submit"
                            class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">Save</button>
                    </div>
                </form>
            @elseif ($tab === 'paystack')
                <form wire:submit="savePaystack"
                    class="max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-zinc-900">Paystack</h2>
                    <p class="text-sm text-zinc-500">Used for M-Pesa mobile money checkout. Get your keys from your
                        Paystack dashboard.</p>
                    <flux:input wire:model="paystackPublicKey" label="Public Key" placeholder="pk_..." />
                    <flux:input wire:model="paystackSecretKey" type="password" viewable label="Secret Key"
                        placeholder="sk_..." />
                    <div class="flex justify-end">
                        <button type="submit"
                            class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">Save</button>
                    </div>
                </form>
            @elseif ($tab === 'mail')
                <form wire:submit="saveMail" class="max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-zinc-900">Mail Configuration</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <flux:select wire:model="mailMailer" label="Mailer">
                            <option value="smtp">SMTP</option>
                            <option value="log">Log (for testing)</option>
                            <option value="sendmail">Sendmail</option>
                        </flux:select>
                        <flux:input wire:model="mailEncryption" label="Encryption" placeholder="tls" />
                        <flux:input wire:model="mailHost" label="Host" placeholder="smtp.mailtrap.io" />
                        <flux:input wire:model="mailPort" label="Port" placeholder="587" />
                        <flux:input wire:model="mailUsername" label="Username" />
                        <flux:input wire:model="mailPassword" type="password" viewable label="Password" />
                        <flux:input wire:model="mailFromAddress" type="email" label="From Address" />
                        <flux:input wire:model="mailFromName" label="From Name" />
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">Save</button>
                    </div>
                </form>
            @elseif ($tab === 'seo')
                <div class="space-y-6">
                    <div class="max-w-2xl rounded-xl border border-zinc-200 bg-white p-6">
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-zinc-900">Sitemaps</h2>
                                <p class="text-sm text-zinc-500">
                                    Rebuilt automatically every hour.
                                    Last generated:
                                    <span class="font-medium text-zinc-700">{{ $sitemapLastGenerated ? \Illuminate\Support\Carbon::parse($sitemapLastGenerated)->diffForHumans() : 'never (built on demand)' }}</span>
                                </p>
                            </div>
                            <button type="button" wire:click="regenerateSitemaps" wire:loading.attr="disabled" wire:target="regenerateSitemaps"
                                class="flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 disabled:opacity-60">
                                <flux:icon.arrow-path class="size-4" wire:loading.class="animate-spin" wire:target="regenerateSitemaps" />
                                <span wire:loading.remove wire:target="regenerateSitemaps">Regenerate sitemaps</span>
                                <span wire:loading wire:target="regenerateSitemaps">Generating...</span>
                            </button>
                        </div>

                        @if ($sitemapSummary !== [])
                            <div class="overflow-hidden rounded-lg border border-zinc-100">
                                <table class="w-full text-left text-sm">
                                    <thead class="bg-zinc-50 text-xs text-zinc-500 uppercase">
                                        <tr>
                                            <th class="px-3 py-2">File</th>
                                            <th class="px-3 py-2 text-right">Entries</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-zinc-100">
                                        @foreach ($sitemapSummary as $part)
                                            <tr>
                                                <td class="px-3 py-2">
                                                    <a href="{{ $part['url'] }}" target="_blank" rel="noopener" class="font-mono text-xs text-teal-700 hover:underline">{{ parse_url($part['url'], PHP_URL_PATH) }}</a>
                                                </td>
                                                <td class="px-3 py-2 text-right text-zinc-700">{{ number_format($part['urls']) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <div class="mt-4 space-y-1 text-sm text-zinc-600">
                            <p>Submit this address to search engines:
                                <code class="rounded bg-zinc-100 px-1.5 py-0.5 text-xs select-all">{{ route('sitemap.index') }}</code>
                            </p>
                            <p class="flex flex-wrap gap-x-4 gap-y-1">
                                <a href="https://search.google.com/search-console/sitemaps" target="_blank" rel="noopener" class="text-teal-700 hover:underline">Google Search Console &rarr;</a>
                                <a href="https://www.bing.com/webmasters/sitemaps" target="_blank" rel="noopener" class="text-teal-700 hover:underline">Bing Webmaster Tools &rarr;</a>
                                <a href="{{ route('robots') }}" target="_blank" rel="noopener" class="text-teal-700 hover:underline">View robots.txt &rarr;</a>
                                @if ($sampleProductUrl)
                                    <a href="https://search.google.com/test/rich-results?url={{ urlencode($sampleProductUrl) }}" target="_blank" rel="noopener" class="text-teal-700 hover:underline">Test a product in Rich Results &rarr;</a>
                                @endif
                            </p>
                        </div>
                    </div>

                    <form wire:submit="saveSeo" class="max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                        <h2 class="text-lg font-bold text-zinc-900">Search Engine Settings</h2>

                        <div class="rounded-lg border p-4 {{ $seoIndexable ? 'border-zinc-200' : 'border-amber-300 bg-amber-50' }}">
                            <flux:checkbox wire:model.live="seoIndexable" label="Allow search engines to index this store" />
                            <p class="mt-1 text-xs {{ $seoIndexable ? 'text-zinc-500' : 'text-amber-800' }}">
                                @if ($seoIndexable)
                                    Pages are indexable and robots.txt allows crawling. Untick only on a staging or test copy.
                                @else
                                    The whole site is hidden: every page is "noindex" and robots.txt blocks all crawlers. Products will drop out of Google.
                                @endif
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <flux:input wire:model="googleSiteVerification" label="Google site verification"
                                description="Search Console → HTML tag method. Paste the code or the whole meta tag. Not needed if the domain is verified by DNS." />
                            <flux:input wire:model="bingSiteVerification" label="Bing site verification"
                                description="Bing Webmaster Tools → HTML meta tag (msvalidate.01)." />
                            <flux:input wire:model="googleAnalyticsId" label="Google Analytics 4 ID" placeholder="G-XXXXXXXXXX"
                                description="Enables page views, view_item, add_to_cart and purchase events. Leave empty to disable." />
                            <flux:select wire:model="itemCondition" label="Product condition (structured data)"
                                description="Only choose a value that is true for every product in the store.">
                                <option value="">Not specified</option>
                                <option value="NewCondition">New</option>
                                <option value="RefurbishedCondition">Refurbished</option>
                                <option value="UsedCondition">Used</option>
                            </flux:select>
                        </div>

                        <flux:input wire:model="organizationLogo" label="Store logo URL" placeholder="https://..."
                            description="Square logo shown for your store in Google. Leave empty to use the site icon uploaded under General." />

                        <flux:textarea wire:model="socialProfiles" label="Official social profiles" rows="3"
                            placeholder="https://www.facebook.com/yourstore&#10;https://www.instagram.com/yourstore"
                            description="One https:// address per line. Linked to your store in structured data." />

                        <div class="flex justify-end">
                            <button type="submit"
                                class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">Save</button>
                        </div>
                    </form>
                </div>
            @elseif ($tab === 'system')
                <div class="space-y-6">
                    <form wire:submit="saveAdvanced"
                        class="max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                        <h2 class="text-lg font-bold text-zinc-900">Add / Update Environment Value</h2>
                        <p class="text-sm text-zinc-500">
                            Advanced: add or change any <code>.env</code> value directly. Keys like <code>APP_KEY</code>
                            are protected and cannot be changed here.
                        </p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <flux:input wire:model="advancedKey" label="Key" placeholder="SOME_ENV_KEY" />
                            <flux:input wire:model="advancedValue" label="Value" />
                        </div>
                        <div class="flex justify-end">
                            <button type="submit"
                                class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">Save
                                Value</button>
                        </div>
                    </form>

                    <div class="rounded-xl border border-zinc-200 bg-white p-6">
                        <h2 class="mb-4 text-lg font-bold text-zinc-900">Current Environment Values</h2>
                        <div class="max-h-96 overflow-y-auto rounded-lg border border-zinc-100">
                            <table class="w-full text-left text-sm">
                                <tbody class="divide-y divide-zinc-100">
                                    @foreach ($allEnvValues as $key => $value)
                                        <tr>
                                            <td class="px-3 py-2 font-mono text-xs text-zinc-500">{{ $key }}
                                            </td>
                                            <td class="px-3 py-2 font-mono text-xs text-zinc-700">
                                                {{ str_contains($key, 'KEY') || str_contains($key, 'PASSWORD') || str_contains($key, 'SECRET') ? str_repeat('•', 8) : $value }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
