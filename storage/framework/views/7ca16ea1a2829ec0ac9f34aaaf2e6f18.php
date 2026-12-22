<?php # [BlazeFolded]:{flux::icon.shield-check}:{/var/www/store/vendor/livewire/flux/stubs/resources/views/flux/icon/shield-check.blade.php}:{1788798826} ?>

<div x-data="{
        open: false,
        analytics: false,
        read() {
            const match = document.cookie.match(/(?:^|;\s*)cookie_consent=([^;]+)/);
            return match ? decodeURIComponent(match[1]) : null;
        },
        init() {
            const choice = this.read();
            this.analytics = choice === 'all';
            this.open = choice === null;
        },
        save(choice) {
            const secure = location.protocol === 'https:' ? '; Secure' : '';
            document.cookie = 'cookie_consent=' + choice + '; Max-Age=31536000; Path=/; SameSite=Lax' + secure;
            this.analytics = choice === 'all';
            this.open = false;
            window.dispatchEvent(new CustomEvent('cookie-consent', { detail: { choice } }));
        },
    }"
    x-on:open-cookie-settings.window="analytics = read() === 'all'; open = true"
    x-show="open" x-cloak
    x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-6 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="translate-y-6 opacity-0"
    role="dialog" aria-live="polite" aria-labelledby="cookie-consent-title" aria-describedby="cookie-consent-text"
    class="fixed inset-x-3 bottom-24 z-50 mx-auto max-w-xl md:inset-x-auto md:bottom-6 md:left-6 md:max-w-md print:hidden">
    <div class="rounded-2xl border border-zinc-200 bg-white p-5 text-sm text-zinc-600 shadow-2xl shadow-zinc-900/15">
        <div class="mb-2 flex items-center gap-2">
            <span class="flex size-8 items-center justify-center rounded-full bg-teal-50 text-teal-700">
                <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-5" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
            </span>
            <h2 id="cookie-consent-title" class="text-base font-semibold text-zinc-900">We use cookies</h2>
        </div>

        <p id="cookie-consent-text">
            Essential cookies keep you signed in, hold your cart and protect checkout. With your permission we also use analytics cookies
            to understand how the store is used. <a href="<?php echo e(route('cookies')); ?>" wire:navigate class="font-medium text-teal-700 hover:underline">Cookie policy</a>
        </p>

        <label class="mt-4 flex cursor-pointer items-start gap-3 rounded-xl bg-zinc-50 p-3">
            <input type="checkbox" checked disabled class="mt-0.5 size-4 rounded accent-teal-600" />
            <span><span class="font-medium text-zinc-800">Essential</span> <span class="text-zinc-500">· always on</span></span>
        </label>
        <label class="mt-2 flex cursor-pointer items-start gap-3 rounded-xl bg-zinc-50 p-3">
            <input type="checkbox" x-model="analytics" class="mt-0.5 size-4 rounded accent-teal-600" />
            <span><span class="font-medium text-zinc-800">Analytics</span> <span class="text-zinc-500">· anonymous usage statistics</span></span>
        </label>

        <div class="mt-4 grid grid-cols-2 gap-2">
            <button type="button" x-on:click="save(analytics ? 'all' : 'essential')"
                class="rounded-xl border border-zinc-300 px-4 py-2.5 font-semibold text-zinc-800 transition hover:bg-zinc-50">
                Save choice
            </button>
            <button type="button" x-on:click="save('all')"
                class="rounded-xl bg-teal-600 px-4 py-2.5 font-semibold text-white transition hover:bg-teal-700">
                Accept all
            </button>
        </div>
        <button type="button" x-on:click="save('essential')" class="mt-2 w-full text-center text-xs font-medium text-zinc-500 hover:text-zinc-800">
            Essential only
        </button>
    </div>
</div>
<?php /**PATH /var/www/store/resources/views/partials/cookie-consent.blade.php ENDPATH**/ ?>