import { initProjectMapPage } from './project-map';

document.addEventListener('DOMContentLoaded', () => {
    initProjectMapPage();

    const dropdowns = Array.from(document.querySelectorAll('[data-dropdown]'));
    const mobileToggle = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    const closeDropdown = (dropdown) => {
        const toggle = dropdown.querySelector('[data-dropdown-toggle]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        const chevron = dropdown.querySelector('[data-dropdown-chevron]');

        if (menu) {
            menu.classList.add('hidden');
        }

        if (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
        }

        if (chevron) {
            chevron.classList.remove('rotate-180');
        }
    };

    const closeAllDropdowns = (except = null) => {
        dropdowns.forEach((dropdown) => {
            if (dropdown !== except) {
                closeDropdown(dropdown);
            }
        });
    };

    dropdowns.forEach((dropdown) => {
        const toggle = dropdown.querySelector('[data-dropdown-toggle]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        const chevron = dropdown.querySelector('[data-dropdown-chevron]');

        if (! toggle || ! menu) {
            return;
        }

        toggle.addEventListener('click', (event) => {
            event.stopPropagation();

            const isHidden = menu.classList.contains('hidden');
            closeAllDropdowns(dropdown);

            if (isHidden) {
                menu.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
                chevron?.classList.add('rotate-180');
            } else {
                closeDropdown(dropdown);
            }
        });
    });

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', ! isHidden);
            mobileToggle.setAttribute('aria-expanded', String(isHidden));
        });
    }

    document.addEventListener('click', (event) => {
        const target = event.target;

        if (! (target instanceof Element) || ! target.closest('[data-dropdown]')) {
            closeAllDropdowns();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAllDropdowns();

            if (mobileMenu && mobileToggle) {
                mobileMenu.classList.add('hidden');
                mobileToggle.setAttribute('aria-expanded', 'false');
            }
        }
    });
});
