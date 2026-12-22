<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Terms & Conditions')] class extends Component {
    //
};
?>

<?php
    $store = config('app.name');
    $website = \App\Support\Letterhead::details()['website'];
?>

<?php if (isset($component)) { $__componentOriginala00c9bab2c4c36bf38e4ae15c8ca4fca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala00c9bab2c4c36bf38e4ae15c8ca4fca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.legal-page','data' => ['title' => 'Terms & Conditions','routeName' => 'terms','updated' => '5 November 2026','description' => 'The terms that apply when you shop online at ' . $store . ': orders, M-Pesa payment, delivery, returns and your rights.','intro' => 'These terms apply when you use ' . $website . ' and buy from ' . $store . '. Please read them before you place an order. By using the website or placing an order, you agree to them.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.legal-page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Terms & Conditions','route-name' => 'terms','updated' => '5 November 2026','description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('The terms that apply when you shop online at ' . $store . ': orders, M-Pesa payment, delivery, returns and your rights.'),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('These terms apply when you use ' . $website . ' and buy from ' . $store . '. Please read them before you place an order. By using the website or placing an order, you agree to them.')]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>


    <h2 id="about">1. About us</h2>
    <p>
        <?php echo e($store); ?> is an online electronics store serving customers in Kenya. We sell <strong>online only</strong> and deliver every order to
        the customer. We do not take walk-in sales or in-store pickups.
    </p>

    <h2 id="using-the-website">2. Using the website</h2>
    <ul>
        <li>You must be at least 18 years old, or have a parent or guardian's permission, to place an order.</li>
        <li>If you create an account, keep your password safe. You are responsible for activity on your account and should tell us straight away
            if you think someone else has used it.</li>
        <li>Do not misuse the website: no attempts to break in, overload it, scrape it, place fake orders or upload harmful content.
            We may suspend accounts that do.</li>
    </ul>

    <h2 id="products-and-prices">3. Products and prices</h2>
    <ul>
        <li>All prices are in Kenya Shillings (KES). The price you pay is the price shown in your cart when you place the order.</li>
        <li>We try hard to describe products and show prices accurately. Product photos are for illustration and colours may look a little
            different on your screen.</li>
        <li>If a product is listed at a clearly wrong price because of an error, we will contact you before dispatch. You can then choose to pay the
            correct price or cancel for a full refund.</li>
        <li>Stock is limited and offers or sale prices may end at any time.</li>
    </ul>

    <h2 id="orders">4. Orders</h2>
    <p>
        Your order is placed when you complete payment at checkout. We then email you a confirmation with your order number. We may cancel an
        order, with a full refund, if an item is out of stock, a price was shown in error, we cannot deliver to your address, or we suspect fraud.
    </p>

    <h2 id="payment">5. Payment</h2>
    <ul>
        <li>You pay for the products online at checkout with <strong>M-Pesa, processed securely by Paystack</strong>. We do not see or store your
            M-Pesa PIN or card details.</li>
        <li>The amount charged at checkout covers the products only. <strong>The delivery fee is paid on delivery</strong> and is shown at checkout
            before you pay.</li>
        <li>Your order is confirmed only after the payment succeeds.</li>
    </ul>

    <h2 id="delivery">6. Delivery</h2>
    <ul>
        <li>We deliver within Kenya. Fees by area are shown on our <a href="<?php echo e(route('delivery')); ?>" wire:navigate>Delivery information</a> page
            and at checkout.</li>
        <li>Please give a correct address and phone number and make sure someone is available to receive the order. If a delivery fails because
            of wrong details or no one is available, we may charge for another attempt.</li>
        <li>Delivery times are estimates. We will keep you updated if there is a delay.</li>
        <li>The items become your responsibility once they are delivered to you or the person you name.</li>
    </ul>

    <h2 id="returns">7. Returns, refunds and warranty</h2>
    <p>
        Returns, exchanges, refunds and warranty claims are covered by our <a href="<?php echo e(route('returns')); ?>" wire:navigate>Returns &amp; Refunds policy</a>,
        which forms part of these terms.
    </p>

    <h2 id="assistant">8. Shopping assistant</h2>
    <p>
        Our website may include an automated shopping assistant that suggests products and answers questions. Its answers are generated
        automatically and can be wrong, so please check the product page, price and specifications before you buy. The product page and your
        order confirmation are what count.
    </p>

    <h2 id="intellectual-property">9. Content and trademarks</h2>
    <p>
        The website's design, text, logo and graphics belong to <?php echo e($store); ?> or its licensors. Brand names, logos and product images belong to
        their owners and are used only to identify the products we sell. You may not copy or reuse our content for commercial purposes without
        permission.
    </p>

    <h2 id="liability">10. Our responsibility to you</h2>
    <p>
        We are responsible for losses you suffer that are a foreseeable result of us breaking these terms or failing to use reasonable care. We
        are not responsible for losses that were not foreseeable, for business losses, or for delays or failures caused by events outside our
        reasonable control. Nothing in these terms limits liability that cannot be limited by law, or your rights under the Consumer Protection
        Act, 2012 and other Kenyan law.
    </p>

    <h2 id="privacy">11. Your privacy</h2>
    <p>
        We handle your personal data as described in our <a href="<?php echo e(route('privacy')); ?>" wire:navigate>Privacy Policy</a> and
        <a href="<?php echo e(route('cookies')); ?>" wire:navigate>Cookie Policy</a>.
    </p>

    <h2 id="changes">12. Changes to these terms</h2>
    <p>
        We may update these terms from time to time, for example when we add new services or the law changes. The version on this page when you
        place an order applies to that order.
    </p>

    <h2 id="law">13. Governing law</h2>
    <p>
        These terms are governed by the laws of Kenya. If there is a dispute, please contact us first and we will try to resolve it quickly. If we
        cannot, the courts of Kenya will have jurisdiction.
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
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡terms.blade.php ENDPATH**/ ?>