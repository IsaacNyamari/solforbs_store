<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class Cart
{
    private const SESSION_KEY = 'cart';

    public function add(Product $product, int $quantity = 1): void
    {
        $items = $this->rawItems();
        $current = (int) ($items[$product->id]['quantity'] ?? 0);
        $items[$product->id] = ['quantity' => min($current + $quantity, max($product->stock_quantity, 1))];

        Session::put(self::SESSION_KEY, $items);
    }

    public function update(int $productId, int $quantity): void
    {
        $items = $this->rawItems();

        if ($quantity <= 0) {
            unset($items[$productId]);
        } else {
            $items[$productId] = ['quantity' => $quantity];
        }

        Session::put(self::SESSION_KEY, $items);
    }

    public function remove(int $productId): void
    {
        $items = $this->rawItems();
        unset($items[$productId]);

        Session::put(self::SESSION_KEY, $items);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    /**
     * @return Collection<int, array{product: Product, quantity: int, subtotal: float}>
     */
    public function items(): Collection
    {
        $raw = $this->rawItems();

        if ($raw === []) {
            return collect();
        }

        $products = Product::query()->whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->map(function (array $entry, int $productId) use ($products): ?array {
                $product = $products->get($productId);

                if (! $product) {
                    return null;
                }

                $quantity = min((int) $entry['quantity'], max($product->stock_quantity, 0));

                if ($quantity <= 0) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => round((float) $product->price * $quantity, 2),
                ];
            })
            ->filter()
            ->values();
    }

    public function count(): int
    {
        return (int) $this->items()->sum('quantity');
    }

    public function subtotal(): float
    {
        return (float) $this->items()->sum('subtotal');
    }

    public function isEmpty(): bool
    {
        return $this->items()->isEmpty();
    }

    /**
     * @return array<int, array{quantity: int}>
     */
    private function rawItems(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }
}
