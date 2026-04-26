// Custom cursor — dot + ring
// Solo en dispositivos con mouse (no touch)

export function initCursor() {
    if (window.matchMedia('(pointer: coarse)').matches) return;

    const dot  = document.createElement('div');
    const ring = document.createElement('div');
    dot.className  = 'cursor-dot';
    ring.className = 'cursor-ring';
    document.body.append(dot, ring);

    let mouseX = -100, mouseY = -100;
    let ringX  = -100, ringY  = -100;
    let rafId;

    document.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
        dot.style.transform = `translate(${mouseX}px, ${mouseY}px)`;
    });

    const lerp = (a, b, t) => a + (b - a) * t;

    const animate = () => {
        ringX = lerp(ringX, mouseX, 0.12);
        ringY = lerp(ringY, mouseY, 0.12);
        ring.style.transform = `translate(${ringX}px, ${ringY}px)`;
        rafId = requestAnimationFrame(animate);
    };
    animate();

    // Estado hover en links y botones
    const hoverTargets = 'a, button, .btn, [data-cursor-hover]';
    document.addEventListener('mouseover', (e) => {
        if (e.target.closest(hoverTargets)) {
            dot.classList.add('is-hovering');
            ring.classList.add('is-hovering');
        }
    });
    document.addEventListener('mouseout', (e) => {
        if (e.target.closest(hoverTargets)) {
            dot.classList.remove('is-hovering');
            ring.classList.remove('is-hovering');
        }
    });

    // Ocultar al salir de la ventana
    document.addEventListener('mouseleave', () => {
        dot.style.opacity  = '0';
        ring.style.opacity = '0';
    });
    document.addEventListener('mouseenter', () => {
        dot.style.opacity  = '1';
        ring.style.opacity = '1';
    });

    return () => cancelAnimationFrame(rafId);
}
