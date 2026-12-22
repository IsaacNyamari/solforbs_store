<?php # [BlazeFolded]:{flux::icon.truck}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/truck.blade.php}:{1788798826} ?>
<?php

use App\Models\Category;
use App\Support\Shipping;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Delivery Information')] class extends Component {
    public ?string $area = null;

    /**
     * @var array{name: string, county?: string, intro?: ?string, delivery_estimate?: ?string, pickup?: ?string}|null
     */
    public ?array $serviceArea = null;

    public function mount(?string $area = null): void
    {
        if ($area !== null) {
            $this->serviceArea = Shipping::serviceAreas()[$area] ?? abort(404);
            $this->area = $area;
        }
    }

    #[Computed]
    public function popularCategories()
    {
        return Category::query()->whereHas('products', fn ($query) => $query->active())->withCount('products')->orderByDesc('products_count')->limit(8)->get();
    }
};
?>

<div>
    <?php
        $areas = Shipping::serviceAreas();
        $currency = config('shop.currency');
        $areaName = $serviceArea['name'] ?? null;
        $hasIntro = filled($serviceArea['intro'] ?? null);
    ?>

    <?php if (isset($component)) { $__componentOriginal5d0a24dd43287eafaf3e24ec153646b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.seo.meta','data' => ['title' => $areaName ? 'Electronics Delivery to ' . $areaName : 'Delivery Information - Shipping Across Kenya','description' => $areaName
            ? 'Order electronics and gadgets online for delivery to ' . $areaName . '. ' . Shipping::summary()
            : Shipping::summary() . ' See delivery fees and how ordering works at ' . config('app.name') . '.','canonical' => $area ? route('delivery.area', $area) : route('delivery'),'robots' => $area && ! $hasIntro ? 'noindex, follow' : null,'jsonLd' => [\App\Support\StructuredData::breadcrumbs(array_values(array_filter([
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Delivery', 'url' => route('delivery')],
            $area ? ['name' => $areaName, 'url' => route('delivery.area', $area)] : null,
        ])))]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('seo.meta'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($areaName ? 'Electronics Delivery to ' . $areaName : 'Delivery Information - Shipping Across Kenya'),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($areaName
            ? 'Order electronics and gadgets online for delivery to ' . $areaName . '. ' . Shipping::summary()
            : Shipping::summary() . ' See delivery fees and how ordering works at ' . config('app.name') . '.'),'canonical' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($area ? route('delivery.area', $area) : route('delivery')),'robots' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($area && ! $hasIntro ? 'noindex, follow' : null),'json-ld' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([\App\Support\StructuredData::breadcrumbs(array_values(array_filter([
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Delivery', 'url' => route('delivery')],
            $area ? ['name' => $areaName, 'url' => route('delivery.area', $area)] : null,
        ])))])]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3)): ?>
<?php $attributes = $__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3; ?>
<?php unset($__attributesOriginal5d0a24dd43287eafaf3e24ec153646b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5d0a24dd43287eafaf3e24ec153646b3)): ?>
<?php $component = $__componentOriginal5d0a24dd43287eafaf3e24ec153646b3; ?>
<?php unset($__componentOriginal5d0a24dd43287eafaf3e24ec153646b3); ?>
<?php endif; ?>

    <div class="mx-auto max-w-3xl px-4 py-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-sm text-zinc-500">
            <a href="<?php echo e(route('home')); ?>" wire:navigate class="hover:text-teal-700">Home</a>
            <span class="mx-1">/</span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($area): ?>
                <a href="<?php echo e(route('delivery')); ?>" wire:navigate class="hover:text-teal-700">Delivery</a>
                <span class="mx-1">/</span>
                <span class="text-zinc-700" aria-current="page"><?php echo e($areaName); ?></span>
            <?php else: ?>
                <span class="text-zinc-700" aria-current="page">Delivery</span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>

        <h1 class="mb-4 text-2xl font-bold text-zinc-900">
            <?php echo e($areaName ? 'Delivery to ' . $areaName : 'Delivery Information'); ?>

        </h1>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasIntro): ?>
            <p class="mb-6 text-zinc-600"><?php echo e($serviceArea['intro']); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="mb-6 flex items-start gap-3 rounded-xl border border-teal-200 bg-teal-50 p-4 text-sm text-teal-900">
            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5 shrink-0 text-teal-700" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            <p><strong>Online orders, delivered to you.</strong> <?php echo e(Shipping::onlineOnlyNotice()); ?></p>
        </div>

        <section class="mb-6 rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-3 text-lg font-semibold text-zinc-900">Delivery fees</h2>
            <dl class="grid gap-2 text-sm text-zinc-600 sm:grid-cols-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = Shipping::zones(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div>
                        <dt class="font-medium text-zinc-800"><?php echo e($zone['label']); ?></dt>
                        <dd>
                            <?php echo e($zone['fee'] > 0 ? $currency . ' ' . number_format($zone['fee'], 0) : 'Free'); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($zone['free_over_threshold'] && $zone['fee'] > 0): ?>
                                &middot; <strong class="text-teal-700">free on orders of <?php echo e($currency); ?> <?php echo e(number_format(Shipping::freeThreshold(), 0)); ?> or more</strong>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </dd>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(filled($serviceArea['delivery_estimate'] ?? null)): ?>
                    <div>
                        <dt class="font-medium text-zinc-800">Estimated delivery time</dt>
                        <dd><?php echo e($serviceArea['delivery_estimate']); ?></dd>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </dl>
            <p class="mt-3 text-sm text-zinc-500">
                Choose your delivery area at checkout to see the fee. At checkout you pay only for the products, securely through Paystack;
                the delivery fee is paid on delivery. All prices are in Kenya Shillings (<?php echo e($currency); ?>).
            </p>
        </section>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $area && $areas !== []): ?>
            <section class="mb-6 rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-3 text-lg font-semibold text-zinc-900">Delivery areas</h2>
                <ul class="flex flex-wrap gap-2 text-sm">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slug => $serviceAreaItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li>
                            <a href="<?php echo e(route('delivery.area', $slug)); ?>" wire:navigate
                                class="inline-block rounded-full border border-zinc-200 px-3 py-1 text-zinc-700 hover:border-teal-600 hover:text-teal-700"><?php echo e($serviceAreaItem['name']); ?></a>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ul>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <section class="mb-6 rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="mb-3 text-lg font-semibold text-zinc-900">Need help with an order?</h2>
            <p class="text-sm text-zinc-600">
                Questions about delivery to your town? <a href="<?php echo e(route('contact')); ?>" wire:navigate class="text-teal-700 hover:underline">Contact us</a>
                and our team will get back to you.
            </p>
        </section>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->popularCategories->isNotEmpty()): ?>
            <section>
                <h2 class="mb-3 text-lg font-semibold text-zinc-900">Popular categories</h2>
                <ul class="flex flex-wrap gap-2 text-sm">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->popularCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li>
                            <a href="<?php echo e(route('shop.category', $category->slug)); ?>" wire:navigate
                                class="inline-block rounded-full border border-zinc-200 bg-white px-3 py-1 text-zinc-700 hover:border-teal-600 hover:text-teal-700"><?php echo e($category->name); ?></a>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ul>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡delivery.blade.php ENDPATH**/ ?>