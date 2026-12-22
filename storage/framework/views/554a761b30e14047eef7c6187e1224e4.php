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
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('export-menu', ['dataset' => 'categories']);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3199198082-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
            <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search categories..."
                class="rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
            <a href="<?php echo e(route('admin.categories.create')); ?>" wire:navigate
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
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'admin-category-'.e($category->id).''; ?>wire:key="admin-category-<?php echo e($category->id); ?>" class="hover:bg-zinc-50">
                        <td class="flex items-center gap-3 px-4 py-3">
                            <span class="size-10 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->displayImageUrl()): ?>
                                    <img src="<?php echo e($category->displayImageUrl(320)); ?>" alt="<?php echo e($category->name); ?>" loading="lazy" class="h-full w-full object-cover" />
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                            <span class="font-medium text-zinc-800"><?php echo e($category->name); ?></span>
                        </td>
                        <td class="px-4 py-3 text-zinc-500"><?php echo e($category->slug); ?></td>
                        <td class="px-4 py-3 text-zinc-700"><?php echo e($category->products_count); ?></td>
                        <td class="px-4 py-3 text-right">
                            <a href="<?php echo e(route('admin.categories.edit', $category)); ?>" wire:navigate
                                class="mr-3 font-medium text-teal-700 hover:underline">Edit</a>
                            <button wire:click="delete(<?php echo e($category->id); ?>)" wire:confirm="Delete this category?"
                                class="font-medium text-red-600 hover:underline">Delete</button>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-zinc-400">No categories found.</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <?php echo e($categories->links()); ?>

    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡categories.blade.php ENDPATH**/ ?>