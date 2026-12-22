<?php

use App\Models\Brand;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.admin')] #[Title('Brands')] class extends Component {
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function delete(int $brandId): void
    {
        $brand = Brand::query()->withCount('products')->findOrFail($brandId);

        if ($brand->products_count > 0) {
            Flux::toast(variant: 'danger', text: "Cannot delete \"{$brand->name}\" — it still has {$brand->products_count} products.");

            return;
        }

        $brand->delete();

        Flux::toast(variant: 'success', text: 'Brand deleted.');
    }

    public function with(): array
    {
        return [
            'brands' => Brand::query()
                ->withCount('products')
                ->when($this->search !== '', fn($q) => $q->where('name', 'like', '%' . $this->search . '%'))
                ->orderBy('name')
                ->paginate(20),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-zinc-900">Brands</h1>

        <div class="flex flex-wrap items-center gap-2">
            <livewire:export-menu dataset="brands" />
            <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search brands..."
                class="rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
            <a href="{{ route('admin.brands.create') }}" wire:navigate
                class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                Add Brand
            </a>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Brand</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Products</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($brands as $brand)
                    <tr wire:key="admin-brand-{{ $brand->id }}" class="hover:bg-zinc-50">
                        <td class="px-4 py-3 font-medium text-zinc-800">{{ $brand->name }}</td>
                        <td class="px-4 py-3 text-zinc-500">{{ $brand->slug }}</td>
                        <td class="px-4 py-3 text-zinc-700">{{ $brand->products_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.brands.edit', $brand) }}" wire:navigate
                                class="mr-3 font-medium text-teal-700 hover:underline">Edit</a>
                            <x-confirm-modal name="delete-brand-{{ $brand->id }}" action="delete({{ $brand->id }})" title="Delete this brand?" confirm="Delete">
                                <button type="button"
                                    class="font-medium text-red-600 hover:underline">Delete</button>
                            </x-confirm-modal>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-zinc-400">No brands found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $brands->links() }}
    </div>
</div>
