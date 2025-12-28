// Simple theme toggle: stores 'theme' in localStorage and toggles 'dark' on <html>
(function () {
    const storageKey = 'theme';
    const className = 'dark';
    const root = document.documentElement;

    function applyTheme(theme) {
        if (theme === 'dark') {
            root.classList.add(className);
        } else if (theme === 'light') {
            root.classList.remove(className);
        }
    }

    function preferredTheme() {
        const stored = localStorage.getItem(storageKey);
        if (stored === 'dark' || stored === 'light') return stored;
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    // initial
    applyTheme(preferredTheme());

    // attach toggle button if present
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('theme-toggle');
        if (!btn) return;

        function updateIcon(theme) {
            btn.setAttribute('aria-pressed', theme === 'dark');
            // show/hide icons inside button
            const sun = btn.querySelector('.icon-sun');
            const moon = btn.querySelector('.icon-moon');
            if (sun) sun.style.display = theme === 'light' ? 'inline' : 'none';
            if (moon) moon.style.display = theme === 'dark' ? 'inline' : 'none';
        }

        const current = preferredTheme();
        updateIcon(current);

        btn.addEventListener('click', () => {
            const now = root.classList.contains(className) ? 'light' : 'dark';
            const next = now === 'dark' ? 'light' : 'dark';
            applyTheme(next);
            localStorage.setItem(storageKey, next);
            updateIcon(next);
        });
    });

})();
