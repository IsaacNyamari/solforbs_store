<?php

use App\Http\Controllers\PaystackWebhookController;
use App\Models\ProductRedirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::shop.home')->name('home');
Route::livewire('/shop', 'pages::shop.products')->name('shop.index');
Route::livewire('/category/{category:slug}', 'pages::shop.products')->name('shop.category');
Route::livewire('/brand/{brand:slug}', 'pages::shop.products')->name('shop.brand');
Route::livewire('/product/{product:slug}', 'pages::shop.product')
    ->name('shop.product')
    ->missing(function (Request $request) {
        $redirect = ProductRedirect::query()->with('product')->where('old_slug', $request->route('product'))->first();

        abort_unless($redirect?->product?->is_active, 404);

        return redirect()->route('shop.product', $redirect->product->slug, 301);
    });

Route::livewire('/delivery', 'pages::shop.delivery')->name('delivery');
Route::livewire('/delivery/{area}', 'pages::shop.delivery')->where('area', '[a-z0-9-]+')->name('delivery.area');

Route::livewire('/contact', 'pages::shop.contact')->name('contact');
Route::livewire('/returns', 'pages::shop.returns')->name('returns');
Route::livewire('/terms', 'pages::shop.terms')->name('terms');
Route::livewire('/privacy', 'pages::shop.privacy')->name('privacy');
Route::livewire('/cookies', 'pages::shop.cookies')->name('cookies');

Route::livewire('/cart', 'pages::shop.cart')->name('cart');
Route::livewire('/checkout', 'pages::shop.checkout')->name('checkout');
Route::livewire('/order/confirmation/{order:order_number}', 'pages::shop.order-success')->name('order.success');

Route::post('/webhooks/paystack', [PaystackWebhookController::class, 'handle'])->name('webhooks.paystack');

Route::middleware(['auth'])->group(function (): void {
    Route::livewire('/orders', 'pages::shop.orders')->name('orders.index');
    Route::livewire('/orders/{order}', 'pages::shop.order-show')->name('orders.show');
});
