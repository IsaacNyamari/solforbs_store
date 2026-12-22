<?php

use App\Events\OrderPaid;
use Flux\Flux;
use Livewire\Component;

/**
 * Live admin alerts over Reverb: a toast, chime and browser notification for
 * every paid order, and a toast when a requested export is ready. Persisted
 * across wire:navigate so it stays connected while admins move between pages.
 */
new class extends Component {
    /**
     * @return array<string, string>
     */
    public function getListeners(): array
    {
        $userId = auth()->id();

        return [
            'echo-private:' . OrderPaid::CHANNEL . ',.order.paid' => 'orderPaid',
            "echo-private:App.Models.User.{$userId},.export.finished" => 'exportFinished',
        ];
    }

    /**
     * @param  array{order_number?: string, customer?: string, total?: string, url?: string}  $order
     */
    public function orderPaid(array $order): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        Flux::toast(
            heading: 'New paid order ' . ($order['order_number'] ?? ''),
            text: trim(($order['customer'] ?? '') . ' · ' . ($order['total'] ?? ''), ' ·'),
            variant: 'success',
            duration: 15000,
        );

        // Lets the dashboard, orders list and anything else showing orders refresh.
        $this->dispatch('order-paid', order: $order);
    }

    /**
     * @param  array{label?: string, format?: string, ready?: bool, url?: string|null}  $export
     */
    public function exportFinished(array $export): void
    {
        $name = trim(($export['label'] ?? 'Export') . ' ' . ($export['format'] ?? ''));

        if ($export['ready'] ?? false) {
            Flux::toast(heading: 'Export ready', text: "{$name} is ready to download from Exports.", variant: 'success', duration: 10000);
        } else {
            Flux::toast(heading: 'Export failed', text: "{$name} could not be generated. Try again.", variant: 'danger', duration: 10000);
        }

        $this->dispatch('export-finished');
    }
};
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
    class="hidden" aria-hidden="true"></div>
<?php /**PATH /var/www/store/resources/views/components/⚡admin-alerts.blade.php ENDPATH**/ ?>