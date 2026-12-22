<?php

namespace App\Livewire\Concerns;

use App\Models\Product;
use App\Services\Cart;
use Flux\Flux;

trait AddsToCart
{
    public function addToCart(int $productId, Cart $cart): void
    {
        $product = Product::query()->active()->findOrFail($productId);

        if ($product->stock_quantity < 1) {
            Flux::toast(variant: 'danger', text: 'This product is out of stock.');

            return;
        }

        $cart->add($product);
        $this->dispatch('cart-updated');
        $this->dispatch('analytics', name: 'add_to_cart', params: [
            'currency' => $product->currency,
            'value' => (float) $product->price,
            'items' => [['item_id' => (string) ($product->sku ?: $product->id), 'item_name' => $product->name, 'price' => (float) $product->price, 'quantity' => 1]],
        ]);

        Flux::toast(variant: 'success', text: "{$product->name} added to cart.");
    }
}
