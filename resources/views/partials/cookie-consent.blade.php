{{--
    Cookie consent banner. The choice is kept in the "cookie_consent" cookie
    ("all" or "essential") for a year. Analytics cookies stay off until the
    visitor accepts; see the Consent Mode defaults in partials/head.
    Reopen it from anywhere with: window.dispatchEvent(new Event('open-cookie-settings'))
--}}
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
                <flux:icon.shield-check class="size-5" />
            </span>
            <h2 id="cookie-consent-title" class="text-base font-semibold text-zinc-900">We use cookies</h2>
        </div>

        <p id="cookie-consent-text">
            Essential cookies keep you signed in, hold your cart and protect checkout. With your permission we also use analytics cookies
            to understand how the store is used. <a href="{{ route('cookies') }}" wire:navigate class="font-medium text-teal-700 hover:underline">Cookie policy</a>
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
