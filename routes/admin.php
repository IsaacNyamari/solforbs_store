<?php

use App\Http\Controllers\Admin\ExportDownloadController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::livewire('/', 'pages::admin.dashboard')->name('dashboard');

    Route::livewire('/products', 'pages::admin.products')->name('products.index');
    Route::livewire('/products/create', 'pages::admin.product-edit')->name('products.create');
    Route::livewire('/products/{product}/edit', 'pages::admin.product-edit')->name('products.edit');

    Route::livewire('/orders', 'pages::admin.orders')->name('orders.index');
    Route::livewire('/orders/{order}', 'pages::admin.order-show')->name('orders.show');

    Route::livewire('/categories', 'pages::admin.categories')->name('categories.index');
    Route::livewire('/categories/create', 'pages::admin.category-form')->name('categories.create');
    Route::livewire('/categories/{category}/edit', 'pages::admin.category-form')->name('categories.edit');

    Route::livewire('/brands', 'pages::admin.brands')->name('brands.index');
    Route::livewire('/brands/create', 'pages::admin.brand-form')->name('brands.create');
    Route::livewire('/brands/{brand}/edit', 'pages::admin.brand-form')->name('brands.edit');

    Route::livewire('/customers', 'pages::admin.customers')->name('customers.index');
    Route::livewire('/customers/{customer}', 'pages::admin.customer-show')->name('customers.show');

    Route::livewire('/messages', 'pages::admin.messages')->name('messages.index');

    Route::livewire('/reports', 'pages::admin.reports')->name('reports');

    Route::livewire('/exports', 'pages::admin.exports')->name('exports.index');
    Route::get('/exports/{export}/download', ExportDownloadController::class)->name('exports.download');

    Route::livewire('/images', 'pages::admin.images')->name('images');

    Route::livewire('/deployments', 'pages::admin.deployments')->name('deployments');
    Route::livewire('/settings', 'pages::admin.settings')->name('settings');
    Route::livewire('/customization', 'pages::admin.customization')->name('customization');
});
