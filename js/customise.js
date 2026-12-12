(() => {
    'use strict';

    if (window.parent === window) return;
    const send = message => window.parent.postMessage({type: 'osc-customiser', ...message}, location.origin);
    const section = ref => document.querySelector('[data-sec="' + CSS.escape(String(ref)) + '"]');
    const options = new Map([
        ['data-edition', ['claret', 'pine', 'ocean']],
        ['data-theme', ['auto', 'light', 'dark']],
        ['data-layout', ['digest', 'gallery']],
        ['data-excerpts', ['show', 'hide']],
        ['data-photo', ['balanced', 'wide', 'compact']]
    ]);

    window.addEventListener('message', event => {
        const data = event.data;
        if (event.source !== window.parent || event.origin !== location.origin || data?.type !== 'osc-customiser') return;
        if (data.set && options.get(data.set.attr)?.includes(data.set.value)) {
            document.documentElement.setAttribute(data.set.attr, data.set.value);
        }
        if (data.text) {
            const heading = section(data.text.section)?.querySelector('[data-field="title"]');
            if (heading && data.text.field === 'title' && typeof data.text.value === 'string') {
                heading.textContent = data.text.value.trim() || heading.dataset.default;
            } else {
                send({missed: true});
            }
        }
        if ('select' in data) {
            document.querySelector('.gz-selected')?.classList.remove('gz-selected');
            const selected = section(data.select);
            selected?.classList.add('gz-selected');
            selected?.scrollIntoView({block: 'nearest'});
        }
    });

    document.addEventListener('click', event => {
        const selected = event.target.closest('[data-sec]');
        if (selected) {
            event.preventDefault();
            send({picked: selected.dataset.sec});
        }
    }, true);
    document.addEventListener('submit', event => event.preventDefault(), true);
    send({ready: true});
})();
