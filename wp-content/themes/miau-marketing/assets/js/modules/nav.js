// Navigation: mobile toggle + scroll state + progress bar

document.addEventListener('DOMContentLoaded', () => {
    const nav        = document.querySelector('.site-nav');
    const toggle     = document.querySelector('.site-nav__toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const progress   = document.querySelector('.scroll-progress');

    // Mobile toggle
    if (toggle && mobileMenu) {
        toggle.addEventListener('click', () => {
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!isOpen));
            mobileMenu.setAttribute('aria-hidden', String(isOpen));
            mobileMenu.classList.toggle('is-open', !isOpen);
            document.body.classList.toggle('menu-open', !isOpen);
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.site-nav')) {
                toggle.setAttribute('aria-expanded', 'false');
                mobileMenu.setAttribute('aria-hidden', 'true');
                mobileMenu.classList.remove('is-open');
                document.body.classList.remove('menu-open');
            }
        });
    }

    // Nav scrolled state
    if (nav) {
        const onScroll = () => {
            nav.classList.toggle('is-scrolled', window.scrollY > 50);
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
