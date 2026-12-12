(() => {
    'use strict';

    function setupNavigation() {
        const mast = document.querySelector('.gz-mast');
        if (!mast) return;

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
