<?php # [BlazeFolded]:{flux::icon.plus}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/plus.blade.php}:{1788798826} ?>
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
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('export-menu', ['dataset' => 'products']);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2858129464-0', $__key);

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
            <a href="<?php echo e(route('admin.products.create')); ?>" wire:navigate
                class="inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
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
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'admin-product-'.e($product->id).''; ?>wire:key="admin-product-<?php echo e($product->id); ?>" class="hover:bg-zinc-50">
                        <td class="flex items-center gap-3 px-4 py-3">
                            <span class="size-10 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->displayImageUrl()): ?>
                                    <img src="<?php echo e($product->displayImageUrl(320)); ?>" alt="<?php echo e($product->name); ?>" loading="lazy" class="h-full w-full object-contain p-1" />
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                            <span class="max-w-xs truncate font-medium text-zinc-800"><?php echo e($product->name); ?></span>
                        </td>
                        <td class="px-4 py-3 text-zinc-500"><?php echo e($product->category?->name ?? '—'); ?></td>
                        <td class="px-4 py-3 text-zinc-700"><?php echo e($product->currency); ?>

                            <?php echo e(number_format((float) $product->price, 0)); ?></td>
                        <td class="px-4 py-3">
                            <span
                                class="<?php echo e($product->stock_quantity <= 5 ? 'font-semibold text-red-600' : 'text-zinc-700'); ?>">
                                <?php echo e($product->stock_quantity); ?>

                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleActive(<?php echo e($product->id); ?>)">
                                <?php if (isset($component)) { $__componentOriginal27b56cd42c93b4755bf06165abfc46ce = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal27b56cd42c93b4755bf06165abfc46ce = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.status-badge','data' => ['status' => $product->is_active ? 'active' : 'inactive']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->is_active ? 'active' : 'inactive')]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal27b56cd42c93b4755bf06165abfc46ce)): ?>
<?php $attributes = $__attributesOriginal27b56cd42c93b4755bf06165abfc46ce; ?>
<?php unset($__attributesOriginal27b56cd42c93b4755bf06165abfc46ce); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal27b56cd42c93b4755bf06165abfc46ce)): ?>
<?php $component = $__componentOriginal27b56cd42c93b4755bf06165abfc46ce; ?>
<?php unset($__componentOriginal27b56cd42c93b4755bf06165abfc46ce); ?>
<?php endif; ?>
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="<?php echo e(route('admin.products.edit', $product)); ?>" wire:navigate
                                class="font-medium text-teal-700 hover:underline">Edit</a>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-zinc-400">No products found.</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <?php echo e($products->links()); ?>

    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡products.blade.php ENDPATH**/ ?>