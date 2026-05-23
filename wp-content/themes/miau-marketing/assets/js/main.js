// ============================================
// MAIN JS — MiauMarketing
// ============================================

import './modules/nav.js';
import { initCounters }   from './modules/counter.js';
import { initMarquee }    from './modules/marquee.js';
import { initAnimations } from './modules/animations.js';
import { initFaq }        from './modules/faq.js';

document.addEventListener('DOMContentLoaded', () => {
    initCounters();
    initMarquee();
    initAnimations();
    initFaq();
});
