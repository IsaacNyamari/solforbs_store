<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => null,
    'canonical' => null,
    'robots' => null,
    'jsonLd' => [],
    'ogTitle' => null,
    'ogDescription' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => null,
    'canonical' => null,
    'robots' => null,
    'jsonLd' => [],
    'ogTitle' => null,
    'ogDescription' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>


<?php
    $seo = app(\App\Support\Seo::class)->fill([
        'title' => $title,
        'description' => $description,
        'image' => $image,
        'type' => $type,
        'canonical' => $canonical,
        'robots' => $robots,
        'ogTitle' => $ogTitle,
        'ogDescription' => $ogDescription,
    ]);

    foreach (array_filter($jsonLd) as $schema) {
        $seo->addJsonLd($schema);
    }
?>
<?php /**PATH /var/www/store/resources/views/components/seo/meta.blade.php ENDPATH**/ ?>