// ============================================
// FAQ Accordion
// ============================================

export function initFaq() {
    const items = document.querySelectorAll('.faq__question');
    if ( ! items.length ) return;

    items.forEach(btn => {
        btn.addEventListener('click', () => {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            const answerId = btn.getAttribute('aria-controls');
            const answer   = document.getElementById(answerId);

            if ( ! answer ) return;

            // Cerrar todos los demás
            items.forEach(other => {
                if (other === btn) return;
                other.setAttribute('aria-expanded', 'false');
                const otherAnswer = document.getElementById(other.getAttribute('aria-controls'));
                if (otherAnswer) otherAnswer.hidden = true;
            });

            // Toggle actual
            btn.setAttribute('aria-expanded', String(!expanded));
            answer.hidden = expanded;
        });
    });
}
