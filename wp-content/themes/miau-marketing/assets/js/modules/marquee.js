// Infinite marquee for client logos

export function initMarquee() {
    const tracks = document.querySelectorAll('.marquee__track');
    if (!tracks.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    tracks.forEach(track => {
        // Clonar contenido para loop infinito
        const clone = track.innerHTML;
        track.innerHTML += clone;
    });
}
