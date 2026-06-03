// Navigation: mobile toggle + hide-on-scroll + progress bar

document.addEventListener('DOMContentLoaded', () => {
    const header     = document.querySelector('.site-header');
    const toggle     = document.querySelector('.site-nav__toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const progress   = document.querySelector('.scroll-progress');

    function closeMenu() {
        toggle.setAttribute('aria-expanded', 'false');
        mobileMenu.setAttribute('aria-hidden', 'true');
        mobileMenu.classList.remove('is-open');
        document.body.classList.remove('menu-open');
    }

    // Mobile toggle
    if (toggle && mobileMenu) {
        toggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!isOpen));
            mobileMenu.setAttribute('aria-hidden', String(isOpen));
            mobileMenu.classList.toggle('is-open', !isOpen);
            document.body.classList.toggle('menu-open', !isOpen);
        });

        // Close when tapping a menu link
        mobileMenu.addEventListener('click', (e) => {
            if (e.target.tagName === 'A') {
                closeMenu();
            }
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.site-nav')) {
                closeMenu();
            }
        });
    }

    // Hide on scroll down, show on scroll up
    if (header) {
        let lastScrollY = 0;
        const HIDE_THRESHOLD = 80;

        const onScroll = () => {
            const currentY = window.scrollY;

            // Fondo: aparece al alejarse del top
            header.classList.toggle('is-scrolled', currentY > 50);

            // No ocultar si el menú mobile está abierto
            const menuOpen = document.body.classList.contains('menu-open');
            if (!menuOpen) {
                if (currentY > lastScrollY && currentY > HIDE_THRESHOLD) {
                    header.classList.add('is-hidden');
                } else {
                    header.classList.remove('is-hidden');
                }
            }

            lastScrollY = currentY;
        };

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // Scroll progress bar
    if (progress) {
        window.addEventListener('scroll', () => {
            const max = document.documentElement.scrollHeight - window.innerHeight;
            const pct = max > 0 ? (window.scrollY / max) * 100 : 0;
            progress.style.setProperty('--progress', `${pct}%`);
        }, { passive: true });
    }
});
