// GSAP scroll animations — fade + y:30 per motion.md

export function initAnimations() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        // Reveal everything immediately if reduced-motion
        document.querySelectorAll('[data-animate], [data-animate-group] > *').forEach(el => {
            el.style.opacity = '1';
        });
        return;
    }

    Promise.all([
        import('gsap'),
        import('gsap/ScrollTrigger'),
    ]).then(([{ gsap }, { ScrollTrigger }]) => {
        gsap.registerPlugin(ScrollTrigger);

        // ─── Hero entrance (above-fold, no scroll trigger) ────────────────
        const heroHeadline = document.querySelector('.hero__headline');
        if (heroHeadline) {
            const lines = heroHeadline.querySelectorAll('span:not(.word):not(.char):not(.word-space)');
            const targets = lines.length > 0 ? lines : [heroHeadline];
            gsap.fromTo(targets,
                { opacity: 0, y: 20 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 1.1,
                    stagger: 0.08,
                    ease: 'power3.out',
                    delay: 0.1,
                }
            );
        }

        ['hero__label', 'hero__subtext', 'hero__actions'].forEach((cls, i) => {
            const el = document.querySelector(`.${cls}`);
            if (!el) return;
            gsap.fromTo(el,
                { opacity: 0, y: 16 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.9,
                    ease: 'power2.out',
                    delay: 0.3 + i * 0.12,
                }
            );
        });

        // ─── Scroll-triggered singles — [data-animate] ────────────────────
        document.querySelectorAll('[data-animate]').forEach(el => {
            const delay = parseFloat(el.dataset.delay || 0);
            gsap.fromTo(el,
                { opacity: 0, y: 30 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 1.0,
                    ease: 'power2.out',
                    delay,
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        toggleActions: 'play none none none',
                    },
                }
            );
        });

        // ─── Stagger en grupos — [data-animate-group] ─────────────────────
        document.querySelectorAll('[data-animate-group]').forEach(group => {
            const children = Array.from(group.children);
            if (!children.length) return;
            gsap.fromTo(children,
                { opacity: 0, y: 24 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.9,
                    stagger: 0.12,
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: group,
                        start: 'top 88%',
                        toggleActions: 'play none none none',
                    },
                }
            );
        });
    });
}
