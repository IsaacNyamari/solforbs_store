<?php ($seo = app(\App\Support\Seo::class)); ?>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title><?php echo e($seo->fullTitle($title ?? null)); ?></title>

<meta name="robots" content="<?php echo e($seo->robotsDirective($robots ?? null)); ?>" />
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($seo->isIndexable($robots ?? null)): ?>
    <link rel="canonical" href="<?php echo e($seo->canonicalUrl()); ?>" />
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('seo.verification.google')): ?>
    <meta name="google-site-verification" content="<?php echo e(config('seo.verification.google')); ?>" />
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('seo.verification.bing')): ?>
    <meta name="msvalidate.01" content="<?php echo e(config('seo.verification.bing')); ?>" />
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<meta name="description" content="<?php echo e($seo->metaDescription()); ?>" />
<meta property="og:site_name" content="<?php echo e(config('app.name')); ?>" />
<meta property="og:locale" content="en_KE" />
<meta property="og:type" content="<?php echo e($seo->type); ?>" />
<meta property="og:title" content="<?php echo e($seo->socialTitle($title ?? null)); ?>" />
<meta property="og:description" content="<?php echo e($seo->socialDescription()); ?>" />
<meta property="og:url" content="<?php echo e($seo->canonicalUrl()); ?>" />
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($seo->image): ?>
    <meta property="og:image" content="<?php echo e(url($seo->image)); ?>" />
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<meta name="twitter:card" content="<?php echo e($seo->image ? 'summary_large_image' : 'summary'); ?>" />
<meta name="twitter:title" content="<?php echo e($seo->socialTitle($title ?? null)); ?>" />
<meta name="twitter:description" content="<?php echo e($seo->socialDescription()); ?>" />
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($seo->image): ?>
    <meta name="twitter:image" content="<?php echo e(url($seo->image)); ?>" />
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php echo $__env->yieldPushContent('meta'); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $seo->jsonLd; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schema): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <script type="application/ld+json"><?php echo \App\Support\Seo::encodeJsonLd($schema); ?></script>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\App\Support\SiteIdentity::iconUrl()): ?>
    <link rel="icon" href="<?php echo e(\App\Support\SiteIdentity::iconUrl(32)); ?>" sizes="32x32" type="image/png">
    <link rel="icon" href="<?php echo e(\App\Support\SiteIdentity::iconUrl(192)); ?>" sizes="192x192" type="image/png">
    <link rel="apple-touch-icon" href="<?php echo e(\App\Support\SiteIdentity::iconUrl(180)); ?>">
<?php else: ?>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php echo app('Illuminate\Foundation\Vite')->fonts(); ?>

<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
<?php echo app('flux')->fluxAppearance(); ?>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('seo.google_analytics_id')): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e(config('seo.google_analytics_id')); ?>" data-navigate-once></script>
    <script data-navigate-once>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        const analyticsAllowed = () => /(?:^|;\s*)cookie_consent=all(?:;|$)/.test(document.cookie);
        gtag('consent', 'default', {
            analytics_storage: analyticsAllowed() ? 'granted' : 'denied',
            ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
        });
        window.addEventListener('cookie-consent', (event) => {
            gtag('consent', 'update', { analytics_storage: event.detail.choice === 'all' ? 'granted' : 'denied' });
        });
        gtag('js', new Date());
        gtag('config', <?php echo \Illuminate\Support\Js::from(config('seo.google_analytics_id'))->toHtml() ?>, { send_page_view: false });
        document.addEventListener('livewire:navigated', () => {
            gtag('event', 'page_view', { page_location: location.href, page_title: document.title });
        });
        window.addEventListener('analytics', (event) => gtag('event', event.detail.name, event.detail.params));
    </script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /var/www/store/resources/views/partials/head.blade.php ENDPATH**/ ?>