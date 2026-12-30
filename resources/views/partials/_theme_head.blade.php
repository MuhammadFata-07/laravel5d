<script>
    (function () {
        var r = document.documentElement, m = localStorage.getItem('rk-mode') || 'system';
        var dark = m === 'dark' || (m === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        r.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
        r.setAttribute('data-accent', localStorage.getItem('rk-accent') || 'teal');
        if (localStorage.getItem('rk-collapsed') === '1') r.classList.add('sidebar-collapsed');
    })();
</script>
