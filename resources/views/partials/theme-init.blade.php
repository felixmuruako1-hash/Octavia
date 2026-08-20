{{-- Runs before the CSS paints so a stored light-mode preference doesn't
     flash dark first — must stay a plain inline script, not a Vite/Alpine
     module, since those load after initial render. --}}
<script>
    (function () {
        var stored = localStorage.getItem('octavia-theme');
        if (stored === 'light' || stored === 'dark') {
            document.documentElement.setAttribute('data-theme', stored);
        }
    })();
</script>
