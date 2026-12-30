// Pengaturan tampilan (mode terang/gelap, warna aksen, sidebar ringkas), tersimpan di browser.
(function () {
    var root = document.documentElement;

    function resolveDark(mode) {
        return mode === 'dark' || (mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
    }

    function apply() {
        var mode = localStorage.getItem('rk-mode') || 'system';
        var accent = localStorage.getItem('rk-accent') || 'teal';
        root.setAttribute('data-bs-theme', resolveDark(mode) ? 'dark' : 'light');
        root.setAttribute('data-accent', accent);

        document.querySelectorAll('[data-mode]').forEach(function (b) {
            b.classList.toggle('active', b.dataset.mode === mode);
        });
        document.querySelectorAll('[data-accent]').forEach(function (b) {
            if (b.tagName === 'BUTTON') b.classList.toggle('active', b.dataset.accent === accent);
        });
    }

    document.addEventListener('click', function (e) {
        var modeBtn = e.target.closest('button[data-mode]');
        if (modeBtn) { localStorage.setItem('rk-mode', modeBtn.dataset.mode); apply(); return; }

        var accentBtn = e.target.closest('button[data-accent]');
        if (accentBtn) { localStorage.setItem('rk-accent', accentBtn.dataset.accent); apply(); return; }

        if (e.target.closest('#sidebar-toggle')) {
            var collapsed = root.classList.toggle('sidebar-collapsed');
            localStorage.setItem('rk-collapsed', collapsed ? '1' : '0');
        }
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', apply);
    apply();
})();
