
import gsap from 'gsap';

export function initNavigation() {
    const header = document.querySelector('[data-header]');
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');
    const menuLinks = document.querySelectorAll('[data-menu-link]');

    if (!header) return;

    let menuOpen = false;

    const updateHeader = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 35);
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    if (!toggle || !menu) return;

    const openMenu = () => {
        if (menuOpen) return;

        menuOpen = true;
        toggle.classList.add('is-open');
        menu.classList.add('is-open');

        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Fermer le menu');
        menu.removeAttribute('inert');

        document.body.classList.add('menu-open');

        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            gsap.fromTo(menuLinks,
                { opacity: 0, y: 18 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.45,
                    stagger: 0.08,
                    delay: 0.15,
                    ease: 'power3.out',
                    overwrite: true
                }
            );
        } else {
            gsap.set(menuLinks, { opacity: 1, y: 0 });
        }
    };

    const closeMenu = () => {
        if (!menuOpen) return;

        menuOpen = false;
        toggle.classList.remove('is-open');
        menu.classList.remove('is-open');

        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Ouvrir le menu');

        document.body.classList.remove('menu-open');

        window.setTimeout(() => {
            if (!menuOpen) menu.setAttribute('inert', '');
        }, 650);
    };

    toggle.addEventListener('click', () => {
        menuOpen ? closeMenu() : openMenu();
    });

    menuLinks.forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && menuOpen) {
            closeMenu();
            toggle.focus();
        }
    });

    document.addEventListener('click', event => {
        if (
            menuOpen &&
            !menu.contains(event.target) &&
            !toggle.contains(event.target)
        ) {
            closeMenu();
        }
    });

    // Ferme le menu si l'utilisateur repasse sur ordinateur.
    window.matchMedia('(min-width: 761px)').addEventListener('change', event => {
        if (event.matches) closeMenu();
    });
}
