<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::input}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/input/index.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.truck}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/truck.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::textarea}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/textarea.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::textarea}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/textarea.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.truck}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/truck.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.device-phone-mobile}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/device-phone-mobile.blade.php}:{1788798826} ?>
<?php # [BlazeFolded]:{flux::icon.shield-check}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/shield-check.blade.php}:{1788798826} ?>
<?php

use App\Actions\CompletePaidOrder;
use App\Models\Order;
use App\Services\Cart;
use App\Services\PaystackService;
use App\Support\Shipping;
use Flux\Flux;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Checkout')] class extends Component {
    private const MAX_POLL_ATTEMPTS = 60;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public string $city = '';

    /**
     * Delivery zone key from config('shop.shipping.zones'). Deliberately has no
     * default so nobody gets Nairobi's free delivery without choosing it.
     */
    public string $deliveryZone = '';

    public string $notes = '';

    public ?int $pendingOrderId = null;

    public bool $processing = false;

    public string $statusMessage = '';

    public int $pollAttempts = 0;

    public function mount(): void
    {
        if (auth()->check()) {
            $this->name = auth()->user()->name;
            $this->email = auth()->user()->email;
        }
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:120'],
            'deliveryZone' => ['required', 'string', Rule::in(array_keys(Shipping::zones()))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function messages(): array
    {
        return ['deliveryZone.required' => 'Please choose your delivery area.'];
    }

    public function shippingFee(float $subtotal): ?float
    {
        return Shipping::feeFor($subtotal, $this->deliveryZone);
    }

    public function placeOrder(Cart $cart, PaystackService $paystack, CompletePaidOrder $completeOrder): void
    {
        $items = $cart->items();

        if ($items->isEmpty()) {
            $this->addError('cart', 'Your cart is empty.');

            return;
        }

        if (!$paystack->isConfigured()) {
            $this->addError('cart', 'Payments are not yet configured for this store. Please contact the store owner.');

            return;
        }

        $validated = $this->validate();

        // Checkout charges the products only. The delivery fee is recorded on
        // the order but paid on delivery, so it is not part of the total.
        $subtotal = (float) $items->sum('subtotal');
        $shipping = (float) $this->shippingFee($subtotal);
        $total = $subtotal;

        $order = Order::create([
            'order_number' => 'ORD-' . now()->format('ymd') . strtoupper(Str::random(6)),
            'user_id' => auth()->id(),
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_gateway' => 'paystack',
            'currency' => 'KES',
            'subtotal' => $subtotal,
            'shipping_fee' => $shipping,
            'total' => $total,
            'customer_name' => $validated['name'],
            'customer_email' => $validated['email'],
            'customer_phone' => $validated['phone'],
            'shipping_address' => $validated['address'] . ', ' . $validated['city'] . ' (' . Shipping::zones()[$validated['deliveryZone']]['label'] . ')',
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($items as $item) {
            $order->items()->create([
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'product_image' => $item['product']->displayImageUrl(320),
                'unit_price' => $item['product']->price,
                'quantity' => $item['quantity'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        $reference = 'PSK-' . $order->order_number;
        $order->update(['payment_reference' => $reference]);

        try {
            $data = $paystack->chargeMobileMoney(email: $validated['email'], amount: $total, reference: $reference, phone: $validated['phone'], currency: 'KES');
        } catch (\Throwable $e) {
            Log::error('Paystack mobile money charge failed', [
                'order_number' => $order->order_number,
                'phone' => $validated['phone'],
                'message' => $e->getMessage(),
            ]);

            $order->delete();

            $message = 'Unable to start payment. Please check your phone number and try again.';

            if (config('app.debug')) {
                $message .= ' (' . $e->getMessage() . ')';
            }

            $this->addError('cart', $message);

            return;
        }

        $status = $data['status'] ?? null;

        if ($status === 'success') {
            if ($completeOrder($order, $data)) {
                session()->forget('cart');
                $this->dispatch('cart-updated');
                $this->redirect(route('order.success', $order->order_number), navigate: true);
            } else {
                $this->addError('cart', 'We could not confirm the full payment for this order. Please contact us before trying again.');
            }

            return;
        }

        if (in_array($status, ['failed', 'abandoned', 'reversed'], true)) {
            $completeOrder->markFailed($order, $data);
            $reason = $data['gateway_response'] ?? ($data['message'] ?? null);
            Flux::toast(variant: 'danger', text: $reason ? "Payment failed: {$reason}" : 'Payment could not be started. Please check your phone number and try again.');

            return;
        }

        $this->pendingOrderId = $order->id;
        $this->processing = true;
        $this->pollAttempts = 0;
        $this->statusMessage = $data['display_text'] ?? 'A payment prompt has been sent to your phone. Enter your M-Pesa PIN to complete the order.';
    }

    public function checkPaymentStatus(PaystackService $paystack, CompletePaidOrder $completeOrder): void
    {
        if (!$this->pendingOrderId) {
            return;
        }

        $order = Order::find($this->pendingOrderId);

        if (!$order) {
            $this->processing = false;

            return;
        }

        if ($order->payment_status === 'paid') {
            session()->forget('cart');
            $this->dispatch('cart-updated');
            $this->redirect(route('order.success', $order->order_number), navigate: true);

            return;
        }

        $this->pollAttempts++;

        try {
            $data = $paystack->verifyTransaction($order->payment_reference);
        } catch (\Throwable $e) {
            return;
        }

        $status = $data['status'] ?? null;

        if ($status === 'success') {
            if ($completeOrder($order, $data)) {
                session()->forget('cart');
                $this->dispatch('cart-updated');
                $this->redirect(route('order.success', $order->order_number), navigate: true);
            } else {
                $this->processing = false;
                $this->pendingOrderId = null;
                $this->addError('cart', 'We could not confirm the full payment for this order. Please contact us before trying again.');
            }

            return;
        }

        if (in_array($status, ['failed', 'abandoned', 'reversed'], true)) {
            $completeOrder->markFailed($order, $data);
            $this->processing = false;
            $this->pendingOrderId = null;
            $reason = $data['gateway_response'] ?? ($data['message'] ?? null);
            Flux::toast(variant: 'danger', text: $reason ? "Payment failed: {$reason}" : 'Payment was not completed. Please try again.');

            return;
        }

        if ($this->pollAttempts >= self::MAX_POLL_ATTEMPTS) {
            $this->statusMessage = 'Still waiting for confirmation from your phone. You can keep waiting, or check "My Orders" later for the result.';
        }
    }

    public function cancelProcessing(): void
    {
        if ($this->pendingOrderId) {
            Order::find($this->pendingOrderId)?->update([
                'status' => 'cancelled',
                'payment_status' => 'failed',
            ]);
        }

        $this->reset('pendingOrderId', 'processing', 'statusMessage', 'pollAttempts');
    }

    public function with(Cart $cart): array
    {
        $items = $cart->items();
        $subtotal = (float) $items->sum('subtotal');
        $shipping = $this->shippingFee($subtotal);

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal,
            'zones' => Shipping::zones(),
        ];
    }
};
?>

<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="mb-6 text-2xl font-bold text-zinc-900">Checkout</h1>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($processing): ?>
        <div class="mx-auto max-w-lg rounded-xl border border-zinc-200 bg-white p-8 text-center"
            wire:poll.3s="checkPaymentStatus">
            <div class="mx-auto mb-5 flex size-16 items-center justify-center rounded-full bg-teal-50">
                <svg class="size-8 animate-spin text-teal-600" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
            </div>

            <h2 class="mb-2 text-lg font-bold text-zinc-900">Check your phone to complete payment</h2>
            <p class="mb-1 text-sm text-zinc-600"><?php echo e($statusMessage); ?></p>
            <p class="text-xs text-zinc-400">We'll take you to your order confirmation automatically once payment is
                received.</p>

            <button wire:click="cancelProcessing" class="mt-6 text-sm font-medium text-zinc-500 hover:text-red-600">
                Cancel and try again
            </button>
        </div>
    <?php elseif($items->isEmpty()): ?>
        <div class="rounded-xl border border-dashed border-zinc-300 bg-white py-16 text-center">
            <p class="mb-4 text-zinc-500">Your cart is empty.</p>
            <a href="<?php echo e(route('shop.index')); ?>" wire:navigate class="text-teal-700 hover:underline">Go shopping</a>
        </div>
    <?php else: ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['cart'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <?php echo e($message); ?>

            </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <form wire:submit="placeOrder" class="grid gap-8 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <h2 class="mb-4 text-lg font-bold text-zinc-900">Contact &amp; Delivery Details</h2>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Full Name

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="name" label="Full Name" required="required"
                 name="name"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'name',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'name',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Email Address

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="email"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="email" label="Email Address" required="required"
                 name="email"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'email',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'email',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    M-Pesa Phone Number

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="phone" label="M-Pesa Phone Number" placeholder="07xx xxx xxx" required="required"
                 name="phone"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'phone',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'phone',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Town / City

    
    
    </ui-label>
        
        
        <div class="w-full relative block group/input" data-flux-input>
            
            <input
                type="text"
                
                class="w-full border block disabled:shadow-none dark:shadow-none appearance-none text-base sm:text-sm rounded-lg py-2 h-10 leading-[1.375rem] ps-3 pe-3 bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 shadow-xs border-zinc-200 border-b-zinc-300/80 disabled:border-b-zinc-200 dark:border-white/10 dark:disabled:border-white/5 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500 disabled:data-invalid:border-red-500 dark:disabled:data-invalid:border-red-500" wire:model="city" label="Town / City" required="required"
                 name="city"                                                 <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'city',
  'invalid' => false,
); ?>
                <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
                aria-invalid="true" data-invalid
                <?php endif; ?>
                <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
                data-flux-control
                data-flux-group-target
                                            >

                    </div>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'city',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    </div>

                    <fieldset class="mt-4">
                        <legend class="mb-2 text-sm font-medium text-zinc-800">Delivery Area</legend>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $zones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zoneKey => $zone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <label <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'zone-'.e($zoneKey).''; ?>wire:key="zone-<?php echo e($zoneKey); ?>"
                                    class="flex cursor-pointer items-start gap-3 rounded-lg border p-3 text-sm <?php echo e($deliveryZone === $zoneKey ? 'border-teal-600 bg-teal-50' : 'border-zinc-300'); ?>">
                                    <input type="radio" wire:model.live="deliveryZone" value="<?php echo e($zoneKey); ?>"
                                        class="mt-0.5 text-teal-600 focus:ring-teal-600" />
                                    <span>
                                        <span class="block font-medium text-zinc-900"><?php echo e($zone['label']); ?></span>
                                        <span class="block text-zinc-500">
                                            KES <?php echo e(number_format($zone['fee'], 0)); ?>, paid on delivery
                                        </span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($zone['free_over_threshold']): ?>
                                            <span class="block text-xs text-teal-700">Free on orders of KES <?php echo e(number_format(Shipping::freeThreshold(), 0)); ?>+</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                </label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['deliveryZone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <p class="mt-2 flex items-start gap-1.5 text-xs text-zinc-500">
                            <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 shrink-0" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                            <?php echo e(Shipping::onlineOnlyNotice()); ?>

                        </p>
                    </fieldset>

                    <div class="mt-4">
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Delivery Address

    
    
    </ui-label>
        
        
        <textarea
        class="block p-3 w-full shadow-xs disabled:shadow-none border rounded-lg bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] resize-y  text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 border-zinc-200 border-b-zinc-300/80 dark:border-white/10 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500" wire:model="address" label="Delivery Address" required="required"
        rows="3"
         name="address"         <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'address',
  'invalid' => false,
); ?>
        <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
        aria-invalid="true" data-invalid
        <?php endif; ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        data-flux-control
        data-flux-textarea
    ></textarea>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'address',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    </div>

                    <div class="mt-4">
                        <?php ob_start(); ?><ui-field class="min-w-0 [&amp;:not(:has([data-flux-field])):has([data-flux-control][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-radio-group][disabled])&gt;[data-flux-label]]:opacity-50 [&amp;:has(&gt;[data-flux-checkbox-group][disabled])&gt;[data-flux-label]]:opacity-50 block *:data-flux-label:mb-3 [&amp;&gt;[data-flux-label]:has(+[data-flux-description])]:mb-2 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mt-0 [&amp;&gt;[data-flux-label]+[data-flux-description]]:mb-3 [&amp;&gt;[data-flux-description]:first-child:has(+*)]:mb-3 [&amp;&gt;*:not([data-flux-label])+[data-flux-description]]:mt-3" data-flux-field>
    <ui-label class="inline-flex items-center text-sm font-medium  [:where(&amp;)]:text-zinc-800 [:where(&amp;)]:dark:text-white [&amp;:has([data-flux-label-trailing])]:flex" data-flux-label>
    Order Notes (optional)

    
    
    </ui-label>
        
        
        <textarea
        class="block p-3 w-full shadow-xs disabled:shadow-none border rounded-lg bg-white dark:bg-white/10 dark:disabled:bg-white/[7%] resize-y  text-base sm:text-sm text-zinc-700 disabled:text-zinc-500 placeholder-zinc-400 disabled:placeholder-zinc-400/70 dark:text-zinc-300 dark:disabled:text-zinc-400 dark:placeholder-zinc-400 dark:disabled:placeholder-zinc-500 border-zinc-200 border-b-zinc-300/80 dark:border-white/10 data-invalid:shadow-none data-invalid:border-red-500 dark:data-invalid:border-red-500" wire:model="notes" label="Order Notes (optional)"
        rows="2"
         name="notes"         <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'name' => 'notes',
  'invalid' => false,
); ?>
        <?php if ($scope['invalid'] || ($scope['name'] && $errors->has($scope['name']))): ?>
        aria-invalid="true" data-invalid
        <?php endif; ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
        data-flux-control
        data-flux-textarea
    ></textarea>

        
        <?php if (isset($scope)) $__scope = $scope; ?><?php $scope = array (
  'attributes' => 
  array (
    'name' => 'notes',
  ),
); ?>
        <?php if (!function_exists('_6ce40d40ef7e4cb11997efbad13e5faa')) { $__blaze->compile('/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'); require $__blaze->compiledPath.'/6ce40d40ef7e4cb11997efbad13e5faa.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ce40d40ef7e4cb11997efbad13e5faa($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>
</ui-field>
<?php echo ltrim(ob_get_clean()); ?>
                    </div>
                </div>

                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <h2 class="mb-3 text-lg font-bold text-zinc-900">Items in your order</h2>
                    <div class="divide-y divide-zinc-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="flex items-center gap-3 py-2 text-sm">
                                <span
                                    class="size-10 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-zinc-50">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['product']->displayImageUrl()): ?>
                                        <img src="<?php echo e($item['product']->displayImageUrl(320)); ?>" loading="lazy"
                                            class="h-full w-full object-contain" />
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                                <span class="flex-1 text-zinc-700"><?php echo e($item['product']->name); ?> &times;
                                    <?php echo e($item['quantity']); ?></span>
                                <span class="font-medium text-zinc-900">KES
                                    <?php echo e(number_format($item['subtotal'], 0)); ?></span>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="h-fit rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="mb-4 text-lg font-bold text-zinc-900">Order Total</h2>

                <div class="mb-4 space-y-2 text-sm">
                    <div class="flex justify-between text-zinc-600">
                        <span>Products</span>
                        <span>KES <?php echo e(number_format($subtotal, 0)); ?></span>
                    </div>
                </div>

                <div class="mb-4 flex justify-between border-t border-zinc-200 pt-3 text-base font-bold text-zinc-900">
                    <span>Total to pay now</span>
                    <span>KES <?php echo e(number_format($total, 0)); ?></span>
                </div>

                <div class="mb-5 rounded-lg bg-zinc-50 p-3 text-sm">
                    <div class="flex justify-between text-zinc-700">
                        <span class="flex items-center gap-1.5"><?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?> Delivery fee</span>
                        <span class="font-medium">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($shipping === null): ?>
                                Choose delivery area
                            <?php else: ?>
                                <?php echo e($shipping > 0 ? 'KES ' . number_format($shipping, 0) : 'Free'); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-zinc-500">Not included above. Paid on delivery.</p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($deliveryZone === 'nairobi' && $shipping > 0): ?>
                        <p class="mt-1 text-xs text-teal-700">
                            Add KES <?php echo e(number_format(Shipping::freeThreshold() - $subtotal, 0)); ?> more for free delivery within Nairobi.
                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <button type="submit" wire:loading.attr="disabled" wire:target="placeOrder"
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-teal-600 px-5 py-3 font-semibold text-white hover:bg-teal-700 disabled:opacity-60">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                    <span wire:loading.remove wire:target="placeOrder">Pay with M-Pesa</span>
                    <span wire:loading wire:target="placeOrder">Sending payment prompt...</span>
                </button>

                <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-zinc-400">
                    <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                    Payments are secured by Paystack
                </p>
                <p class="mt-2 text-center text-xs text-zinc-500">
                    By placing your order you agree to our <a href="<?php echo e(route('terms')); ?>" wire:navigate class="text-teal-700 hover:underline">Terms</a>,
                    <a href="<?php echo e(route('returns')); ?>" wire:navigate class="text-teal-700 hover:underline">Returns policy</a> and
                    <a href="<?php echo e(route('privacy')); ?>" wire:navigate class="text-teal-700 hover:underline">Privacy Policy</a>.
                </p>
            </div>
        </form>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /var/www/store/resources/views/pages/shop/⚡checkout.blade.php ENDPATH**/ ?>