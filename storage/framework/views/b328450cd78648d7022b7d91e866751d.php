<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Cookie Policy')] class extends Component {
    //
};
?>

<?php if (isset($component)) { $__componentOriginala00c9bab2c4c36bf38e4ae15c8ca4fca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala00c9bab2c4c36bf38e4ae15c8ca4fca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.shop.legal-page','data' => ['title' => 'Cookie Policy','routeName' => 'cookies','updated' => '5 November 2026','description' => 'How ' . config('app.name') . ' uses cookies, and how to change your cookie choices.','intro' => 'Cookies are small files your browser stores for a website. ' . config('app.name') . ' uses a few of them to run the store and, only if you allow it, to measure how the store is used.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('shop.legal-page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Cookie Policy','route-name' => 'cookies','updated' => '5 November 2026','description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('How ' . config('app.name') . ' uses cookies, and how to change your cookie choices.'),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Cookies are small files your browser stores for a website. ' . config('app.name') . ' uses a few of them to run the store and, only if you allow it, to measure how the store is used.')]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>


    <h2 id="essential">1. Essential cookies</h2>
    <p>Always on. The store cannot work without them.</p>
    <ul>
        <li><strong>Session cookie:</strong> keeps your cart and keeps you signed in while you shop. It expires when your session ends.</li>
        <li><strong>XSRF-TOKEN:</strong> protects forms and checkout against cross-site request forgery.</li>
        <li><strong>remember_web:</strong> set only when you tick "Remember me" when signing in.</li>
        <li><strong>cookie_consent:</strong> remembers your cookie choice for one year.</li>
    </ul>

    <h2 id="analytics">2. Analytics cookies</h2>
    <p>
        Off until you accept them. With your permission we use Google Analytics (cookies starting with <code>_ga</code>) to count visits and see
        which pages and products are popular. We do not use advertising cookies and we do not sell your data. See our
        <a href="<?php echo e(route('privacy')); ?>" wire:navigate>Privacy Policy</a> for more.
    </p>

    <h2 id="your-choice">3. Changing your choice</h2>
    <p>You can change your choice at any time. You can also delete cookies in your browser settings.</p>
    <button type="button" x-data x-on:click="window.dispatchEvent(new Event('open-cookie-settings'))"
        class="rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700">
        Cookie settings
    </button>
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
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡cookies.blade.php ENDPATH**/ ?>