{{-- This layout is a light-only design. Flux's appearance system (system/stored
     preference) can add a "dark" class to <html> after this script would normally
     run once, so keep enforcing light mode for as long as the page lives. --}}
<script>
    (function () {
        const html = document.documentElement;

        html.classList.remove('dark');

        new MutationObserver(() => {
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
            }
        }).observe(html, { attributes: true, attributeFilter: ['class'] });
    })();
</script>
