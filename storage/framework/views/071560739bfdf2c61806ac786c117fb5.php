<?php

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.admin')] #[Title('Customers')] class extends Component {
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function with(): array
    {
        return [
            'customers' => User::query()
                ->where('role', 'customer')
                ->withCount(['orders' => fn(Builder $q) => $q->where('payment_status', 'paid')])
                ->withSum(['orders as total_spent' => fn(Builder $q) => $q->where('payment_status', 'paid')], 'total')
                ->when($this->search !== '', fn($q) => $q->where(fn($qq) => $qq->where('name', 'like', '%' . $this->search . '%')->orWhere('email', 'like', '%' . $this->search . '%')))
                ->latest()
                ->paginate(20),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-zinc-900">Customers</h1>

        <div class="flex flex-wrap items-center gap-2">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('export-menu', ['dataset' => 'customers']);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3974741823-0', $__key);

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

            <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search by name or email..."
                class="rounded-lg border border-zinc-300 px-3 py-2 text-sm focus:border-teal-600 focus:ring-1 focus:ring-teal-600 focus:outline-none" />
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 text-xs tracking-wide text-zinc-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Joined</th>
                    <th class="px-4 py-3">Orders</th>
                    <th class="px-4 py-3 text-right">Total Spent</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'admin-customer-'.e($customer->id).''; ?>wire:key="admin-customer-<?php echo e($customer->id); ?>" class="hover:bg-zinc-50">
                        <td class="px-4 py-3">
                            <span class="font-medium text-zinc-800"><?php echo e($customer->name); ?></span>
                            <div class="text-xs text-zinc-400"><?php echo e($customer->email); ?></div>
                        </td>
                        <td class="px-4 py-3 text-zinc-500"><?php echo e($customer->created_at->format('d M Y')); ?></td>
                        <td class="px-4 py-3 text-zinc-700"><?php echo e($customer->orders_count); ?></td>
                        <td class="px-4 py-3 text-right font-medium text-zinc-900">KES
                            <?php echo e(number_format((float) ($customer->total_spent ?? 0), 0)); ?></td>
                        <td class="px-4 py-3 text-right">
                            <a href="<?php echo e(route('admin.customers.show', $customer)); ?>" wire:navigate
                                class="font-medium text-teal-700 hover:underline">View</a>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-zinc-400">No customers found.</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <?php echo e($customers->links()); ?>

    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/admin/⚡customers.blade.php ENDPATH**/ ?>