(() => {
    'use strict';

    function setupTheme(button) {
        const root = document.documentElement;
        const device = window.matchMedia('(prefers-color-scheme: dark)');
        function update() {
            const mode = root.dataset.theme;
            const dark = mode === 'dark' || (mode === 'auto' && device.matches);
            button.dataset.next = dark ? 'light' : 'dark';
            button.title = dark ? button.dataset.light : button.dataset.dark;
            button.setAttribute('aria-label', button.title);
        }
        update();
        button.hidden = false;
        device.addEventListener('change', update);
        window.addEventListener('pageshow', event => {
            if (!event.persisted) return;
            try {
                const saved = localStorage.getItem('gazette-theme');
                if (saved === 'light' || saved === 'dark') root.dataset.theme = saved;
            } catch {
                // Keep the current mode.
            }
            update();
        });
        button.addEventListener('click', () => {
            root.dataset.theme = button.dataset.next;
            update();
            try {
                localStorage.setItem('gazette-theme', root.dataset.theme);
            } catch {
                // The switch still works on this page when storage is blocked.
            }
        });
    }

    function setupNavigation() {
        const mast = document.querySelector('.gz-mast');
        if (!mast) return;

        const theme = mast.querySelector('.gz-theme');
        if (theme) setupTheme(theme);

        const main = mast.querySelector('.gz-navigation');
        const mobile = window.matchMedia('(max-width: 760px)');
        const sync = () => {
            if (main) main.open = !mobile.matches;
        };
        sync();
        mobile.addEventListener('change', sync);

        function closeOutside(target) {
            for (const menu of mast.querySelectorAll('details[open]')) {
                if (menu === main && !mobile.matches) continue;
                if (!menu.contains(target)) menu.open = false;
            }
        }

        document.addEventListener('click', event => closeOutside(event.target));
        document.addEventListener('focusin', event => closeOutside(event.target));
        mast.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;
            const menu = event.target.closest('details[open]');
            if (!menu || (menu === main && !mobile.matches)) return;
            menu.open = false;
            menu.querySelector('summary').focus();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupNavigation, {once: true});
    } else {
        setupNavigation();
    }
})();
