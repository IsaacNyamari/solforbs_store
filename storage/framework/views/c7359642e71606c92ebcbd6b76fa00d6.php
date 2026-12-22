<?php
use App\Events\OrderPaid;
use Flux\Flux;
use Livewire\Component;
?>

<div x-data="{
        chime() {
            try {
                const context = new (window.AudioContext || window.webkitAudioContext)();
                [880, 1175].forEach((frequency, index) => {
                    const oscillator = context.createOscillator();
                    const gain = context.createGain();
                    oscillator.frequency.value = frequency;
                    gain.gain.setValueAtTime(0.0001, context.currentTime + index * 0.18);
                    gain.gain.exponentialRampToValueAtTime(0.25, context.currentTime + index * 0.18 + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.0001, context.currentTime + index * 0.18 + 0.35);
                    oscillator.connect(gain).connect(context.destination);
                    oscillator.start(context.currentTime + index * 0.18);
                    oscillator.stop(context.currentTime + index * 0.18 + 0.4);
                });
            } catch (e) {}
        },
        notify(order) {
            this.chime();
            if (! ('Notification' in window) || Notification.permission !== 'granted' || ! document.hidden) return;
            const notification = new Notification('New paid order ' + (order.order_number ?? ''), { body: [order.customer, order.total].filter(Boolean).join(' · '), tag: order.order_number });
            notification.onclick = () => { window.focus(); window.location.href = order.url; };
        },
    }"
    x-init="if ('Notification' in window && Notification.permission === 'default') { document.addEventListener('click', () => Notification.requestPermission(), { once: true }) }"
    x-on:order-paid.window="notify($event.detail.order ?? {})"
    class="hidden" aria-hidden="true"></div><?php /**PATH /var/www/store/storage/framework/views/livewire/views/b6942637.blade.php ENDPATH**/ ?>