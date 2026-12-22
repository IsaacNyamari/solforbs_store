<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::checkbox}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/checkbox/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-path}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-path.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-path}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-path.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::textarea}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/textarea.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::select}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/select/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.arrow-path}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/arrow-path.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::checkbox}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/checkbox/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::select}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/select/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::textarea}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/textarea.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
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
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['general' => 'General', 'paystack' => 'Paystack', 'mail' => 'Mail Configuration', 'seo' => 'SEO & Sitemaps', 'system' => 'System Configuration']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <button wire:click="$set('tab', '<?php echo e($key); ?>')"
                    class="shrink-0 rounded-lg px-4 py-2.5 text-left text-sm font-medium <?php echo e($tab === $key ? 'bg-teal-600 text-white' : 'text-zinc-600 hover:bg-zinc-100'); ?>">
                    <?php echo e($label); ?>

                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </nav>

        <div class="min-w-0">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tab === 'general'): ?>
                <form wire:submit="saveGeneral"
                    class="max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-zinc-900">General</h2>
                    <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Store Name

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="appName" label="Store Name" required="required"
                 name="appName"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'appName',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'appName',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Site URL

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="appUrl" label="Site URL" required="required"
                 name="appUrl"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'appUrl',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'appUrl',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 grid gap-x-3 gap-y-1.5 has-[[data-flux-label]~[data-flux-control]]:grid-cols-[1fr_auto] has-[[data-flux-control]~[data-flux-label]]:grid-cols-[auto_1fr] [&amp;&gt;[data-flux-control]~[data-flux-description]]:row-start-2 [&amp;&gt;[data-flux-control]~[data-flux-description]]:col-start-2 [&amp;&gt;[data-flux-control]~[data-flux-error]]:col-span-2 [&amp;&gt;[data-flux-control]~[data-flux-error]]:mt-1 [&amp;&gt;[data-flux-label]~[data-flux-control]]:row-start-1 [&amp;&gt;[data-flux-label]~[data-flux-control]]:col-start-2" data-flux-field>
    <ui-checkbox class="flex size-[1.125rem] rounded-[.3rem] mt-px outline-offset-2" wire:model="appDebug" label="Debug mode (show detailed errors — disable in production)"  data-flux-control data-flux-checkbox>
        <div class="shrink-0 size-[1.125rem] rounded-[.3rem] flex justify-center items-center text-sm text-zinc-700 dark:text-zinc-800 shadow-xs [ui-checkbox[disabled]_&amp;]:opacity-75 [ui-checkbox[data-checked][disabled]_&amp;]:opacity-50 [ui-checkbox[disabled]_&amp;]:shadow-none [ui-checkbox[data-checked]_&amp;]:shadow-none [ui-checkbox[data-indeterminate]_&amp;]:shadow-none [ui-checkbox[data-checked]:not([data-indeterminate])_&amp;&gt;svg:first-child]:block [ui-checkbox[data-indeterminate]_&amp;&gt;svg:last-child]:block border border-zinc-300 dark:border-white/10 [ui-checkbox[disabled]_&amp;]:border-zinc-200 dark:[ui-checkbox[disabled]_&amp;]:border-white/5 [ui-checkbox[data-checked]_&amp;]:border-transparent [ui-checkbox[data-indeterminate]_&amp;]:border-transparent [ui-checkbox[disabled][data-checked]_&amp;]:border-transparent [ui-checkbox[disabled][data-indeterminate]_&amp;]:border-transparent [print-color-adjust:exact] bg-white dark:bg-white/10 [ui-checkbox[data-checked]_&amp;]:bg-[var(--color-accent)] hover:[ui-checkbox[data-checked]_&amp;]:bg-(--color-accent) focus:[ui-checkbox[data-checked]_&amp;]:bg-(--color-accent) [ui-checkbox[data-indeterminate]_&amp;]:bg-[var(--color-accent)] hover:[ui-checkbox[data-indeterminate]_&amp;]:bg-(--color-accent) focus:[ui-checkbox[data-indeterminate]_&amp;]:bg-(--color-accent)" data-flux-checkbox-indicator>
    <svg class="shrink-0 [:where(&amp;)]:size-4 hidden text-[var(--color-accent-foreground)]" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd"/>
</svg>

            <svg class="shrink-0 [:where(&amp;)]:size-4 hidden text-[var(--color-accent-foreground)]" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path d="M3.75 7.25a.75.75 0 0 0 0 1.5h8.5a.75.75 0 0 0 0-1.5h-8.5Z"/>
</svg>

        </div>
    </ui-checkbox>

                    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Debug mode (show detailed errors — disable in production)

    
    
    </ui-label>
        
        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'appDebug',
); ?>
            <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['name' => $scope['name']]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['name' => $scope['name']], [], ['name'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>

<?php echo ltrim(ob_get_clean()); ?>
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

                    
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                        <div class="flex h-24 w-full shrink-0 items-center justify-center rounded-lg border border-dashed border-zinc-300 bg-zinc-50 p-3 sm:w-56">
                            <div wire:loading.flex wire:target="logoUpload" class="items-center gap-2 text-xs text-zinc-500">
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 animate-spin" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> Uploading...
                            </div>
                            <div wire:loading.remove wire:target="logoUpload" class="flex h-full w-full items-center justify-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoUrl): ?>
                                    <img src="<?php echo e($logoUrl); ?>" alt="Current logo" class="max-h-full max-w-full object-contain" />
                                <?php else: ?>
                                    <span class="text-center text-xs text-zinc-400">No logo yet.<br>The store name is shown.</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1 space-y-2">
                            <p class="text-sm font-medium text-zinc-800">Logo</p>
                            <p class="text-xs text-zinc-500">Shown in the store header and footer. A wide PNG with a transparent background works best (for example 600×150 px).</p>
                            <div class="flex flex-wrap items-center gap-2">
                                <label class="cursor-pointer rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                                    <?php echo e($logoUrl ? 'Replace logo' : 'Upload logo'); ?>

                                    <input type="file" wire:model="logoUpload" accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" />
                                </label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoUrl): ?>
                                    <button type="button" wire:click="removeLogo" wire:confirm="Remove the logo?" class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Remove</button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['name' => 'logoUpload']); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['name' => 'logoUpload'], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                        </div>
                    </div>

                    
                    <div class="flex flex-col gap-4 border-t border-zinc-100 pt-6 sm:flex-row sm:items-start">
                        <div class="flex h-24 w-full shrink-0 items-center justify-center rounded-lg border border-dashed border-zinc-300 bg-zinc-50 p-3 sm:w-56">
                            <div wire:loading.flex wire:target="iconUpload" class="items-center gap-2 text-xs text-zinc-500">
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 animate-spin" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> Uploading...
                            </div>
                            <div wire:loading.remove wire:target="iconUpload" class="flex items-center gap-4">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($iconUrl): ?>
                                    <img src="<?php echo e($iconUrl); ?>" alt="Current site icon" class="size-16 rounded-lg object-contain" />
                                    <img src="<?php echo e($iconUrl); ?>" alt="" class="size-4" title="Browser tab size" />
                                <?php else: ?>
                                    <span class="text-center text-xs text-zinc-400">No icon yet.<br>The default icon is used.</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1 space-y-2">
                            <p class="text-sm font-medium text-zinc-800">Site icon</p>
                            <p class="text-xs text-zinc-500">The browser-tab icon (favicon), phone home-screen icon and the small mark in the admin panel and sign-in pages. Use a square image of at least 512×512 px.</p>
                            <div class="flex flex-wrap items-center gap-2">
                                <label class="cursor-pointer rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                                    <?php echo e($iconUrl ? 'Replace icon' : 'Upload icon'); ?>

                                    <input type="file" wire:model="iconUpload" accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" />
                                </label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($iconUrl): ?>
                                    <button type="button" wire:click="removeIcon" wire:confirm="Remove the site icon?" class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Remove</button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['name' => 'iconUpload']); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['name' => 'iconUpload'], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                        </div>
                    </div>
                </div>

                <form wire:submit="saveLetterhead" class="mt-6 max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                    <div>
                        <h2 class="text-lg font-bold text-zinc-900">Letterhead</h2>
                        <p class="text-sm text-zinc-500">Printed with your logo at the top of the price list and other PDF and Excel exports.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Tagline

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="letterheadTagline" label="Tagline" placeholder="Genuine electronics, delivered across Kenya"
                 name="letterheadTagline"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'letterheadTagline',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'letterheadTagline',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Address

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="letterheadAddress" label="Address" placeholder="Street, Town"
                 name="letterheadAddress"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'letterheadAddress',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'letterheadAddress',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Phone

    
    
    </ui-label>
        
                    <ui-description class="text-sm text-zinc-500 dark:text-white/60" data-flux-description>
    Also shown in the store footer.
</ui-description>
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="letterheadPhone" label="Phone" description="Also shown in the store footer."
                 name="letterheadPhone"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'letterheadPhone',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'letterheadPhone',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Email

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="email"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="letterheadEmail" label="Email" placeholder="sales@yourstore.co.ke"
                 name="letterheadEmail"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'letterheadEmail',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'letterheadEmail',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    </div>
                    <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    How to pay

    
    
    </ui-label>
        
                    <ui-description class="text-sm text-zinc-500 dark:text-white/60" data-flux-description>
    Shown in the &#039;How to pay&#039; box on the price list, e.g. paybill and account details.
</ui-description>
        
        <textarea
        class="block p-3 w-full shadow-xs disabled:shadow-none border rounded-lg bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] resize-y  text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 border-zinc-200 border-b-zinc-300/80 dark:border-white/10 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500" wire:model="letterheadPayment" label="How to pay" description="Shown in the 'How to pay' box on the price list, e.g. paybill and account details."
        rows="3"
         name="letterheadPayment"         <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'letterheadPayment',
  'invalid' => false,
); ?>
        <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
        aria-invalid="true" data-invalid
        <?php endif; ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        data-flux-control
        data-flux-textarea
    ></textarea>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'letterheadPayment',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">Save</button>
                    </div>
                </form>
            <?php elseif($tab === 'paystack'): ?>
                <form wire:submit="savePaystack"
                    class="max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-zinc-900">Paystack</h2>
                    <p class="text-sm text-zinc-500">Used for M-Pesa mobile money checkout. Get your keys from your
                        Paystack dashboard.</p>
                    <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Public Key

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="paystackPublicKey" label="Public Key" placeholder="pk_..."
                 name="paystackPublicKey"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'paystackPublicKey',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'paystackPublicKey',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Secret Key

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="password"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-10 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="paystackSecretKey" label="Secret Key" placeholder="sk_..."
                 name="paystackSecretKey"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'paystackSecretKey',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                            <div class="absolute top-0 bottom-0 flex items-center gap-x-1.5 pe-2 border-e border-transparent end-0 text-xs text-zinc-400">
                    
                    
                    
                    
                    
                    
                                            <button type="button" class="relative items-center font-medium justify-center whitespace-nowrap disabled:opacity-50 dark:disabled:opacity-50 disabled:cursor-default disabled:pointer-events-none disabled:shadow-none justify-center h-8 text-sm rounded-md gap-2 w-8 inline-flex -ms-1.5 -me-1.5 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white       -me-1" data-flux-button="data-flux-button" x-data="fluxInputViewable" x-on:click="toggle()" x-bind:data-viewable-open="open" aria-label="Toggle password visibility">
        <svg class="shrink-0 [:where(&amp;)]:size-5 hidden [[data-viewable-open]>&]:block" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path fill-rule="evenodd" d="M3.28 2.22a.75.75 0 0 0-1.06 1.06l14.5 14.5a.75.75 0 1 0 1.06-1.06l-1.745-1.745a10.029 10.029 0 0 0 3.3-4.38 1.651 1.651 0 0 0 0-1.185A10.004 10.004 0 0 0 9.999 3a9.956 9.956 0 0 0-4.744 1.194L3.28 2.22ZM7.752 6.69l1.092 1.092a2.5 2.5 0 0 1 3.374 3.373l1.091 1.092a4 4 0 0 0-5.557-5.557Z" clip-rule="evenodd"/>
  <path d="m10.748 13.93 2.523 2.523a9.987 9.987 0 0 1-3.27.547c-4.258 0-7.894-2.66-9.337-6.41a1.651 1.651 0 0 1 0-1.186A10.007 10.007 0 0 1 2.839 6.02L6.07 9.252a4 4 0 0 0 4.678 4.678Z"/>
</svg>

            <svg class="shrink-0 [:where(&amp;)]:size-5 block [[data-viewable-open]>&]:hidden" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
  <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 0 1 0-1.186A10.004 10.004 0 0 1 10 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0 1 10 17c-4.257 0-7.893-2.66-9.336-6.41ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" clip-rule="evenodd"/>
</svg>
    </button>
                    
                                    </div>
                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'paystackSecretKey',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">Save</button>
                    </div>
                </form>
            <?php elseif($tab === 'mail'): ?>
                <form wire:submit="saveMail" class="max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-zinc-900">Mail Configuration</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Mailer

    
    
    </ui-label>
        
        
        <select
    class="appearance-none [:where(&amp;)]:w-full ps-3 pe-10 block h-10 py-2 text-base sm:text-sm leading-[1.375rem] rounded-lg shadow-xs border bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 dark:text-zinc-300 disabled:text-zinc-500 dark:disabled:text-zinc-400 has-[option.placeholder:checked]:text-zinc-400 dark:has-[option.placeholder:checked]:text-zinc-400 dark:[&amp;_option]:bg-zinc-700 dark:[&amp;_option]:text-white disabled:shadow-none border border-zinc-200 border-b-zinc-300/80 dark:border-white/10" wire:model="mailMailer" label="Mailer"
         name="mailMailer"         data-flux-control
    data-flux-select-native
    data-flux-group-target
>
    
    <?php ob_start(); ?>
                            <option value="smtp">SMTP</option>
                            <option value="log">Log (for testing)</option>
                            <option value="sendmail">Sendmail</option>
                        <?php echo trim(ob_get_clean()); ?>

</select>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'mailMailer',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Encryption

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="mailEncryption" label="Encryption" placeholder="tls"
                 name="mailEncryption"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'mailEncryption',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'mailEncryption',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Host

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="mailHost" label="Host" placeholder="smtp.mailtrap.io"
                 name="mailHost"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'mailHost',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'mailHost',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Port

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="mailPort" label="Port" placeholder="587"
                 name="mailPort"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'mailPort',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'mailPort',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Username

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="mailUsername" label="Username"
                 name="mailUsername"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'mailUsername',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'mailUsername',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Password

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="password"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-10 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="mailPassword" label="Password"
                 name="mailPassword"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'mailPassword',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                            <div class="absolute top-0 bottom-0 flex items-center gap-x-1.5 pe-2 border-e border-transparent end-0 text-xs text-zinc-400">
                    
                    
                    
                    
                    
                    
                                            <button type="button" class="relative items-center font-medium justify-center whitespace-nowrap disabled:opacity-50 dark:disabled:opacity-50 disabled:cursor-default disabled:pointer-events-none disabled:shadow-none justify-center h-8 text-sm rounded-md gap-2 w-8 inline-flex -ms-1.5 -me-1.5 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white       -me-1" data-flux-button="data-flux-button" x-data="fluxInputViewable" x-on:click="toggle()" x-bind:data-viewable-open="open" aria-label="Toggle password visibility">
        <svg class="shrink-0 [:where(&amp;)]:size-5 hidden [[data-viewable-open]>&]:block" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path fill-rule="evenodd" d="M3.28 2.22a.75.75 0 0 0-1.06 1.06l14.5 14.5a.75.75 0 1 0 1.06-1.06l-1.745-1.745a10.029 10.029 0 0 0 3.3-4.38 1.651 1.651 0 0 0 0-1.185A10.004 10.004 0 0 0 9.999 3a9.956 9.956 0 0 0-4.744 1.194L3.28 2.22ZM7.752 6.69l1.092 1.092a2.5 2.5 0 0 1 3.374 3.373l1.091 1.092a4 4 0 0 0-5.557-5.557Z" clip-rule="evenodd"/>
  <path d="m10.748 13.93 2.523 2.523a9.987 9.987 0 0 1-3.27.547c-4.258 0-7.894-2.66-9.337-6.41a1.651 1.651 0 0 1 0-1.186A10.007 10.007 0 0 1 2.839 6.02L6.07 9.252a4 4 0 0 0 4.678 4.678Z"/>
</svg>

            <svg class="shrink-0 [:where(&amp;)]:size-5 block [[data-viewable-open]>&]:hidden" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
  <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 0 1 0-1.186A10.004 10.004 0 0 1 10 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0 1 10 17c-4.257 0-7.893-2.66-9.336-6.41ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" clip-rule="evenodd"/>
</svg>
    </button>
                    
                                    </div>
                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'mailPassword',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    From Address

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="email"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="mailFromAddress" label="From Address"
                 name="mailFromAddress"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'mailFromAddress',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'mailFromAddress',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    From Name

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="mailFromName" label="From Name"
                 name="mailFromName"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'mailFromName',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'mailFromName',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">Save</button>
                    </div>
                </form>
            <?php elseif($tab === 'seo'): ?>
                <div class="space-y-6">
                    <div class="max-w-2xl rounded-xl border border-zinc-200 bg-white p-6">
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-zinc-900">Sitemaps</h2>
                                <p class="text-sm text-zinc-500">
                                    Rebuilt automatically every hour.
                                    Last generated:
                                    <span class="font-medium text-zinc-700"><?php echo e($sitemapLastGenerated ? \Illuminate\Support\Carbon::parse($sitemapLastGenerated)->diffForHumans() : 'never (built on demand)'); ?></span>
                                </p>
                            </div>
                            <button type="button" wire:click="regenerateSitemaps" wire:loading.attr="disabled" wire:target="regenerateSitemaps"
                                class="flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 disabled:opacity-60">
                                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" wire:loading.class="animate-spin" wire:target="regenerateSitemaps" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                                <span wire:loading.remove wire:target="regenerateSitemaps">Regenerate sitemaps</span>
                                <span wire:loading wire:target="regenerateSitemaps">Generating...</span>
                            </button>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sitemapSummary !== []): ?>
                            <div class="overflow-hidden rounded-lg border border-zinc-100">
                                <table class="w-full text-left text-sm">
                                    <thead class="bg-zinc-50 text-xs text-zinc-500 uppercase">
                                        <tr>
                                            <th class="px-3 py-2">File</th>
                                            <th class="px-3 py-2 text-right">Entries</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-zinc-100">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sitemapSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $part): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <tr>
                                                <td class="px-3 py-2">
                                                    <a href="<?php echo e($part['url']); ?>" target="_blank" rel="noopener" class="font-mono text-xs text-teal-700 hover:underline"><?php echo e(parse_url($part['url'], PHP_URL_PATH)); ?></a>
                                                </td>
                                                <td class="px-3 py-2 text-right text-zinc-700"><?php echo e(number_format($part['urls'])); ?></td>
                                            </tr>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div class="mt-4 space-y-1 text-sm text-zinc-600">
                            <p>Submit this address to search engines:
                                <code class="rounded bg-zinc-100 px-1.5 py-0.5 text-xs select-all"><?php echo e(route('sitemap.index')); ?></code>
                            </p>
                            <p class="flex flex-wrap gap-x-4 gap-y-1">
                                <a href="https://search.google.com/search-console/sitemaps" target="_blank" rel="noopener" class="text-teal-700 hover:underline">Google Search Console &rarr;</a>
                                <a href="https://www.bing.com/webmasters/sitemaps" target="_blank" rel="noopener" class="text-teal-700 hover:underline">Bing Webmaster Tools &rarr;</a>
                                <a href="<?php echo e(route('robots')); ?>" target="_blank" rel="noopener" class="text-teal-700 hover:underline">View robots.txt &rarr;</a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sampleProductUrl): ?>
                                    <a href="https://search.google.com/test/rich-results?url=<?php echo e(urlencode($sampleProductUrl)); ?>" target="_blank" rel="noopener" class="text-teal-700 hover:underline">Test a product in Rich Results &rarr;</a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </div>
                    </div>

                    <form wire:submit="saveSeo" class="max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                        <h2 class="text-lg font-bold text-zinc-900">Search Engine Settings</h2>

                        <div class="rounded-lg border p-4 <?php echo e($seoIndexable ? 'border-zinc-200' : 'border-amber-300 bg-amber-50'); ?>">
                            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 grid gap-x-3 gap-y-1.5 has-[[data-flux-label]~[data-flux-control]]:grid-cols-[1fr_auto] has-[[data-flux-control]~[data-flux-label]]:grid-cols-[auto_1fr] [&amp;&gt;[data-flux-control]~[data-flux-description]]:row-start-2 [&amp;&gt;[data-flux-control]~[data-flux-description]]:col-start-2 [&amp;&gt;[data-flux-control]~[data-flux-error]]:col-span-2 [&amp;&gt;[data-flux-control]~[data-flux-error]]:mt-1 [&amp;&gt;[data-flux-label]~[data-flux-control]]:row-start-1 [&amp;&gt;[data-flux-label]~[data-flux-control]]:col-start-2" data-flux-field>
    <ui-checkbox class="flex size-[1.125rem] rounded-[.3rem] mt-px outline-offset-2" wire:model.live="seoIndexable" label="Allow search engines to index this store"  data-flux-control data-flux-checkbox>
        <div class="shrink-0 size-[1.125rem] rounded-[.3rem] flex justify-center items-center text-sm text-zinc-700 dark:text-zinc-800 shadow-xs [ui-checkbox[disabled]_&amp;]:opacity-75 [ui-checkbox[data-checked][disabled]_&amp;]:opacity-50 [ui-checkbox[disabled]_&amp;]:shadow-none [ui-checkbox[data-checked]_&amp;]:shadow-none [ui-checkbox[data-indeterminate]_&amp;]:shadow-none [ui-checkbox[data-checked]:not([data-indeterminate])_&amp;&gt;svg:first-child]:block [ui-checkbox[data-indeterminate]_&amp;&gt;svg:last-child]:block border border-zinc-300 dark:border-white/10 [ui-checkbox[disabled]_&amp;]:border-zinc-200 dark:[ui-checkbox[disabled]_&amp;]:border-white/5 [ui-checkbox[data-checked]_&amp;]:border-transparent [ui-checkbox[data-indeterminate]_&amp;]:border-transparent [ui-checkbox[disabled][data-checked]_&amp;]:border-transparent [ui-checkbox[disabled][data-indeterminate]_&amp;]:border-transparent [print-color-adjust:exact] bg-white dark:bg-white/10 [ui-checkbox[data-checked]_&amp;]:bg-[var(--color-accent)] hover:[ui-checkbox[data-checked]_&amp;]:bg-(--color-accent) focus:[ui-checkbox[data-checked]_&amp;]:bg-(--color-accent) [ui-checkbox[data-indeterminate]_&amp;]:bg-[var(--color-accent)] hover:[ui-checkbox[data-indeterminate]_&amp;]:bg-(--color-accent) focus:[ui-checkbox[data-indeterminate]_&amp;]:bg-(--color-accent)" data-flux-checkbox-indicator>
    <svg class="shrink-0 [:where(&amp;)]:size-4 hidden text-[var(--color-accent-foreground)]" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path fill-rule="evenodd" d="M12.416 3.376a.75.75 0 0 1 .208 1.04l-5 7.5a.75.75 0 0 1-1.154.114l-3-3a.75.75 0 0 1 1.06-1.06l2.353 2.353 4.493-6.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd"/>
</svg>

            <svg class="shrink-0 [:where(&amp;)]:size-4 hidden text-[var(--color-accent-foreground)]" data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" data-slot="icon">
  <path d="M3.75 7.25a.75.75 0 0 0 0 1.5h8.5a.75.75 0 0 0 0-1.5h-8.5Z"/>
</svg>

        </div>
    </ui-checkbox>

                    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Allow search engines to index this store

    
    
    </ui-label>
        
        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'seoIndexable',
); ?>
            <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['name' => $scope['name']]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['name' => $scope['name']], [], ['name'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>

<?php echo ltrim(ob_get_clean()); ?>
                            <p class="mt-1 text-xs <?php echo e($seoIndexable ? 'text-zinc-500' : 'text-amber-800'); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($seoIndexable): ?>
                                    Pages are indexable and robots.txt allows crawling. Untick only on a staging or test copy.
                                <?php else: ?>
                                    The whole site is hidden: every page is "noindex" and robots.txt blocks all crawlers. Products will drop out of Google.
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Google site verification

    
    
    </ui-label>
        
                    <ui-description class="text-sm text-zinc-500 dark:text-white/60" data-flux-description>
    Search Console → HTML tag method. Paste the code or the whole meta tag. Not needed if the domain is verified by DNS.
</ui-description>
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="googleSiteVerification" label="Google site verification" description="Search Console → HTML tag method. Paste the code or the whole meta tag. Not needed if the domain is verified by DNS."
                 name="googleSiteVerification"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'googleSiteVerification',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'googleSiteVerification',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Bing site verification

    
    
    </ui-label>
        
                    <ui-description class="text-sm text-zinc-500 dark:text-white/60" data-flux-description>
    Bing Webmaster Tools → HTML meta tag (msvalidate.01).
</ui-description>
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="bingSiteVerification" label="Bing site verification" description="Bing Webmaster Tools → HTML meta tag (msvalidate.01)."
                 name="bingSiteVerification"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'bingSiteVerification',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'bingSiteVerification',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Google Analytics 4 ID

    
    
    </ui-label>
        
                    <ui-description class="text-sm text-zinc-500 dark:text-white/60" data-flux-description>
    Enables page views, view_item, add_to_cart and purchase events. Leave empty to disable.
</ui-description>
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="googleAnalyticsId" label="Google Analytics 4 ID" placeholder="G-XXXXXXXXXX" description="Enables page views, view_item, add_to_cart and purchase events. Leave empty to disable."
                 name="googleAnalyticsId"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'googleAnalyticsId',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'googleAnalyticsId',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Product condition (structured data)

    
    
    </ui-label>
        
                    <ui-description class="text-sm text-zinc-500 dark:text-white/60" data-flux-description>
    Only choose a value that is true for every product in the store.
</ui-description>
        
        <select
    class="appearance-none [:where(&amp;)]:w-full ps-3 pe-10 block h-10 py-2 text-base sm:text-sm leading-[1.375rem] rounded-lg shadow-xs border bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 dark:text-zinc-300 disabled:text-zinc-500 dark:disabled:text-zinc-400 has-[option.placeholder:checked]:text-zinc-400 dark:has-[option.placeholder:checked]:text-zinc-400 dark:[&amp;_option]:bg-zinc-700 dark:[&amp;_option]:text-white disabled:shadow-none border border-zinc-200 border-b-zinc-300/80 dark:border-white/10" wire:model="itemCondition" label="Product condition (structured data)" description="Only choose a value that is true for every product in the store."
         name="itemCondition"         data-flux-control
    data-flux-select-native
    data-flux-group-target
>
    
    <?php ob_start(); ?>
                                <option value="">Not specified</option>
                                <option value="NewCondition">New</option>
                                <option value="RefurbishedCondition">Refurbished</option>
                                <option value="UsedCondition">Used</option>
                            <?php echo trim(ob_get_clean()); ?>

</select>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'itemCondition',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        </div>

                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Store logo URL

    
    
    </ui-label>
        
                    <ui-description class="text-sm text-zinc-500 dark:text-white/60" data-flux-description>
    Square logo shown for your store in Google. Leave empty to use the site icon uploaded under General.
</ui-description>
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="organizationLogo" label="Store logo URL" placeholder="https://..." description="Square logo shown for your store in Google. Leave empty to use the site icon uploaded under General."
                 name="organizationLogo"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'organizationLogo',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'organizationLogo',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>

                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Official social profiles

    
    
    </ui-label>
        
                    <ui-description class="text-sm text-zinc-500 dark:text-white/60" data-flux-description>
    One https:// address per line. Linked to your store in structured data.
</ui-description>
        
        <textarea
        class="block p-3 w-full shadow-xs disabled:shadow-none border rounded-lg bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] resize-y  text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 border-zinc-200 border-b-zinc-300/80 dark:border-white/10 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500" wire:model="socialProfiles" label="Official social profiles" placeholder="https://www.facebook.com/yourstore&#10;https://www.instagram.com/yourstore" description="One https:// address per line. Linked to your store in structured data."
        rows="3"
         name="socialProfiles"         <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'socialProfiles',
  'invalid' => false,
); ?>
        <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
        aria-invalid="true" data-invalid
        <?php endif; ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        data-flux-control
        data-flux-textarea
    ></textarea>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'socialProfiles',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="rounded-lg bg-teal-600 px-6 py-2.5 font-semibold text-white hover:bg-teal-700">Save</button>
                        </div>
                    </form>
                </div>
            <?php elseif($tab === 'system'): ?>
                <div class="space-y-6">
                    <form wire:submit="saveAdvanced"
                        class="max-w-2xl space-y-4 rounded-xl border border-zinc-200 bg-white p-6">
                        <h2 class="text-lg font-bold text-zinc-900">Add / Update Environment Value</h2>
                        <p class="text-sm text-zinc-500">
                            Advanced: add or change any <code>.env</code> value directly. Keys like <code>APP_KEY</code>
                            are protected and cannot be changed here.
                        </p>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Key

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="advancedKey" label="Key" placeholder="SOME_ENV_KEY"
                 name="advancedKey"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'advancedKey',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'advancedKey',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                            <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Value

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="advancedValue" label="Value"
                 name="advancedValue"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'advancedValue',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'advancedValue',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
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
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allEnvValues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <tr>
                                            <td class="px-3 py-2 font-mono text-xs text-zinc-500"><?php echo e($key); ?>

                                            </td>
                                            <td class="px-3 py-2 font-mono text-xs text-zinc-700">
                                                <?php echo e(str_contains($key, 'KEY') || str_contains($key, 'PASSWORD') || str_contains($key, 'SECRET') ? str_repeat('•', 8) : $value); ?>

                                            </td>
                                        </tr>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡settings.blade.php ENDPATH**/ ?>