<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.shop')] #[Title('Returns & Refunds')] class extends Component {
    //
};
?>

@php
    $store = config('app.name');
    $windowDays = (int) config('shop.returns.window_days');
    $refundDays = (int) config('shop.returns.refund_days');
@endphp

<x-shop.legal-page
    title="Returns & Refunds"
    route-name="returns"
    updated="5 November 2026"
    :description="'Return an item within ' . $windowDays . ' days of delivery. How returns, exchanges and M-Pesa refunds work at ' . $store . '.'"
    :intro="'Not happy with your order? You can ask to return it within ' . $windowDays . ' days of delivery. Here is how returns, exchanges and refunds work.'">

    <div class="mb-6 grid gap-3 sm:grid-cols-3">
        @foreach ([
            ['icon' => 'calendar-days', 'title' => $windowDays . '-day returns', 'text' => 'Request a return within ' . $windowDays . ' days of delivery.'],
            ['icon' => 'arrow-path', 'title' => 'Exchange or refund', 'text' => 'Get a replacement, or your money back to M-Pesa.'],
            ['icon' => 'shield-check', 'title' => 'Faulty? We cover it', 'text' => 'No return delivery cost for faulty or wrong items.'],
        ] as $highlight)
            <div class="rounded-xl bg-teal-50 p-4">
                <flux:icon :name="$highlight['icon']" class="mb-2 size-6 text-teal-700" />
                <p class="font-semibold text-zinc-900">{{ $highlight['title'] }}</p>
                <p class="text-sm text-zinc-600">{{ $highlight['text'] }}</p>
            </div>
        @endforeach
    </div>

    <h2 id="check-on-delivery">1. Check your order on delivery</h2>
    <p>
        Please open and check your package when it arrives. If the box is damaged, an item is missing or you received the wrong product,
        tell the rider and <a href="{{ route('contact') }}" wire:navigate>contact us</a> the same day, with photos if you can. This helps us
        put things right quickly.
    </p>

    <h2 id="eligible">2. What you can return</h2>
    <p>You can ask to return an item within <strong>{{ $windowDays }} days of delivery</strong> if:</p>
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
        <li>Requests made after the {{ $windowDays }}-day return period. Faults after that are handled under the warranty (see section 7).</li>
    </ul>

    <h2 id="how-to-return">4. How to return an item</h2>
    <ol>
        <li><a href="{{ route('contact') }}" wire:navigate>Contact us</a> within {{ $windowDays }} days of delivery with your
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
        <li>We send approved refunds within <strong>{{ $refundDays }} business days</strong> of approval. Your provider may take a little longer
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
        You can cancel a paid order for a full refund before it is dispatched by <a href="{{ route('contact') }}" wire:navigate>contacting us</a>
        as soon as possible. Once an order is on its way, it can be returned under this policy instead. If we cannot fulfil an order, for example
        because an item has sold out, we will tell you and refund you in full.
    </p>

    <h2 id="your-rights">9. Your legal rights</h2>
    <p>
        This policy adds to, and does not take away, your rights under Kenyan law, including the Consumer Protection Act, 2012. See also our
        <a href="{{ route('terms') }}" wire:navigate>Terms &amp; Conditions</a> and <a href="{{ route('delivery') }}" wire:navigate>Delivery information</a>.
    </p>
</x-shop.legal-page>
