// Animated number counters using IntersectionObserver

export function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    // Respetar prefers-reduced-motion
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
        counters.forEach(el => {
            el.textContent = el.dataset.counter + (el.dataset.suffix || '');
        });
        return;
    }

    const easeOut = (t) => 1 - Math.pow(1 - t, 3);

    const animateCounter = (el) => {
        const target   = parseFloat(el.dataset.counter);
        const suffix   = el.dataset.suffix || '';
        const duration = 2000;
        const start    = performance.now();

        const tick = (now) => {
            const elapsed  = now - start;
            const progress = Math.min(elapsed / duration, 1);
            const value    = Math.round(easeOut(progress) * target);
            el.textContent = value + suffix;
            if (progress < 1) requestAnimationFrame(tick);
        };

        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
}
