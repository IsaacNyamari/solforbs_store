<?php

use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-static.xml', [SitemapController::class, 'static'])->name('sitemap.static');
Route::get('/sitemap-categories.xml', [SitemapController::class, 'categories'])->name('sitemap.categories');
Route::get('/sitemap-brands.xml', [SitemapController::class, 'brands'])->name('sitemap.brands');
Route::get('/sitemap-products-{chunk}.xml', [SitemapController::class, 'products'])
    ->where('chunk', '[0-9]+')
    ->name('sitemap.products');

Route::get('/robots.txt', function () {
    $rules = config('seo.indexable')
        ? ['Allow: /', 'Disallow: /admin', 'Disallow: /checkout', 'Disallow: /cart', 'Disallow: /orders', 'Disallow: /order/', 'Disallow: /settings']
        : ['Disallow: /'];

    return response(
        "User-agent: *\n".implode("\n", $rules)."\n\nSitemap: ".route('sitemap.index')."\n",
        200,
        ['Content-Type' => 'text/plain']
    );
})->name('robots');
