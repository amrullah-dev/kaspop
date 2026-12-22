import { animateCharts } from './charts.js';
import { animateNumbers } from './count-up.js';
import { animateCards, animateToast } from './entrance.js';
import { animateMascot } from './mascot.js';
import { isMotionEnabled } from './motion.js';

export function initAnimations() {
    if (!isMotionEnabled()) {
        return;
    }

    animateToast();
    animateMascot();

    // Filter, pencarian, dan pindah halaman riwayat tidak mengulang animasi masuk.
    if (window.location.hash === '#riwayat') {
        return;
    }

    animateCards();
    animateNumbers();
    animateCharts();
}
