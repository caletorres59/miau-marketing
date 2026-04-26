// GSAP ScrollTrigger animations
// Se carga solo si GSAP está disponible y no hay prefers-reduced-motion

export function initAnimations() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // Importar GSAP dinámicamente
    import('gsap').then(({ gsap }) => {
        import('gsap/ScrollTrigger').then(({ ScrollTrigger }) => {
            gsap.registerPlugin(ScrollTrigger);

            // Fade + slide up en elementos con [data-animate]
            gsap.utils.toArray('[data-animate]').forEach(el => {
                const delay = parseFloat(el.dataset.delay || 0);
                gsap.fromTo(el,
                    { opacity: 0, y: 40 },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        delay,
                        ease: 'power3.out',
                        scrollTrigger: {
                            trigger: el,
                            start: 'top 88%',
                            once: true,
                        },
                    }
                );
            });

            // Stagger en grupos [data-animate-group]
            gsap.utils.toArray('[data-animate-group]').forEach(group => {
                const children = group.children;
                gsap.fromTo(children,
                    { opacity: 0, y: 50 },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.7,
                        stagger: 0.12,
                        ease: 'power3.out',
                        scrollTrigger: {
                            trigger: group,
                            start: 'top 85%',
                            once: true,
                        },
                    }
                );
            });

            // Clip-path reveal en imágenes [data-animate-reveal]
            gsap.utils.toArray('[data-animate-reveal]').forEach(el => {
                gsap.fromTo(el,
                    { clipPath: 'inset(0 100% 0 0)' },
                    {
                        clipPath: 'inset(0 0% 0 0)',
                        duration: 1.1,
                        ease: 'power4.inOut',
                        scrollTrigger: {
                            trigger: el,
                            start: 'top 85%',
                            once: true,
                        },
                    }
                );
            });

            // Hero headline — letras staggered
            const heroTitle = document.querySelector('.hero__headline [data-split]');
            if (heroTitle) {
                const text = heroTitle.textContent;
                heroTitle.innerHTML = text
                    .split(' ')
                    .map(word => `<span class="word">${word.split('').map(c => `<span class="char">${c}</span>`).join('')}</span>`)
                    .join('<span class="word-space"> </span>');

                gsap.fromTo('.hero__headline .char',
                    { opacity: 0, y: '100%' },
                    {
                        opacity: 1,
                        y: '0%',
                        duration: 0.6,
                        stagger: 0.025,
                        ease: 'power3.out',
                        delay: 0.3,
                    }
                );
            }
        });
    });
}
