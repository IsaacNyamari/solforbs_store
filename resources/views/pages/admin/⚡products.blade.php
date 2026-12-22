<?php

use App\Models\Product;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.admin')] #[Title('Products & Inventory')] class extends Component {
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'status')]
    public string $status = 'all';

    public function updating($property): void
    {
        if (in_array($property, ['search', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function toggleActive(int $productId): void
    {
        $product = Product::query()->findOrFail($productId);
        $product->update(['is_active' => !$product->is_active]);

        Flux::toast(variant: 'success', text: $product->is_active ? 'Product activated.' : 'Product deactivated.');
    }

    public function with(): array
    {
        return [
            'products' => Product::query()
                ->with('category')
                ->when($this->search !== '', fn($q) => $q->where(fn($qq) => $qq->where('name', 'like', '%' . $this->search . '%')->orWhere('sku', 'like', '%' . $this->search . '%')))
                ->when($this->status === 'active', fn($q) => $q->where('is_active', true))
                ->when($this->status === 'inactive', fn($q) => $q->where('is_active', false))
                ->when($this->status === 'low_stock', fn($q) => $q->where('stock_quantity', '<=', 5))
                ->when($this->status === 'out_of_stock', fn($q) => $q->where('stock_quantity', 0)->where('is_active', true))
                ->latest()
                ->paginate(20),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-zinc-900">Products &amp; Inventory</h1>

        <div class="flex flex-wrap items-center gap-2">
            <livewire:export-menu dataset="products" />
            <a href="{{ route('admin.products.create') }}" wire:navigate
                class="inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                <flux:icon.plus class="size-4" />
                Add product
            </a>
            <div class="relative">
                <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search by name or SKU..."
                    class="rounded-lg border border-zinc-300 py-2 pr-8 pl-3 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
                <svg wire:loading wire:target="search"
                    class="absolute top-1/2 right-2.5 size-4 -translate-y-1/2 animate-spin text-teal-600"
                    viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
            </div>
            <select wire:model.live="status"
                class="rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none">
                <option value="all">All Products</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="low_stock">Low Stock (&le; 5)</option>
                <option value="out_of_stock">Out of Stock (active)</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Product</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Price</th>
                    <th class="px-4 py-3">Stock</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($products as $product)
                    <tr wire:key="admin-product-{{ $product->id }}" class="hover:bg-zinc-50">
                        <td class="flex items-center gap-3 px-4 py-3">
                            <span class="size-10 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                                @if ($product->displayImageUrl())
                                    <img src="{{ $product->displayImageUrl(320) }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-contain p-1" />
                                @endif
                            </span>
                            <span class="max-w-xs truncate font-medium text-zinc-800">{{ $product->name }}</span>
                        </td>
                        <td class="px-4 py-3 text-zinc-500">{{ $product->category?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-zinc-700">{{ $product->currency }}
                            {{ number_format((float) $product->price, 0) }}</td>
                        <td class="px-4 py-3">
                            <span
                                class="{{ $product->stock_quantity <= 5 ? 'font-semibold text-red-600' : 'text-zinc-700' }}">
                                {{ $product->stock_quantity }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleActive({{ $product->id }})">
                                <x-shop.status-badge :status="$product->is_active ? 'active' : 'inactive'" />
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.products.edit', $product) }}" wire:navigate
                                class="font-medium text-teal-700 hover:underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-zinc-400">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
