<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Privacy Policy')] class extends Component {
    //
};
?>

<?php
    $store = config('app.name');
    $business = \App\Support\Letterhead::details();
?>

<?php if (isset($component)) { $__componentOriginala00c9bab2c4c36bf38e4ae15c8ca4fca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala00c9bab2c4c36bf38e4ae15c8ca4fca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.legal-page','data' => ['title' => 'Privacy Policy','routeName' => 'privacy','updated' => '5 November 2026','description' => 'How ' . $store . ' collects, uses and protects your personal data, and your rights under the Kenya Data Protection Act, 2019.','intro' => 'Your privacy matters to us. This policy explains what personal data ' . $store . ' collects when you shop with us, why, who we share it with and the choices you have, in line with the Data Protection Act, 2019 of Kenya.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.legal-page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Privacy Policy','route-name' => 'privacy','updated' => '5 November 2026','description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('How ' . $store . ' collects, uses and protects your personal data, and your rights under the Kenya Data Protection Act, 2019.'),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Your privacy matters to us. This policy explains what personal data ' . $store . ' collects when you shop with us, why, who we share it with and the choices you have, in line with the Data Protection Act, 2019 of Kenya.')]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>


    <h2 id="who-we-are">1. Who we are</h2>
    <p>
        <?php echo e($store); ?> (<?php echo e($business['website']); ?>) is the data controller for the personal data described here.
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($business['address']): ?>
            Our address is <?php echo e($business['address']); ?>.
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        You can reach us through our <a href="<?php echo e(route('contact')); ?>" wire:navigate>contact page</a><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($business['email']): ?>
            or at <a href="mailto:<?php echo e($business['email']); ?>"><?php echo e($business['email']); ?></a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>.
    </p>

    <h2 id="what-we-collect">2. What we collect</h2>
    <ul>
        <li><strong>Order details:</strong> your name, email address, phone number, delivery address, town and delivery area, and the items you buy.</li>
        <li><strong>Account details:</strong> if you register, your name, email address and password (stored only in encrypted, hashed form), and
            your order history.</li>
        <li><strong>Payment details:</strong> payments are handled by Paystack. We receive the payment reference, amount and status. We never
            see or store your M-Pesa PIN or card numbers.</li>
        <li><strong>Messages:</strong> what you send us through the contact form or customer care.</li>
        <li><strong>Shopping assistant:</strong> questions you type into the assistant, so it can suggest products.</li>
        <li><strong>Technical data:</strong> your IP address, browser and device type, pages visited and essential cookies. With your consent,
            analytics data as explained in our <a href="<?php echo e(route('cookies')); ?>" wire:navigate>Cookie Policy</a>.</li>
    </ul>

    <h2 id="how-we-use-it">3. How we use it, and why</h2>
    <ul>
        <li><strong>To process and deliver your orders</strong>, take payment, send order confirmations and updates, and handle returns and
            refunds. We need this to carry out our contract with you.</li>
        <li><strong>To provide customer care</strong> and answer your messages.</li>
        <li><strong>To keep records</strong> for accounting, tax and other legal obligations.</li>
        <li><strong>To keep the store safe</strong>, prevent fraud and misuse, and fix problems. This is in our legitimate interests.</li>
        <li><strong>To understand how the store is used</strong> and improve it, through analytics cookies, only if you consent.</li>
    </ul>
    <p>We do not sell your personal data, and we do not use it for automated decisions that have legal or similarly significant effects on you.</p>

    <h2 id="sharing">4. Who we share it with</h2>
    <p>We share only what each party needs to do its job:</p>
    <ul>
        <li><strong>Paystack</strong>, to process your payment.</li>
        <li><strong>Delivery riders and courier partners</strong>, who receive your name, phone number and address to deliver your order.</li>
        <li><strong>Google</strong>, which powers our shopping assistant (Gemini) and, if you consent, our analytics (Google Analytics). Please do
            not type personal or sensitive information into the assistant.</li>
        <li><strong>Hosting and email providers</strong> that run the website and send our emails.</li>
        <li><strong>Authorities</strong>, when the law requires it, or to protect our rights, customers or the public.</li>
    </ul>
    <p>
        Some of these providers may process data outside Kenya. When that happens, we rely on providers that offer appropriate safeguards for
        your data, as the Data Protection Act requires.
    </p>

    <h2 id="retention">5. How long we keep it</h2>
    <p>
        We keep order and payment records for as long as needed for accounting and tax purposes under Kenyan law. Account details are kept while
        your account is open. Messages are kept as long as needed to deal with your request. Other data is deleted or anonymised when we no
        longer need it.
    </p>

    <h2 id="security">6. How we protect it</h2>
    <p>
        The website uses encrypted HTTPS connections, passwords are hashed, and access to customer data is limited to staff who need it. No
        system is perfectly secure, but we work to protect your data and will notify you and the Data Commissioner of a breach where the law
        requires.
    </p>

    <h2 id="your-rights">7. Your rights</h2>
    <p>Under the Data Protection Act, 2019 you have the right to:</p>
    <ul>
        <li>be told how your personal data is used, and access a copy of it;</li>
        <li>ask us to correct data that is wrong or incomplete;</li>
        <li>ask us to delete data we no longer have a reason to keep;</li>
        <li>object to or restrict how we use your data;</li>
        <li>receive your data in a portable format; and</li>
        <li>withdraw your consent at any time, for example for analytics cookies through
            <button type="button" class="font-medium text-teal-700 hover:underline" x-data x-on:click="window.dispatchEvent(new Event('open-cookie-settings'))">cookie settings</button>.</li>
    </ul>
    <p>
        To use any of these rights, <a href="<?php echo e(route('contact')); ?>" wire:navigate>contact us</a>. We may ask you to confirm your identity first.
        If you are not happy with how we handle your data, you can complain to the
        <a href="https://www.odpc.go.ke" target="_blank" rel="noopener">Office of the Data Protection Commissioner</a>.
    </p>

    <h2 id="children">8. Children</h2>
    <p>Our store is not aimed at children under 18, and we do not knowingly collect their personal data.</p>

    <h2 id="changes">9. Changes to this policy</h2>
    <p>We may update this policy from time to time. The date at the top shows when it last changed.</p>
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
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡privacy.blade.php ENDPATH**/ ?>