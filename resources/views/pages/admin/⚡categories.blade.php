<?php

use App\Models\Category;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.admin')] #[Title('Categories')] class extends Component {
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function delete(int $categoryId): void
    {
        $category = Category::query()->withCount('products')->findOrFail($categoryId);

        if ($category->products_count > 0) {
            Flux::toast(variant: 'danger', text: "Cannot delete \"{$category->name}\" — it still has {$category->products_count} products.");

            return;
        }

        $category->delete();

        Flux::toast(variant: 'success', text: 'Category deleted.');
    }

    public function with(): array
    {
        return [
            'categories' => Category::query()
                ->with('imageAsset')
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
        <h1 class="text-2xl font-bold text-zinc-900">Categories</h1>

        <div class="flex flex-wrap items-center gap-2">
            <livewire:export-menu dataset="categories" />
            <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search categories..."
                class="rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
            <a href="{{ route('admin.categories.create') }}" wire:navigate
                class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                Add Category
            </a>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Products</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($categories as $category)
                    <tr wire:key="admin-category-{{ $category->id }}" class="hover:bg-zinc-50">
                        <td class="flex items-center gap-3 px-4 py-3">
                            <span class="size-10 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                                @if ($category->displayImageUrl())
                                    <img src="{{ $category->displayImageUrl(320) }}" alt="{{ $category->name }}" loading="lazy" class="h-full w-full object-cover" />
                                @endif
                            </span>
                            <span class="font-medium text-zinc-800">{{ $category->name }}</span>
                        </td>
                        <td class="px-4 py-3 text-zinc-500">{{ $category->slug }}</td>
                        <td class="px-4 py-3 text-zinc-700">{{ $category->products_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.categories.edit', $category) }}" wire:navigate
                                class="mr-3 font-medium text-teal-700 hover:underline">Edit</a>
                            <x-confirm-modal name="delete-category-{{ $category->id }}" action="delete({{ $category->id }})" title="Delete this category?" confirm="Delete">
                                <button type="button"
                                    class="font-medium text-red-600 hover:underline">Delete</button>
                            </x-confirm-modal>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-zinc-400">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $categories->links() }}
    </div>
</div>
