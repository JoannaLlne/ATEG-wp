document.addEventListener('DOMContentLoaded', () => {
    const nav = document.querySelector('.site-nav');

    if (!nav) {
        return;
    }

    const mobile = window.matchMedia('(max-width: 800px)');
    const items = [...nav.querySelectorAll('.site-nav__list > .menu-item-has-children')];

    const closeAll = () => {
        items.forEach((item) => {
            item.classList.remove('is-open');
            item.querySelector('.site-nav__toggle')?.setAttribute('aria-expanded', 'false');
        });
    };

    items.forEach((item, index) => {
        const link = item.querySelector(':scope > a');
        const submenu = item.querySelector(':scope > .sub-menu');

        if (!link || !submenu) {
            return;
        }

        submenu.id ||= `ateg-submenu-${index + 1}`;

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'site-nav__toggle';
        toggle.textContent = '⌄';
        toggle.setAttribute('aria-controls', submenu.id);
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', `Show ${link.textContent.trim()} submenu`);
        link.after(toggle);

        toggle.addEventListener('click', () => {
            if (!mobile.matches) {
                return;
            }

            const shouldOpen = !item.classList.contains('is-open');
            closeAll();

            if (shouldOpen) {
                item.classList.add('is-open');
                toggle.setAttribute('aria-expanded', 'true');
            }
        });
    });

    nav.classList.add('site-nav--enhanced');

    document.addEventListener('click', (event) => {
        if (!nav.contains(event.target)) {
            closeAll();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAll();
        }
    });

    mobile.addEventListener('change', closeAll);
});
