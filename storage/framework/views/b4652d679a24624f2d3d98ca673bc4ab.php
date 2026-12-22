<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Returns & Refunds')] class extends Component {
    //
};
?>

<?php
    $store = config('app.name');
    $windowDays = (int) config('shop.returns.window_days');
    $refundDays = (int) config('shop.returns.refund_days');
?>

<?php if (isset($component)) { $__componentOriginala00c9bab2c4c36bf38e4ae15c8ca4fca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala00c9bab2c4c36bf38e4ae15c8ca4fca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.legal-page','data' => ['title' => 'Returns & Refunds','routeName' => 'returns','updated' => '5 November 2026','description' => 'Return an item within ' . $windowDays . ' days of delivery. How returns, exchanges and M-Pesa refunds work at ' . $store . '.','intro' => 'Not happy with your order? You can ask to return it within ' . $windowDays . ' days of delivery. Here is how returns, exchanges and refunds work.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.legal-page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Returns & Refunds','route-name' => 'returns','updated' => '5 November 2026','description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Return an item within ' . $windowDays . ' days of delivery. How returns, exchanges and M-Pesa refunds work at ' . $store . '.'),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Not happy with your order? You can ask to return it within ' . $windowDays . ' days of delivery. Here is how returns, exchanges and refunds work.')]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>


    <div class="mb-6 grid gap-3 sm:grid-cols-3">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
            ['icon' => 'calendar-days', 'title' => $windowDays . '-day returns', 'text' => 'Request a return within ' . $windowDays . ' days of delivery.'],
            ['icon' => 'arrow-path', 'title' => 'Exchange or refund', 'text' => 'Get a replacement, or your money back to M-Pesa.'],
            ['icon' => 'shield-check', 'title' => 'Faulty? We cover it', 'text' => 'No return delivery cost for faulty or wrong items.'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $highlight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="rounded-xl bg-teal-50 p-4">
                <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => $highlight['icon'], 'class' => 'mb-2 size-6 text-teal-700']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_55da405c458bb15dd797a1843ceb93fe')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'); require $__blaze->compiledPath.'/55da405c458bb15dd797a1843ceb93fe.php'; } ?>
<?php $__blaze->pushData(['name' => $highlight['icon'],'class' => 'mb-2 size-6 text-teal-700']); ?>
<?php _55da405c458bb15dd797a1843ceb93fe($__blaze, ['name' => $highlight['icon'],'class' => 'mb-2 size-6 text-teal-700'], [], ['name'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                <p class="font-semibold text-zinc-900"><?php echo e($highlight['title']); ?></p>
                <p class="text-sm text-zinc-600"><?php echo e($highlight['text']); ?></p>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    <h2 id="check-on-delivery">1. Check your order on delivery</h2>
    <p>
        Please open and check your package when it arrives. If the box is damaged, an item is missing or you received the wrong product,
        tell the rider and <a href="<?php echo e(route('contact')); ?>" wire:navigate>contact us</a> the same day, with photos if you can. This helps us
        put things right quickly.
    </p>

    <h2 id="eligible">2. What you can return</h2>
    <p>You can ask to return an item within <strong><?php echo e($windowDays); ?> days of delivery</strong> if:</p>
    <ul>
        <li>it is faulty, damaged or not working when it arrives;</li>
        <li>it is not the item you ordered, or it is not as described on our website; or</li>
        <li>you changed your mind, as long as the item is <strong>unused, in its original sealed packaging</strong>, with all accessories,
            manuals, free gifts and the receipt or order number.</li>
    </ul>

    <h2 id="not-eligible">3. What we cannot accept</h2>
    <ul>
        <li>Items damaged by misuse, accidents, liquid, power surges or unauthorised repairs.</li>
        <li>Change-of-mind returns of opened or used items, or items without their original packaging and accessories.</li>
        <li>Items with removed, changed or unreadable serial numbers or warranty stickers.</li>
        <li>Software, licence keys, gift cards and other digital products once activated or revealed.</li>
        <li>Opened consumables such as ink, toner and batteries, and in-ear headphones once the seal is broken, for hygiene reasons.</li>
        <li>Requests made after the <?php echo e($windowDays); ?>-day return period. Faults after that are handled under the warranty (see section 7).</li>
    </ul>

    <h2 id="how-to-return">4. How to return an item</h2>
    <ol>
        <li><a href="<?php echo e(route('contact')); ?>" wire:navigate>Contact us</a> within <?php echo e($windowDays); ?> days of delivery with your
            <strong>order number</strong>, the item you want to return, the reason and, for faults or damage, photos or a short video.</li>
        <li>We will reply with a return approval and tell you how to send the item back or arrange a collection.</li>
        <li>Pack the item securely in its original packaging with all accessories.</li>
        <li>Once we receive it, we inspect it and let you know the outcome.</li>
    </ol>
    <p>Please do not send items back without contacting us first, as we may not be able to match them to your order.</p>

    <h2 id="return-costs">5. Return delivery costs</h2>
    <ul>
        <li><strong>Faulty, damaged or wrong items:</strong> we cover the cost of getting the item back and sending you a replacement.</li>
        <li><strong>Change of mind:</strong> you pay to send the item back to us.</li>
    </ul>

    <h2 id="refunds">6. Refunds</h2>
    <p>After we inspect and approve your return, you can choose a replacement, an exchange for another item, or a refund.</p>
    <ul>
        <li>Refunds go back to the <strong>M-Pesa number or payment method you paid with</strong>, through Paystack.</li>
        <li>We send approved refunds within <strong><?php echo e($refundDays); ?> business days</strong> of approval. Your provider may take a little longer
            to show it.</li>
        <li>You get back the price you paid for the item. The delivery fee is paid to the rider on delivery and is refunded only when the
            return is because of our mistake or a faulty item.</li>
        <li>If you exchange for a more expensive item, you pay the difference. If it costs less, we refund the difference.</li>
    </ul>

    <h2 id="warranty">7. Warranty</h2>
    <p>
        Many products come with a manufacturer's warranty. The length and terms depend on the product and brand and are shown on the product
        or its packaging. If an item develops a fault after the return period but within its warranty, contact us with your order number and we
        will help you with the repair or replacement through the brand or its authorised service centre.
    </p>

    <h2 id="cancellations">8. Cancelling an order</h2>
    <p>
        You can cancel a paid order for a full refund before it is dispatched by <a href="<?php echo e(route('contact')); ?>" wire:navigate>contacting us</a>
        as soon as possible. Once an order is on its way, it can be returned under this policy instead. If we cannot fulfil an order, for example
        because an item has sold out, we will tell you and refund you in full.
    </p>

    <h2 id="your-rights">9. Your legal rights</h2>
    <p>
        This policy adds to, and does not take away, your rights under Kenyan law, including the Consumer Protection Act, 2012. See also our
        <a href="<?php echo e(route('terms')); ?>" wire:navigate>Terms &amp; Conditions</a> and <a href="<?php echo e(route('delivery')); ?>" wire:navigate>Delivery information</a>.
    </p>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala00c9bab2c4c36bf38e4ae15c8ca4fca)): ?>
<?php $attributes = $__attributesOriginala00c9bab2c4c36bf38e4ae15c8ca4fca; ?>
<?php unset($__attributesOriginala00c9bab2c4c36bf38e4ae15c8ca4fca); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala00c9bab2c4c36bf38e4ae15c8ca4fca)): ?>
<?php $component = $__componentOriginala00c9bab2c4c36bf38e4ae15c8ca4fca; ?>
<?php unset($__componentOriginala00c9bab2c4c36bf38e4ae15c8ca4fca); ?>
<?php endif; ?>
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡returns.blade.php ENDPATH**/ ?>