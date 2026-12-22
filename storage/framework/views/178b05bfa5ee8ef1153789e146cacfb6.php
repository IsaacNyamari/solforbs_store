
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
<?php /**PATH /var/www/store/resources/views/partials/force-light-appearance.blade.php ENDPATH**/ ?>